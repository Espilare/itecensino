<!-- Team Start -->
<div id="rs-team" class="rs-team sec-color sec-spacer">
    <div class="container">
        <div class="sec-title mb-50">
            <h2>Conheça Nossa Equipe</h2>
            <p>Temos uma equipe de preparada para lhe atender com excelente qualidade.</p>
<!--            <div class="view-more">-->
<!--                <a href="#">Ver Toda a Equipe <i class="fa fa-angle-double-right"></i></a>-->
<!--            </div>-->
        </div>
        <div class="rs-carousel owl-carousel" data-loop="true" data-items="3" data-margin="30" data-autoplay="false"
             data-autoplay-timeout="5000" data-smart-speed="1200" data-dots="true" data-nav="true"
             data-nav-speed="false" data-mobile-device="1" data-mobile-device-nav="true" data-mobile-device-dots="true"
             data-ipad-device="2" data-ipad-device-nav="true" data-ipad-device-dots="true" data-md-device="3"
             data-md-device-nav="true" data-md-device-dots="true">
            <?php
            if (!$Read):
                $Read = new $Read;
            endif;
            $Read->ExeRead(DB_PROFESSORES, 'WHERE professor_status = 1 ORDER BY professor_name ASC');
            if ($Read->getResult()):
                foreach ($Read->getResult() as $Professor) :
                    extract($Professor);
                    ?>
                    <div class="team-item">
                        <div class="team-img">
                            <img src="<?= BASE; ?>/tim.php?src=uploads/<?= $professor_cover; ?>&w=370&h=431"
                                 alt="team Image"/>
                            <div class="normal-text">
                                <h3 class="team-name"><?= Check::Words($professor_title, 2);?></h3>
                                <span class="subtitle"></span>
                            </div>
                        </div>
                        <div class="team-content">
                            <div class="overly-border"></div>
                            <div class="display-table">
                                <div class="display-table-cell">
                                    <h3 class="team-name"><a href="teachers-single.htmll"><?= Check::Words($professor_title, 2);?></a></h3>
                                    <span class="team-title"><?=$professor_cargo;?></span>
                                    <p class="team-desc"><?= Check::Words($professor_content, 20);?></p>
<!--                                    <div class="team-social">-->
<!--                                        <a href="#" class="social-icon"><i class="fa fa-facebook"></i></a>-->
<!--                                        <a href="#" class="social-icon"><i class="fa fa-instagram"></i></a>-->
<!--                                        <a href="#" class="social-icon"><i class="fa fa-linkedin"></i></a>-->
<!--                                    </div>-->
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
<!-- Team End -->