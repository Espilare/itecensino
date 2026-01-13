<?php
if (!$Read):
    $Read = new Read;
endif;

$Read->ExeRead(DB_POSTS, "WHERE post_name = :nm AND post_date <= NOW()", "nm={$URL[1]}");
if (!$Read->getResult()):
    require REQUIRE_PATH . '/404.php';
    return;
else:
    extract($Read->getResult()[0]);
    $Update = new Update;
    $UpdateView = ['post_views' => $post_views + 1, 'post_lastview' => date('Y-m-d H:i:s')];
    $Update->ExeUpdate(DB_POSTS, $UpdateView, "WHERE post_id = :id", "id={$post_id}");

    $Read->ExeRead(DB_CATEGORIES, "WHERE category_id = :cat", "cat={$post_category}");
    if ($Read->getResult()):
        $Category = $Read->getResult()[0];
    endif;
endif;
?>

<div class="rs-breadcrumbs bg7 ">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title"><?= $post_title; ?></h1>
                    <ul>
                        <li>
                            <a class="active" href="index.html">Home</a>
                        </li>
                        <li><?= $post_title; ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumbs End -->

<!-- Blog Single Start Here -->
<div class="single-blog-details " style="padding:100px 0 0 0;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12">
                <div class="single-image">
                    <img title='<?= $post_title; ?>' alt='<?= $post_title ?>'
                         src='<?= BASE; ?>/tim.php?src=uploads/<?= $post_cover; ?>&w=770&h=350'/>
                </div><!-- .single-image End -->
                <h1 class="top-title"><?= $post_title; ?></h1>
                <p><?= $post_content; ?></p>
                <div class="share-section">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12 life-style">
                            <?php
                            $Read->FullRead("SELECT user_name, user_lastname FROM ws_users WHERE user_id = :id LIMIT 1", "id={$post_author}")
                            ?>
                            <span class="author">
										<a href="#"><i class="fa fa-user-o"
                                                       aria-hidden="true"></i> <?= $Read->getResult()[0]['user_name']; ?> <?= $Read->getResult()[0]['user_lastname']; ?> </a>
									</span>
                            <?php
                            $Read->FullRead("SELECT COUNT(id) FROM ws_comments WHERE post_id = :id", "id={$post_id}");
                            ?>
                            <span class="comment">
										<a href="#">
											<i class="fa fa-commenting-o"
                                               aria-hidden="true"></i> <?= $Read->getResult()[0]['COUNT(id)']; ?>
										</a>
									</span>
                            <span class="date">
										<i class="fa fa-calendar"
                                           aria-hidden="true"></i> <?= date('d/m/Y', strtotime($post_date)); ?>
									</span>
                        </div>
                    </div>
                </div><!-- .share-section End -->

                <?php
                $WC_TITLE_LINK = $post_title;
                $WC_SHARE_HASH = SITE_NAME;
                $WC_SHARE_LINK = BASE . "/artigo/{$post_name}";
                require './_cdn/widgets/share/share.wc.php';
                ?>

            </div>
            <?php require REQUIRE_PATH . '/inc/sidebar.php'; ?>
        </div>
    </div>
</div>
<!-- Blog Single End  -->

<?php require REQUIRE_PATH . '/courses/courses_carrocel.php'; ?>
