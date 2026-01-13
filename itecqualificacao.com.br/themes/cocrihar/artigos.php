<?php
if (!$Read):
    $Read = new Read;
endif;

$Read->ExeRead(DB_CATEGORIES, "WHERE category_name = :nm", "nm={$URL[1]}");
if (!$Read->getResult()):
    require REQUIRE_PATH . '/404.php';
    return;
else:
    extract($Read->getResult()[0]);
endif;
if (isset($URL[1])) {
    if ($URL[1] == 'blog') {
        $CategoryName = 'Artigos do nosso ' . $URL[1];
    } else {
        $CategoryName = 'Artigos sobre ' . $URL[1];
    }
    switch ($URL[1]) {
        case 'blog':
            $CategoryImage = 'blog_web.png';
            break;
        case 'marketing':
            $CategoryImage = 'blog_marketing.png';
            break;
        case 'vendas':
            $CategoryImage = 'blog_vendas.png';
            break;
        case 'web':
            $CategoryImage = 'blog_web.png';
            break;
    }
}
?>

<section class="blog-section">
    <div class="header_container">
        <header class="blog_section_header">
            <div class="blog_section_header_content">
                <p>Confira nossos artigos</p>
                <h1><?= $CategoryName; ?></h1>
                <nav class="blog_categories">
                    <?php
                    $Read->FullRead('SELECT category_name, category_title FROM ws_categories ');
                    if ($Read->getResult()) {
                        foreach ($Read->getResult() as $Category) {
                            extract($Category);
                            echo '<a href="' . BASE . '/artigos/' . $category_name . '">' . $category_title . '</a>';
                        }
                    }
                    ?>
                </nav>
            </div>
            <div class="blog_section_header_picture">
                <img src="<?= INCLUDE_PATH; ?>/_img/<?= $CategoryImage; ?>" alt="">
            </div>
        </header>
    </div>
    <div class="blog_section_content">
        <?php
        $Page = (!empty($URL[2]) ? $URL[2] : 1);
        $Pager = new Pager(BASE . "/artigos/{$category_name}/", "<<", ">>", 5);
        $Pager->ExePager($Page, 5);
        $Read->ExeRead(DB_POSTS, "WHERE post_status = 1 AND post_date <= NOW() AND (post_category = :ct OR FIND_IN_SET(:ct, post_category_parent)) ORDER BY post_date DESC", "ct={$category_id}");
        if (!$Read->getResult()) {
            $Pager->ReturnPage();
            echo Erro("Ainda não existe posts cadastrados. Por favor, volte mais tarde :)", E_USER_NOTICE);
        } else {
            foreach ($Read->getResult() as $Post) {
                extract($Post);
                ?>
                <article class="blog_article" itemscope itemtype="https://schema.org/Article">
                    <a href="<?= BASE; ?>/artigo/<?= $post_name; ?>" itemprop="mainEntityOfPage">
                        <header>
                            <img src="<?= BASE; ?>/tim.php?src=/uploads/<?= $post_cover; ?>&w=400&h=225"
                                 title="<?= $post_title; ?>" alt="<?= $post_title; ?>" itemprop="image">
                            <?php
                            $Read->FullRead('SELECT category_title from ' . DB_CATEGORIES . ' WHERE  category_id= :id', "id={$post_category_parent}");
                            $category = $Read->getResult()[0]['category_title'];
                            ?>
                            <p itemprop="articleSection"><?= $category; ?></p>
                            <h1 itemprop="headline"><?= $post_title; ?></h1>
                        </header>
                        <div class="blog_article_meta ds_none">
                            <?php
                            $Read->FullRead('SELECT user_name, user_lastname from ' . DB_USERS . ' WHERE user_id = :id', "id={$post_author}");
                            $postAuthor = $Read->getResult()[0]['user_name'] . $Read->getResult()[0]['user_lastname'];
                            ?>
                            <p>
                                <span itemprop="author" itemscope itemtype="https://schema.org/Person">Por:  <span
                                            itemprop="name"><?= $postAuthor; ?></span></span>
                                <span itemprop="publisher" itemscope
                                      itemtype="https://schema.org/Organization">via <span
                                            itemprop="name">Cocrihar</span><span itemprop="logo" itemscope
                                                                                 itemtype="https://schema.org/ImageObject"><img
                                                src="https://webcdn.triongames.com/archeage/images/archeage-og-lg.jpg"
                                                itemprop="url"></span></span></p>
                            <time datetime="<?= date('Y-m-d', strtotime($post_date)); ?>"
                                  itemprop="datePublished"><?= date('d/m/Y', strtotime($post_date)) ?></time>
                            <time datetime="<?= date('Y-m-d', strtotime($post_date)); ?>"
                                  itemprop="dateModified"><?= date('d/m/Y', strtotime($post_date)) ?></time>
                        </div>
                    </a>
                </article>
                <?php
            }
        }
        ?>
    </div>
</section>