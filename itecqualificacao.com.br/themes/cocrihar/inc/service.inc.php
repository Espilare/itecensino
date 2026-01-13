<?php
?>
<article itemscope itemtype="https://schema.org/Product">
    <header>
        <img src="<?= BASE; ?>/tim.php?src=uploads/<?= $service_cover; ?>&w=640&h=360" title="" alt="" itemprop="image">
        <div class="service_content">
            <h2 itemprop="name"><?= $service_title; ?></h2>
            <p class="tagline" itemprop="description"><?= $service_subtitle; ?></p>
            <a class="btn btn_yellow" href="<?= BASE; ?>/servico/<?= $service_name; ?>">Saiba Mais</a>
        </div>
    </header>
    <div class="ds_none">
        <span itemprop="brand" itemscope itemtype="https://schema.org/Organization">
            <span itemprop="name">
                Cocrihar
            </span>
            <span itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
                <img src="<?= INCLUDE_PATH ?>/_img/logo_amarela.svg " itemprop="url">
            </span>
        </span>
    </div>
</article>