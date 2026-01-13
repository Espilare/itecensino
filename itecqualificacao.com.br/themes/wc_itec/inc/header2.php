<?php
require '_cdn/widgets/ecommerce/cart.inc.php';
require '_cdn/widgets/contact/contact.wc.php';
?>

<!--Full width header Start-->
<div class="full-width-header">
    <!-- Toolbar Start -->
    <div class="rs-toolbar">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="rs-toolbar-left ">
                        <div class="welcome-message ">
                            <i style="margin-top: 15px;" class="fa fa-bank"></i><span><?= SITE_NAME; ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="rs-toolbar-right">
                        <div class="toolbar-share-icon">
                            <ul>
                                <li><a target="_blank" href="https://www.facebook.com/<?= SITE_SOCIAL_FB_PAGE; ?>"><i
                                                class="fa fa-facebook"></i></a></li>
                                <li><a target="_blank" href="https://instagram.com/<?= SITE_SOCIAL_INSTAGRAM; ?>"><i
                                                class="fa fa-instagram"></i></a></li>
                                <li><a target="_blank" href="https://www.linkedin.com/company/itec-qualifica%C3%A7%C3%A3o/"><i
                                                class="fa fa-linkedin"></i></a></li>
                            </ul>
                        </div>
                        <span class="primary-btn"><?php require '_cdn/widgets/account/account.bar.php'; ?></span>
                        <!--                        <a href="#" class="">Apply Now</a>-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Toolbar End -->

    <!--Header Start-->
    <header id="rs-header" class="rs-header">
        <!-- Header Top Start -->
        <div class="rs-header-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-12 rs-vertical-middle">
                        <div class="logo-area">
                            <a href="<?= BASE; ?>"><img src="<?= INCLUDE_PATH; ?>/images/logox.png" alt="logo"></a>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-12">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="header-contact">
                                    <div id="phone-details" class="widget-text">
                                        <i class="glyph-icon fa fa-phone-square"></i>
                                        <div class="info-text">
                                            <a href="<?= SITE_ADDR_PHONE_A; ?>">
                                                <span>Telefone</span>
                                                <?= SITE_ADDR_PHONE_A; ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="header-contact">
                                    <div id="address-details" class="widget-text">
                                        <i class="glyph-icon fa  fa-envelope"></i>
                                        <div class="info-text">
                                            <a href="mailto:<?= SITE_ADDR_EMAIL; ?>">
                                                <span>E-mail</span>
                                                <?= SITE_ADDR_EMAIL; ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Header Top End -->

        <!-- Menu Start -->
        <div class="menu-area menu-sticky">
            <div class="container">
                <div class="main-menu">
                    <div class="row">
                        <div class="col-sm-12">
                            <!--                             <div id="logo-sticky" class="text-center">-->
                            <!--                                <a href="index.html"><img src="-->
                            <? //=REQUIRE_PATH;?><!--/images/logo.png" alt="logo"></a>-->
                            <!--                            </div>-->
                            <a class="rs-menu-toggle"><i class="fa fa-bars"></i>Menu</a>
                            <nav class="rs-menu">
                                <ul class="nav-menu">
                                    <!-- MENU START -->
                                    <li class="current-menu-item current_page_item menu-item-has-children"><a
                                                href="<?= BASE; ?>" class="home">Home</a>
                                    </li>
                                    <li><a href="<?=BASE;?>/courses/courses/cursos">CURSOS</a></li>
                                    <li><a href="<?=BASE;?>/blog/blog">BLOG</a></li>
                                    <li><a href="<?=BASE;?>/about">SOBRE NÓS</a></li>
                                    <li><a href="<?=BASE;?>/contact">FALE CONOSCO</a></li>
                                    <li><a href="<?=BASE;?>/campus">ÁREA DO ALUNO</a></li>
                                    <!-- Menu End-->
                                </ul>
                            </nav>
                            <a class="hidden-xs rs-search" data-target=".search-modal" data-toggle="modal" href="#"><i
                                        class="fa fa-search"></i></a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Menu End -->
    </header>
    <!--Header End-->

</div>
<!--Full width header End-->