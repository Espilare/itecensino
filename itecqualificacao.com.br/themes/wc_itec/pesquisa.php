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
<div class="rs-breadcrumbs bg7"
     style="background: url('<?= BASE; ?>/tim.php?src=uploads/<?= $post_cover; ?>&w=1920&h=390');">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">PESQUISA</h1>
                    <ul>
                        <li>
                            <a class="active" href="<?= BASE; ?>">Home</a>
                        </li>
                        <li>Pesquisa por: <?= $Search; ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<section id="content">
    <div class="blog-page-area sec-spacer">
        <div class="container">
            <?php
            setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
            $Page = (!empty($URL[2]) && filter_var($URL[2], FILTER_VALIDATE_INT) ? $URL[2] : 1);
            $Pager = new Pager(BASE . "/blog/{$URL[1]}/", "Primeira", "Última", 3);
            $Pager->ExePager($Page, 50);
            $Read->ExeRead(DB_POSTS, "WHERE post_status = 1 AND post_date <= NOW() AND (post_title LIKE '%' :s '%' OR post_subtitle LIKE '%' :s '%') ORDER BY post_date DESC LIMIT :limit OFFSET :offset", "limit={$Pager->getLimit()}&offset={$Pager->getOffset()}&s={$Search}");
            if ($Read->getResult()):
                foreach ($Read->getResult() as $BlogPost):
                    extract($BlogPost);
                    ?>
                    <div class="row mb-50 blog-inner">
                        <div class="col-lg-6 col-md-12">
                            <div class="blog-images">
                                <a href="<?= BASE; ?>/artigo/<?= $post_name; ?>"
                                   title="Ler mais sobre <?= $post_title; ?>"><i class="fa fa-link"
                                                                                 aria-hidden="true"></i> <img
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
            else:
                echo"<h2> Não encontramos o que você procura no momento, faça uma nova pesquisa ou navegue pelo nossos cursos.</h2>";
            endif;
            ?>
        </div>
    </div>
    <?php require REQUIRE_PATH . '/courses/courses_carrocel.php'; ?>
</section>