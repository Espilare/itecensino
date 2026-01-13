<!-- Slider Area Start -->
<div id="rs-slider" class="slider-overlay-1">
    <div id="home-slider">
        <?php
        $Read->ExeRead(DB_SLIDES, "WHERE slide_status = 1 AND slide_start <= NOW() AND (slide_end >= NOW() OR slide_end IS NULL) ORDER BY slide_date ASC");
        if ($Read->getResult()):
            $sl = 1;
            foreach ($Read->getResult() as $Slide):
                extract($Slide);
                $SlideLink = (strstr($slide_link, 'http') ? $slide_link : BASE . "/{$slide_link}");
                $SlideTarget = (strstr($slide_link, 'http') ? ("target='_blank'") : null);
                if (($sl % 2) == 0):
                    $fade='fadeInUp';
                else:
                    $fade='fadeInLeft';
                endif;

                ?>
                <div class="item active">
                    <img src="<?= BASE; ?>/tim.php?src=uploads/<?= $slide_image; ?>&w=<?= SLIDE_W; ?>&h=<?= SLIDE_H; ?>"
                         alt="<?= $slide_title; ?>" alt="Slide<?= $sl; ?>"/>
                    <div class="slide-content">
                        <div class="display-table">
                            <div class="display-table-cell">
                                <div class="container">
                                    <h1 class="slider-title" data-animation-in="<?=$fade ;?>"
                                        data-animation-out="animate-out">
                                        <?= $slide_title; ?></h1>
                                    <p data-animation-in="fadeInUp" data-animation-out="animate-out"
                                       class="slider-desc"><?= $slide_desc; ?></p>
                                    <a target="<?=$SlideTarget ;?>" href="<?= $SlideLink ;?>" class="sl-get-started-btn mr-30" data-animation-in="lightSpeedIn"
                                       data-animation-out="animate-out">Saiba Mais</a>
<!--                                    <a target="--><?//=$SlideTarget ;?><!--" href="--><?//= $SlideLink ;?><!--" class="sl-readmore-btn mr-30" data-animation-in="lightSpeedIn"-->
<!--                                       data-animation-out="animate-out">Saiba Mais</a>-->
<!--                                    <a href="#" class="sl-get-started-btn" data-animation-in="lightSpeedIn"-->
<!--                                       data-animation-out="animate-out">Matricule-se</a>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                $sl = $sl + 1;
            endforeach;
        endif;
        ?>

    </div>
</div>
<!-- Slider Area End -->