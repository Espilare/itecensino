<?php
ob_start();
session_start();
require '../_app/Config.inc.php';

if (isset($_SESSION['userLogin']) && isset($_SESSION['userLogin']['user_level']) && $_SESSION['userLogin']['user_level'] < 6) :
    $Read = new Read;
    $Read->FullRead("SELECT user_level FROM " . DB_USERS . " WHERE user_id = :user", "user={$_SESSION['userLogin']['user_id']}");
    if (!$Read->getResult() || $Read->getResult()[0]['user_level'] >= 6) :
        unset($_SESSION['userLogin']);
        header('Location: ./index.php');
        exit;
    else :
        $Admin = $_SESSION['userLogin'];
        $Admin['user_thumb'] = (!empty($Admin['user_thumb']) && file_exists("../uploads/{$Admin['user_thumb']}") && !is_dir("../uploads/{$Admin['user_thumb']}") ? $Admin['user_thumb'] : '../admin/_img/no_avatar.jpg');
        $DashboardLogin = true;
    endif;
else :
    unset($_SESSION['userLogin']);
    header('Location: ./index.php');
    exit;
endif;

$AdminLogOff = filter_input(INPUT_GET, 'logoff', FILTER_VALIDATE_BOOLEAN);
if ($AdminLogOff) :
    $_SESSION['trigger_login'] = Erro("<b>LOGOFF:</b> Olá {$Admin['user_name']}, você desconectou com sucesso do " . ADMIN_NAME . ", volte logo!");
    unset($_SESSION['userLogin']);
    header('Location: ./index.php');
    exit;
endif;

$getViewInput = filter_input(INPUT_GET, 'wc', FILTER_DEFAULT);
$getView = ($getViewInput == 'home' ? 'home' . ADMIN_MODE : $getViewInput);

//PARA SUA SEGURANÇA, NÃO REMOVA ESSA VALIDAÇÃO!
if (!file_exists("dashboard.json")) :
// echo "<span class='wc_domain_license icon-key icon-notext wc_tooltip radius'></span>";
endif;

//SITEMAP GENERATE (1X DAY)
$SiteMapCheck = fopen('sitemap.txt', "a+");
$SiteMapCheckDate = fgets($SiteMapCheck);
if ($SiteMapCheckDate != date('Y-m-d')) :
    $SiteMapCheck = fopen('sitemap.txt', "w");
    fwrite($SiteMapCheck, date('Y-m-d'));
    fclose($SiteMapCheck);

    $SiteMap = new Sitemap;
    $SiteMap->exeSitemap(DB_AUTO_PING);
endif;
?><!DOCTYPE html>
<html lang="pt-br">
    <!-- begin::Head -->

    <head>
        <meta charset="utf-8" />
        <base href="<?= BASE; ?>/campus/">
        <link rel="base" href="<?= BASE; ?>/campus/">

        <title>Campus - <?= SITE_NAME; ?></title>
        <meta name="description" content="<?= ADMIN_DESC; ?>" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="robots" content="noindex, nofollow" />
        <link rel="shortcut icon" href="_img/favicon.png" />

        <!--begin::Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700|Roboto:300,400,500,600,700">
        <!--end::Fonts -->

        <!--begin::Page Vendors Styles(used by this page) -->
        <link href="_assets/plugins/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet" type="text/css" />
        <!--end::Page Vendors Styles -->
        <!--begin::Global Theme Styles(used by all pages) -->
        <link href="_assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
        <link href="_assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
        <!--end::Global Theme Styles -->
    </head>

    <body class="kt-quick-panel--right kt-demo-panel--right kt-offcanvas-panel--right kt-header--fixed kt-header-mobile--fixed kt-subheader--enabled kt-subheader--solid kt-aside--enabled kt-aside--fixed kt-aside--minimize kt-page--loading" style='opacity:0'>
        <div id="kt_header_mobile" class="kt-header-mobile  kt-header-mobile--fixed ">
            <div class="kt-header-mobile__logo">
                <a href="dashboard.php?wc=home">
                        <!-- <img alt="Logo" src="_assets/media/logos/logo-6-sm.png" /> -->
                </a>
            </div>
            <div class="kt-header-mobile__toolbar">
                <div class="kt-header-mobile__toolbar-toggler kt-header-mobile__toolbar-toggler--left" id="kt_aside_mobile_toggler"><span></span></div>
                <div class="kt-header-mobile__toolbar-toggler" id="kt_header_mobile_toggler"><span></span></div>
                <div class="kt-header-mobile__toolbar-topbar-toggler" id="kt_header_mobile_topbar_toggler"><i class="flaticon-more"></i></div>
            </div>
        </div>

        <div class="kt-grid kt-grid--hor kt-grid--root">
            <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--ver kt-page">
                <button class="kt-aside-close " id="kt_aside_close_btn"><i class="la la-close"></i></button>
                <div class="kt-aside  kt-aside--fixed  kt-grid__item kt-grid kt-grid--desktop kt-grid--hor-desktop" id="kt_aside">

                    <!-- begin:: Aside Menu -->
                    <div class="kt-aside-menu-wrapper kt-grid__item kt-grid__item--fluid" id="kt_aside_menu_wrapper">
                        <div id="kt_aside_menu" class="kt-aside-menu " data-ktmenu-vertical="1" data-ktmenu-scroll="1" data-ktmenu-dropdown-timeout="500">
                            <ul class="kt-menu__nav ">
                                <li class="kt-menu__item" aria-haspopup="true"><a href="dashboard.php?wc=home" class="kt-menu__link "><i class="kt-menu__link-icon flaticon2-protection"></i><span class="kt-menu__link-text">Dashboard</span></a></li>
                                <?php
                                // GET MENU
                                if (ADMIN_WC_CUSTOM && file_exists(__DIR__ . "/_sis/wc_menu.php")) :
                                    require __DIR__ . "/_sis/wc_menu.php";
                                endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor kt-wrapper" id="kt_wrapper">
                    <div id="kt_header" class="kt-header kt-grid kt-grid--ver  kt-header--fixed ">
                        <div class="kt-header__brand kt-grid__item  " id="kt_header_brand" style="background-color: #f9f9f9 !important">
                            <div class="kt-header__brand-logo">
                                <a href="dashboard.php?wc=home">
                                    <img alt="Logo" src="_img/logox.png" style="width: 100%" />
                                </a>
                            </div>
                        </div>
                        <h3 class="kt-header__title kt-grid__item">
                            <span class="kt-badge mr-3 kt-badge--success kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold kt-font-sm">campus</span> <?= SITE_NAME ?>
                        </h3>
                        <button class="kt-header-menu-wrapper-close" id="kt_header_menu_mobile_close_btn"><i class="la la-close"></i></button>
                        <div class="kt-header-menu-wrapper kt-grid__item kt-grid__item--fluid" id="kt_header_menu_wrapper">&nbsp;</div>

                        <div class="kt-header__topbar">
                            <?php require __DIR__ . "/_sis/wc_menu-notifica.php"; 
                            
                            $UserThumb = "../uploads/{$Admin['user_thumb']}";
                            $user_thumb = (file_exists($UserThumb) && !is_dir($UserThumb) ? "uploads/{$Admin['user_thumb']}" : false); ?>
                            <div class="kt-header__topbar-item kt-header__topbar-item--user">
                                <div class="kt-header__topbar-wrapper" data-toggle="dropdown" data-offset="10px,0px">
                                    <?php
                                    if ($user_thumb):
                                        echo "<img src='../tim.php?src=uploads/{$Admin['user_thumb']}&w=76&h=76'/>";
                                    else :
                                        echo '<span class="kt-badge kt-badge--lg kt-badge--rounded kt-badge--bold kt-font-success">' . (substr($Admin['user_name'], 0, 1)) . '</span>';
                                    endif; ?>
                                </div>
                                <div class="dropdown-menu dropdown-menu-fit dropdown-menu-right dropdown-menu-anim dropdown-menu-xl">
                                    <div class="kt-user-card kt-user-card--skin-dark kt-notification-item-padding-x" style="background-image: url(_assets/media/misc/bg-1.jpg)">
                                        <div class="kt-user-card__avatar">
                                            <?php
                                            if ($user_thumb):
                                                echo "<img src='../tim.php?src=uploads/{$Admin['user_thumb']}&w=76&h=76'/>";
                                            else :
                                                echo '<span class="kt-badge kt-badge--lg kt-badge--rounded kt-badge--bold kt-font-success">' . (substr($Admin['user_name'], 0, 1)) . '</span>';
                                            endif; ?>
                                        </div>
                                        <div class="kt-user-card__name">
                                            <?= $Admin['user_name']; ?> <?= $Admin['user_lastname']; ?>
                                        </div>
                                    </div>
                                    <div class="kt-notification">
                                        <a href="dashboard.php?wc=user/profile" class="kt-notification__item">
                                            <div class="kt-notification__item-icon">
                                                <i class="flaticon2-calendar-3 kt-font-success"></i>
                                            </div>
                                            <div class="kt-notification__item-details">
                                                <div class="kt-notification__item-title kt-font-bold">
                                                    Minha conta
                                                </div>
                                                <div class="kt-notification__item-time">
                                                    Gerenciamento do seu perfil pessoal
                                                </div>
                                            </div>
                                        </a>
                                        <div class="kt-notification__custom kt-space-between">
                                            <span></span>
                                            <a href="dashboard.php?wc=home&logoff=true" class="btn btn-danger btn-danger-brand btn-sm btn-bold float-right">Sair</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="kt-header__topbar-item">
                                <div class="kt-header__topbar-wrapper">
                                    <span class="kt-header__topbar-icon" data-container="body" data-toggle="kt-tooltip" data-placement="left" title="Sair do sistema">
                                        <a href="dashboard.php?wc=home&logoff=true"><i class="flaticon-logout"></i></a>
                                    </span>
                                </div>
                            </div>

                            <?php 
                            //Menu Lateral
                            /*
                            <div class="kt-header__topbar-item kt-header__topbar-item--quickpanel" data-toggle="kt-tooltip" title="" data-placement="top" data-original-title="Quick panel">
                                <div class="kt-header__topbar-wrapper">
                                    <span class="kt-header__topbar-icon" id="kt_quick_panel_toggler_btn"><i class="flaticon2-cube-1"></i></span>
                                </div>
                            </div>
                            */?>

                        </div>
                    </div>

                    <?php //require __DIR__ . "/_sis/wc_menu-lateral.php"; ?>

                    <div class="kt-content  kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor" id="kt_content">
                        <?php
                        //QUERY STRING
                        if (!empty($getView)) :
                            $includepatch = __DIR__ . '/_sis/' . strip_tags(trim($getView)) . '.php';
                        else :
                            $includepatch = __DIR__ . '/_sis/' . 'dashboard.php';
                        endif;

                        if (file_exists(__DIR__ . "/_siswc/" . strip_tags(trim($getView)) . '.php')) :
                            require_once __DIR__ . "/_siswc/" . strip_tags(trim($getView)) . '.php';
                        elseif (file_exists($includepatch)) :
                            require_once($includepatch);
                        else :
                            $_SESSION['trigger_controll'] = ["danger", 'Erro ao Acessar', "OPPSSS! _sis/{$getView}.php ainda está em contrução!"];
                            header('Location: dashboard.php?wc=home');
                            exit;
                        endif;
                        ?>
                        <!-- end:: Content -->
                    </div>
                    <div class="kt-footer  kt-grid__item kt-grid kt-grid--desktop kt-grid--ver-desktop" id="kt_footer">
                        <div class="kt-container  kt-container--fluid ">
                            <div class="kt-footer__copyright">
                                <?= date("Y") ?> &nbsp;&copy;&nbsp; Todos os direitos reservados
                            </div>
                            <?php /*
                              <div class="kt-footer__menu">
                              <a href="//mxse.com.br/contato" target="_blank" class="kt-footer__menu-link kt-link">Suporte</a>
                              </div>
                             */ ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="kt_scrolltop" class="kt-scrolltop">
            <i class="fa fa-arrow-up"></i>
        </div>

        <script src="_js/global.js" type="text/javascript"></script>
        <script src="_assets/plugins/global/plugins.bundle.js" type="text/javascript"></script>
        <script src="_assets/plugins/custom/tinymce/tinymce.bundle.js" type="text/javascript"></script>
        <script src="_assets/js/scripts.bundle.js" type="text/javascript"></script>

        <script src="_js/workcontrol.js" type="text/javascript"></script>
        <?php
        if (isset($SendToEnd)) :
            echo $SendToEnd;
        endif;

        if (isset($_SESSION['trigger_controll'])) :
            $Type = '';
            $Title = '';
            $Message = $_SESSION['trigger_controll'][2];

            if (is_array($_SESSION['trigger_controll'])):
                $Type = $_SESSION['trigger_controll'][0];
                $Title = "<b>{$_SESSION['trigger_controll'][1]}</b><br/>";
                $Message = $_SESSION['trigger_controll'][2];
            endif; ?>

            <script>
                $(function () {
                    toastr.options = {
                        "closeButton": false,
                        "debug": false,
                        "newestOnTop": false,
                        "progressBar": false,
                        "positionClass": "toast-top-right",
                        "preventDuplicates": false,
                        "onclick": null,
                        "showDuration": "10",
                        "hideDuration": "1000",
                        "timeOut": "10000",
                        "extendedTimeOut": "1000",
                        "showEasing": "swing",
                        "hideEasing": "linear",
                        "showMethod": "fadeIn",
                        "hideMethod": "fadeOut"
                    };

                    <?php if ($Type == 'success'): ?> 
                        toastr.success("<?= $Title . $Message ?>");
                    <?php elseif ($Type == 'info'):  ?> 
                        toastr.info("<?= $Title . $Message ?>");
                    <?php elseif ($Type == 'warning'):  ?> 
                        toastr.warning("<?= $Title . $Message ?>");
                    <?php else: ?> 
                        toastr.error("<?= $Title . $Message ?>");
                    <?php endif; ?>
                });
            </script>
            <?php
            unset($_SESSION['trigger_controll']);
        endif;
        ?>
    </body>

</html>
<?php
ob_end_flush();
