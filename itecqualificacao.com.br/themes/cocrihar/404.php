<?php
if (!$Read):
    $Read = new Read;
endif;
?>
<section class="not_found">
    <div class="not_found_content">
        <header>
            <h1>OPS! A página que você procura está temporariamente indisponível ou foi removida.</h1>
        </header>
        <article class="not_found_content_actions">
            <header class="search">
                <h2>Encontre aqui o que você procura</h2>
            </header>
            <form class="search_form" name="search" action="" method="post" enctype="multipart/form-data">
                <input type="text"name="s" placeholder="O que você está procurando?" >
                <button class="icon icon-notext icon-search"></button>
            </form>
            <a href="<?=BASE;?>" class="btn icon icon-play3 back_home">Volte para a página inicial</a>
        </article>
    </div>
</section>
