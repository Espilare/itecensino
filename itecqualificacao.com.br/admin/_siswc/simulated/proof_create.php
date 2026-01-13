<?php
$AdminLevel = LEVEL_SIMULATED;
if (!APP_SIMULATED || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
    die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>ACESSO NEGADO:</b> Você não esta logado<br>ou não tem permissão para acessar essa página!</div>');
endif;

$Read = new Read;
$Create = new Create;

$ProofID = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$ProofID):
    $Course = filter_input(INPUT_GET, 'course', FILTER_VALIDATE_INT);
    if (empty($Course)):
        $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, ocorreu um erro ao adicionar uma nova prova! Informe ao suporte: \"Informação do curso não encontrada! (create #14)\"";
        header('Location: dashboard.php?wc=teach/courses');
    else:
        $SimCreate = ['pr_created' => date('Y-m-d H:i:s'), 'pr_status' => 0, 'course_id' => $Course, 'pr_author' => $_SESSION['userLogin']['user_id']];
        $Create->ExeCreate(DB_SIMUL_PROOFS, $SimCreate);
        header('Location: dashboard.php?wc=simulated/proof_create&id=' . $Create->getResult());
    endif;
else:
    $Read->ExeRead(DB_SIMUL_PROOFS, "WHERE pr_id = :id", "id={$ProofID}");
    if ($Read->getResult()):
        $FormData = array_map('htmlspecialchars', $Read->getResult()[0]);
        extract($FormData);
    else:
        $_SESSION['trigger_controll'] = Erro("<b>OPPSS {$Admin['user_name']}</b>, você tentou gerenciar uma prova que não existe ou que foi removido recentemente!", E_USER_NOTICE);
        header('Location: dashboard.php?wc=teach/courses');
        exit;
    endif;
endif;

// Nome da Prova
$Read->ExeRead(DB_EAD_COURSES, "WHERE course_id = :id", "id={$course_id}");
if ($Read->getResult()):
    $Simul = $Read->getResult()[0];
    if (!empty($module_id)):
        $Read->ExeRead(DB_EAD_MODULES, "WHERE module_id = :id", "id={$module_id}");
        $Mod = $Read->getResult()[0]['module_title'];
    endif;
    $pr_title = !empty($pr_title) ? $pr_title : $Simul['course_title'] . (!empty($Mod) ? " ({$Mod})" : '');
endif;

// Files custom
require '_siswc/simulated/files/autoload.inc.php';

// tab control
$tabError = filter_input(INPUT_GET, 'rep', FILTER_VALIDATE_INT);
if (!empty($tabError)):
    $tabActive = 'report';
else:
    $tabActive = 'data';
endif;

$reset = filter_input(INPUT_GET, 'reset', FILTER_VALIDATE_INT);
if (isset($reset)):
    unset($_SESSION['report_proofs']);
    header("Location: dashboard.php?wc=simulated/proof_create&id={$ProofID}#report");
endif; ?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-books"><?= !empty($pr_name) ? $pr_name : 'Nova Prova' ?></h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=teach/courses">Cursos</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>"
               href="dashboard.php?wc=teach/courses_create&id=<?= $course_id ?>#simulated"><?= $Simul['course_title'] ?></a>
            <span class="crumb">/</span>
            Gerenciar Prova
        </p>
    </div>

    <div class="dashboard_header_search">
        <a class='icon-arrow-left2 icon-notext btn btn_blue wc_tooltip'
           href="dashboard.php?wc=teach/courses_create&id=<?= $course_id ?>#simulated"><span>Retornar ao Curso</span></a>
        <a href="javascript:void(0)"
           id='<?= $ProofID ?>'
           callback='rr_Simulated'
           callback_action="proofDelete"
           data-confirm-text="Deletar Prova ?"
           data-confirm-message="Ao deletar esta prova todos os dados como: questões, arquivos .pdf, imagens e dados gerais serão deletados também!<br/><br/><b>Deseja realmente deletar?</b>"
           class='btn btn_red icon-bin j_swal_action'>Deletar</a>
    </div>
</header>

<div class="dashboard_content">
    <div class="box box70">

        <article class="wc_tab_target <?= $tabActive == 'data' ? 'wc_active' : 'ds_none' ?>" id="data">
            <!-- wc_active -->
            <div class="panel_header default">
                <h2 class="icon-paste">Dados Gerais da Prova</h2>
            </div>
            <div class="panel">
                <form name="" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="callback" value="rr_Simulated"/>
                    <input type="hidden" name="callback_action" value="proofManager"/>
                    <input type="hidden" name="pr_id" value="<?= $ProofID; ?>"/>

                    <label class="label">
                        <span class="legend">Título da Prova:</span>
                        <input style="font-size: 1.2em;" type="text" name="pr_title" value="<?= $pr_title; ?>"/>
                    </label>

                    <div class="label_50">
                        <label class="label">
                            <span class="legend">Curso Relacionado:</span>
                            <select name="course_id">
                                <option value="" disabled selected>Selecione um curso</option>
                                <?php
                                $Read->FullRead("SELECT course_id, course_title FROM " . DB_EAD_COURSES . " ORDER BY course_name ASC");
                                if ($Read->getResult()):
                                    foreach ($Read->getResult() as $Courses):
                                        echo "<option" . ($Courses['course_id'] == $course_id ? " selected='selected'" : '') . " value='{$Courses['course_id']}'>{$Courses['course_title']}</option>";
                                    endforeach;
                                endif; ?>
                            </select>
                        </label>

                        <label class="label">
                            <span class="legend">Módulo Relacionado (opcional): &nbsp; <span
                                        class='icon-info icon-notext wc_tooltip tooltip_medium'><span>Selecione um módulo específico ou 'Nenhum Módulo' caso a prova seja para o curso todo!</span></span> </span>
                            <div class='j_modules'>
                                <?php
                                $Read->ExeRead(DB_EAD_MODULES, "WHERE course_id = :id", "id={$course_id}");
                                if (!$Read->getResult()):
                                    echo '<select name="module_id"><option disabled selected value="">Este curso não possui módulos</option></select>';
                                else:
                                    echo '<select name="module_id"><option value="" selected>Nenhum Módulo (prova geral)</option>';
                                    foreach ($Read->getResult() as $Module):
                                        echo "<option" . ($Module['module_id'] == $module_id ? " selected='selected'" : '') . " value='{$Module['module_id']}'>{$Module['module_title']}</option>";
                                    endforeach;
                                    echo '</select>';
                                endif; ?>
                            </div>
                        </label>

                        <div class="label">
                            <span class="legend">Matriz da Prova</span>
                            <select name="pr_type">
                                <option value="" disabled selected>Tipo de Prova</option>
                                <?php
                                foreach (proofMatrix() as $Key => $Value):
                                    echo "<option value='{$Key}' " . ($pr_type == $Key ? 'selected' : '') . ">{$Value}</option>";
                                endforeach; ?>
                            </select>
                        </div>

                        <div class="label">
                            <div class="label_50">
                                <div class="label">
                                    <span class="legend">Máximo de tentativas &nbsp; <span
                                                class='icon-info icon-notext wc_tooltip tooltip_medium'><span>Preencha a quantidade máxima ou use 0 (zero) para tentativas infinitas</span></span></span>
                                    <?php $pr_attempts = (string)$pr_attempts; ?>
                                    <input type="number" name='pr_attempts'
                                           value='<?= ($pr_attempts != '') ? $pr_attempts : SIMULATED_ATTEMPTS ?>'>
                                </div>
                                <div class="label">
                                    <span class="legend">Média mínima  &nbsp; <span
                                                class='icon-info icon-notext wc_tooltip tooltip_medium'><span>Configure a média mínima que o aluno deve atingir para progredir no curso</span></span></span>
                                    <input type="number" min='10' max='100' name='pr_minimum_average'
                                           value='<?= !empty($pr_minimum_average) ? $pr_minimum_average : SIMULATED_MEDIA ?>'>
                                </div>
                            </div>
                        </div>
                    </div>

                    <label class="label">
                        <span class="legend">Descrição da Prova - será exibido ao aluno:</span>
                        <textarea class="work_mce_basic" name="pr_desc" rows="3"><?= $pr_desc; ?></textarea>
                    </label>
                    <div class='clear'></div>

                    <div class="wc_actions" style='margin-top:30px;'>
                        <label class="label_check label_publish <?= ($pr_status == 1 ? 'active' : ''); ?>"><input
                                    style="margin-top: -1px;" type="checkbox" value="1"
                                    name="pr_status" <?= ($pr_status == 1 ? 'checked' : ''); ?>> Ativar
                            Prova</label>
                        <button name="public" value="1" class="btn btn_green icon-share">ATUALIZAR DADOS</button>
                        <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!"
                             title="Enviando Requisição!" src="_img/load.gif"/>
                    </div>
                </form>
            </div>
        </article>

        <article class="wc_tab_target <?= $tabActive == 'time' ? 'wc_active' : 'ds_none' ?>" id="time"> <!--  -->
            <div class="panel_header default">
                <h2 class='icon-clock'>Controle de Tempo</h2>
            </div>
            <div class="panel simul_time">
                <form name="" class="auto_save" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="callback" value="rr_Simulated"/>
                    <input type="hidden" name="callback_action" value="proofManagerTime"/>
                    <input type="hidden" name="pr_id" value="<?= $ProofID; ?>"/>

                    <div class="label">
                        <span class="legend">Selecione o controle de tempo para o simulado</span>
                        <ul class="m_top">
                            <li class="iCheck ds_inblock">
                                <input id='tp1' type="radio" class="timeType" name="pr_timer_type"
                                       value="1" <?= (empty($pr_timer_type) || (!empty($pr_timer_type) && $pr_timer_type == '1')) ? 'checked' : '' ?>>
                                <label for="tp1">Contador de Tempo</label>
                            </li>
                            <li class="iCheck ds_inblock">
                                <input id='tp2' type="radio" class="timeType" name="pr_timer_type"
                                       value="2" <?= (!empty($pr_timer_type) && $pr_timer_type == '2') ? 'checked' : '' ?>>
                                <label for="tp2">Período / Data pré-determinada</label>
                            </li>
                        </ul>
                    </div>

                    <div class='m_top simul_optional-values'>
                        <div class="j_typeTime <?= (empty($pr_timer_type) || (!empty($pr_timer_type) && $pr_timer_type == '1')) ? '' : 'none' ?>">
                            <label class="label">
                                <span class="legend">Tempo máximo de prova &nbsp; <span
                                            class='icon-info wc_tooltip tooltip_large'><span>O aluno poderá acessar o simulado a qualquer momento, mas terá o tempo máximo de prova definido abaixo</span></span></span>
                                <input type="text" class="" name="pr_timer" value="<?php
                                if (!empty($pr_timer)):
                                    $Horas = floor($pr_timer / 60);
                                    $Minutos = $pr_timer % 60;
                                    echo $Horas . ':' . $Minutos;
                                endif; ?>"/>
                            </label>
                        </div>

                        <div class="j_typeDate label_50 <?= (!empty($pr_timer_type) && $pr_timer_type == '2') ? '' : 'none' ?>">
                            <label class="label">
                                <span class="legend">Data/Hora Início &nbsp; <span
                                            class='icon-info wc_tooltip tooltip_large'><span>O aluno só poderá acessar o simulado a partir dessa data</span></span></span>
                                <input type="text" class="formTime" name="pr_timer_datein"
                                       value="<?= !empty($pr_timer_datein) ? date('d/m/Y H:i', strtotime($pr_timer_datein)) : null; ?>"/>
                            </label>
                            <label class="label">
                                <span class="legend">Data/Hora de Fim &nbsp; <span
                                            class='icon-info wc_tooltip tooltip_large'><span>O aluno terá até esta data para finalizar a prova</span></span></span>
                                <input type="text" class="formTime" name="pr_timer_dateout"
                                       value="<?= !empty($pr_timer_dateout) ? date('d/m/Y H:i', strtotime($pr_timer_dateout)) : null; ?>"/>
                            </label>
                        </div>
                        <div class="clear"></div>
                    </div>

                    <div class="al_center">
                        <button name="public" value="1" class="btn btn_green icon-share"><b>ATUALIZAR DADOS</b>
                        </button>
                        <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!"
                             title="Enviando Requisição!" src="_img/load.gif"/>
                    </div>
                </form>
            </div>

            <div class="panel_header m_top default">
                <h2 class='icon-folder'>Material de Apoio</h2>
            </div>
            <div class="panel simulated_files">
                <form name="simulated_cover" class="auto_save" action="" method="post"
                      enctype="multipart/form-data">
                    <input type="hidden" name="callback" value="rr_Simulated"/>
                    <input type="hidden" name="callback_action" value="proofMaterial"/>
                    <input type="hidden" name="pr_id" value="<?= $ProofID; ?>"/>

                    <div class="label j_filePDF">
                        <?php
                        $PDF = (!empty($pr_pdf) && file_exists("../uploads/{$pr_pdf}") && !is_dir("../uploads/{$pr_pdf}") ? "uploads/{$pr_pdf}" : null);
                        if (!empty($PDF)):
                            echo ''
                                . '<div class="input-file mini" style="width: calc(100% - 90px);">
                                <label for="pdf" class="icon-file-pdf">Clique para alterar o .pdf</label>
                                <input id="pdf" type="file" name="pr_pdf" value="{$pr_pdf}"/>
                            </div> '
                                . "<a href='" . BASE . "/{$PDF}' target='_blank' class='btn btn-file btn_green icon-file-pdf icon-notext wc_tooltip'><span>Ver .pdf</span></a> "
                                . "<a href='javascript:void(0)' class='icon-bin btn-file btn btn_red wc_tooltip icon-notext j_swal_action' callback='rr_Simulated' callback_action='deleteProofPDF' id='{$ProofID}' data-confirm-text='Deletar Material ?'><span>Deletar .pdf</span></a>";
                        else:
                            echo ''
                                . '<div class="input-file mini" style="width:100%">
                                <label for="pdf" class="icon-file-pdf">Clique para escolher o .pdf</label>
                                <input id="pdf" type="file" name="pr_pdf" value="{$pr_pdf}"/>
                            </div>';
                        endif; ?>
                    </div>
                    <div class="upload_progress none">0%</div>
                </form>
            </div>
        </article>

        <article class="wc_tab_target <?= $tabActive == 'questions' ? 'wc_active' : 'ds_none' ?>" id="questions">
            <!--  -->
            <?php
            $dateNow = strtotime(date('Y-m-d H:i:s'));
//            if (strtotime($pr_timer_datein) < $dateNow):
//                $_SESSION['trigger_controll'] = Erro("<b>OPPSS {$Admin['user_name']}</b>, você não pode alterar uma prova após o início do período de realização da mesma!", E_USER_NOTICE);
//            else:
                ?>

                <div class="panel_header default">
                <span>
                    <a class="button_mini btn btn_yellow icon-spinner9 wc_drag_active j_questReorder"
                       callback='rr_Simulated' callback_action="simulModalNewQuestion"
                       callback_id="<?= $SimulatedId ?>"><b>Reordenar</b></a>
                    <a class="button_mini btn btn_green icon-redo2 j_ajaxModal" callback='rr_Simulated'
                       callback_action="simulModalNewQuestion" callback_id="p-<?= $ProofID ?>"><b>Nova Questão</b></a>
                </span>
                    <h2 class="icon-pencil">Questões da Prova</h2>
                </div>
                <div class="panel questions j_questions" style='margin-bottom:100px'>
                    <ul class="questions-ul">
                        <?php
                        $Read->ExeRead(DB_SIMUL_QUEST, "WHERE pr_id = :id ORDER BY ques_order ASC", "id={$ProofID}");
                        if (!$Read->getResult()):
                            echo Erro("<span class='icon-info'>Ainda não existem questões para este simulado! Começe agora mesmo clicando no ícone \"Nova Questão\" acima para adicionar a primeira questão.</span>", E_USER_NOTICE);
                        else:
                            foreach ($Read->getResult() as $Quests):
                                extract($Quests); ?>

                                <li class="quest wc_draganddrop" callback="rr_Simulated"
                                    callback_action="simulReorderQuestion" id="q-<?= $ques_id ?>">
                                <span class='j_minimize button_mini button-minimize icon-minus icon-notext'
                                      title='minimizar / expandir'></span>

                                    <div class="fl_right">
                                        <a class="button_mini btn btn_red icon-notext icon-bin j_swal_action"
                                           rel='quest'
                                           id="q-<?= $ques_id ?>" callback='rr_Simulated'
                                           callback_action="simulDeleteQuestion"
                                           data-confirm-text="Deletar Questão?"
                                           data-confirm-message="ATENÇÃO! Ao deletar essa questão todas as opções e imagens vinculadas a ela também serão deletadas! Tem certeza?"
                                           href="javascript:void(0)"></a>
                                        <a class="button_mini btn btn_blue j_ajaxModal" callback='rr_Simulated'
                                           callback_action="simulModalManageQuestion" callback_id="<?= $ques_id ?>"
                                           href="javascript:void(0)"><b>Gerenciar Questão</b></a>
                                    </div>

                                    <h1><?= $ques_title ?></h1>
                                    <div class='description'><?= $ques_desc ?></div>

                                    <?php if ($pr_type != 2): ?>
                                        <div class="question-thumb">
                                        <span class='legend'>
                                            <b class='btn btn_green legend-weight'
                                               style='font-size:1.05em'><?= quesWeight($ques_weight) ?></b><br/><br/>
                                        </span>
                                        </div>
                                    <?php endif; ?>

                                    <div class="question-thumb">
                                        <div class="thumbs">
                                            <?php
                                            $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE question_id = :id", "id={$ques_id}");
                                            if (!$Read->getResult()):
                                                echo "<span class='legend'>Imagens enviadas:</span>"
                                                    . "<ul class='thumbs-list j_questionGal' id='{$ques_id}'></ul>";
                                            else:
                                                echo "<span class='legend'>Imagens enviadas:</span>"
                                                    . "<ul class='thumbs-list j_questionGal' id='{$ques_id}'>";
                                                foreach ($Read->getResult() as $Thumb):
                                                    echo ''
                                                        . "<li class='single_img' id='{$Thumb['id']}'>"
                                                        . "<a rel='shadowbox[img{$Thumb['id']}]' href='" . BASE . "/uploads/{$Thumb['image']}'>"
                                                        . "<img src='../tim.php?src=uploads/{$Thumb['image']}&w=400&h=250'>"
                                                        . "</a>"
                                                        . "<div class='thumb-actions'>"
                                                        . "<input name='description' class='thumb-input j_editDescription' callback_action='optionThumbQuestionDescr' value='{$Thumb['description']}'>"
                                                        . "<span rel='single_img' class='thumb-del icon-bin icon-notext wc_tooltip j_swal_action' callback='rr_Simulated' callback_action='simulThumbQuestionDelete' id='{$Thumb['id']}' data-confirm-text='Deletar Imagem ?'><span>Deletar imagem</span></span>"
                                                        . "</div>"
                                                        . "</li>";
                                                endforeach;
                                                echo "</ul>";
                                            endif; ?>
                                        </div>

                                        <label class="label al_center">
                                            <form name="form-thumb" class='auto_save' action="" method="post"
                                                  enctype="multipart/form-data">
                                                <input type="hidden" name="callback" value="rr_Simulated"/>
                                                <input type="hidden" name="callback_action"
                                                       value="simulThumbQuestion"/>
                                                <input type="hidden" name="ques_id" value="<?= $ques_id; ?>"/>
                                                <div class="input-file">
                                                    <label for="put<?= $ques_id ?>-images" class="icon-upload">Enviar
                                                        imagens para a questão</label>
                                                    <input id='put<?= $ques_id ?>-images' type="file" name="image[]"
                                                           multiple/>
                                                </div>
                                                <div class="clear">
                                                    <div class="form_load"></div>
                                                </div>
                                            </form>
                                        </label>
                                    </div>

                                    <div class="question-obs">
                                        <label>
                                            <span class='legend'>Observação sobre a resposta correta:</span>
                                            <div class="obs"><?= $ques_obs ?></div>
                                        </label>
                                    </div>

                                    <?php
                                    // VERIFICA SE ALGUMA OPÇÃO FOI MARCADA COMO CORRETA
                                    $Required = true;
                                    $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$ques_id}");
                                    if ($Read->getResult()):
                                        foreach ($Read->getResult() as $Option):
                                            if ($Option['opt_correct_answer'] == 1):
                                                $Required = false;
                                            endif;
                                        endforeach;
                                    endif; ?>

                                    <div class="question-options <?= $Required ? 'required' : '' ?>">
                                    <span class='fl_right' style='margin-top:-5px'>
                                        <a href="javascript:void(0)"
                                           class='icon-spinner9 button_mini btn btn_yellow wc_drag_active'>Reordenar</a>
                                        <a href="javascript:void(0)"
                                           class="icon-plus button_mini icon-notext btn btn_green wc_tooltip j_ajaxModal"
                                           callback='rr_Simulated' callback_action="optionNewModal"
                                           callback_id="<?= $ques_id ?>"><span>Adicionar opção</span></a>
                                    </span>
                                        <span class='legend'>Lista de opções:</span>
                                        <div class='j_options'>
                                            <?php
                                            $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$ques_id}");
                                            if (!$Read->getResult()):
                                                echo Erro("Adicione as opções à essa questão!", E_USER_NOTICE);
                                            else:
                                                foreach ($Read->getResult() as $Quest):
                                                    extract($Quest);
                                                    echo ''
                                                        . "<div class='single-option wc_draganddrop' callback='rr_Simulated' callback_action='optionReorder' id='{$ques_id}-{$opt_id}'>"
                                                        . "<div class='option'>"
                                                        . "<p class='correct'><label class='label " . ($opt_correct_answer == 1 ? 'checked' : '') . " wc_tooltip tooltip_large markSure'><span>Marcar como resposta correta</span></label></p>"
                                                        . "<div class='description'>{$opt_content}</div>"

                                                        . "<div class='option-images'>"
                                                        . "<form name='form-thumb' class='auto_save' action='' method='post' enctype='multipart/form-data'>"
                                                        . "<input type='hidden' name='callback' value='rr_Simulated'/>"
                                                        . "<input type='hidden' name='callback_action' value='optionThumbQuestion'/>"
                                                        . "<input type='hidden' name='opt_id' value='{$opt_id}'/>"
                                                        . "<div>"
                                                        . "<label for='option{$opt_id}-images' class='icon-images wc_tooltip'><span>Enviar imagens</span></label>"
                                                        . "<input id='option{$opt_id}-images' type='file' name='image[]' multiple/>"
                                                        . "</div>"
                                                        . "<div class='clear'><div class='form_load'></div></div>"
                                                        . "</form>"
                                                        . "</div>"

                                                        . "<p><span class='icon-pencil icon-notext wc_tooltip j_ajaxModal' callback='rr_Simulated' callback_action='optionManagerModal' callback_id='{$opt_id}'><span>Editar opção</span></span></p>"
                                                        . "<p><span id='{$ques_id}-{$opt_id}' rel='single-option' class='j_swal_action icon-bin icon-notext wc_tooltip' callback='rr_Simulated' callback_action='optionDelete' data-confirm-text='Deletar opção ?'><span>Deletar opção</span></span></p>"

                                                        . "</div>"
                                                        // GET THUMBS
                                                        . "<div class='option-gallery'>";
                                                    $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE opt_id = :id", "id={$opt_id}");
                                                    if (!$Read->getResult()):
                                                        echo "<ul class='thumbs-list j_optionGal' id='{$opt_id}'></ul>";
                                                    else:
                                                        echo "<ul class='thumbs-list j_optionGal' id='{$opt_id}'>";
                                                        foreach ($Read->getResult() as $Thumb):
                                                            echo ''
                                                                . "<li class='single_img' id='{$Thumb['id']}'>"
                                                                . "<a rel='shadowbox[img{$Thumb['id']}]' href='" . BASE . "/uploads/{$Thumb['image']}'>"
                                                                . "<img src='../tim.php?src=uploads/{$Thumb['image']}&w=400&h=250'>"
                                                                . "</a>"
                                                                . "<div class='thumb-actions'>"
                                                                . "<input name='description' class='thumb-input j_editDescription' callback_action='simulThumbQuestionDescr' value='{$Thumb['description']}'>"
                                                                . "<span rel='single_img' class='thumb-del icon-bin icon-notext wc_tooltip j_swal_action' callback='rr_Simulated' callback_action='optionThumbQuestionDelete' id='{$Thumb['id']}' data-confirm-text='Deletar Imagem ?'><span>Deletar imagem</span></span>"
                                                                . "</div>"
                                                                . "</li>";
                                                        endforeach;
                                                        echo "</ul>";
                                                    endif;
                                                    echo "</div>"
                                                        . "</div>";
                                                endforeach;
                                            endif; ?>
                                        </div>
                                        <?php if ($Required):
                                            echo Erro("<b>Selecione uma opção como correta</b>: Caso nenhuma opção seja marcada como correta, a questão não aparecerá para o aluno, e isso influenciará na nota final", E_USER_ERROR);
                                        endif; ?>
                                    </div>

                                </li>
                            <?php
                            endforeach;
                        endif; ?>
                    </ul>
                </div>
            <?php
//            endif;
            ?>
        </article>

        <article class="wc_tab_target <?= $tabActive == 'report' ? 'wc_active' : 'ds_none' ?>" id="report">
            <div class="panel_header default">
                <h2 class="icon-file-text2">Relatório de provas</h2>
            </div>
            <div class="panel simul-reports">
                <form name="" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="callback" value="rr_Simulated"/>
                    <input type="hidden" name="callback_action" value="proofReport"/>
                    <input type="hidden" name="report_back" value="simulated/proof_create&id=<?= $ProofID ?>"/>
                    <div class="label_33">
                        <div class="label">
                            <span class="legend">Data de início</span>
                            <input type="text" name="start_date"
                                   value="<?= !empty($_SESSION['report_proofs'][0]) ? date('d/m/Y', strtotime($_SESSION['report_proofs'][0])) : null ?>"
                                   class="jwc_datepicker" readonly>
                        </div>
                        <div class="label">
                            <span class="legend">Data de fim</span>
                            <input type="text" name="end_date"
                                   value="<?= !empty($_SESSION['report_proofs'][1]) ? date('d/m/Y', strtotime($_SESSION['report_proofs'][1])) : null ?>"
                                   class="jwc_datepicker" readonly>
                        </div>
                        <div class="label al_right">
                            <span class="legend">&nbsp;</span>
                            <?= (!empty($_SESSION['report_proofs'])) ? "<a href='dashboard.php?wc=simulated/proof_create&id={$ProofID}&reset=true#report' class='btn btn_red icon-undo icon-notext wc_tooltip'><span>Limpar Filtro</span></a>" : '' ?>
                            <a href="<?= BASE ?>/campus/relatorio.php?t=proof&p=<?= $ProofID ?>" target="_blank"
                               class="btn btn_blue icon-file-pdf icon-notext wc_tooltip"><span>Imprimir</span></a>
                            <button class="btn btn_green icon-search"><b>Filtrar</b></button>
                            <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!"
                                 title="Enviando Requisição!" src="_img/load.gif"/>
                        </div>
                    </div>
                    <div class="clear"></div>
                </form>
            </div>
            <div class="panel m_top simul-reports">
                <?php

                $getPage = filter_input(INPUT_GET, 'rep', FILTER_VALIDATE_INT);
                $Page = ($getPage ? $getPage : 1);
                $Paginator = new Pager("dashboard.php?wc=simulated/proof_create&id={$ProofID}&rep=", '<<', '>>', 5);
                $Paginator->ExePager($Page, 15);

                // FILTER
                $WHERE[0] = '';
                $WHERE[1] = '';
                if (!empty($_SESSION['report_proofs'])):
                    $WHERE[0] = " AND student_class_play BETWEEN :in AND :out";
                    $WHERE[1] = "&in={$_SESSION['report_proofs'][0]}&out={$_SESSION['report_proofs'][1]}";
                endif;

                $Read->FullRead("SELECT "
                    . "cl.*, u.user_name, u.user_lastname, u.user_id, u.user_email "
                    . "FROM " . DB_SIMUL_CLASSES . " cl "
                    . "INNER JOIN " . DB_USERS . " u ON u.user_id = cl.user_id "
                    . "WHERE pr_id = :cs AND student_class_play IS NOT NULL AND student_class_check = 1 {$WHERE[0]} ORDER BY student_class_play ASC LIMIT :limit OFFSET :offset", "cs={$pr_id}&limit={$Paginator->getLimit()}&offset={$Paginator->getOffset()}{$WHERE[1]}"
                );
                if (!$Read->getResult()):
                    echo Erro("Não há provas feitas para exibir aqui! Volte mais tarde", E_USER_NOTICE);
                else: ?>
                    <div class="limiter">
                        <div class="container-table100">
                            <div class="wrap-table100">
                                <div class="table100">
                                    <table>
                                        <thead>
                                        <tr class="table100-head">
                                            <th class="column1">Nome</th>
                                            <th class="column2">Email</th>
                                            <th class="column3">Nota</th>
                                            <th class="column4">&nbsp;</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $Attemps = array();
                                        foreach ($Read->getResult() as $Report):
                                            extract($Report);
                                            $Attemps[$user_id] = !empty($Attemps[$user_id]) ? ($Attemps[$user_id] + 1) : 1;

                                            // GET NOTE
                                            if (empty($Ranking)): $Ranking = new Rank(); endif;
                                            $Note = $Ranking->getNote($student_class_id, $user_id, 'proof');
                                            $Note = (isset($Note)) ? "<b class='kt-badge kt-badge--" . (empty($course_minimum_average) ? 'brand' : ($Note >= $course_minimum_average ? 'success' : 'danger')) . " kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold'>{$Note}</b>" : "<span class='kt-badge kt-badge--danger kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold' data-toggle='tooltip' title='Sua nota não foi computada! Clique em \"Ver Correção\" para mais detalhes'>--</span>";

                                            echo ''
                                                . "<tr>"
                                                . "<td class='column1'>"
                                                . "<p class='ds_block'>{$user_name} {$user_lastname}</p>"
                                                . "<span>Em " . (date('d/m/Y \à\s H:i', strtotime($student_class_play))) . "</span>"
                                                . "</td>"
                                                . "<td class='column2'>{$user_email}</td>"
                                                . "<td class='column3'>"
                                                . "<p class='ds_block'>{$Note}</p>"
                                                . "<span class='wc_tooltip'> T{$Attemps[$user_id]} <span>Tentativa nº {$Attemps[$user_id]}<br/>Simulado #" . (str_pad($student_class_id, 4, 0, STR_PAD_LEFT)) . "</span></span>"
                                                . "</td>"
                                                . "<td class='column4'>"
                                                . "<a href='" . BASE . "/campus/correcao.php?t=proof&id={$student_class_id}' class='btn btn_green' target='_blank'>Prova</a>"
                                                . "</td>"
                                                . "</tr>";
                                        endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
                    $Paginator->ExePaginator(DB_SIMUL_CLASSES, "WHERE pr_id = :cs AND student_class_play IS NOT NULL AND student_class_check = 1 {$WHERE[0]}", "cs={$pr_id}{$WHERE[1]}");
                    echo $Paginator->getPaginator();
                endif; ?>
            </div>
        </article>
    </div>

    <div class="box box30">
        <div class="post_create_cover">
            <div class="upload_progress none">0%</div>
            <?php
            $Read->ExeRead(DB_EAD_COURSES, "WHERE course_id = :id", "id={$course_id}");
            if ($Read->getResult()):
                $PostCover = $Read->getResult()[0]['course_cover'];
            endif;
            $PostCover = (!empty($PostCover) && file_exists("../uploads/{$PostCover}") && !is_dir("../uploads/{$PostCover}") ? "uploads/{$PostCover}" : 'admin/_img/no_image.jpg'); ?>
            <img class="post_thumb simulated_cover" alt="Capa" title="Capa"
                 src="../tim.php?src=<?= $PostCover; ?>&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"
                 default="../tim.php?src=<?= $PostCover; ?>&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"/>
        </div>

        <div class="box_conf_menu no_icon" style='border-top:4px solid #e6e6e6;'>
            <a class='conf_menu wc_tab <?= $tabActive == 'data' ? 'wc_active' : '' ?>' href='#data'><span
                        class="icon-lab">Dados da Prova</span></a>
            <a class='conf_menu wc_tab <?= $tabActive == 'time' ? 'wc_active' : '' ?>' href='#time'><span
                        class="icon-clock">Controle de tempo e Arquivos</span></a>
            <a class='conf_menu wc_tab <?= $tabActive == 'questions' ? 'wc_active' : '' ?>' href='#questions'><span
                        class="icon-pencil">Questões da Prova</span></a>
            <a class='conf_menu wc_tab <?= $tabActive == 'report' ? 'wc_active' : '' ?>' href='#report'><span
                        class="icon-file-text2">Relatórios</span></a>
        </div>
    </div>
</div>