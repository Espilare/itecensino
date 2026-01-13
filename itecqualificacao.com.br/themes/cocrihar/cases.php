<section class="cases_section">
    <div class="header_container">
        <header class="cases_section_header">
            <h1>Nossos Cases</h1>
            <p>Aqui estão alguns cases para mostrar um pouquinho do nosso trabalho.</p>
        </header>
    </div>
    <div class="cases_section_content">
        <?php
        if (!$Read):
            $Read = new Read;
        endif;

        $Read->ExeRead(DB_PROJETO, "WHERE projeto_status = 1");
        if ($Read->getResult()) {
            foreach ($Read->getResult() as $Case) {
                extract($Case);
                ?>
                <article class="case_cover">
                    <div class="case_cover_container">
                        <header>
                            <h2><?= $projeto_title; ?></h2>
                            <a href="<?=BASE;?>/case/<?=$projeto_name;?>" class="btn btn_yellow">Ver mais</a>
                        </header>
                    </div>
                    <img src="<?= BASE; ?>/tim.php?src=uploads/<?= $projeto_cover; ?>&w=420&h=236" alt="">
                </article>
                <?php
            }
        }
        ?>
    </div>
</section>