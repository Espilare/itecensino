<?php
if (!$Read):
    $Read = new Read;
endif;

if ($URL[2]=="cursos"):
    $cat_id = 0;
    $cat_title = "Todos os Cursos  ";
    $cat_name = "cursos";
else:
    $Read->ExeRead(DB_ATIVIDADES_CATS, "WHERE cat_name = :nm", "nm={$URL[2]}");
    if (!$Read->getResult()):
        require REQUIRE_PATH . '/404.php';
        return;
    else:
        extract($Read->getResult()[0]);
    endif;
endif;
?>

<!-- Breadcrumbs Start -->
<div class="rs-breadcrumbs bg7 ">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">NOSSOS CURSOS</h1>
                    <ul>
                        <li>
                            <a class="active" href="<?= BASE; ?>">Home</a>
                        </li>
                        <li>Nossos Cursos</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumbs End -->

<!-- Courses Start -->
<div id="rs-courses-3" class="rs-courses-3 sec-spacer">
    <div class="container">
        <div class="abt-title">
            <h2>NOSSOS CURSOS</h2>
        </div>
        <div class="row grid">
            <?php
            if (!$Read):
                $Read = new Read;
            endif;

            if ($cat_id == 0):
                $Read->ExeRead(DB_ATIVIDADES, 'WHERE atv_status = 1 ORDER BY atv_name ASC ');
            else:
                $Read->ExeRead(DB_ATIVIDADES, "WHERE atv_status = 1 AND (atv_category = :ct OR FIND_IN_SET(:ct, atv_subcategory)) ORDER BY atv_name ASC ", "ct={$cat_id}");
            endif;

            if ($Read->getResult()):
                foreach ($Read->getResult() as $Curso):
                    extract($Curso);
                    ?>


                    <div class="col-lg-4 col-md-6 grid-item filter1">
                        <div class="course-item">
                            <div class="course-img">
                                <img src="<?= BASE; ?>/tim.php?src=uploads/<?= $atv_cover; ?>&w=<?=AVATAR_W;?>&h=<?=AVATAR_H;?>"
                                                                              alt="<?= $atv_title; ?>" title="<?= $atv_title; ?>"/>
<!--                                <span class="course-value">--><?//=$atv_offer_price;?><!--</span>-->
                            </div>
<!--                            <div class="course-body">-->
<!--                                <div class="course-desc">-->
<!--                                    <h4 class="course-title"><a href="--><?//=BASE;?><!--/courses/courses_detail/--><?//=$atv_name;?><!--">--><?//=$atv_title;?><!--</a>-->
<!--                                    </h4>-->
<!--                                    <p>-->
<!--                                        --><?//= Check::Words($atv_subtitle, 10); ?>
<!--                                    </p>-->
<!--                                </div>-->
<!--                            </div>-->
                            <div class="course-footer">
                                <div class="course-seats">
                                </div>
                                <div class="course-button">
                                    <a href="<?=BASE;?>/courses/courses_detail/<?=$atv_name;?>">Saiba Mais</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                endforeach;
            endif;
            ?>
    </div>
</div>
<!-- Courses End -->
