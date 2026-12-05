<?php
require_once "function.php";
checkLogin();

// O tipo só pode ser um dos conteúdos permitidos
$tipos = tiposConteudo();
$tipo = $_GET["tipo"] ?? "";
if (!isset($tipos[$tipo])) {
    header("location: index.php");
    exit;
}

$mensagens = [
    "criado"     => "Item cadastrado com sucesso!",
    "atualizado" => "Item atualizado com sucesso!",
    "excluido"   => "Item excluído com sucesso!"
];
$msg = $_GET["msg"] ?? "";

$erros = array_merge(insertItem($connect, $tipo), deleteItem($connect, $tipo));
$itens = listItems($connect, $tipo);

$titulo = $tipos[$tipo];
include "topo_admin.php";
?>
    <main class="conteudo-admin">
        <h1><?php echo htmlspecialchars($tipos[$tipo]); ?></h1>

        <?php if (isset($mensagens[$msg])): ?>
            <p class="aviso"><?php echo $mensagens[$msg]; ?></p>
        <?php endif; ?>

        <?php foreach ($erros as $erro): ?>
            <p class="erro"><?php echo htmlspecialchars($erro); ?></p>
        <?php endforeach; ?>

        <form class="formulario-admin" method="post">
            <h2>Novo item</h2>

            <label for="titulo">Título</label>
            <input type="text" id="titulo" name="titulo" maxlength="100" required>

            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="3" maxlength="300" required></textarea>

            <div class="acoes-form">
                <button name="cadastrar" class="botao-admin">Cadastrar</button>
            </div>
        </form>

        <table class="tabela">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($itens as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item["titulo"]); ?></td>
                        <td><?php echo htmlspecialchars($item["descricao"]); ?></td>
                        <td class="acoes">
                            <a class="botao-admin" href="conteudo_editar.php?tipo=<?php echo $tipo; ?>&id=<?php echo (int)$item["id"]; ?>">Editar</a>
                            <form method="post">
                                <input type="hidden" name="id" value="<?php echo (int)$item["id"]; ?>">
                                <button name="deletar" class="botao-perigo">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if (empty($itens)): ?>
            <p>Nenhum item cadastrado.</p>
        <?php endif; ?>
    </main>
<?php include "rodape_admin.php"; ?>
