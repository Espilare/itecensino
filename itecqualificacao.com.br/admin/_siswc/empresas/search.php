<?php
$AdminLevel = LEVEL_WC_EMPRESA;
if (!APP_EMPRESA || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
    die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>ACESSO NEGADO:</b> Você não esta logado<br>ou não tem permissão para acessar essa página!</div>');
endif;

$Search = filter_input_array(INPUT_POST);
if ($Search && $Search['s']):
    $S = urlencode($Search['s']);
    header("Location: dashboard.php?wc=empresas/search&s={$S}");
endif;

$GetSearch = filter_input(INPUT_GET, 's', FILTER_DEFAULT);
$ThisSearch = urldecode($GetSearch);
?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-office">Pesquisar Revenda:</h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=empresas/home">Revendas</a>
            <span class="crumb">/</span>
            Pesquisa
        </p>
    </div>

    <div class="dashboard_header_search">
        <form name="searchPosts" action="" method="post" enctype="multipart/form-data" class="ajax_off">
            <input type="search" name="s" value="<?= htmlspecialchars($ThisSearch); ?>" placeholder="Pesquisar Empresas:" required/>
            <button class="btn btn_green icon icon-search icon-notext"></button>
        </form>
    </div>
</header>

<div class="dashboard_content">
    <?php
    $getPage = filter_input(INPUT_GET, 'pg', FILTER_VALIDATE_INT);
    $Page = ($getPage ? $getPage : 1);
    $Paginator = new Pager("dashboard.php?wc=empresas/search&s={$GetSearch}&pg=", '<<', '>>', 5);
    $Paginator->ExePager($Page, 12);

    // AUTO INSTANCE OBJECT READ
    if (empty($Read)):
        $Read = new Read;
    endif;

    $Read->ExeRead(DB_EMPRESAS, "WHERE empresa_title LIKE '%' :s '%' OR empresa_content LIKE '%' :s '%' ORDER BY empresa_status ASC LIMIT :limit OFFSET :offset", "s={$ThisSearch}&limit={$Paginator->getLimit()}&offset={$Paginator->getOffset()}");
    if (!$Read->getResult()):
        $Paginator->ReturnPage();
        echo Erro("<span class='al_center icon-notification'>Olá {$Admin['user_name']}. Sua pesquisa para {$ThisSearch} não obteve resultados. Você pode tentar outros termos!</span>", E_USER_NOTICE);
    else:
        foreach ($Read->getResult() as $EMPRESA):
            extract($EMPRESA);

            $EmpresaCover = (file_exists("../uploads/{$empresa_cover}") && !is_dir("../uploads/{$empresa_cover}") ? "uploads/{$empresa_cover}" : 'admin/_img/no_image.jpg');
            $EmpresaStatus = ($empresa_status == 1 ? '<span class="btn btn_green icon-checkmark icon-notext"></span>' : '<span class="btn btn_yellow icon-warning icon-notext"></span>');
            $Empresa_title = (!empty($empresa_title) ? $empresa_title : 'Edite esse rascunho para poder exibir como artigo em seu site!');

            echo "<article class='box box25 post_single' id='{$empresa_id}'>
                <div class='post_single_cover'>
                    <img alt='{$empresa_title}' title='{$empresa_title}' src='../tim.php?src={$EmpresaCover}&w=" . IMAGE_W . "&h=" . IMAGE_H . "'/>
                    <div class='post_single_status'> {$EmpresaStatus}</div>
                </div>
                <div class='box_content'>
                    <h1 class='title'>" . Check::Chars($empresa_title, 56) . "</h1>
                    <a title='Ver empresa no site' target='_blank' href='" . BASE . "/empresax/{$empresa_name}' class='icon-notext icon-eye btn btn_green'></a>
                    <a title='Editar empresa' href='dashboard.php?wc=empresas/create&id={$empresa_id}' class='post_single_center icon-notext icon-pencil btn btn_blue'></a>
                    <span rel='post_single' class='j_delete_action icon-notext icon-cancel-circle btn btn_red' id='{$empresa_id}'></span>
                    <span rel='post_single' callback='Empresas' callback_action='delete' class='j_delete_action_confirm icon-warning btn btn_yellow' style='display: none' id='{$empresa_id}'>Deletar Empresa?</span>
                </div>
            </article>";
        endforeach;

        $Paginator->ExePaginator(DB_EMPRESAS, "WHERE empresa_title LIKE '%' :s '%' OR empresa_content LIKE '%' :s '%'", "s={$ThisSearch}");
        echo $Paginator->getPaginator();
    endif;
    ?>
</div>