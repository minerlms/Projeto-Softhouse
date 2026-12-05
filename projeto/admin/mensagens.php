<?php
require_once "function.php";
checkLogin();

$mensagens = ["excluida" => "Mensagem excluída com sucesso!"];
$msg = $_GET["msg"] ?? "";

$erros = deleteMessage($connect);
$lista = listMessages($connect);

$titulo = "Mensagens";
include "topo_admin.php";
?>
    <main class="conteudo-admin">
        <h1>Mensagens recebidas</h1>

        <?php if (isset($mensagens[$msg])): ?>
            <p class="aviso"><?php echo $mensagens[$msg]; ?></p>
        <?php endif; ?>

        <?php foreach ($erros as $erro): ?>
            <p class="erro"><?php echo htmlspecialchars($erro); ?></p>
        <?php endforeach; ?>

        <?php if (empty($lista)): ?>
            <p>Nenhuma mensagem recebida ainda.</p>
        <?php else: ?>
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Nome</th>
                        <th>Telefone</th>
                        <th>E-mail</th>
                        <th>Mensagem</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lista as $m): ?>
                        <tr>
                            <td><?php $data = date_create($m["enviado_em"]);
                                echo date_format($data, "d/m/Y H:i"); ?></td>
                            <td><?php echo htmlspecialchars($m["nome"]); ?></td>
                            <td><?php echo htmlspecialchars($m["telefone"] ?? ""); ?></td>
                            <td><?php echo htmlspecialchars($m["email"]); ?></td>
                            <td class="texto-mensagem"><?php echo nl2br(htmlspecialchars($m["mensagem"])); ?></td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="id" value="<?php echo (int)$m["id"]; ?>">
                                    <button name="deletar" class="botao-perigo">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
<?php include "rodape_admin.php"; ?>
