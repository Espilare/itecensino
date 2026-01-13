<?php
$AdminLevel = LEVEL_WC_REVIEWS;
if (!APP_REVIEW || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
    die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>ACESSO NEGADO:</b> Você não esta logado<br>ou não tem permissão para acessar essa página!</div>');
endif;

// AUTO INSTANCE OBJECT READ
if (empty($Read)):
    $Read = new Read;
endif;

//AUTO DELETE POST TRASH
if (DB_AUTO_TRASH):
    $Delete = new Delete;
    $Delete->ExeDelete(DB_REVIEWS, "WHERE rev_author_picture IS NULL AND rev_author IS NULL AND ads_id >= :st", "st=1");
endif;
?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-pencil">Avaliações Inativas</h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=reviews/home">Avaliações</a>
            <span class="crumb">/</span>
            Inativas
        </p>
    </div>

    <div class="dashboard_header_search">
        <a title="Novo Slide" href="dashboard.php?wc=reviews/create" class="btn btn_green icon-plus">Adicionar Avaliação</a>
    </div>
</header>
<div class="dashboard_content">
    <?php
    $getPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $Page = ($getPage ? $getPage : 0);
    $Pager = new Pager('dashboard.php?wc=ads/end&page=', "<<", ">>", 3);
    $Pager->ExePager($Page, 5);
    $Read->ExeRead(DB_REVIEWS, "WHERE rev_status != 1 ORDER BY rev_author DESC LIMIT :limit OFFSET :offset", "limit={$Pager->getLimit()}&offset={$Pager->getOffset()}");
    if (!$Read->getResult()):
        $Pager->ReturnPage();
        Erro("<span class='al_center icon-notification'>Não existe conteúdo em anúncios inativos em seu site. Os anúncios expirados ou fora de data são apresentados aqui!</span>", E_USER_NOTICE);
    else:
        foreach ($Read->getResult() as $Reviews):
            extract($Reviews);
            $RevStatus = ($rev_status == 1 ? '<span class="btn btn_green icon-checkmark icon-notext wc_tooltip"><span class="wc_tooltip_baloon">Publicado</span></span>' : '<span class="btn btn_yellow icon-warning icon-notext wc_tooltip"><span class="wc_tooltip_baloon">Pendente</span></span>');
            $RevAuthorPicture = (!empty($rev_author_picture) && file_exists("../uploads/{$rev_author_picture}") && !is_dir("../uploads/{$rev_author_picture}") ? "uploads/{$rev_author_picture}" : 'admin/_img/no_image.jpg');

            echo "<article class='box box25 post_single' id='{$rev_id}'>           
                    <div class='post_single_cover'>
                        <img alt='{$rev_author}' title='{$rev_author}' src='../tim.php?src={$RevAuthorPicture}&w=" . AVATAR_W . "&h=" . AVATAR_H . "'/>
                        <div class='post_single_status'>
                            {$RevStatus}
                        </div>
                    </div>
                    <div class='post_single_content '>
                        <h1 class='title'>{$rev_author}</h1>
                    </div>
                    <div class='post_single_actions'>
                        <a title='Editar Avaliação' href='dashboard.php?wc=reviews/create&id={$rev_id}' class='post_single_center icon-pencil btn btn_blue'>Editar</a>
                        <span rel='post_single' class='j_delete_action icon-notext icon-cancel-circle btn btn_red' id='{$rev_id}'>Deletar</span>
                        <span rel='post_single' callback='Reviews' callback_action='delete' class='j_delete_action_confirm icon-warning btn btn_yellow' style='display: none' id='{$rev_id}'>Deletar Avaliação?</span>
                    </div>
                </article>";
        endforeach;

        $Pager->ExePaginator(DB_SLIDES, "WHERE slide_start <= NOW() AND (slide_end >= NOW() OR slide_end IS NULL)");
        echo $Pager->getPaginator();

    endif;
    ?>
</div>