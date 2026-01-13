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

// $CourseId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
// if ($CourseId):
//     $Read->ExeRead(DB_EAD_COURSES, "WHERE course_id = :id", "id={$CourseId}");
//     if ($Read->getResult()):
//         $FormData = array_map('htmlspecialchars', $Read->getResult()[0]);
//         extract($FormData);

//         $Author = $Read->LinkResult(DB_USERS, "user_id", $course_author, "user_name, user_lastname, user_thumb");

//         $Thumb = (file_exists("../uploads/{$Author['user_thumb']}") && !is_dir("../uploads/{$Author['user_thumb']}") ? "uploads/{$Author['user_thumb']}" : 'admin/_img/no_avatar.jpg');
//         $Cover = (file_exists("../uploads/{$course_cover}") && !is_dir("../uploads/{$course_cover}") ? "uploads/{$course_cover}" : 'admin/_img/no_image.jpg');
//         $Status = ($course_status != 1 ? 'inactive' : '');
//     else:
//         $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, você tentou gerenciar um curso que não existe ou que foi removido recentemente!";
//         header('Location: dashboard.php?wc=teach/courses');
//     endif;
// else:
//     $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, você tentou gerenciar um curso que não existe ou que foi removido recentemente!";
//     header('Location: dashboard.php?wc=teach/courses');
// endif;
require './_siswc/simulated/files/autoload.inc.php'; ?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-lab">Simulados <?= SITE_NAME ?></h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            Simulados <?= SITE_NAME ?>
        </p>
    </div>
</header>

<div class="dashboard_content" style='padding-bottom:100px;'>
    <div class="box box100">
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
                                <!-- <a href="javascript:void(0)" class="fl_right edit_segment btn btn_blue icon-pencil wc_tooltip tooltip_medium j_ajaxModal" callback='rr_Simulated' callback_action="modalManageSegment" callback_id='<?= $segment_id ?>' title="Gerenciar Segmento">Editar <span>Gerenciar <?= $segment_title ?></span></a> -->
                                <a href="dashboard.php?wc=simulated/create&seg=<?= $segment_id ?>" class="fl_right btn btn_green icon-redo2" title="Adicionar novo simulado">Novo Simulado</a>
                                <span class="fl_right btn btn_green icon-notext icon-spinner9 wc_tooltip tooltip_medium j_drag-segm" drag-type='simulated'><span>Re-ordenar simulados</span></span>
                            </span>
                            <h2 class="<?= $segment_icon ?>"><?= $segment_title ?></h2>
                        </div>

                        <div class="panel j_simul-drag course_simulateds">
                            <?php
                            $Read->ExeRead(DB_SIMUL, "WHERE course_segment = :id ORDER BY course_order ASC, course_id DESC", "id={$segment_id}");
                            $CourseClasses = 0;
                            $CourseHours = 0;

                            if (!$Read->getResult()):
                                echo "<div class='trigger al_center trigger_info trigger_none font_medium'>Não há simulados aqui! Clique em <i class='icon-redo2 icon-notext'>Novo simulado</i>&nbsp; para cadastrar o primeiro!</div>";
                            else:
                                foreach ($Read->getResult() as $Module):
                                    extract($Module);

                                    $Read->ExeRead(DB_SIMUL_QUEST, "WHERE simulated_id = :id", "id={$course_id}");
                                    $Questions = $Read->getRowCount(); ?>
                                    <article class="course_gerent_module drag" id='<?= $course_id ?>'>
                                        <h1 class="row_title"><?= $course_title; ?></h1>
                                        <p class="row">
                                            <span><b><?= $course_timer ?></b> minutos</span>
                                            <span><b><?= $Questions . ($Questions == 1 ? '</b> Questão':'</b> Questões') ?></span>
                                        </p>
                                        <p class="row">
                                            <a href="dashboard.php?wc=simulated/create&id=<?= $course_id ?>" class="btn btn_green"><b>Gerenciar</b></a>
                                        </p>
                                    </article>
                                    <?php
                                endforeach;
                            endif; ?>
                            <div class="clear"></div>
                        </div>
                    </div>
                <?php 
                endforeach;
            endif; ?>
        </div>
    </div>

</div>