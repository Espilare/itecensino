<!-- Courses Start -->
<div id="rs-courses-2" class="rs-courses-2 sec-spacer">
    <div class="container">
        <div class="sec-title mb-50">
            <h2>Nossos Principais Cursos</h2>
            <p>Conheça os cursos que preparamos para que você se destaque no mercado de trabalho.</p>
            <div class="view-more" >
                <a href="<?= BASE; ?>/courses/courses/cursos" style="color:#ff3115;">Ver todos os cursos <i class="fa fa-angle-double-right"></i></a>
            </div>
        </div>
        <div class="row">
            <?php
            if (!$Read):
                $Read = new Read;
            endif;
            $Read->ExeRead(DB_ATIVIDADES, 'WHERE atv_status = 1 ORDER BY atv_name ASC LIMIT 6');
            if ($Read->getResult()):
                foreach ($Read->getResult() as $Curso):
                    extract($Curso);
                    ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="cource-item">
                            <div class="cource-img">
                                <a href="<?=BASE;?>/courses/courses_detail/<?=$atv_name;?>"><img src="<?= BASE; ?>/tim.php?src=uploads/<?= $atv_cover; ?>&w=<?=AVATAR_W;?>&h=<?=AVATAR_H;?>"
                                                 alt="<?= $atv_title; ?>" title="<?= $atv_title; ?>"/></a>
                                <a class="image-link" href="<?=BASE;?>/courses/courses_detail/<?=$atv_name;?>" title="<?=$atv_title;?>">
                                    <i class="fa fa-link"></i>
                                </a>
                            </div>
                            <div class="course-body">
<!--                                <h4 class="course-title"><a href="--><?//=BASE;?><!--/courses/courses_detail/--><?//=$atv_name;?><!--">--><?//= $atv_title; ?><!--</a></h4>-->
<!--                                <div class="course-desc">-->
<!--                                    <p>-->
<!--                                        --><?//= Check::Words($atv_subtitle, 10); ?>
<!--                                    </p>-->
<!--                                </div>-->
                                <a href="<?=BASE;?>/courses/courses_detail/<?=$atv_name;?>" class="cource-btn">Saiba Mais...</a>
                            </div>

                        </div>
                    </div>
                <?php
                endforeach;
            endif;
            ?>
        </div>
    </div>
</div>
<!-- Courses End -->
