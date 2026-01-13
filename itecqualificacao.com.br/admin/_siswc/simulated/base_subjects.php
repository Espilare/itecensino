<?php
$AdminLevel = LEVEL_SIMULATED;
if (!APP_SIMULATED || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
    die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>ACESSO NEGADO:</b> Você não esta logado<br>ou não tem permissão para acessar essa página!</div>');
endif;

// AUTO INSTANCE OBJECTS
if (empty($Read)): $Read = new Read; endif;

require './_siswc/simulated/files/autoload.inc.php'; ?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-price-tags">Assuntos</h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            Assuntos
        </p>
    </div>
</header>

<div class="dashboard_content" style='padding-bottom:100px;'>
    <?php
    $Read->ExeRead(DB_SIMUL_SEGMENTS, "ORDER BY segment_order ASC, segment_id DESC");
    if (!$Read->getResult()):
        echo Erro("<span class='al_center icon-info'>Não há segmentos adicionados {$_SESSION['userLogin']['user_name']}. Começe agora criando seu primeiro segmento e posteriormente adicione seus simulados!</span>", E_USER_NOTICE);
    else:
        foreach ($Read->getResult() as $Segments):
            extract($Segments); ?>
            
            <div class="segment_single subject-segment" id='<?= $segment_id ?>'>
                <div class="panel_header default">
                    <h2 class="<?= $segment_icon ?>"><?= $segment_title ?></h2>
                </div>
                <div class="panel">
                    <?php
                    $Read->FullRead("SELECT * FROM " . DB_SIMUL_SUBJECTS . " WHERE segment_id = :id", "id={$segment_id}");
                    if (!$Read->getResult()):
                        echo Erro("Ainda não existem assuntos relacionados à essa matéria / categoria", E_USER_NOTICE);
                    else:
                        foreach ($Read->getResult() as $Subj):
                            echo ''
                            . "<div class='list-item single_subj' id='{$Subj['subj_id']}'>"
                                . "<p>{$Subj['subj_title']}</p>"
                                . "<div class='buttons'>"
                                    . "<span class='btn btn_blue btn_small j_ajaxModal' callback='rr_Simulated' callback_action='questionSubjectManagerModal' callback_id='{$Subj['subj_id']}'>EDITAR</span> "
                                    . "<span class='btn btn_red btn_small icon-notext icon-bin j_swal_action' rel='single_subj' callback='rr_Simulated' callback_action='questionSubjectDelete' data-confirm-text='Deletar Assunto ?' data-confirm-message='Ao deletar esse assunto ele será removido de todas as Questões que tiverem este assunto vinculado! Tem certeza?' id='{$Subj['subj_id']}'></span>"
                                . "</div>"
                            . "</div> ";
                        endforeach;
                    endif; ?>
                </div>
            </div>
        <?php 
        endforeach;
    endif; ?>
</div>
