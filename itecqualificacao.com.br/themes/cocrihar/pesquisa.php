<?php
$Search = urldecode($URL[1]);
$SearchPage = urlencode($Search);

if (empty($_SESSION['search']) || !in_array($Search, $_SESSION['search'])):
    $Read->FullRead("SELECT search_id, search_count FROM " . DB_SEARCH . " WHERE search_key = :key", "key={$Search}");
    if ($Read->getResult()):
        $Update = new Update;
        $DataSearch = ['search_count' => $Read->getResult()[0]['search_count'] + 1];
        $Update->ExeUpdate(DB_SEARCH, $DataSearch, "WHERE search_id = :id", "id={$Read->getResult()[0]['search_id']}");
    else:
        $Create = new Create;
        $DataSearch = ['search_key' => $Search, 'search_count' => 1, 'search_date' => date('Y-m-d H:i:s'), 'search_commit' => date('Y-m-d H:i:s')];
        $Create->ExeCreate(DB_SEARCH, $DataSearch);
    endif;
    $_SESSION['search'][] = $Search;
endif;
?>

<section class="blog-section">
    <div class="header_container">
        <header class="blog_section_header">
            <div class="blog_section_header_content">
                <p>Aqui estão os resultados para:</p>
                <h1><?= $Search; ?></h1>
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
                <img src="<?= INCLUDE_PATH; ?>/_img/blog_web.png" alt="">
            </div>
        </header>
    </div>
    <div class="blog_section_content">
        <?php
        $Read->ExeRead(DB_POSTS, "WHERE post_status = 1 AND post_date <= NOW() AND (post_title LIKE '%' :s '%' OR post_subtitle LIKE '%' :s '%') ORDER BY post_date DESC", "s={$Search}");
        if (!$Read->getResult()) {
            echo Erro("Desculpe, mas sua pesquisa para <b>{$Search}</b> não retornou resultados. Talvez você queira utilizar outros termos! Você ainda pode usar nosso menu de navegação para encontrar o que procura!", E_USER_NOTICE);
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