<?php
if (!$Read):
    $Read = new Read;
endif;

$Read->ExeRead(DB_POSTS, "WHERE post_name = :nm", "nm={$URL[1]}");
if (!$Read->getResult()):
    require REQUIRE_PATH . '/404.php';
    return;
else:
    extract($Read->getResult()[0]);
    $Update = new Update;
    $UpdateView = ['post_views' => $post_views + 1, 'post_lastview' => date('Y-m-d H:i:s')];
    $Update->ExeUpdate(DB_POSTS, $UpdateView, "WHERE post_id = :id", "id={$post_id}");

    $Read->FullRead("SELECT category_title, category_name FROM " . DB_CATEGORIES . " WHERE category_id = :id", "id={$post_category_parent}");
    $PostCategory = $Read->getResult()[0];

    $Read->FullRead("SELECT user_name, user_lastname FROM " . DB_USERS . " WHERE user_id = :user", "user={$post_author}");
    $AuthorName = "{$Read->getResult()[0]['user_name']} {$Read->getResult()[0]['user_lastname']}";


endif;
?>
<article class="article" itemscope itemtype="https://schema.org/Article">
    <header class="header_container">
        <div class="header_content">
            <p itemprop="articleSection"><?= $PostCategory['category_title']; ?></p>
            <h1 itemprop="headline"><?= $post_title; ?></h1>
            <p class="tagline"><?= $post_subtitle ?></p>
        </div>
    </header>
    <div class="article_content" itemprop="articleBody">
        <img src="<?= BASE; ?>/tim.php?src=/uploads/<?= $post_cover; ?>&w=918&h=516" alt="" itemprop="image">
        <?= $post_content; ?>
        <?php
        //SMO
        $WC_TITLE_LINK = $post_title;
        $WC_SHARE_HASH = "BoraEmpreender";
        $WC_SHARE_LINK = BASE . "/artigo/{$post_name}";
        require '_cdn/widgets/share/share.wc.php';
        ?>
    </div>

    <div class="blog_article_meta ds_none">
        <?php
        $Read->FullRead('SELECT user_name, user_lastname from ' . DB_USERS . ' WHERE user_id = :id', "id={$post_author}");
        $postAuthor = $Read->getResult()[0]['user_name'] . $Read->getResult()[0]['user_lastname'];
        ?>
        <p>
             <span itemprop="author" itemscope itemtype="https://schema.org/Person">Por:
                 <span itemprop="name">
                     <?= $postAuthor; ?>
                 </span>
             </span>
            <span itemprop="publisher" itemscope itemtype="https://schema.org/Organization">
                via <span itemprop="name">
                    Cocrihar
                </span>
                <span itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
                    <img src="https://webcdn.triongames.com/archeage/images/archeage-og-lg.jpg" itemprop="url">
                </span>
            </span>
        </p>

        <time datetime="<?= date('Y-m-d', strtotime($post_date)); ?>" itemprop="datePublished">
            <?= date('d/m/Y', strtotime($post_date)) ?>
        </time>
        <time datetime="<?= date('Y-m-d', strtotime($post_date)); ?>" itemprop="dateModified">
            <?= date('d/m/Y', strtotime($post_date)) ?>
        </time>
    </div>
</article>
