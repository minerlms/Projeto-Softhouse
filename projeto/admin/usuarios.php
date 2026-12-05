<?php
require_once "function.php";
checkLogin();

// Mensagens de sucesso (texto fixo: nada digitado na URL aparece na tela)
$mensagens = [
    "criado"     => "Usuário cadastrado com sucesso!",
    "atualizado" => "Usuário atualizado com sucesso!",
    "excluido"   => "Usuário excluído com sucesso!"
];
$msg = $_GET["msg"] ?? "";

$erros = insertUser($connect);
$users = listUsers($connect);

$titulo = "Usuários";
include "topo_admin.php";
?>
    <main class="conteudo-admin">
        <h1>Gerenciador de usuários</h1>

        <?php if (isset($mensagens[$msg])): ?>
            <p class="aviso"><?php echo $mensagens[$msg]; ?></p>
        <?php endif; ?>

        <?php foreach ($erros as $erro): ?>
            <p class="erro"><?php echo htmlspecialchars($erro); ?></p>
        <?php endforeach; ?>

        <form class="formulario-admin" method="post" enctype="multipart/form-data">
            <h2>Novo usuário</h2>

            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" required>

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>

            <label for="foto">Foto (png, jpg ou webp, até 2 MB)</label>
            <input type="file" id="foto" name="foto">

            <div class="acoes-form">
                <button name="cadastrar" class="botao-admin">Cadastrar</button>
            </div>
        </form>

        <table class="tabela">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Data de Cadastro</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <?php if (!empty($user["foto"])): ?>
                                <img class="foto-tabela" src="<?php echo htmlspecialchars($user["foto"]); ?>" alt="Foto de <?php echo htmlspecialchars($user["nome"]); ?>">
                            <?php else: ?>
                                <span class="sem-foto">Sem foto</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($user["nome"]); ?></td>
                        <td><?php echo htmlspecialchars($user["email"]); ?></td>
                        <td><?php $data = date_create($user["criado_em"]);
                            echo date_format($data, "d/m/Y"); ?></td>
                        <td class="acoes">
                            <a class="botao-admin" href="editar.php?id=<?php echo (int)$user["id"]; ?>">Editar</a>
                            <a class="botao-perigo" href="deletar.php?id=<?php echo (int)$user["id"]; ?>">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
<?php include "rodape_admin.php"; ?>
