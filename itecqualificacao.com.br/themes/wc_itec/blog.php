<?php

if ($URL[1] == "blog"):
    $category_id = 0;
    $category_title = "Todas Categorias  ";
    $category_name = "blog";
else:
    $Read->ExeRead(DB_CATEGORIES, "WHERE category_name = :nm", "nm={$URL[1]}");
    if (!$Read->getResult()):
        require REQUIRE_PATH . '/404.php';
        return;
    else:
        extract($Read->getResult()[0]);
    endif;
endif;

?>
<!-- Breadcrumbs Start -->
<div class="rs-breadcrumbs bg7 ">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">Novidades do Nosso Blog</h1>
                    <ul>
                        <li>
                            <a class="active" href="<?= BASE; ?>">Home</a>
                        </li>
                        <li>blog post</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumbs End -->

<!-- Blog Section Start Here -->
<div class="blog-page-area sec-spacer">
    <div class="container">
        <?php
        setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
        $Page = (!empty($URL[2]) && filter_var($URL[2], FILTER_VALIDATE_INT) ? $URL[2] : 1);
        $Pager = new Pager(BASE . "/blog/{$URL[1]}/", "Primeira", "Última", 3);
        $Pager->ExePager($Page, 12);
        if ($category_id == 0):
            $Read->ExeRead(DB_POSTS, "WHERE post_status = 1 AND post_date <= NOW() ORDER BY post_date DESC LIMIT :limit OFFSET :offset", "limit={$Pager->getLimit()}&offset={$Pager->getOffset()}");
        else:
            $Read->ExeRead(DB_POSTS, "WHERE post_status = 1 AND post_date <= NOW() AND (post_category = :ct OR FIND_IN_SET(:ct, post_category_parent)) ORDER BY post_date DESC LIMIT :limit OFFSET :offset", "limit={$Pager->getLimit()}&offset={$Pager->getOffset()}&ct={$category_id}");
        endif;
        if (!$Read->getResult()):
            $Pager->ReturnPage();
            echo "<div class='style-msg alertmsg'>
                                     <div class='sb-msg'><i class='icon-warning-sign'></i><strong>Atenção!</strong> Ainda não existe Post cadastrado, volte mais tarde.</div>
                              </div>";
        else:
            foreach ($Read->getResult() as $BlogPost):
                extract($BlogPost);
                ?>
                <div class="row mb-50 blog-inner">
                    <div class="col-lg-6 col-md-12">
                        <div class="blog-images">
                            <a href="<?= BASE; ?>/artigo/<?= $post_name; ?>" title="Ler mais sobre <?= $post_title; ?>"><i
                                        class="fa fa-link" aria-hidden="true"></i> <img
                                        src="<?= BASE; ?>/tim.php?src=uploads/<?= $post_cover; ?>&w=555&h=306"
                                        alt=""></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div class="blog-content">
                            <div class="date">
                                <i class="fa fa-calendar-check-o"></i> <?= date('d/m/Y', strtotime($post_date)); ?>
                            </div>
                            <h4>
                                <a href="<?= BASE; ?>/artigo/<?= $post_name; ?>"><?= Check::Words($post_title, 15); ?></a>
                            </h4>
                            <ul class="blog-meta">
                                <?php
                                $Read->FullRead("SELECT user_name, user_lastname FROM ws_users WHERE user_id = :id LIMIT 1", "id={$post_author}")
                                ?>
                                <li class="time"><a href="#"><i
                                                class="fa fa-user-o"></i> <?= $Read->getResult()[0]['user_name']; ?> <?= $Read->getResult()[0]['user_lastname']; ?>
                                    </a></li>
                                <?php
                                $Read->FullRead("SELECT COUNT(id) FROM ws_comments WHERE post_id = :id", "id={$post_id}");
                                ?>
                                <li class="date"><i
                                            class="fa fa-comments-o"></i> <?= $Read->getResult()[0]['COUNT(id)']; ?>
                                </li>
                            </ul>
                            <p><?= Check::Words($post_content, 30); ?></p>
                            <a class="primary-btn" href="<?= BASE; ?>/artigo/<?= $post_name; ?>">Leia Mais</a>
                        </div>
                    </div>
                </div>
            <?php
            endforeach;
            if ($category_id == 0):
                $Pager->ExePaginator(DB_POSTS, "WHERE post_status = 1 AND post_date <= NOW()");
            else:
                $Pager->ExePaginator(DB_POSTS, "WHERE post_status = 1 AND post_date <= NOW() AND (post_category = :ct OR FIND_IN_SET(:ct, post_category_parent))", "ct={$category_id}");
            endif;
            echo $Pager->getPaginator();
        endif;
        ?>
    </div>
</div>
<!-- Blog End  -->
