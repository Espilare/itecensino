<?php
?>

<article itemscope itemtype="https://schema.org/Product" class="service_short">
    <header>
        <a href="<?= BASE; ?>/servico/<?= $service_name; ?>">
            <img src="<?= BASE; ?>/tim.php?src=uploads/<?= $service_cover; ?>&w=640&h=360" title="" alt=""
                 itemprop="image">
        </a>
        <div class="service_content ds_none">
            <h2 itemprop="name"><?= $service_title; ?></h2>
            <p class="tagline" itemprop="description"><?= $service_subtitle; ?></p>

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