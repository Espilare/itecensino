<?php
$AdminLevel = LEVEL_SIMULATED;
if (!APP_SIMULATED || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
    die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>ACESSO NEGADO:</b> Você não esta logado<br>ou não tem permissão para acessar essa página!</div>');
endif;

// AUTO INSTANCE OBJECT READ
if (empty($Read)):
    $Read = new Read;
endif;

// AUTO INSTANCE OBJECT CREATE
if (empty($Create)):
    $Create = new Create;
endif;
require './_siswc/simulated/files/autoload.inc.php'; ?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-tree">Matérias</h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            Matérias
        </p>
    </div>

    <div class="dashboard_header_search">
        <a href="#0" class="btn btn_green icon-redo2 j_ajaxModal" callback='rr_Simulated' callback_action="modalNewSegment">Nova Matéria</a>
    </div>
</header>

<div class="dashboard_content" style='padding-bottom:100px;'>
    <div class="box box100">
        <div class="panel_footer_external" style='text-align:left'>
            <span>
                <a href="#0" class="btn btn_blue icon-spinner9 wc_tooltip tooltip_medium j_drag-segm" drag-type='segment'><b>REORNDENAR MATÉRIAS</b></a>
            </span>
            <h2 class="icon-tree">Matérias <?= SITE_NAME ?></h2>
        </div>

        <div class="course_gerent_modules j_segm-drag">
            <?php
            $Read->ExeRead(DB_SIMUL_SEGMENTS, "ORDER BY segment_order ASC, segment_id DESC");
            if (!$Read->getResult()):
                echo Erro("<span class='al_center icon-info'>Não há segmentos adicionados {$_SESSION['userLogin']['user_name']}. Começe agora criando seu primeiro segmento e posteriormente adicione seus simulados!</span>", E_USER_NOTICE);
            else:
                foreach ($Read->getResult() as $Segments):
                    extract($Segments); ?>
                    
                    <div class="segment_single drag" id='<?= $segment_id ?>'>
                        <div class="panel_header success">
                            <span>
                                <a href="javascript:void(0)" class="fl_right edit_segment btn btn_blue icon-pencil wc_tooltip tooltip_medium j_ajaxModal" callback='rr_Simulated' callback_action="modalManageSegment" callback_id='<?= $segment_id ?>' title="Gerenciar Matéria">Editar <span>Gerenciar <?= $segment_title ?></span></a>
                            </span>
                            <h2 class="<?= $segment_icon ?>"><?= $segment_title ?></h2>
                        </div>
                    </div>
                <?php 
                endforeach;
            endif; ?>
        </div>
    </div>

</div>