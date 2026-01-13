<div class="col-lg-4 col-md-12">
    <div class="sidebar-area">
<!--        <div class="search-box">-->
<!--            <h3 class="title">Procurar Cursos</h3>-->
<!--            <div class="box-search">-->
<!--                <input class="form-control" placeholder="Procurar ..." name="srch-term" id="srch-term" type="text">-->
<!--                <button class="btn btn-default" type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>-->
<!--            </div>-->
<!--        </div>-->
        <div class="cate-box">
            <h3 class="title">Categoria de Cursos</h3>
            <ul>

                <?php
                $Read->FullRead("SELECT cat_id, cat_title, cat_name FROM " . DB_ATIVIDADES_CATS . " WHERE cat_parent IS NOT NULL");
                if ($Read->getResult()):
                    foreach ($Read->getResult() as $cat):
                        extract($cat);
                        $Read->FullRead("SELECT COUNT(atv_id) as quantidade FROM " . DB_ATIVIDADES . " WHERE atv_subcategory =:cat", "cat={$cat_id}");
                        $quantidade = $Read->getResult()[0]['quantidade'];
                        if ($quantidade > 0):
                            ?>
                            <li><i class="fa fa-angle-right" aria-hidden="true"></i><a title="<?= $cat_title; ?>"
                                                                                       alt="<?= $cat_title; ?>"
                                                                                       href="<?= BASE; ?>/courses/courses/<?= $cat_name; ?>"><?= $cat_title; ?>
                                    <span class="count" style="margin-left: 10px;">(<?= $quantidade; ?>)</span></a></li>
                        <?php
                        endif;
                    endforeach;
                endif;
                ?>
            </ul>
        </div>
        <div class="latest-courses">
            <h3 class="title">Últimas Notícias</h3>
            <?php
            $Read->ExeRead(DB_POSTS, "WHERE  post_status = 1 ORDER BY post_date DESC LIMIT :limit OFFSET :offset", "offset=0&limit=3");

            if ($Read->getResult()):
                foreach ($Read->getResult() as $post):
                    extract($post);
                    $Read->FullRead("SELECT category_title FROM " . DB_CATEGORIES . " WHERE category_id = :id", "id={$post_category_parent}");
//                    $CategoryName = "{$Read->getResult()[0]['category_title']}";
                    ?>
                    <div class="post-item">
                        <div class="post-img">
                            <a href="<?=BASE;?>/artigo/<?=$post_name;?>" title="<?= $post_title; ?>"><img class="image_fade" style="width:100px;" src="<?= BASE; ?>/uploads/<?= $post_cover; ?>"  alt="<?= $post_title ?>"></a>
                        </div>
                        <div class="post-desc">
                            <h4><a href="<?=BASE;?>/artigo/<?=$post_name;?>"><?= $post_title; ?></a></h4>
                            <ul class="entry-meta" style="display:inline-block;">
                                <li><i class="fa fa-calendar-check-o"></i> <?= date('d/m/Y', strtotime($post_date));?></li>
                            </ul>
                        </div>
                    </div>
                <?php
                endforeach;
            else:
                Erro("<div style='text-align: center; display: block; width: 100%;'>Ainda não existem posts aqui! Volte mais tarde :)</div>", E_USER_NOTICE);
            endif;
            ?>


        </div>

<!--        RDSTATION-->
        <div role="main" id="newsletter-196fe52f6047c6f8842b"></div>
        <script type="text/javascript" src="https://d335luupugsy2.cloudfront.net/js/rdstation-forms/stable/rdstation-forms.min.js"></script>
        <script type="text/javascript">
            new RDStationForms('newsletter-196fe52f6047c6f8842b-html', 'UA-154186404-1').createForm();
        </script>
    </div>
</div>