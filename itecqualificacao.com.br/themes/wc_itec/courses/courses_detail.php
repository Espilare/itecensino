<?php
if (!$Read):
    $Read = new Read;
endif;

$Read->ExeRead(DB_ATIVIDADES, "WHERE atv_name = :nm", "nm={$URL[2]}");
if (!$Read->getResult()):
    require REQUIRE_PATH . '/404.php';
    return;
else:
    extract($Read->getResult()[0]);
    $Update = new Update;
    $UpdateView = ['atv_views' => $atv_views + 1, 'atv_lastview' => date('Y-m-d H:i:s')];
    $Update->ExeUpdate(DB_ATIVIDADES, $UpdateView, "WHERE atv_id = :id", "id={$atv_id}");

endif;
?>


<!-- Breadcrumbs Start -->
<div class="rs-breadcrumbs bg7 ">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title"><?= $atv_title; ?></h1>
                    <ul>
                        <li>
                            <a class="active" href="<?= BASE; ?>">Home</a>
                        </li>
                        <li><?= $atv_title; ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumbs End -->

<!-- Courses Details Start -->
<div class="rs-courses-details pt-100 pb-100">
    <div class="container">
        <div class="row mb-30">
            <div class="col-lg-8 col-md-12">
                <div class="detail-img al_center">
                    <img src="<?= BASE; ?>/tim.php?src=uploads/<?= $atv_header; ?>&w=<?= SLIDE_W; ?>&h=<?= SLIDE_H; ?>"
                         alt="<?= $atv_title; ?>" title="<?= $atv_title; ?>"/>
                </div>
                <div class="course-content al_center">
                    <h1><?= $atv_title; ?></h1>
                    <p><?= $atv_subtitle; ?></p>
                </div>
                <div class="course-desc">
                    <h3 class="desc-title">Descrição do Curso</h3>
                    <div class="desc-text">
                        <p><?= $atv_content; ?></p>
                    </div>
                    <div class="course-syllabus">
                        <h3 class="desc-title">Turmas Disponíveis:</h3>
                        <div id="accordion" class="rs-accordion-style1">
                            <?php
                            $Read->ExeRead(DB_ATIVIDADES_HORARIO, "WHERE atv_id = :ct ORDER BY hora_dias ASC", "ct={$atv_id}");
                            if (!$Read->getResult()):
                                echo Erro("Não existem turmas previstas para este curso no momento. Favor preencha o formulário e nossa equipe entrará em contato.)", E_USER_NOTICE);
                            else:
                                $C = 0;
                                foreach ($Read->getResult() as $Hr):
                                    extract($Hr);
                                    ++$C;
                                    if ($C == 1):
                                        ?>
                                        <div class="card">
                                            <div class="card-header" id="<?= $hora_id; ?>">
                                                <h3 class="acdn-title" data-toggle="collapse"
                                                    data-target="#collapse<?= $C; ?>"
                                                    aria-expanded="true" aria-controls="collapse<?= $C; ?>">
                                                    <strong>Turma: </strong>
                                                    <span><?= $hora_dias; ?></span>
                                                </h3>
                                            </div>
                                            <div id="collapse<?= $C; ?>" class="collapse show"
                                                 aria-labelledby="<?= $hora_id; ?>"
                                                 data-parent="#accordion">
                                                <div class="card-body">
                                                    Horário: <?= $hora_inicio; ?> às <?= $hora_fim; ?>
                                                    <!--                                                    Início: <i class="fa fa-calendar-check-o"></i>-->
                                                    <!--                                                    <span>-->
                                                    <?//= date('d/m/Y', strtotime($hora_data));
                                                    ?><!--</span>-->
                                                </div>
                                            </div>
                                        </div>
                                    <?php
                                    else:
                                        ?>
                                        <div class="card">
                                            <div class="card-header" id="<?= $hora_id; ?>">
                                                <h3 class="acdn-title collapsed" data-toggle="collapse"
                                                    data-target="#collapse<?= $C; ?>"
                                                    aria-expanded="false" aria-controls="collapse<?= $C; ?>">
                                                    <strong>Turma: </strong><span><?= $hora_dias; ?></span>
                                                </h3>
                                            </div>
                                            <div id="collapse<?= $C; ?>" class="collapse"
                                                 aria-labelledby="<?= $hora_id; ?>"
                                                 data-parent="#accordion">
                                                <div class="card-body">
                                                    Horário: <?= $hora_inicio; ?> às <?= $hora_fim; ?>
                                                    <!--                                                    Início: <i class="fa fa-calendar-check-o"></i>-->
                                                    <!--                                                    <span>-->
                                                    <?//= date('d/m/Y', strtotime($hora_data));
                                                    ?><!--</span>-->
                                                </div>
                                            </div>
                                        </div>

                                    <?php
                                    endif;
                                    ?>

                                <?php
                                endforeach;
                            endif;
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php require REQUIRE_PATH . '/inc/sidebar-form.php'; ?>
        </div>
    </div>

    <?php require REQUIRE_PATH . '/inc/testimonial.inc.php'; ?>

    <?php require REQUIRE_PATH . '/courses/courses_carrocel.php'; ?>


</div>