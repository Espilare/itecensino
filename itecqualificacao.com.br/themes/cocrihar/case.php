<?php
if (!$Read):
    $Read = new Read;
endif;

$Read->ExeRead(DB_PROJETO, "WHERE projeto_name = :nm", "nm={$URL[1]}");
if (!$Read->getResult()):
    require REQUIRE_PATH . '/404.php';
    return;
else:
    extract($Read->getResult()[0]);
    $Update = new Update;
    $UpdateView = ['projeto_views' => $projeto_views + 1, 'projeto_lastview' => date('Y-m-d H:i:s')];
    $Update->ExeUpdate(DB_PROJETO, $UpdateView, "WHERE projeto_id = :id", "id={$projeto_id}");
endif;
?>
<article class="article">
    <header class="header_container">
        <div class="header_content">
            <h1><?= $projeto_title; ?></h1>
        </div>
    </header>
    <div class="case_content">
        <img src="<?= BASE; ?>/tim.php?src=/uploads/<?= $projeto_cover; ?>&w=918&h=516" alt="">
        <?= $projeto_content; ?>
        <?php
        $WC_TITLE_LINK = $projeto_title;
        $WC_SHARE_HASH = "BoraEmpreender";
        $WC_SHARE_LINK = BASE . "/case/{$projeto_name}";
        require '_cdn/widgets/share/share.wc.php';

        ?>
    </div>
</article>