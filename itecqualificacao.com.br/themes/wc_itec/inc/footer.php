<!-- Footer Start -->
<div class="clear"></div>
<footer id="rs-footer" class=" rs-footer  ">
    <div class="container">
        <!-- Footer Address -->
        <div>
            <div class="row footer-contact-desc">
                <div class="col-md-4">
                    <div class="contact-inner">
                        <i class="fa fa-map-marker"></i>
                        <h4 class="contact-title">Matriz</h4>
                        <p class="contact-desc">
                            <?= SITE_ADDR_ADDR; ?><br><?= SITE_ADDR_CITY; ?>, <?= SITE_ADDR_UF; ?>
                            <br><?= SITE_ADDR_PHONE_A; ?> / <?= SITE_ADDR_PHONE_B; ?>
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-inner">
                        <i class="fa fa-map-marker"></i>
                        <h4 class="contact-title">Filial 1</h4>
                        <p class="contact-desc">
                            R. Francisco Vilaça,221-Centro <br>Resende-RJ <br>(24) 3321-3080 /(24)99212-6160
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="contact-inner">
                        <i class="fa fa-map-marker"></i>
                        <h4 class="contact-title">Site</h4>
                        <p class="contact-desc">
                            <?= SITE_ADDR_EMAIL; ?><br> <?= SITE_ADDR_SITE; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Top -->
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-12">
                    <div class="about-widget">
                        <a href="<?= BASE; ?>"><img src="<?= INCLUDE_PATH; ?>/images/logobranca.png" alt="logo"></a>
                        <p>Uma escola que está a mais de 10 anos formando profissionais para o futuro.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h5 class="footer-title">NOTÍCIAS RECENTES</h5>
                    <div class="recent-post-widget">
                        <?php
                        if (!$Read):
                            $Read = new Read();
                        endif;
                        $Read->ExeRead(DB_POSTS, 'WHERE post_status = 1 ORDER BY post_date ASC LIMIT 2');
                        if ($Read->getResult()):
                            foreach ($Read->getResult() as $Post):
                                extract($Post);
                                ?>
                                <div class="post-item">
                                    <div class="news-img" style="max-width: 35%; margin-right: 10px;">
                                        <a href="#">
                                            <img src="<?= BASE; ?>/tim.php?src=uploads/<?= $post_cover; ?>&w=800&h=600"
                                                 alt=""/>
                                        </a>
                                    </div>
                                    <div class="post-desc">
                                        <h5 class="post-title" style="color:#0A537D;"><a
                                                    href="<?= BASE; ?>/artigo/<?= $post_name; ?>"><?= $post_title; ?></a>
                                        </h5>
                                        <div class="news-date" style="font-size: 0.8em;">
                                            <i class="fa fa-calendar-check-o"></i>
                                            <span><?= date('d/m/Y', strtotime($post_date)); ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            endforeach;
                        endif;
                        ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h5 class="footer-title">MAPA DO SITE</h5>
                    <ul class="sitemap-widget">
                        <li class="active"><a href="<?= BASE; ?>"><i class="fa fa-angle-right" aria-hidden="true"></i>Home</a>
                        </li>
                        <li><a href="<?= BASE; ?>/courses/courses/cursos"><i class="fa fa-angle-right"
                                                                             aria-hidden="true"></i>Cursos</a></li>
                        <li><a href="<?= BASE; ?>/courses/courses/unicesumar"><i class="fa fa-angle-right"
                                                                                 aria-hidden="true"></i>Unicesumar</a>
                        </li>
                        <li><a href="<?= BASE; ?>/blog/blog"><i class="fa fa-angle-right"
                                                                aria-hidden="true"></i>Blog</a></li>
                        <li><a href="<?= BASE; ?>/about"><i class="fa fa-angle-right" aria-hidden="true"></i>Sobre
                                Nós</a>
                        </li>
                        <li><a href="<?= BASE; ?>/contact"><i class="fa fa-angle-right" aria-hidden="true"></i>Fale
                                Conosco</a>
                        </li>
                    </ul>
                </div>
                <!--                <div class="col-lg-3 col-md-12">-->
                <!--                    <h5 class="footer-title">NEWSLETTER</h5>-->
                <!--                    <p>Deixe seu nome e email e receba nossas novidades e promoções.</p>-->
                <!---->
                <!---->
                <!--                    <form class="news-form" method="POST" target="_blank"-->
                <!--                          action="https://cocriharconsultorialtdame.activehosted.com/proc.php"-->
                <!--                          id="_form_24_">-->
                <!--                        <input type="hidden" name="u" value="24"/>-->
                <!--                        <input type="hidden" name="f" value="24"/>-->
                <!--                        <input type="hidden" name="s"/>-->
                <!--                        <input type="hidden" name="c" value="0"/>-->
                <!--                        <input type="hidden" name="m" value="0"/>-->
                <!--                        <input type="hidden" name="act" value="sub"/>-->
                <!--                        <input type="hidden" name="v" value="2"/>-->
                <!--                        <div class="news">-->
                <!---->
                <!--                            <input type="text" class="form-input" placeholder="Nome" id="newsletter"-->
                <!--                                   name="fullname">-->
                <!--                            <input type="text" class="form-input" placeholder="Email" id="newsletter"-->
                <!--                                   name="email">-->
                <!--                            <button type="submit" class="form-button" id="_form_24_submit"><i-->
                <!--                                        class="fa fa-arrow-right"-->
                <!--                                        aria-hidden="true"></i>-->
                <!--                            </button>-->
                <!--                    </form>-->
                <!--                </div>-->
            </div>
        </div>
        <div class="footer-share">
            <ul>
                <li><a target="_blank" href="https://www.facebook.com/<?= SITE_SOCIAL_FB_PAGE; ?>"><i
                                class="fa fa-facebook"></i></a></li>
                <li><a target="_blank" href="https://instagram.com/<?= SITE_SOCIAL_INSTAGRAM; ?>"><i
                                class="fa fa-instagram"></i></a></li>
                <li><a target="_blank"
                       href="https://www.linkedin.com/company/itec-qualifica%C3%A7%C3%A3o/?viewAsMember=true"><i
                                class="fa fa-linkedin"></i></a></li>
            </ul>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="copyright">
                <p>© 2019 ITEC Qualificação. Todos os direitos reservados.</p>
            </div>
            <div class="col_half col_last tright">
                <p style="color: #888888;">by<a title="Cocrihar Agência de Marketing" target="_blank"
                                                href="https://www.cocrihar.com.br"> <img width="80"
                                                                                         src="<?= INCLUDE_PATH; ?>/images/cocrihar.png"
                                                                                         alt="Cocrihar"
                                                                                         title="Cocrihar Agência de Marketing"/></a>
                </p>
            </div>
        </div>
    </div>
</footer>
<!-- Footer End -->

<!-- start scrollUp  -->
<div id="scrollUp">
    <i class="fa fa-angle-up"></i>
</div>

<!-- Search Modal Start -->
<div aria-hidden="true" class="modal fade search-modal" role="dialog" tabindex="-1">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true" class="fa fa-close"></span>
    </button>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="search-block clearfix">
                <form name="search" action="" method="post" enctype="multipart/form-data>
                    <div class=" form-group
                ">
                <input class="form-control" placeholder="Pesquise no site" type="text" name="s">
            </div>
            </form>
        </div>
    </div>
</div>
</div>
<script src="<?= INCLUDE_PATH; ?>/wc_js/modernizr-2.8.3.min.js"></script>
<!-- bootstrap js -->
<script src="<?= INCLUDE_PATH; ?>/wc_js/bootstrap.min.js"></script>
<!-- owl.carousel js -->
<script src="<?= INCLUDE_PATH; ?>/wc_js/owl.carousel.min.js"></script>
<!-- slick.min js -->
<script src="<?= INCLUDE_PATH; ?>/wc_js/slick.min.js"></script>
<!-- isotope.pkgd.min js -->
<script src="<?= INCLUDE_PATH; ?>/wc_js/isotope.pkgd.min.js"></script>
<!-- imagesloaded.pkgd.min js -->
<script src="<?= INCLUDE_PATH; ?>/wc_js/imagesloaded.pkgd.min.js"></script>
<!-- wow js -->
<script src="<?= INCLUDE_PATH; ?>/wc_js/wow.min.js"></script>
<!-- counter top js -->
<script src="<?= INCLUDE_PATH; ?>/wc_js/waypoints.min.js"></script>
<script src="<?= INCLUDE_PATH; ?>/wc_js/jquery.counterup.min.js"></script>
<!-- magnific popup -->
<script src="<?= INCLUDE_PATH; ?>/wc_js/jquery.magnific-popup.min.js"></script>
<!-- rsmenu js -->
<script src="<?= INCLUDE_PATH; ?>/wc_js/rsmenu-main.js"></script>
<!-- plugins js -->
<script src="<?= INCLUDE_PATH; ?>/wc_js/plugins.js"></script>
<!-- main js -->
<script src="<?= INCLUDE_PATH; ?>/wc_js/main.js"></script>
<script src="<?= INCLUDE_PATH; ?>/wc_js/jquery.form.min.js"></script>


<!-- aula js -->
<script src="<?= INCLUDE_PATH; ?>/wc_js/aula.js"></script>

<script src="<?= BASE; ?>/_cdn/datepicker/datepicker.min.js"></script>
<script src="<?= BASE; ?>/_cdn/datepicker/datepicker.pt-BR.js"></script>
<script src="<?= BASE; ?>/_cdn/highcharts.js"></script>
