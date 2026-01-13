<!-- Latest News Start -->
<div id="rs-latest-news" class="rs-latest-news sec-spacer">
    <div class="container">
        <div class="sec-title mb-50">
            <h2>Nossas Últimas Notícias</h2>
            <p>Fique por dentro das novidades e veja dicas para auxiliar no seu desenvolvimento.</p>
            <div class="view-more">
                <a href="<?= BASE; ?>/blog/blog" style="color:#ff3115;">Ver Todas as Notícias <i
                            class="fa fa-angle-double-right"></i></a>
            </div>
        </div>
        <div class="row">
            <?php
            if (!$Read):
                $Read = new Read();
            endif;
            $Read->ExeRead(DB_POSTS, 'WHERE post_status = 1 ORDER BY post_date DESC LIMIT 4');
            if ($Read->getResult()):
                $Posts = $Read->getResult();
                $PostPrincipal = $Posts[0];
                unset($Posts[0]);
                extract($PostPrincipal);
                ?>
                <div class="col-md-6">
                    <div class="news-normal-block">
                        <div class="news-img">
                            <a href="<?= BASE; ?>/artigo/<?= $post_name; ?>">
                                <img src="<?= BASE; ?>/tim.php?src=uploads/<?= $post_cover; ?>&w=530&h=250" alt=""/>
                            </a>
                        </div>
                        <div class="news-date">
                            <i class="fa fa-calendar-check-o"></i>
                            <span><?= date('d/m/Y', strtotime($post_date)); ?></span>
                        </div>
                        <h4 class="news-title"><a href="<?= BASE; ?>/artigo/<?= $post_name; ?>"><?= $post_title; ?></a>
                        </h4>
                        <div class="news-desc">
                            <p><?= Check::Words($post_content, 20); ?></p>
                        </div>
                        <div class="news-btn">
                            <a href="<?= BASE; ?>/artigo/<?= $post_name; ?>">Ler Mais</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <?php
                    foreach ($Posts as $PostSingle) :
                        extract($PostSingle);
                        ?>
                        <div class="news-list-block">
                            <div class="news-list-item">
                                <div class="news-img">
                                    <a href="<?= BASE; ?>/artigo/<?= $post_name; ?>">
                                        <img src="<?= BASE; ?>/tim.php?src=uploads/<?= $post_cover; ?>&w=800&h=600"
                                             alt=""/>
                                    </a>
                                </div>
                                <div class="news-content">
                                    <h5 class="news-title"><a
                                                href="<?= BASE; ?>/artigo/<?= $post_name; ?>"><?= $post_title; ?></a>
                                    </h5>
                                    <div class="news-date">
                                        <i class="fa fa-calendar-check-o"></i>
                                        <span><?= date('d/m/Y', strtotime($post_date)); ?></span>
                                    </div>
                                    <div class="news-desc">
                                        <p><?= Check::Words($post_content, 8); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
                    endforeach;
                    ?>
                </div>
            <?php
            endif;
            ?>
        </div>
    </div>
</div>
<div class="clear"></div>
<!-- Latest News End -->