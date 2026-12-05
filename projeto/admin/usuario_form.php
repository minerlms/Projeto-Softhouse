<?php
require_once 'auth.php';
require_once 'conexao.php';
require_once 'funcoes.php';

// id = 0 -> novo usuário | id > 0 -> editar
$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);

$usuario = ['nome' => '', 'email' => '', 'foto' => null];

if ($id > 0) {
    $stmt = mysqli_prepare($conexao, "SELECT id, nome, email, foto FROM usuarios WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $encontrado = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$encontrado) {
        header("Location: usuarios.php?msg=erro");
        exit;
    }
    $usuario = $encontrado;
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1) Proteção CSRF
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        die("Requisição inválida.");
    }

    // 2) Dados do formulário
    $nome  = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $usuario['nome']  = $nome;
    $usuario['email'] = $email;

    // 3) Validações básicas
    if ($nome === '') {
        $erros[] = "Informe o nome.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "Informe um e-mail válido.";
    }

    if ($id === 0 && $senha === '') {
        $erros[] = "Informe a senha.";
    }

    if ($senha !== '' && strlen($senha) < 6) {
        $erros[] = "A senha deve ter pelo menos 6 caracteres.";
    }

    // 4) E-mail não pode estar em uso por outro usuário
    if (empty($erros)) {
        $stmt = mysqli_prepare($conexao, "SELECT id FROM usuarios WHERE email = ? AND id <> ?");
        mysqli_stmt_bind_param($stmt, "si", $email, $id);
        mysqli_stmt_execute($stmt);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
            $erros[] = "Este e-mail já está cadastrado.";
        }
    }

    // 5) Validação da foto (só se um arquivo foi enviado)
    $extensao = null;
    $enviouFoto = isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE;

    if ($enviouFoto) {
        if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            $erros[] = "Erro ao enviar a foto.";
        } elseif ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            $erros[] = "A foto deve ter no máximo 2 MB.";
        } else {
            // Confere o conteúdo real do arquivo, não o nome que o usuário enviou
            $info = @getimagesize($_FILES['foto']['tmp_name']);
            $tiposPermitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png'];

            if ($info === false || !isset($tiposPermitidos[$info['mime']])) {
                $erros[] = "A foto deve ser uma imagem JPG ou PNG.";
            } else {
                $extensao = $tiposPermitidos[$info['mime']];
            }
        }
    }

    // 6) Se está tudo certo, grava
    if (empty($erros)) {
        $fotoAtual = $usuario['foto'];
        $fotoFinal = $fotoAtual;

        if ($enviouFoto) {
            $nomeFoto = uniqid() . "_" . bin2hex(random_bytes(4)) . "." . $extensao;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . "/uploads/" . $nomeFoto)) {
                $fotoFinal = $nomeFoto;
            } else {
                $erros[] = "Não foi possível salvar a foto.";
            }
        } elseif (isset($_POST['remover_foto'])) {
            $fotoFinal = null;
        }
    }

    if (empty($erros)) {
        if ($id === 0) {
            // INSERT
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conexao, "INSERT INTO usuarios (nome, email, senha, foto) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $nome, $email, $hash, $fotoFinal);
            $ok = mysqli_stmt_execute($stmt);
            $msg = "criado";
        } else {
            // UPDATE (só troca a senha se uma nova foi digitada)
            if ($senha !== '') {
                $hash = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($conexao, "UPDATE usuarios SET nome = ?, email = ?, senha = ?, foto = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "ssssi", $nome, $email, $hash, $fotoFinal, $id);
            } else {
                $stmt = mysqli_prepare($conexao, "UPDATE usuarios SET nome = ?, email = ?, foto = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "sssi", $nome, $email, $fotoFinal, $id);
            }
            $ok = mysqli_stmt_execute($stmt);
            $msg = "atualizado";
        }

        if ($ok) {
            // Apaga a foto antiga se ela foi trocada ou removida
            if ($fotoAtual !== $fotoFinal) {
                apagarFoto($fotoAtual);
            }
            // Se editou o próprio usuário, atualiza os dados da sessão
            if ($id === (int)$_SESSION['usuario_id']) {
                $_SESSION['usuario_nome'] = $nome;
                $_SESSION['usuario_email'] = $email;
            }
            header("Location: usuarios.php?msg=" . $msg);
            exit;
        }

        // Falhou no banco: descarta a foto nova que foi enviada
        if ($fotoFinal !== $fotoAtual) {
            apagarFoto($fotoFinal);
        }
        $erros[] = "Não foi possível salvar. Tente novamente.";
    }
}

$titulo = ($id > 0) ? "Editar usuário" : "Novo usuário";
include 'topo_admin.php';
?>
    <main class="conteudo-admin">
        <h1><?php echo htmlspecialchars($titulo); ?></h1>

        <?php foreach ($erros as $erro): ?>
            <p class="erro"><?php echo htmlspecialchars($erro); ?></p>
        <?php endforeach; ?>

        <form class="formulario-admin" method="post" action="usuario_form.php" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>

            <label for="senha">Senha<?php echo ($id > 0) ? " (deixe em branco para manter a atual)" : ""; ?></label>
            <input type="password" id="senha" name="senha" <?php echo ($id === 0) ? "required" : ""; ?>>

            <label for="foto">Foto (JPG ou PNG, até 2 MB)</label>
            <?php if (!empty($usuario['foto'])): ?>
                <img class="foto-perfil" src="uploads/<?php echo htmlspecialchars($usuario['foto']); ?>" alt="Foto atual">
                <label class="opcao">
                    <input type="checkbox" name="remover_foto"> Remover foto atual
                </label>
            <?php endif; ?>
            <input type="file" id="foto" name="foto" accept="image/png, image/jpeg">

            <div class="acoes-form">
                <button type="submit" class="botao-admin">Salvar</button>
                <a href="usuarios.php">Cancelar</a>
            </div>
        </form>
    </main>
<?php include 'rodape_admin.php'; ?>
