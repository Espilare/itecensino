<!-- Testimonial Start -->
<div id="rs-testimonial-2" class="rs-testimonial-2 pt-100 pb-70 sec-color">
    <div class="container">
        <div class="sec-title mb-50">
            <h2>O que Nossos Clientes Dizem!</h2>
            <p>Nosso maior diferencial é a satisfação e o resultado de nossos clientes.</p>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="rs-carousel owl-carousel" data-loop="true" data-items="2" data-margin="30"
                     data-autoplay="true" data-autoplay-timeout="5000" data-smart-speed="1200" data-dots="false"
                     data-nav="true" data-nav-speed="false" data-mobile-device="1" data-mobile-device-nav="true"
                     data-mobile-device-dots="false" data-ipad-device="2" data-ipad-device-nav="true"
                     data-ipad-device-dots="false" data-md-device="2" data-md-device-nav="true"
                     data-md-device-dots="false">

                    <?php
                    $Read->ExeRead(DB_REVIEWS, "WHERE rev_status = 1 ORDER BY rev_id DESC");
                    if ($Read->getResult()):
                        foreach ($Read->getResult() as $Rev):
                            extract($Rev);
                            ?>
                            <div class="testimonial-item">
                                <div class="testi-img">
                                    <img title="<?= $rev_author; ?>" alt="<?= $rev_author; ?>" src="<?= BASE; ?>/tim.php?src=uploads/<?= $rev_author_picture; ?>&w=70; ?>&h=70" class="avatar">
                                </div>
                                <div class="testi-desc">
                                    <h4 class="testi-name"><?= $rev_author; ?></h4>
                                    <p><?= $rev_content; ?></p>
                                </div>
                            </div>
                        <?php
                        endforeach;
                    endif;
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Testimonial End -->