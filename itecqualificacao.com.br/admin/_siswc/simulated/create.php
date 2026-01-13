<?php
$AdminLevel = LEVEL_SIMULATED;
if (!APP_SIMULATED || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
    die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>ACESSO NEGADO:</b> Você não esta logado<br>ou não tem permissão para acessar essa página!</div>');
endif;

$Read = new Read;
$Create = new Create;

$SimulatedId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$SimulatedId):
    $Segment = filter_input(INPUT_GET, 'seg', FILTER_VALIDATE_INT);
    if (empty($Segment)):
        $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, ocorreu um erro ao adicionar um novo simulado! Informe ao suporte: \"Informação do segmento não encontrada! (create #15)\"";
        header('Location: dashboard.php?wc=simulated/home');
    else:
        $SimCreate = ['course_created' => date('Y-m-d H:i:s'), 'course_updated' => date('Y-m-d H:i:s'), 'course_status' => 0, 'course_segment' => $Segment, 'course_author' => $Admin['user_id']];
        $Create->ExeCreate(DB_SIMUL, $SimCreate);
        header('Location: dashboard.php?wc=simulated/create&id=' . $Create->getResult());
    endif;
else:
    $Read->ExeRead(DB_SIMUL, "WHERE course_id = :id", "id={$SimulatedId}");
    if ($Read->getResult()):
        $FormData = array_map('htmlspecialchars', $Read->getResult()[0]);
        extract($FormData);
    else:
        $_SESSION['trigger_controll'] = Erro("<b>OPPSS {$Admin['user_name']}</b>, você tentou gerenciar um simulado que não existe ou que foi removido recentemente!", E_USER_NOTICE);
        header('Location: dashboard.php?wc=simulated/home');
        exit;
    endif;
endif;
require './_siswc/simulated/files/autoload.inc.php'; ?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-books"><?= !empty($course_title) ? Check::Words($course_title, 7) : 'Novo Simulado' ?></h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=simulated/home">Simulados</a>
            <span class="crumb">/</span>
            Gerenciar <?= !empty($course_title) ? Check::Words($course_title, 4) : 'Novo Simulado' ?>
        </p>
    </div>

    <div class="dashboard_header_search">
        <a href="dashboard.php?wc=simulated/home" class="btn btn_blue icon-arrow-left2 icon-notext"></a>
        <a href="javascript:void(0)"
           id='<?= $SimulatedId ?>'
           callback='rr_Simulated'
           callback_action="deleteSimulated"
           data-confirm-text="Deletar Simulado"
           data-confirm-message="Ao deletar este Simulado todos os dados como: questões, imagens, arquivos .pdf e dados gerais serão deletados também!<br/><br/><b>Deseja realmente deletar?</b>"
           class='btn btn_red icon-bin j_swal_action'>Deletar Simulado</a>
    </div>
</header>
<div class="dashboard_content">
    <div class="box box70" style='padding-bottom:100px;'>
        <article class="wc_tab_target wc_active" id="simul"> <!--   -->
            <div class="panel_header default">
                <h2 class="icon-lab">Dados gerais do Simulado</h2>
            </div>
            <div class="panel">
                <form name="student_course_add" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="callback" value="rr_Simulated"/>
                    <input type="hidden" name="callback_action" value="managerSimulated"/>
                    <input type="hidden" name="course_id" value="<?= $SimulatedId; ?>"/>

                    <label class="label">
                        <span class="legend">Título do Simulado:</span>
                        <input style="font-size: 1.2em;" type="text" name="course_title" value="<?= $course_title; ?>"
                               required/>
                    </label>

                    <label class="label">
                        <span class="legend">Headline:</span>
                        <textarea name="course_headline" style="font-size:1.1em;"
                                  rows="5"><?= $course_headline ?></textarea>
                    </label>

                    <div class="label_50">
                        <label class="label">
                            <span class="legend">Segmento do Curso:</span>
                            <select name="course_segment">
                                <option value="" disabled selected>Selecione um segmento</option>
                                <?php
                                $Read->FullRead("SELECT segment_id, segment_title FROM " . DB_SIMUL_SEGMENTS . " ORDER BY segment_order ASC, segment_title ASC");
                                if ($Read->getResult()):
                                    foreach ($Read->getResult() as $CourseSegment):
                                        echo "<option";
                                        if ($CourseSegment['segment_id'] == $course_segment):
                                            echo " selected='selected'";
                                        endif;
                                        echo " value='{$CourseSegment['segment_id']}'>{$CourseSegment['segment_title']}</option>";
                                    endforeach;
                                endif; ?>
                            </select>
                        </label>

                        <label class="label">
                            <span class="legend">Preço:</span>
                            <input type="text" class="money-input" name="course_vendor_price"
                                   value="<?= $course_vendor_price ? number_format($course_vendor_price, '2', ',', '.') : "0,00"; ?>"
                                   placeholder="Preço do Curso:"/>
                        </label>

                        <div class="label">
                            <span class="legend">Matriz da Prova</span>
                            <select name="course_type">
                                <option disabled selected>Tipo de Prova</option>
                                <?php
                                foreach (proofMatrix() as $Key => $Value):
                                    echo "<option value='{$Key}' " . ($course_type == $Key ? 'selected' : '') . (empty($course_type) && $Key == 1 ? 'selected' : '') . ">{$Value}</option>";
                                endforeach; ?>
                            </select>
                        </div>

                        <div class="label">
                            <span class="legend">Máximo de tentativas &nbsp; <span
                                        class='icon-info icon-notext wc_tooltip tooltip_medium'><span>Preencha a quantidade máxima ou use 0 (zero) para tentativas infinitas</span></span></span>
                            <?php $course_attempts = (string)$course_attempts; ?>
                            <input type="number" name='course_attempts'
                                   value='<?= ($course_attempts != '') ? $course_attempts : SIMULATED_ATTEMPTS ?>'>
                        </div>
                    </div>

                    <?php if (SIMULATED_CUSTOM_LINK): ?>
                        <label class="label">
                            <span class="legend icon-link">Link Alternativo:</span>
                            <input type="text" name="course_name" class='wc_value' value="<?= $course_name; ?>"
                                   placeholder="Link customizado para o simulado"/>
                        </label>
                    <?php endif ?>

                    <label class="label">
                        <span class="legend">Descrição e Detalhes do Simulado:</span>
                        <textarea class="work_mce_basic" name="course_desc" rows="3"><?= $course_desc; ?></textarea>
                    </label>

                    <div class="wc_actions">
                        <label class="label_check label_publish <?= ($course_status == 1 ? 'active' : ''); ?>"><input
                                    style="margin-top: -1px;" type="checkbox" value="1"
                                    name="course_status" <?= ($course_status == 1 ? 'checked' : ''); ?>> Ativar Simulado</label>
                        <button name="public" value="1" class="btn btn_green icon-share"><b>ATUALIZAR DADOS</b></button>
                        <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!"
                             title="Enviando Requisição!" src="_img/load.gif"/>
                    </div>
                </form>
            </div>
        </article>

        <article class="wc_tab_target none" id="time"> <!--  -->
            <div class="panel_header default">
                <h2 class='icon-clock'>Controle de Tempo</h2>
            </div>
            <div class="panel simul_time">
                <form name="" class="auto_save" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="callback" value="rr_Simulated"/>
                    <input type="hidden" name="callback_action" value="simulManagerTime"/>
                    <input type="hidden" name="course_id" value="<?= $SimulatedId; ?>"/>

                    <div class="label">
                        <span class="legend">Selecione o controle de tempo para o simulado</span>
                        <ul class="m_top">
                            <li class="iCheck ds_inblock">
                                <input id='tp1' type="radio" class="timeType" name="course_timer_type"
                                       value="1" <?= (empty($course_timer_type) || (!empty($course_timer_type) && $course_timer_type == '1')) ? 'checked' : '' ?>>
                                <label for="tp1">Contador de Tempo</label>
                            </li>
                            <li class="iCheck ds_inblock">
                                <input id='tp2' type="radio" class="timeType" name="course_timer_type"
                                       value="2" <?= (!empty($course_timer_type) && $course_timer_type == '2') ? 'checked' : '' ?>>
                                <label for="tp2">Período / Data pré-determinada</label>
                            </li>
                        </ul>
                    </div>

                    <div class='m_top simul_optional-values'>
                        <div class="j_typeTime <?= (empty($course_timer_type) || (!empty($course_timer_type) && $course_timer_type == '1')) ? '' : 'none' ?>">
                            <label class="label">
                                <span class="legend">Tempo máximo de prova &nbsp; <span
                                            class='icon-info wc_tooltip tooltip_large'><span>O aluno poderá acessar o simulado a qualquer momento, mas terá o tempo máximo de prova definido abaixo</span></span></span>
                                <input type="text" class="" name="course_timer" value="<?php
                                if (!empty($course_timer)):
                                    $Horas = floor($course_timer / 60);
                                    $Minutos = $course_timer % 60;
                                    echo $Horas . ':' . $Minutos;
                                endif; ?>"/>
                            </label>
                        </div>

                        <div class="j_typeDate label_50 <?= (!empty($course_timer_type) && $course_timer_type == '2') ? '' : 'none' ?>">
                            <label class="label">
                                <span class="legend">Data/Hora Início &nbsp; <span
                                            class='icon-info wc_tooltip tooltip_large'><span>O aluno só poderá acessar o simulado a partir dessa data</span></span></span>
                                <input type="text" class="formTime" name="course_timer_datein"
                                       value="<?= !empty($course_timer_datein) ? date('d/m/Y H:i', strtotime($course_timer_datein)) : null; ?>"/>
                            </label>
                            <label class="label">
                                <span class="legend">Data/Hora de Fim &nbsp; <span
                                            class='icon-info wc_tooltip tooltip_large'><span>O aluno terá até esta data para finalizar a prova</span></span></span>
                                <input type="text" class="formTime" name="course_timer_dateout"
                                       value="<?= !empty($course_timer_dateout) ? date('d/m/Y H:i', strtotime($course_timer_dateout)) : null; ?>"/>
                            </label>
                        </div>
                        <div class="clear"></div>
                    </div>

                    <div class="al_center">
                        <button name="public" value="1" class="btn btn_green icon-share"><b>ATUALIZAR DADOS</b></button>
                        <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!"
                             title="Enviando Requisição!" src="_img/load.gif"/>
                    </div>
                </form>
            </div>

            <div class="panel_header m_top default">
                <h2 class='icon-folder'>Material de Apoio</h2>
            </div>
            <div class="panel simulated_files">
                <form name="simulated_cover" class="auto_save" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="callback" value="rr_Simulated"/>
                    <input type="hidden" name="callback_action" value="filesSimulated"/>
                    <input type="hidden" name="course_id" value="<?= $SimulatedId; ?>"/>

                    <div class="label j_filePDF">
                        <?php
                        $PDF = (!empty($course_pdf) && file_exists("../uploads/{$course_pdf}") && !is_dir("../uploads/{$course_pdf}") ? "uploads/{$course_pdf}" : null);
                        if (!empty($PDF)):
                            echo ''
                                . '<div class="input-file mini" style="width: calc(100% - 90px);">
                                    <label for="pdf" class="icon-file-pdf">Clique para alterar o .pdf</label>
                                    <input id="pdf" type="file" name="course_pdf" value="{$course_pdf}"/>
                                </div> '
                                . "<a href='" . BASE . "/{$PDF}' target='_blank' class='btn btn-file btn_green icon-file-pdf icon-notext wc_tooltip'><span>Ver .pdf</span></a> "
                                . "<a href='javascript:void(0)' class='icon-bin btn-file btn btn_red wc_tooltip icon-notext j_swal_action' callback='rr_Simulated' callback_action='deleteSimulatedPDF' id='{$SimulatedId}' data-confirm-text='Deletar Material ?'><span>Deletar .pdf</span></a>";
                        else:
                            echo ''
                                . '<div class="input-file mini" style="width:100%">
                                    <label for="pdf" class="icon-file-pdf">Clique para escolher o .pdf</label>
                                    <input id="pdf" type="file" name="course_pdf" value="{$course_pdf}"/>
                                </div>';
                        endif; ?>
                    </div>
                    <div class="upload_progress none">0%</div>
                </form>
            </div>
        </article>

        <article class="wc_tab_target none" id="questions"> <!--  -->
            <div class="panel_header default">
                    <span>
                        <a class="button_mini btn btn_yellow icon-spinner9 wc_drag_active j_questReorder"
                           callback='rr_Simulated' callback_action="simulModalNewQuestion"
                           callback_id="<?= $SimulatedId ?>"><b>Reordenar</b></a>
                        <a class="button_mini btn btn_green icon-redo2 j_ajaxModal" callback='rr_Simulated'
                           callback_action="simulModalNewQuestion" callback_id="<?= $SimulatedId ?>"><b>Nova Questão</b></a>
                    </span>
                <h2 class="icon-pencil">Questões do Simulado</h2>
            </div>
            <div class="panel questions j_questions" style='margin-bottom:100px'>
                <ul class="questions-ul">
                    <?php
                    $Read->ExeRead(DB_SIMUL_QUEST, "WHERE simulated_id = :id ORDER BY ques_order ASC", "id={$SimulatedId}");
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
                                    <a class="button_mini btn btn_red icon-notext icon-bin j_swal_action" rel='quest'
                                       id="q-<?= $ques_id ?>" callback='rr_Simulated'
                                       callback_action="simulDeleteQuestion" data-confirm-text="Deletar Questão?"
                                       data-confirm-message="ATENÇÃO! Ao deletar essa questão todas as opções e imagens vinculadas a ela também serão deletadas! Tem certeza?"
                                       href="javascript:void(0)"></a>
                                    <a class="button_mini btn btn_blue j_ajaxModal" callback='rr_Simulated'
                                       callback_action="simulModalManageQuestion" callback_id="<?= $ques_id ?>"
                                       href="javascript:void(0)"><b>Gerenciar Questão</b></a>
                                </div>

                                <h1><?= $ques_title ?></h1>
                                <div class='description'><?= $ques_desc ?></div>

                                <div class="question-thumb">
                                        <span class='legend'>
                                            <?php if ($course_type != 2): ?>
                                                <b class='btn btn_green legend-weight'
                                                   style='font-size:1.05em'><?= quesWeight($ques_weight) ?></b><br/>
                                                <br/>
                                            <?php endif; ?>
                                            <p class="m-top">ASSUNTOS: <span
                                                        class="legend-category"><?= !empty($ques_subjects) ? $ques_subjects : '<small style="font-weight:300">(não configurada)</small>' ?></span></p>
                                        </span>
                                </div>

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
                                            <input type="hidden" name="callback_action" value="simulThumbQuestion"/>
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
        </article>

        <article class="wc_tab_target none" id="bonus">
            <div class="panel_header default">
                <h2 class="icon-cart">Liberação de Simulado</h2>
            </div>
            <div class="panel">
                <form name="student_course_add" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="callback" value="rr_Simulated"/>
                    <input type="hidden" name="callback_action" value="releaseSimulated"/>
                    <input type="hidden" name="course_id" value="<?= $SimulatedId; ?>"/>

                    <div class='label_50 simul_optional-values'>
                        <label class="label">
                            <span class="legend"><span class='icon-info wc_tooltip tooltip_large'><span>O aluno só poderá acessar o simulado a partir dessa data</span></span>Liberar a partir de</span>
                            <input type="text" class="jwc_datepicker" data-timepicker="true" readonly="readonly"
                                   name="course_release_date"
                                   value="<?= !empty($course_release_date) ? date('d/m/Y H:i', strtotime($course_release_date)) : ''; ?>"/>
                        </label>
                        <label class="label">
                            <span class="legend"><span class='icon-info wc_tooltip tooltip_large'><span>O aluno só poderá acessar o simulado depois de 'x' dias após a compra. Informe '0' (zero) para liberar automaticamente</span></span>Liberar depois de X dias:</span>
                            <input type="text" name="course_release" value="<?= $course_release ?>"/>
                        </label>
                    </div>

                    <div class="al_center">
                        <button style="padding: 9px 12px;" class="btn btn_green icon-spinner2"><b>ATUALIZAR
                                LIBERAÇÃO</b></button>
                        <img class="form_load none" style="margin-left: 10px; margin-top: 2px;"
                             alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
                    </div>
                    <div class="clear"></div>
                </form>
            </div>

            <div class="panel_header default m_top">
                <h2 class="icon-gift">Simulado(s) Bônus</h2>
            </div>
            <div class="panel">
                <div class="j_bonus">
                    <?php
                    $Read->ExeRead(DB_SIMUL_BONUS, "WHERE simulated_id = :id", "id={$SimulatedId}");
                    if ($Read->getResult()):
                        foreach ($Read->getResult() as $Bonus):

                            // GET SIMULATED DATA
                            $Read->ExeRead(DB_SIMUL, "WHERE course_id = :id", "id={$Bonus['bonus_simulated_id']}");
                            $Sim = ($Read->getResult()) ? $Read->getResult()[0] : null;

                            echo ''
                                . "<article class='box box33 students_gerent_course' style='margin:0;' id='{$Bonus['bonus_id']}'>"
                                . "<img src='../tim.php?src=uploads/{$Sim['course_cover']}&w=250' style='width:100%'/>"
                                . '<div class="students_gerent_course_content">'
                                . "<h1>{$Sim['course_title']}</h1>"
                                . ($Bonus['bonus_type'] == 1 ? "<p>[1] Liberado separadamente</p>" : "<p>[2] Liberado somente como bônus</p>")
                                . '</div>'
                                . '<div class="students_gerent_course_actions">'
                                . "<span rel='students_gerent_course' class='j_swal_action icon-cancel-circle btn btn_red' id='{$Bonus['bonus_id']}' callback='rr_Simulated' callback_action='bonusDelete' data-confirm-text='Excluir Bonus ?' data-confirm-message='Essa ação irá impossibilitar que novas compras vinculem este simulado como bônus! Mas, compras já feitas continuarão acessando o simulado como bônus'><b>Excluir Bônus</b></span>"
                                . '</div>'
                                . '</article>';
                        endforeach;
                    endif; ?>
                </div>
                <form action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="callback" value="rr_Simulated"/>
                    <input type="hidden" name="callback_action" value="bonusAdd"/>
                    <input type="hidden" name="course_id" value="<?= $SimulatedId ?>"/>

                    <div class='label_50'>
                        <label class="label">
                            <span class="legend">Simulado que será liberado</span>
                            <select name="bonus_simulated_id" required>
                                <option value="" selected disabled>Selecione o Simulado</option>
                                <?php

                                $Read->ExeRead(DB_SIMUL, "WHERE course_status = :st ORDER BY course_name ASC", "st=1");
                                if (!$Read->getResult()):
                                    echo "<option value='' disabled='disabled'>Não há simulados cadastrados</option>";
                                else:
                                    foreach ($Read->getResult() as $Simulated):
                                        echo "<option value='{$Simulated['course_id']}'>{$Simulated['course_title']}</option>";
                                    endforeach;
                                endif; ?>
                            </select>
                        </label>
                        <label class="label">
                            <span class="legend">Selecione o Tipo de Liberação</span>
                            <select name="bonus_type" required>
                                <option value="" selected disabled>Tipo de liberação</option>
                                <?php
                                $i = 1;
                                foreach (getSimulBonusType() as $Key => $Value):
                                    $Value = explode('</b>', $Value);
                                    $Value = str_replace('<b>', '', $Value[0]);

                                    echo "<option value='{$Key}'>[{$i}] {$Value}</option>";
                                    $i++;
                                endforeach; ?>
                            </select>
                        </label>
                    </div>

                    <label class='label m_top'>
                        <span class="legend">Tipos de Liberação:</span>
                    </label>
                    <div class='label_50'>
                        <?php $i = 1;
                        foreach (getSimulBonusType() as $Key => $Value):
                            $Value = explode('</b>:', $Value);
                            $Title = $Value[0] . '</b>';
                            $Descr = $Value[1];

                            echo ''
                                . "<article class='label'>"
                                . '<div class="panel" style="border:1px solid #4aa887;padding:0 10px;">'
                                . '<p>'
                                . "<b style='color: #000'>[{$i}] {$Title}</b>: {$Descr}"
                                . '</p>'
                                . '</div>'
                                . '</article>';
                            $i++;
                        endforeach; ?>
                    </div>
                    <div class="al_center">
                        <button style="padding: 9px 12px;" class="btn btn_green icon-rocket">CADASTRAR BÔNUS</button>
                        <img class="form_load none" style="margin-left: 10px; margin-top: 2px;"
                             alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
                    </div>
                    <div class="clear"></div>
                </form>
            </div>
        </article>

        <?php if (SIMULATED_CERTIFICATION): ?>
            <article class="wc_tab_target none" id="certification">
                <div class="panel_header default">
                    <h2 class="icon-trophy">Certificado de Conclusão (opcional)</h2>
                </div>
                <div class="panel">
                    <div class="trigger trigger_info icon-warning al_center"><b>IMPORTANTE:</b> Antes de cadastrar um
                        certificado cadastre todos os módulos e aulas do curso!
                    </div>
                    <form name="course_certification" action="" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="callback" value="Courses"/>
                        <input type="hidden" name="callback_action" value="course_certification"/>
                        <input type="hidden" name="course_id" value="<?= $SimulatedId; ?>"/>

                        <div class="certification_cover" style="margin-bottom: 15px;">
                            <?php
                            $CourseCertification = (!empty($course_certification_mockup) && file_exists("../uploads/{$course_certification_mockup}") && !is_dir("../uploads/{$course_certification_mockup}") ? "uploads/{$course_certification_mockup}" : 'admin/_img/ead_certification.png');
                            ?>
                            <img class="course_certification_mockup post_cover" alt="Certificado" title="Certificado"
                                 src="../tim.php?src=<?= $CourseCertification; ?>&w=1300"
                                 default="../tim.php?src=<?= $CourseCertification; ?>&w=1300"/>
                            <div class="clear"></div>
                        </div>

                        <div class="label_50">
                            <label class="label">
                                <span class="legend icon-hour-glass">Carga Horária:</span>
                                <input name="course_certification_workload"
                                       value="<?= $course_certification_workload; ?>" type="number"
                                       placeholder="Tempo em Horas:" required>
                            </label>

                            <label class="label">
                                <span class="legend icon-warning">Requisito de Certificação:</span>
                                <select name="course_certification_request">
                                    <?php
                                    $Requests = [100, 90, 80, 70, 60, 50, 40, 30, 20, 10];
                                    foreach ($Requests as $RequestPercent):
                                        echo "<option " . ($RequestPercent == $course_certification_request ? "selected='selected'" : '') . " value='{$RequestPercent}'>Completar {$RequestPercent}% do Curso</option>";
                                    endforeach;
                                    ?>
                                </select>
                            </label>
                        </div>

                        <label class="label">
                            <span class="legend icon-image">Plano de Fundo (Mockup):</span>
                            <input name="course_certification_mockup" class="wc_loadimage" value="" type="file">
                        </label>

                        <div class="wc_actions" id="<?= $course_id; ?>">
                            <span style="padding: 9px 12px; margin-right: 10px !important;" rel='wc_actions'
                                  class='j_delete_action icon-cross icon-notext btn btn_red'
                                  id='<?= $course_id; ?>'></span>
                            <span style="padding: 9px 12px; margin-right: 10px !important; display: none"
                                  rel='wc_actions' callback='Courses' callback_action='course_certification_remove'
                                  class='j_delete_action_confirm icon-warning btn btn_yellow' id='<?= $course_id; ?>'>EXCLUIR AGORA!</span>

                            <a class="btn btn_blue icon-download" href="_img/ead_certification_mockup.zip"
                               title="Download Mockup" style="padding: 9px 12px; margin-right: 10px;">MOCKUP</a>
                            <button style="padding: 9px 12px;" class="btn btn_green icon-trophy">ATUALIZAR</button>
                            <img class="form_load none" style="margin-left: 10px; margin-top: 2px;"
                                 alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
                        </div>
                        <div class="clear"></div>
                    </form>
                </div>
            </article>
        <?php endif; ?>

        <article class="wc_tab_target none" id="report">
            <div class="panel_header default">
                    <span>
                        <a href="#0" class="btn btn_blue icon-file-pdf">Imprimir</a>
                    </span>
                <h2 class="icon-file-text2">Relatório</h2>
            </div>
            <div class="panel simul-reports">
                <?php
                $Read->FullRead("SELECT "
                    . "cl.*, u.user_name, u.user_lastname, u.user_id, u.user_email "
                    . "FROM " . DB_SIMUL_CLASSES . " cl "
                    . "INNER JOIN " . DB_USERS . " u ON u.user_id = cl.user_id "
                    . "WHERE simulated_id = :cs AND student_class_play IS NOT NULL AND student_class_check = 1 ORDER BY student_class_play ASC", "cs={$course_id}"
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
                                            $Note = $Ranking->getNote($student_class_id, $user_id);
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
                                                . "<a href='" . BASE . "/campus/dashboard.php?wc=simulados/correcaoadm&s=30' class='btn btn_green'>Prova</a>"
                                                . "</td>"
                                                . "</tr>";
                                        endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    </div>

    <div class="box box30">
        <div class="post_create_cover">
            <div class="upload_progress none">0%</div>
            <?php
            $PostCover = (!empty($course_cover) && file_exists("../uploads/{$course_cover}") && !is_dir("../uploads/{$course_cover}") ? "uploads/{$course_cover}" : 'admin/_img/no_image.jpg'); ?>
            <img class="post_thumb course_cover" alt="Capa" title="Capa"
                 src="../tim.php?src=<?= $PostCover; ?>&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"
                 default="../tim.php?src=<?= $PostCover; ?>&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"/>
            <div class="box_content" style="padding-bottom:1px">
                <form name="simulated_cover" class="auto_save" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="callback" value="rr_Simulated"/>
                    <input type="hidden" name="callback_action" value="filesSimulated"/>
                    <input type="hidden" name="course_id" value="<?= $SimulatedId; ?>"/>

                    <label class="label al_center">
                        <div class="input-file">
                            <label for="wc_loadimage" class="icon-camera">Escolha a imagem de Capa</label>
                            <input id='wc_loadimage' type="file" class="wc_loadimage" name="course_cover"/>
                        </div>
                    </label>
                </form>
            </div>
        </div>

        <div class="box_conf_menu no_icon" style='border-top:4px solid #e6e6e6;'>
            <a class='conf_menu wc_tab wc_active' href='#simul'><span class="icon-lab">Dados do Simulado</span></a>
            <a class='conf_menu wc_tab' href='#time'><span class="icon-clock">Controle de tempo e Arquivos</span></a>
            <a class='conf_menu wc_tab' href='#questions'><span class="icon-pencil">Questões do Simulado</span></a>
            <a class='conf_menu wc_tab' href='#bonus'><span class="icon-cart">Liberação e Bônus</span></a>
            <?php if (SIMULATED_CERTIFICATION): ?>
                <a class='conf_menu wc_tab' href='#certification'><span class="icon-trophy">Certificado</span></a>
            <?php endif; ?>
            <a class='conf_menu wc_tab' href='#report'><span class="icon-file-text2">Relatórios</span></a>
        </div>
    </div>
</div>