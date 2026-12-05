<?php
// Conexão e funções (mesma usada pelo admin)
require_once "admin/function.php";

// Dados que vêm do banco (editáveis pelo painel)
$erros = insertMessage($connect);          // só age se o formulário de contato foi enviado
$banner = getBanner($connect);
$solucoes = listItems($connect, "solucoes");
$servicos = listItems($connect, "servicos");

// Variáveis usadas pelos arquivos de layout
$titulo = "NexaTech | Software House";
$descricao = "Desenvolvimento de sistemas, sites e aplicativos sob medida para empresas.";
?>
<?php require 'layout/head.php'; ?>

<header class="topo">
    <?php include 'layout/header.php'; ?>
    <?php include 'layout/menu.php'; ?>
</header>

<main>
    <?php include 'layout/hero.php'; ?>
    <?php include 'layout/solucoes.php'; ?>
    <?php include 'layout/servicos.php'; ?>
    <?php include 'layout/faq.php'; ?>
    <?php include 'layout/tecnologias.php'; ?>
    <?php include 'layout/quem-somos.php'; ?>
    <?php include 'layout/contato.php'; ?>
</main>

<?php require 'layout/footer.php'; ?>