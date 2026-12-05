<section id="inicio" class="hero">
    <div class="container">
        <h1><?php echo htmlspecialchars($banner["titulo"] ?? "NexaTech"); ?></h1>
        <p><?php echo htmlspecialchars($banner["texto"] ?? ""); ?></p>
        <a class="botao" href="#contato"><?php echo htmlspecialchars($banner["botao"] ?? "Fale conosco"); ?></a>
    </div>
</section>
