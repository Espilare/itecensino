<?php
$AdminLevel = LEVEL_WC_EMPRESA;
if (!APP_EMPRESA || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
    die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>ACESSO NEGADO:</b> Você não esta logado<br>ou não tem permissão para acessar essa página!</div>');
endif;

$Read = new Read;

//AUTO DELETE POST TRASH
if (DB_AUTO_TRASH):
    $Delete = new Delete;
    $Delete->ExeDelete(DB_EMPRESA, "WHERE empresa_cover IS NULL AND empresa_title IS NULL AND empresa_id >= :st", "st=1");
endif;
?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-images">Empresas em Destaque</h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            Ver Empresas
        </p>
    </div>

    <div class="dashboard_header_search">
        <a title="Adicionar Empresa" href="dashboard.php?wc=empresa/create" class="btn btn_green icon-plus">Adicionar Empresa!</a>
    </div>
</header>
<div class="dashboard_content">
    <?php
    $getPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $Page = ($getPage ? $getPage : 0);
    $Pager = new Pager('dashboard.php?wc=empresa/home&page=', "<<", ">>", 3);
    $Pager->ExePager($Page, 8);
    $Read->ExeRead(DB_EMPRESA, "ORDER BY empresa_title ASC LIMIT :limit OFFSET :offset", "limit={$Pager->getLimit()}&offset={$Pager->getOffset()}");
    if (!$Read->getResult()):
        $Pager->ReturnPage();
        Erro("<span class='al_center icon-notification'>Ainda não existe empresa cadastrada em seu site. Comece cadastrando a primeira!</span>", E_USER_NOTICE);
    else:
        foreach ($Read->getResult() as $empresa):
            extract($empresa);
            $EmpresaStatus = ($empresa_status == 1 ? '<span class="btn btn_green icon-checkmark icon-notext wc_tooltip"><span class="wc_tooltip_baloon">Publicado</span></span>' : '<span class="btn btn_yellow icon-warning icon-notext wc_tooltip"><span class="wc_tooltip_baloon">Pendente</span></span>');

            echo "<article class='box box25 empresa_single' id='{$empresa_id}'>
                    <header style='text-transform:uppercase;'>
                        <h1><a target='_blank' href='" . BASE . "/{$empresa_link}' title='{$empresa_title}'>{$empresa_title}</a></h1>
                    </header>
                    <div class='box_content'>
                    <img src='" . BASE . "/tim.php?src=uploads/{$empresa_cover}&w=" . AVATAR_W . "&h=" . AVATAR_H . "' title='{$empresa_title}' alt='{$empresa_title}'>
                    <div class=m_top>
                        {$EmpresaStatus}
                        <a title='Editar Empresa' href='dashboard.php?wc=empresa/create&id={$empresa_id}' class='icon-notext icon-pencil btn btn_blue'></a>
                        <span rel='empresa_single' class='j_delete_action icon-notext icon-cancel-circle btn btn_red' id='{$empresa_id}'></span>
                        <span rel='empresa_single' callback='Empresa' callback_action='delete' class='j_delete_action_confirm icon-warning btn btn_yellow' style='display: none' id='{$empresa_id}'>Deletar Empresa?</span>
                    </div>
                    </div>
                </article>";
        endforeach;

        $Pager->ExePaginator(DB_EMPRESA, "");
        echo $Pager->getPaginator();

    endif;
    ?>
</div>

                    <!--<img src='" . BASE . "/tim.php?src=uploads/{$empresa_cover}&w=" . AVATAR_W . "&h=" . AVATAR_H . "' title='{$empresa_title}' alt='{$empresa_title}'>-->
