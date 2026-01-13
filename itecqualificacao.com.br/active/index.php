<?php
ob_start();
session_start();
require 'config.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="mit" content="0025080">
        <meta name="viewport" content="width=device-width,initial-scale=1">

        <title><?= $SEO['title']; ?></title>
        <meta name="description" content="<?= $SEO['description']; ?>"/>
        <meta name="robots" content="index, follow"/>

        <!--[if lt IE 9]>
            <script src="<?= BASE; ?>/scripts/html5shiv.js"></script>
        <![endif]-->

        <link rel="base" href="<?= BASE; ?>"/>
        <link rel="canonical" href="<?= BASE; ?>/"/>
        <link rel="stylesheet" href="<?= BASE; ?>/style.css"/>
        <link href='https://fonts.googleapis.com/css?family=<?= GOOGLE_FONT; ?>' rel='stylesheet' type='text/css'>
        <link rel="shortcut icon" href="<?= BASE; ?>/images/favicon.png"/>

        <!--GOOGLE-->
        <link rel="author" href="https://plus.google.com/<?= $SEO['g_author']; ?>/posts"/>
        <link rel="publisher" href="https://plus.google.com/<?= $SEO['g_page']; ?>"/>
        <meta itemprop="name" content="<?= $SEO['title']; ?>"/>
        <meta itemprop="description" content="<?= $SEO['description']; ?>"/>
        <meta itemprop="image" content="<?= BASE; ?>/images/default.jpg"/>
        <meta itemprop="url" content="<?= BASE; ?>/"/>

        <!--FACEBOOK-->
        <meta property="og:type" content="article" />
        <meta property="og:title" content="<?= $SEO['title']; ?>" />
        <meta property="og:description" content="<?= $SEO['description']; ?>" />
        <meta property="og:image" content="<?= BASE; ?>/images/default.jpg" />
        <meta property="og:url" content="<?= BASE; ?>/" />
        <meta property="og:site_name" content="<?= $SEO['site_name']; ?>" />
        <meta property="og:locale" content="pt_BR" />
        <meta property="article:author" content="https://www.facebook.com/<?= $SEO['fb_author']; ?>" />
        <meta property="article:publisher" content="https://www.facebook.com/<?= $SEO['fb_page']; ?>" />

        <!--TWIITER-->
        <meta property="twitter:card" content="summary_large_image" />
        <meta property="twitter:site" content="@<?= $SEO['twitter']; ?>" />
        <meta property="twitter:title" content="<?= $SEO['title']; ?>" />
        <meta property="twitter:description" content="<?= $SEO['description']; ?>" />
        <meta property="twitter:image" content="<?= BASE; ?>/images/default.jpg" />
        <meta property="twitter:url" content="<?= BASE; ?>/" />

        <!-- FACEBOOK PIXEL -->
        <?php require_once 'scripts/tracking_fb.php'; ?>
    </head>
    <body>
        <h1 class="main_header"><?= $SEO['title']; ?></h1>
        <main>
            <?php
            //URL + LEAD GATE COOKIE
            $getUrl = filter_input(INPUT_GET, 'url');
            $setUrl = explode("/", $getUrl);
            $getCookie = filter_input(INPUT_COOKIE, "activemail", FILTER_DEFAULT);

            //TRAKING FACEBOOK PIXEL
            $GetFB = filter_input(INPUT_GET, 'fb', FILTER_VALIDATE_INT);
            if ($GetFB):
                $_SESSION['activefb'] = strip_tags(trim($GetFB));
            endif;

            //TRAKING GOOGLE PIXEL
            $GetGi = filter_input(INPUT_GET, 'gi', FILTER_VALIDATE_INT);
            $GetGl = filter_input(INPUT_GET, 'gl', FILTER_DEFAULT);
            if ($GetGi && $GetGl):
                $_SESSION['activegw'] = [strip_tags(trim($GetGi)), strip_tags(trim($GetGl))];
            endif;

            //REDIRECT BY PARAM
            if ($GetGi || $GetGl || $GetFB):
                header("Location: " . BASE . "/{$getUrl}");
            endif;

            //LEAD GATE
            if (GATE && !empty($setUrl[1]) && filter_var($setUrl[1], FILTER_VALIDATE_EMAIL)):
                $getCookie = true;
                setcookie("activemail", base64_encode($setUrl[1]), strtotime("+3months"), "/");
            endif;

            if (GATE && !empty($setUrl[0]) && in_array($setUrl[0], $gatePages) && empty($getCookie)):
                header("location: " . BASE);
            elseif (GATE && !empty($setUrl[1]) && filter_var($setUrl[1], FILTER_VALIDATE_EMAIL)):
                setcookie("activemail", base64_encode($setUrl[1]), strtotime("+3months"), "/");
                header("location: " . BASE . "/{$setUrl[0]}");
            endif;

            //QUERY STRING
            if (empty($setUrl[0])):
                require INDEX;
            elseif (in_array($setUrl[0], $HomePages)):
                require "pages/home_{$setUrl[0]}.php";
            elseif (file_exists("gates/{$setUrl[0]}.php") && !is_dir("gates/{$setUrl[0]}.php")):
                if (GATE && !$getCookie):
                    header("location: " . BASE);
                else:
                    require "gates/{$setUrl[0]}.php";
                endif;
            else:
                if (file_exists("pages/{$setUrl[0]}.php") && !is_dir("pages/{$setUrl[0]}.php")):
                    require "pages/{$setUrl[0]}.php";
                else:
                    require INDEX;
                endif;
            endif;
            ?>
        </main>

        <footer class="main_footer">
            <div class="content">
                <div class="footer_logo">
                    <img width="200" src="<?= BASE; ?>/images/inbox.png" alt="<?= $OPTIIN['headline']; ?>" title="<?= $OPTIIN['headline']; ?>"/>
                </div>
<!--                <nav class="footer_terms">
                    <ul>
                        <li><a target="_blank" href="<?= $LEGAL['termos']; ?>">Termos de Uso</a></li>
                        <li><a target="_blank" href="<?= $LEGAL['politicas']; ?>">Política de Privacidade</a></li>
                        <li><a target="_blank" href="<?= $LEGAL['aviso']; ?>">Aviso Legal</a></li>
                    </ul>
                </nav>-->
            </div>
            <div class="footer_copy">&COPY; <?= date('Y'); ?> - <?= $SEO['copyright']; ?></div>
        </footer>

        <!--SCRIPTS-->
        <script src="<?= BASE; ?>/scripts/jquery.js"></script>
        <script src="<?= BASE; ?>/scripts/landing.js"></script>
        <script src="https://apis.google.com/js/platform.js"></script>

        <!-- GOOGLE PIXEL -->
        <?php require 'scripts/tracking_gw.php'; ?>
    </body>
</html>
<?php ob_end_flush(); ?>