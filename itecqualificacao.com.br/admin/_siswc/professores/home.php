<?php
$AdminLevel = LEVEL_WC_PROFESSOR;
if (!APP_PROFESSOR || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
    die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>ACESSO NEGADO:</b> Você não esta logado<br>ou não tem permissão para acessar essa página!</div>');
endif;

//AUTO DELETE POST TRASH
if (DB_AUTO_TRASH):
    $Delete = new Delete;
    $Delete->ExeDelete(DB_PROFESSORES, "WHERE professor_title IS NULL AND professor_content IS NULL and professor_status = :st", "st=0");

    //AUTO TRASH IMAGES
    $Read->FullRead("SELECT image FROM " . DB_PROFESSORES_IMAGE . " WHERE professor_id NOT IN(SELECT professor_id FROM " . DB_PROFESSORES . ")");
    if ($Read->getResult()):
        $Delete->ExeDelete(DB_PROFESSORES_IMAGE, "WHERE id >= :id AND professor_id NOT IN(SELECT post_id FROM " . DB_PROFESSORES . ")", "id=1");
        foreach ($Read->getResult() as $ImageRemove):
            if (file_exists("../uploads/{$ImageRemove['image']}") && !is_dir("../uploads/{$ImageRemove['image']}")):
                unlink("../uploads/{$ImageRemove['image']}");
            endif;
        endforeach;
    endif;
endif;

// AUTO INSTANCE OBJECT READ
if (empty($Read)):
    $Read = new Read;
endif;

$Search = filter_input_array(INPUT_POST);
if ($Search && $Search['s']):
    $S = urlencode($Search['s']);
    header("Location: dashboard.php?wc=professores/search&s={$S}");
endif;
?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-cool">Professores</h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            Professores
        </p>
    </div>

    <div class="dashboard_header_search">
        <form name="searchPosts" action="" method="post" enctype="multipart/form-data" class="ajax_off">
            <input type="search" name="s" placeholder="Pesquisar Professor:" required/>
            <button class="btn btn_green icon icon-search icon-notext"></button>
        </form>
    </div>
</header>

<div class="dashboard_content">
    <?php
    $getPage = filter_input(INPUT_GET, 'pg', FILTER_VALIDATE_INT);
    $Page = ($getPage ? $getPage : 1);
    $Paginator = new Pager('dashboard.php?wc=professores/home&pg=', '<<', '>>', 5);
    $Paginator->ExePager($Page, 12);

    $Read->ExeRead(DB_PROFESSORES, "ORDER BY professor_status ASC, professor_date_inicio DESC LIMIT :limit OFFSET :offset", "limit={$Paginator->getLimit()}&offset={$Paginator->getOffset()}");
    if (!$Read->getResult()):
        $Paginator->ReturnPage();
        echo Erro("<span class='al_center icon-notification'>Ainda não existem professores cadastrados {$Admin['user_name']}. Comece agora cadastrando um professor!</span>", E_USER_NOTICE);
    else:
        foreach ($Read->getResult() as $PROFESSOR):
            extract($PROFESSOR);

            $ProfessorCover = (file_exists("../uploads/{$professor_cover}") && !is_dir("../uploads/{$professor_cover}") ? "uploads/{$professor_cover}" : 'admin/_img/no_image.jpg');
            $ProfessorStatus = ($professor_status == 1 ? '<span class="btn btn_green icon-checkmark icon-notext"></span>' : '<span class="btn btn_yellow icon-warning icon-notext"></span>');
            $professor_title = (!empty($professor_title) ? $professor_title : 'Edite esse rascunho para poder exibir como artigo em seu site!');

            echo "<article class='box box25 post_single' id='{$professor_id}'>           
                <div class='post_single_cover'>
                    <img alt='{$professor_title}' title='{$professor_title}' src='../tim.php?src={$ProfessorCover}&w=" . IMAGE_W / 2 . "&h=" . IMAGE_H  . "'/>
                    <div class='post_single_status'>" . "</span>{$ProfessorStatus}</div>
                </div>
                <div class='box_content'>
                    <h1 class='title' style='margin-bottom:0px;'>" . Check::Chars($professor_title, 56) . "</h1>
                    <p >" . Check::Chars($professor_cargo, 56) . "</p>
                    <a title='Ver professor no site' target='_blank' href='" . BASE . "/professorx/{$professor_name}' class='icon-notext icon-eye btn btn_green'></a>
                    <a title='Editar professor' href='dashboard.php?wc=professores/create&id={$professor_id}' class='post_single_center icon-notext icon-pencil btn btn_blue'></a>
                    <span rel='post_single' class='j_delete_action icon-notext icon-cancel-circle btn btn_red' id='{$professor_id}'></span>
                    <span rel='post_single' callback='Professores' callback_action='delete' class='j_delete_action_confirm icon-warning btn btn_yellow' style='display: none' id='{$professor_id}'>Deletar Professor?</span>
                </div>
            </article>";
        endforeach;

        $Paginator->ExePaginator(DB_PROFESSORES);
        echo $Paginator->getPaginator();
    endif;
    ?>
</div>