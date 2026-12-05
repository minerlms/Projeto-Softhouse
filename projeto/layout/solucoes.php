<section id="solucoes" class="secao">
    <div class="container">
        <h2>Nossas soluções</h2>
        <p class="intro">Tecnologia aplicada para resolver problemas reais do seu negócio.</p>

        <div class="grade">
            <?php foreach ($solucoes as $solucao): ?>
                <article class="item">
                    <h3><?php echo htmlspecialchars($solucao["titulo"]); ?></h3>
                    <p><?php echo htmlspecialchars($solucao["descricao"]); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
