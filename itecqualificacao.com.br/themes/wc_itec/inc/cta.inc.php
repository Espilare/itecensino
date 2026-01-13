<!-- Calltoaction Start -->
<div id="rs-calltoaction" class="rs-calltoaction sec-spacer bg4">
    <div class="container">
        <?php
        $Read->ExeRead(DB_ATIVIDADES, "WHERE atv_status = 1  ORDER BY atv_name ASC LIMIT 1");
        if ($Read->getResult()):
            $sl = 1;
            foreach ($Read->getResult() as $Slide):
                ?>
                <div class="rs-cta-inner text-center">
                    <a href="#"><img style="width:30%;margin-bottom: 15px;" src="<?= BASE; ?>/tim.php?src=uploads/<?= $atv_cover; ?>&w=<?=AVATAR_W;?>/4&h=<?=AVATAR_H;?>/4"
                                     alt="<?= $atv_title; ?>" title="<?= $atv_title; ?>"/></a>
                    <div class="sec-title mb-50 text-center">
                        <h2 class="white-color"><?=$atv_title;?></h2>
                        <p class="white-color"><?=$atv_subtitle;?></p>
                    </div>
                    <a class="cta-button" href="#">Matricule-se</a>
                </div>
            <?php
            endforeach;
        endif;
        ?>
    </div>
</div>
