<?php
ob_start();
session_start();
require '../_app/Config.inc.php';

$Type = filter_input(INPUT_GET, 't', FILTER_DEFAULT);
if (isset($_SESSION['userLogin']) && isset($_SESSION['userLogin']['user_level']) && $_SESSION['userLogin']['user_level'] >= LEVEL_SIMULATED):
    if (isset($Type) && $Type == 'proof' && SIMULATED_ENABLE_PROOFS):
        $includepatch = __DIR__ . '/_sis/correcao/proof.php';
    elseif (isset($Type) && $Type == 'simul' && SIMULATED_ENABLE_SIMULATEDS):
        $includepatch = __DIR__ . '/_sis/correcao/simul.php';
    else:
        die('Ação não identificada');
    endif;
else:
    header("Location: dashboard.php?wc=home");
endif;

$SendToEnd = isset($SendToEnd) ? $SendToEnd : '';

?>
?><!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="utf-8" />
        <base href="<?= BASE; ?>/campus/">
        <link rel="base" href="<?= BASE; ?>/campus/">

        <title>Correção de Prova - <?= SITE_NAME; ?></title>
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
                <a href="javascript:void(0)"></a>
            </div>
            <div class="kt-header-mobile__toolbar">
                <div class="kt-header-mobile__toolbar-toggler kt-header-mobile__toolbar-toggler--left" id="kt_aside_mobile_toggler"><span></span></div>
                <div class="kt-header-mobile__toolbar-toggler" id="kt_header_mobile_toggler"><span></span></div>
                <div class="kt-header-mobile__toolbar-topbar-toggler" id="kt_header_mobile_topbar_toggler"><i class="flaticon-more"></i></div>
            </div>
        </div>

        <div class="kt-grid kt-grid--hor kt-grid--root">
            <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--ver kt-page">
                <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor kt-wrapper px-5" id="kt_wrapper">
                    <div id="kt_header" class="kt-header kt-grid kt-grid--ver  kt-header--fixed ">
                        <div class="kt-header__brand kt-grid__item  " id="kt_header_brand" style="background-color: #f9f9f9 !important">
                            <div class="kt-header__brand-logo">
                                <a href="javascript:void(0)">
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
                            <?php
                            $UserThumb = "../uploads/{$_SESSION['userLogin']['user_thumb']}";
                            $user_thumb = (file_exists($UserThumb) && !is_dir($UserThumb) ? "uploads/{$_SESSION['userLogin']['user_thumb']}" : false); ?>
                            <div class="kt-header__topbar-item kt-header__topbar-item--user">
                                <div class="kt-header__topbar-wrapper" data-toggle="dropdown" data-offset="10px,0px">
                                    <?php
                                    if ($user_thumb):
                                        echo "<img src='../tim.php?src=uploads/{$_SESSION['userLogin']['user_thumb']}&w=76&h=76'/>";
                                    else :
                                        echo '<span class="kt-badge kt-badge--lg kt-badge--rounded kt-badge--bold kt-font-success">' . (substr($_SESSION['userLogin']['user_name'], 0, 1)) . '</span>';
                                    endif; ?>
                                </div>
                            </div>
                            <div class="kt-header__topbar-item">
                                <div class="kt-header__topbar-wrapper">
                                    <span class="kt-header__topbar-icon" data-container="body">
                                        <a href="javascript:void(0)"><i class="flaticon-logout"></i></a>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="kt-content  kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor" id="kt_content">
                        <div class="pr-5 pl-5">
                            <?php
                            //QUERY STRING
                            $_SESSION['trigger_controll'] = ["info", 'Página de Correção', "Através desta página você tem a mesma visão que o aluno possui da prova feita por ele(a)"];
                            require_once($includepatch); ?>
                        </div>
                    </div>
                    <div class="kt-footer  kt-grid__item kt-grid kt-grid--desktop kt-grid--ver-desktop" id="kt_footer">
                        <div class="kt-container  kt-container--fluid ">
                            <div class="kt-footer__copyright">
                                <?= date("Y") ?> &nbsp;&copy;&nbsp; Todos os direitos reservados
                            </div>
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