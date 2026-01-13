<div class="container pt-100">
    <!-- Testimonial Start -->
    <div class="related-courses rs-courses-3">
        <div class="sec-title-2 mb-50">
            <h2>Nossos Cursos</h2>
            <p>Conheça os cursos que temos para lhe oferecer.</p>
        </div>
        <div class="rs-carousel owl-carousel" data-loop="true" data-items="3" data-margin="30" data-autoplay="true"
             data-autoplay-timeout="5000" data-smart-speed="1500" data-nav="true" data-nav-speed="false"
             data-mobile-device="1" data-mobile-device-nav="true" data-ipad-device="2" data-ipad-device-nav="true"
             data-md-device="3" data-md-device-nav="true">

            <?php
            if (!$Read):
                $Read = new Read;
            endif;
            $Read->ExeRead(DB_ATIVIDADES, 'WHERE atv_status = 1 ORDER BY atv_name ASC ');
            if ($Read->getResult()):

                foreach ($Read->getResult() as $Curso):
                    extract($Curso);
                    ?>
                    <div class="course-item">
                        <div class="course-img">
                            <img src="<?= BASE; ?>/tim.php?src=uploads/<?= $atv_cover; ?>&w=<?= AVATAR_W; ?>&h=<?= AVATAR_H; ?>"
                                 alt="<?= $atv_title; ?>" title="<?= $atv_title; ?>"/>
<!--                            <div class="course-body">-->
<!--                                <div class="course-desc">-->
<!--                                    <h4 class="course-title"><a-->
<!--                                                href="--><?//= BASE; ?><!--/courses/courses_detail/--><?//= $atv_name; ?><!--">--><?//= $atv_title; ?><!--</a>-->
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
                                    <a href="<?= BASE; ?>/courses/courses_detail/<?= $atv_name; ?>">Saiba Mais</a>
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
</div>