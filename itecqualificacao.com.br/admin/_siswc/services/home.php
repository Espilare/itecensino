<?php
$AdminLevel = LEVEL_WC_SERVICO;
if (!APP_SERVICO || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
    die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>ACESSO NEGADO:</b> Você não esta logado<br>ou não tem permissão para acessar essa página!</div>');
endif;

$Read = new Read;

//AUTO DELETE POST TRASH
if (DB_AUTO_TRASH):
    $Delete = new Delete;
    $Delete->ExeDelete(DB_SERVICO, "WHERE service_cover IS NULL AND service_title IS NULL AND empresa_id >= :st", "st=1");
endif;
?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-mug">Pacotes de Serviços</h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            Ver Serviços
        </p>
    </div>

    <div class="dashboard_header_search">
        <a title="Adicionar Serviço" href="dashboard.php?wc=services/create" class="btn btn_green icon-plus">Adicionar Serviço!</a>
    </div>
</header>
<div class="dashboard_content">
    <?php
    $getPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $Page = ($getPage ? $getPage : 0);
    $Pager = new Pager('dashboard.php?wc=service/home&page=', "<<", ">>", 3);
    $Pager->ExePager($Page, 8);
    $Read->ExeRead(DB_SERVICO, "ORDER BY service_title ASC LIMIT :limit OFFSET :offset", "limit={$Pager->getLimit()}&offset={$Pager->getOffset()}");
    if (!$Read->getResult()):
        $Pager->ReturnPage();
        Erro("<span class='al_center icon-notification'>Ainda não existe nenhum serviço cadastrado em seu site. Comece cadastrando a primeira!</span>", E_USER_NOTICE);
    else:
        foreach ($Read->getResult() as $servico):
            extract($servico);
            $ServicoStatus = ($service_status == 1 ? '<span class="btn btn_green icon-checkmark icon-notext wc_tooltip"><span class="wc_tooltip_baloon">Publicado</span></span>' : '<span class="btn btn_yellow icon-warning icon-notext wc_tooltip"><span class="wc_tooltip_baloon">Pendente</span></span>');

            echo "<article class='box box25 service_single' id='{$service_id}'>
                    <header style='text-transform:uppercase;'>
                        <h1>{$service_title}</h1>
                    </header>
                    <div class='box_content'>
                    <img src='" . BASE . "/tim.php?src=uploads/{$service_cover}&w=" . AVATAR_W . "&h=" . AVATAR_H . "' title='{$service_title}' alt='{$service_title}'>
                    <div class=m_top>
                        {$ServicoStatus}
                        <a title='Editar Serviço' href='dashboard.php?wc=services/create&id={$service_id}' class='icon-notext icon-pencil btn btn_blue'></a>
                        <span rel='service_single' class='j_delete_action icon-notext icon-cancel-circle btn btn_red' id='{$service_id}'></span>
                        <span rel='service_single' callback='Services' callback_action='delete' class='j_delete_action_confirm icon-warning btn btn_yellow' style='display: none' id='{$service_id}'>Deletar Serviço?</span>
                    </div>
                    </div>
                </article>";
        endforeach;

        $Pager->ExePaginator(DB_SERVICO, "");
        echo $Pager->getPaginator();

    endif;
    ?>
</div>

<!--<img src='" . BASE . "/tim.php?src=uploads/{$empresa_cover}&w=" . AVATAR_W . "&h=" . AVATAR_H . "' title='{$empresa_title}' alt='{$empresa_title}'>-->
