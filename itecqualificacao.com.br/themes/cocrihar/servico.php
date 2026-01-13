<?php
if (!$Read):
    $Read = new Read;
endif;

$Read->ExeRead(DB_SERVICO, "WHERE service_name = :nm", "nm={$URL[1]}");
if (!$Read->getResult()):
    require REQUIRE_PATH . '/404.php';
    return;
else:
    extract($Read->getResult()[0]);

endif;
?>
<main>
    <section class="service_section">
        <header class="service_section_header">
            <div class="service_section_header_content">
                <img src="<?= BASE; ?>/tim.php?src=uploads/<?= $service_cover; ?>&w=640&h=360" class="shadow" alt="">
                <h1><?= $service_title; ?></h1>
                <p><?= $service_subtitle; ?></p>
                <a href="<?= BASE; ?>/contato/<?= $service_name; ?>" class="btn btn_yellow">Quero Contratar</a>
            </div>
        </header>
        <div class="service_section_container">
            <div class="service_section_container_content">
                <div class="service_section_container_content_feature_border">
                    <article class="service_section_container_content_feature">
                        <header>
                            <h1>Para quem esse plano é recomendado?</h1>
                        </header>
                        <p><?= $service_for_who; ?></p>
                    </article>
                </div>

                <div class="service_section_container_content_feature_border">
                    <article class="service_section_container_content_feature">
                        <header>
                            <h1>Resultado esperado</h1>
                        </header>
                        <p><?= $service_result; ?></p>
                    </article>
                </div>

                <div class="service_section_container_content_feature_border">
                    <article class="service_section_container_content_feature">
                        <header>
                            <h1>Como?</h1>
                        </header>
                        <p><?= $service_how; ?></p>
                    </article>
                </div>
                <div class="spacer">
                    <a href="<?= BASE; ?>/contato/<?= $service_name; ?>" class="btn btn_medium btn_yellow">Quero
                        aumentar meus resultados</a>
                </div>
            </div>
    </section>
</main>