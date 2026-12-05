<?php
// Dados de conexão com o banco
$server = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "softhouse";

$connect = mysqli_connect($server, $dbUser, $dbPass, $dbName);

if (!$connect) {
    die("Não foi possível conectar ao banco de dados.");
}

// Charset da conexão (necessário para o mysqli_real_escape_string funcionar corretamente)
mysqli_set_charset($connect, "utf8mb4");


// Protege as páginas do admin: quem não está logado vai para o login
function checkLogin()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION["active"])) {
        header("location: login.php");
        exit; // sem o exit o resto da página seria enviado mesmo sem login
    }
}

// Logar no sistema (retorna a mensagem de erro, ou "" se não houve erro)
function login($connect)
{
    if (isset($_POST["logar"])) {

        if (!empty($_POST["senha"]) and !empty($_POST["email"])) {
            $email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
            $sql = "SELECT * FROM usuarios WHERE email = '$email'";
            $action = mysqli_query($connect, $sql);
            $return = mysqli_fetch_assoc($action);

            if (!empty($return["email"]) and password_verify($_POST["senha"], $return["senha"])) {
                // Criar uma sessão
                session_start();
                session_regenerate_id(true); // gera um novo id de sessão após o login
                $_SESSION["nome"] = $return["nome"];
                $_SESSION["email"] = $return["email"];
                $_SESSION["id"] = (int)$return["id"];
                $_SESSION["active"] = true;
                // Redireciona para a página
                header("location: index.php");
                exit;
            } else {
                return "E-mail ou senha inválidos";
            }
        } else {
            return "Preencha corretamente o E-mail e senha!";
        }
    }
    return "";
}

// Lista todos os usuários
function listUsers($connect)
{
    $sql = "SELECT * FROM usuarios ORDER BY nome";
    $action = mysqli_query($connect, $sql);
    return mysqli_fetch_all($action, MYSQLI_ASSOC);
}

// Busca usuário pelo ID
function getUser($connect, $id)
{
    $id = filter_var($id, FILTER_VALIDATE_INT);
    if (!empty($id)) {
        $sql = "SELECT * FROM usuarios WHERE id = $id";
        $action = mysqli_query($connect, $sql);
        return mysqli_fetch_assoc($action); // Traz apenas um usuário
    }
}

// Valida e envia a foto. Retorna o caminho salvo, ou "" se não enviou / deu erro
// (as mensagens de erro são adicionadas em $erros)
function uploadFoto($arquivo, &$erros)
{
    // Foto é opcional: se nenhum arquivo foi escolhido, segue sem foto
    if (!isset($arquivo) or $arquivo["error"] === UPLOAD_ERR_NO_FILE) {
        return "";
    }

    if ($arquivo["error"] !== UPLOAD_ERR_OK) {
        $erros[] = "Erro ao enviar a foto!";
        return "";
    }

    $extensao = strtolower(pathinfo($arquivo["name"], PATHINFO_EXTENSION));
    $extensoesPermitidas = ["png", "jpg", "jpeg", "webp"];
    $tiposPermitidos = ["image/png", "image/jpeg", "image/webp"];
    $tamanhoMax = 1024 * 1024 * 2; // 2mb
    $errosFoto = [];

    // Validação do formato e do tipo do arquivo
    if (!in_array($extensao, $extensoesPermitidas) or !in_array($arquivo["type"], $tiposPermitidos)) {
        $errosFoto[] = "Foto não permitida! Envie png, jpg ou webp.";
    }

    // Validação do tamanho do arquivo
    if ($arquivo["size"] > $tamanhoMax) {
        $errosFoto[] = "A foto ultrapassou o tamanho permitido - 2 mb!";
    }

    if (!empty($errosFoto)) {
        $erros = array_merge($erros, $errosFoto);
        return "";
    }

    // O nome é gerado pelo sistema (nunca usamos o nome enviado pelo usuário)
    $nomeFinal = "uploads/" . uniqid() . "." . $extensao;

    if (move_uploaded_file($arquivo["tmp_name"], $nomeFinal)) {
        return $nomeFinal;
    }

    $erros[] = "Erro ao fazer upload do arquivo!";
    return "";
}

// Apaga o arquivo da foto da pasta uploads
function deleteFoto($caminho)
{
    if (!empty($caminho) and file_exists($caminho)) {
        unlink($caminho);
    }
}

// Inserir usuário (retorna a lista de erros; se der certo, redireciona)
function insertUser($connect)
{
    $erros = [];

    if (isset($_POST["cadastrar"])) { // Se existir metodo POST com botao cadastrar
        $nome = mysqli_real_escape_string($connect, trim($_POST["nome"] ?? ""));
        $email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
        $senhaDigitada = $_POST["senha"] ?? "";

        if (empty($nome) or empty($email) or empty($senhaDigitada)) {
            $erros[] = "Preencha todos os campos corretamente!";
        }

        // Verifica se o email ja existe no banco
        if (!empty($email)) {
            $sql = "SELECT email FROM usuarios WHERE email = '$email'"; // !!! Entre aspas simples !!!
            $action = mysqli_query($connect, $sql);
            $buscaEmail = mysqli_fetch_assoc($action);
            if (!empty($buscaEmail["email"])) {
                $erros[] = "E-mail já cadastrado!";
            }
        }

        // Só envia a foto se o resto estiver correto
        $foto = "";
        if (empty($erros)) {
            $foto = uploadFoto($_FILES["foto"] ?? null, $erros);
        }

        if (empty($erros)) {
            $senha = password_hash($senhaDigitada, PASSWORD_DEFAULT);
            $fotoSql = empty($foto) ? "NULL" : "'$foto'";

            $sql = "INSERT INTO usuarios (nome, email, senha, foto)
                    VALUES ('$nome', '$email', '$senha', $fotoSql)";
            $action = mysqli_query($connect, $sql);

            if ($action) {
                header("location: usuarios.php?msg=criado");
                exit;
            } else {
                deleteFoto($foto);
                $erros[] = "Erro ao inserir dado!";
            }
        }
    }
    return $erros;
}

// Atualizar usuário (retorna a lista de erros; se der certo, redireciona)
function updateUser($connect, $id)
{
    $erros = [];
    $id = filter_var($id, FILTER_VALIDATE_INT);

    if (!empty($id) and isset($_POST["editar"])) {
        $user = getUser($connect, $id);
        if (empty($user)) {
            return ["Usuário não encontrado!"];
        }

        $nome = mysqli_real_escape_string($connect, trim($_POST["nome"] ?? ""));
        $email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);

        if (strlen($nome) < 4) {
            $erros[] = "Preencha seu nome completo!";
        }
        if (empty($email)) {
            $erros[] = "Preencha seu E-mail corretamente!";
        }

        // Email não pode estar em uso por OUTRO usuário
        if (!empty($email)) {
            $sql = "SELECT email FROM usuarios WHERE email = '$email' AND id <> $id";
            $action = mysqli_query($connect, $sql);
            $verificaEmail = mysqli_fetch_assoc($action);
            if (!empty($verificaEmail["email"])) {
                $erros[] = "E-mail já cadastrado no sistema";
            }
        }

        // Só envia a foto se o resto estiver correto
        $novaFoto = "";
        if (empty($erros)) {
            $novaFoto = uploadFoto($_FILES["foto"] ?? null, $erros);
        }

        if (empty($erros)) {
            $sql = "UPDATE usuarios SET nome = '$nome', email = '$email'";

            // Só troca a senha se uma nova foi digitada
            if (!empty($_POST["senha"])) {
                $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);
                $sql .= ", senha = '$senha'";
            }

            // Foto nova, remover a foto ou manter a atual
            if (!empty($novaFoto)) {
                $sql .= ", foto = '$novaFoto'";
            } elseif (isset($_POST["remover_foto"])) {
                $sql .= ", foto = NULL";
            }

            $sql .= " WHERE id = $id";

            $action = mysqli_query($connect, $sql);

            if ($action) {
                // Apaga a foto antiga se ela foi trocada ou removida
                if (!empty($novaFoto) or isset($_POST["remover_foto"])) {
                    deleteFoto($user["foto"]);
                }
                // Se editou o próprio usuário, atualiza a sessão
                if ($id === $_SESSION["id"]) {
                    $_SESSION["nome"] = $nome;
                    $_SESSION["email"] = $email;
                }
                header("location: usuarios.php?msg=atualizado");
                exit;
            } else {
                deleteFoto($novaFoto);
                $erros[] = "Erro ao atualizar usuário";
            }
        }
    }
    return $erros;
}

// Deletar usuário pelo ID (retorna a lista de erros; se der certo, redireciona)
function deleteUser($connect, $id)
{
    $id = filter_var($id, FILTER_VALIDATE_INT);

    if (!empty($id)) {
        // Não pode deletar o próprio usuário
        if ($id === $_SESSION["id"]) {
            return ["Você não pode deletar seu próprio usuário!"];
        }

        $user = getUser($connect, $id);
        $sql = "DELETE FROM usuarios WHERE id = $id";
        $action = mysqli_query($connect, $sql);

        if ($action) {
            deleteFoto($user["foto"]);
            header("location: usuarios.php?msg=excluido");
            exit;
        } else {
            return ["Erro ao tentar Excluir!"];
        }
    }
    return [];
}


// ===================== ETAPA 4 =====================

// Conteúdos editáveis em lista (o nome da tabela só pode ser um destes)
function tiposConteudo()
{
    return ["solucoes" => "Soluções", "servicos" => "Serviços"];
}

// ---------- Banner da Home ----------
function getBanner($connect)
{
    $sql = "SELECT * FROM banner WHERE id = 1";
    $action = mysqli_query($connect, $sql);
    return mysqli_fetch_assoc($action);
}

function updateBanner($connect)
{
    $erros = [];

    if (isset($_POST["salvar_banner"])) {
        $titulo = trim($_POST["titulo"] ?? "");
        $texto = trim($_POST["texto"] ?? "");
        $botao = trim($_POST["botao"] ?? "");

        if (empty($titulo) or empty($texto) or empty($botao)) {
            $erros[] = "Preencha todos os campos!";
        }
        if (mb_strlen($titulo) > 150 or mb_strlen($texto) > 300 or mb_strlen($botao) > 50) {
            $erros[] = "Algum campo ultrapassou o tamanho permitido!";
        }

        if (empty($erros)) {
            $titulo = mysqli_real_escape_string($connect, $titulo);
            $texto = mysqli_real_escape_string($connect, $texto);
            $botao = mysqli_real_escape_string($connect, $botao);

            $sql = "INSERT INTO banner (id, titulo, texto, botao) VALUES (1, '$titulo', '$texto', '$botao')
                    ON DUPLICATE KEY UPDATE titulo = '$titulo', texto = '$texto', botao = '$botao'";
            $action = mysqli_query($connect, $sql);

            if ($action) {
                header("location: banner.php?msg=salvo");
                exit;
            } else {
                $erros[] = "Erro ao salvar o banner!";
            }
        }
    }
    return $erros;
}

// ---------- Soluções e Serviços (mesma lógica, tabela escolhida por $tabela) ----------
function listItems($connect, $tabela)
{
    if (!isset(tiposConteudo()[$tabela])) {
        return [];
    }
    $sql = "SELECT * FROM $tabela ORDER BY id";
    $action = mysqli_query($connect, $sql);
    return mysqli_fetch_all($action, MYSQLI_ASSOC);
}

function getItem($connect, $tabela, $id)
{
    $id = filter_var($id, FILTER_VALIDATE_INT);
    if (!empty($id) and isset(tiposConteudo()[$tabela])) {
        $sql = "SELECT * FROM $tabela WHERE id = $id";
        $action = mysqli_query($connect, $sql);
        return mysqli_fetch_assoc($action);
    }
}

function insertItem($connect, $tabela)
{
    $erros = [];

    if (isset($_POST["cadastrar"]) and isset(tiposConteudo()[$tabela])) {
        $titulo = trim($_POST["titulo"] ?? "");
        $descricao = trim($_POST["descricao"] ?? "");

        if (empty($titulo) or empty($descricao)) {
            $erros[] = "Preencha todos os campos!";
        }
        if (mb_strlen($titulo) > 100 or mb_strlen($descricao) > 300) {
            $erros[] = "Algum campo ultrapassou o tamanho permitido!";
        }

        if (empty($erros)) {
            $titulo = mysqli_real_escape_string($connect, $titulo);
            $descricao = mysqli_real_escape_string($connect, $descricao);

            $sql = "INSERT INTO $tabela (titulo, descricao) VALUES ('$titulo', '$descricao')";
            $action = mysqli_query($connect, $sql);

            if ($action) {
                header("location: conteudo.php?tipo=$tabela&msg=criado");
                exit;
            } else {
                $erros[] = "Erro ao inserir dado!";
            }
        }
    }
    return $erros;
}

function updateItem($connect, $tabela, $id)
{
    $erros = [];
    $id = filter_var($id, FILTER_VALIDATE_INT);

    if (!empty($id) and isset($_POST["editar"]) and isset(tiposConteudo()[$tabela])) {
        $titulo = trim($_POST["titulo"] ?? "");
        $descricao = trim($_POST["descricao"] ?? "");

        if (empty($titulo) or empty($descricao)) {
            $erros[] = "Preencha todos os campos!";
        }
        if (mb_strlen($titulo) > 100 or mb_strlen($descricao) > 300) {
            $erros[] = "Algum campo ultrapassou o tamanho permitido!";
        }

        if (empty($erros)) {
            $titulo = mysqli_real_escape_string($connect, $titulo);
            $descricao = mysqli_real_escape_string($connect, $descricao);

            $sql = "UPDATE $tabela SET titulo = '$titulo', descricao = '$descricao' WHERE id = $id";
            $action = mysqli_query($connect, $sql);

            if ($action) {
                header("location: conteudo.php?tipo=$tabela&msg=atualizado");
                exit;
            } else {
                $erros[] = "Erro ao atualizar!";
            }
        }
    }
    return $erros;
}

function deleteItem($connect, $tabela)
{
    if (isset($_POST["deletar"]) and isset(tiposConteudo()[$tabela])) {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

        if (!empty($id)) {
            $sql = "DELETE FROM $tabela WHERE id = $id";
            $action = mysqli_query($connect, $sql);

            if ($action) {
                header("location: conteudo.php?tipo=$tabela&msg=excluido");
                exit;
            } else {
                return ["Erro ao tentar Excluir!"];
            }
        }
    }
    return [];
}

// ---------- Mensagens do formulário de contato ----------
// Usada no SITE (sem login): grava a mensagem no banco
function insertMessage($connect)
{
    $erros = [];

    if (isset($_POST["enviar"])) {
        $nome = trim($_POST["nome"] ?? "");
        $telefone = trim($_POST["telefone"] ?? "");
        $email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
        $mensagem = trim($_POST["mensagem"] ?? "");

        if (empty($nome) or empty($email) or empty($mensagem)) {
            $erros[] = "Preencha nome, e-mail e mensagem corretamente!";
        }
        if (!empty($telefone) and !preg_match('/^[0-9 ()+-]{8,20}$/', $telefone)) {
            $erros[] = "Telefone inválido!";
        }
        if (mb_strlen($nome) > 100 or mb_strlen($email) > 150 or mb_strlen($mensagem) > 2000) {
            $erros[] = "Algum campo ultrapassou o tamanho permitido!";
        }

        if (empty($erros)) {
            $nome = mysqli_real_escape_string($connect, $nome);
            $telefone = mysqli_real_escape_string($connect, $telefone);
            $mensagem = mysqli_real_escape_string($connect, $mensagem);

            $sql = "INSERT INTO mensagens (nome, telefone, email, mensagem)
                    VALUES ('$nome', '$telefone', '$email', '$mensagem')";
            $action = mysqli_query($connect, $sql);

            if ($action) {
                header("location: index.php?msg=enviado#contato");
                exit;
            } else {
                $erros[] = "Erro ao enviar a mensagem!";
            }
        }
    }
    return $erros;
}

// Usadas no ADMIN
function listMessages($connect)
{
    $sql = "SELECT * FROM mensagens ORDER BY enviado_em DESC, id DESC";
    $action = mysqli_query($connect, $sql);
    return mysqli_fetch_all($action, MYSQLI_ASSOC);
}

function deleteMessage($connect)
{
    if (isset($_POST["deletar"])) {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

        if (!empty($id)) {
            $sql = "DELETE FROM mensagens WHERE id = $id";
            $action = mysqli_query($connect, $sql);

            if ($action) {
                header("location: mensagens.php?msg=excluida");
                exit;
            } else {
                return ["Erro ao tentar Excluir!"];
            }
        }
    }
    return [];
}
