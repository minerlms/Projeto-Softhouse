<section id="servicos" class="secao secao-alt">
    <div class="container">
        <h2>Nossos serviços</h2>
        <p class="intro">Acompanhamos o projeto da ideia até a manutenção.</p>

        <div class="grade">
            <?php foreach ($servicos as $servico): ?>
                <article class="item">
                    <h3><?php echo htmlspecialchars($servico["titulo"]); ?></h3>
                    <p><?php echo htmlspecialchars($servico["descricao"]); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
