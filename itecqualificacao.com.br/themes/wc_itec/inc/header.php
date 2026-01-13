<?php
//require '_cdn/widgets/ecommerce/cart.inc.php';
require '_cdn/widgets/contact/contact.wc.php';
?>

<!--Full width header Start-->
<div class="full-width-header">
    <!-- Toolbar Start -->
<!--    <div class="rs-toolbar col-xs-0 d-none d-lg-block">-->
<!--        <div class="container">-->
<!--            <div class="row">-->
<!--                <div class="col-lg-6 col-md-12">-->
<!--                    <div class="rs-toolbar-left ">-->
<!--                        <div class="welcome-message ">-->
<!--                            <i style="margin-top: 15px;" class="fa fa-bank"></i><span>--><?////= SITE_NAME; ?><!--<!--</span>-->
<!--                        </div>-->
<!--                    </div>
<!--                </div>
<!--                <div class="col-lg-6 col-md-12">-->
<!--                    <div class="rs-toolbar-right">-->
<!--                        <div class="toolbar-share-icon">-->
<!--                            <ul>-->
<!--                                <li><a target="_blank" href="https://www.facebook.com/--><?//= SITE_SOCIAL_FB_PAGE; ?><!--"><i-->
<!--                                                class="fa fa-facebook"></i></a></li>-->
<!--                                <li><a target="_blank" href="https://instagram.com/--><?//= SITE_SOCIAL_INSTAGRAM; ?><!--"><i-->
<!--                                                class="fa fa-instagram"></i></a></li>-->
<!--                                <li><a target="_blank"-->
<!--                                       href="https://www.linkedin.com/company/itec-qualifica%C3%A7%C3%A3o/"><i-->
<!--                                                class="fa fa-linkedin"></i></a></li>-->
<!--                            </ul>-->
<!--                        </div>-->
<!--                        <span class="primary-btn">--><?php //require '_cdn/widgets/account/account.bar.php'; ?><!--</span>-->
<!--                                               <a href="#" class="">Apply Now</a>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
    <!-- Toolbar End -->

    <!--Header Start-->
    <header id="rs-header" class="rs-header">
        <!-- Header Top Start -->

        <div class="menu-area menu-sticky">
            <div class="container">
                <div class="main-menu">
                    <div class="row rs-vertical-middle">
                        <div class="col-lg-3 col-md-12">
                            <div class="logo-area">
                                <a href="<?= BASE; ?>"><img src="<?= INCLUDE_PATH; ?>/images/logox.png" alt="logo"></a>
                            </div>
                        </div>
                        <div class="col-lg-9 col-md-12">
                            <div class="main-menu">
                                <a class="rs-menu-toggle"><i class="fa fa-bars"></i>Menu</a>
                                <nav class="rs-menu">
                                    <ul class="nav-menu">
                                        <!-- MENU START -->
                                        <li class="current-menu-item current_page_item "><a
                                                    href="<?= BASE; ?>" class="home">Home</a>
                                        </li>
                                        <li><a href="<?= BASE; ?>/courses/courses/cursos">CURSOS</a></li>
                                        <li><a href="<?= BASE; ?>/courses/graduacao">GRADUAÇÃO</a></li>
                                        <li><a href="<?= BASE; ?>/blog/blog">BLOG</a></li>
                                        <li><a href="<?= BASE; ?>/about">SOBRE</a></li>
                                        <li><a href="<?= BASE; ?>/contact">CONTATO</a></li>
                                        <li><a  class="" href="<?= BASE; ?>/campus">EAD</a></li>
                                        <!-- Menu End-->
                                    </ul>
                                </nav>
                                <div class="searce-box">
                                    <a class="rs-search" data-target=".search-modal" data-toggle="modal" href="#"><i
                                                class="fa fa-search"></i></a>
                                </div>
                            </div>
<!--                            <div class="toggle-btn text-right">-->
<!--                                <span class="border-icon"></span>-->
<!--                                <span class="border-icon"></span>-->
<!--                                <span class="border-icon"></span>-->
<!--                            </div>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Menu End -->
    </header>
</div>
<!--Full width header End-->