<?php
$AdminLevel = LEVEL_SIMULATED;
if (!APP_SIMULATED || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
    die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>ACESSO NEGADO:</b> Você não esta logado<br>ou não tem permissão para acessar essa página!</div>');
endif;

// AUTO INSTANCE OBJECT READ
if (empty($Read)): $Read = new Read; endif;
if (empty($Create)): $Create = new Create; endif;


$Reset = filter_input(INPUT_GET, 'reset', FILTER_DEFAULT) ? true : false;
if ($Reset):
    unset($_SESSION['admin']['filter']);
endif;
    
$Filter = isset($_SESSION['admin']['filter']) ? $_SESSION['admin']['filter'] : false;
require './_siswc/simulated/files/autoload.inc.php'; ?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-sort-amount-desc">Base de Questões</h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            Base
        </p>
    </div>

    <div class="dashboard_header_search">
        <a href="dashboard.php?wc=simulated/base_question" class="btn btn_green icon-redo2">Nova Questão</a>
    </div>
</header>

<div class="dashboard_content" style='padding-bottom:100px;'>
    <div class="box box30">
        <div class="panel_header default">
            <h2>Filtre questões</h2>
        </div>
        <div class="panel">
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="callback" value="rr_Simulated"/>
                <input type="hidden" name="callback_action" value="filterResult"/>

                <label class="label">
                    <span class="legend">Disciplina:</span>
                    <select name="category" class="j_filter-step1">
                        <?php
                        $Read->ExeRead(DB_SIMUL_SEGMENTS, "WHERE segment_title IS NOT NULL");
                        if (!$Read->getResult()):
                            echo "<option value='' selected disabled>Ainda não há disciplinas cadastradas</option>";
                        else:
                            echo "<option value='' selected disabled>Selecione uma disciplina</option>";
                            foreach ($Read->getResult() as $Segment):
                                echo "<option value='{$Segment['segment_id']}' " .($Filter && $Filter['category'] == $Segment['segment_id'] ? 'selected':''). ">{$Segment['segment_title']}</option>";
                            endforeach;                                        
                        endif; ?>
                    </select>
                </label>

                <label class="label">
                    <span class="legend">Assunto:</span>
                    <div class="j_filter-step2">
                        <?php
                        if ($Filter):
                            $Read->FullRead("SELECT subj_title, subj_id FROM " . DB_SIMUL_SUBJECTS . " WHERE segment_id = :id", "id={$Filter['category']}");
                            if ($Read->getResult()):
                                echo '<ul>';
                                foreach ($Read->getResult() as $Question):
                                    echo ''
                                    . "<li class='ds_inblock' style='margin:0 10px 10px 0'><label class='iCheck'>"
                                        . "<input type='checkbox' name='segment[]' value='{$Question['subj_id']}' " .(array_search($Question['subj_id'], $Filter['segment']) !== false ? 'checked' : ''). ">"
                                        . "<span> {$Question['subj_title']}</span>"
                                    . "</label></li>";
                                endforeach;
                                echo '</ul>';
                            endif;
                        endif; ?>
                    </div>
                </label>

                <div class="m_top al_center">
                    <a href="dashboard.php?wc=simulated/base_home&reset=true" class="btn btn_red icon-notext icon-redo wc_tooltip"><span>Resetar Filtro</span></a>
                    <button name="public" value="1" class="btn btn_green icon-search">FILTRAR QUESTÕES</button>
                    
                    <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
                    <div class="clear">&nbsp;</div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="box box70">
        <?php
        $getPage = filter_input(INPUT_GET, 'pg', FILTER_VALIDATE_INT);
        $Page = ($getPage ? $getPage : 1);
        $Paginator = new Pager("dashboard.php?wc=simulated/base_home&pg=", '<<', '>>', 5);
        $Paginator->ExePager($Page, 12);

        $AllQuestions = array();
        $WHERE[0] = '';
        $WHERE[1] = '';
        $WHERE[2] = '';
        if ($Filter):
            $Segments = implode(',', $Filter['segment']);
            $WHERE[0] = "INNER JOIN " . DB_SIMUL_SUBJECTS_CONN . " c ON (c.ques_id = q.ques_id AND FIND_IN_SET(c.subj_id, :subj)) ";
            $WHERE[1] = "AND q.segment_id = :s";
            $WHERE[2] = "s={$Filter['category']}&subj={$Segments}";
        endif;

        $Read->FullRead("SELECT q.* FROM " . DB_SIMUL_QUEST . " q {$WHERE[0]} WHERE q.ques_title IS NOT NULL AND q.pr_id IS NULL AND q.simulated_id IS NULL {$WHERE[1]} GROUP BY q.ques_id ORDER BY q.ques_date DESC LIMIT :limit OFFSET :offset", "{$WHERE[2]}&limit={$Paginator->getLimit()}&offset={$Paginator->getOffset()}");
        if (!$Read->getResult()):
            echo Erro("Ops, ainda não temos nenhuma questão cadastrada aqui", E_USER_NOTICE);
        else:
            echo ''
            . '<div class="panel questions j_questions" style="margin-bottom:100px">'
                . '<ul class="questions-ul">';
                    foreach ($Read->getResult() as $Question): 
                        extract($Question); ?>
                        <li class="quest">
                            <span class='j_minimize button_mini button-minimize icon-minus icon-notext' title='minimizar / expandir'></span>

                            <div class="fl_right">
                                <a class="button_mini btn btn_blue" href="dashboard.php?wc=simulated/base_question&id=<?= $ques_id ?>"><b>Gerenciar Questão</b></a>
                            </div>

                            <h1><?= $ques_title ?></h1>
                            <div class='description'><?= $ques_desc ?></div>
                                
                            <div class="question-thumb">
                                <div class="thumbs">
                                    <?php
                                    $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE question_id = :id", "id={$ques_id}");
                                    if ($Read->getResult()):
                                        echo "<span class='legend'>Imagens enviadas:</span>"
                                        . "<ul class='thumbs-list j_questionGal' id='{$ques_id}'>";
                                        foreach ($Read->getResult() as $Thumb):
                                            echo ''
                                            . "<li class='single_img' id='{$Thumb['id']}'>"
                                                . "<a rel='shadowbox[img{$Thumb['id']}]' href='" . BASE . "/uploads/{$Thumb['image']}'>"
                                                    . "<img src='../tim.php?src=uploads/{$Thumb['image']}&w=400&h=250'>"
                                                . "</a>"
                                                // . "<div class='thumb-actions'>"
                                                //     . "<input name='description' class='thumb-input j_editDescription' callback_action='optionThumbQuestionDescr' value='{$Thumb['description']}'>"
                                                //     . "<span rel='single_img' class='thumb-del icon-bin icon-notext wc_tooltip j_swal_action' callback='rr_Simulated' callback_action='simulThumbQuestionDelete' id='{$Thumb['id']}' data-confirm-text='Deletar Imagem ?'><span>Deletar imagem</span></span>"
                                                // . "</div>"
                                            . "</li>";
                                        endforeach;
                                        echo "</ul>";
                                    endif; ?>
                                </div>
                            </div>

                            <div class="question-obs">
                                <label>
                                    <span class='legend'>Observação sobre a resposta correta:</span>
                                    <div class="obs"><?= $ques_obs ?></div>
                                </label>                                        
                            </div>

                            <div class="question-options">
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
                                                . "<p class='correct'><label class='label " .($opt_correct_answer == 1 ? 'checked':''). " '></label></p>"
                                                . "<div class='description'>{$opt_content}</div>"
                                            . "</div>"
                                            // GET THUMBS
                                            . "<div class='option-gallery'>";
                                                $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE opt_id = :id", "id={$opt_id}");
                                                if ($Read->getResult()):
                                                    echo "<ul class='thumbs-list j_optionGal' id='{$opt_id}'>";
                                                    foreach ($Read->getResult() as $Thumb):
                                                        echo ''
                                                        . "<li class='single_img' id='{$Thumb['id']}'>"
                                                            . "<a rel='shadowbox[img{$Thumb['id']}]' href='" . BASE . "/uploads/{$Thumb['image']}'>"
                                                                . "<img src='../tim.php?src=uploads/{$Thumb['image']}&w=400&h=250'>"
                                                            . "</a>"
                                                            // . "<div class='thumb-actions'>"
                                                            //     . "<input name='description' class='thumb-input j_editDescription' callback_action='simulThumbQuestionDescr' value='{$Thumb['description']}'>"
                                                            //     . "<span rel='single_img' class='thumb-del icon-bin icon-notext wc_tooltip j_swal_action' callback='rr_Simulated' callback_action='optionThumbQuestionDelete' id='{$Thumb['id']}' data-confirm-text='Deletar Imagem ?'><span>Deletar imagem</span></span>"
                                                            // . "</div>"
                                                        . "</li>";
                                                    endforeach;
                                                    echo "</ul>";
                                                endif; 
                                            echo "</div>"
                                        . "</div>";
                                    endforeach;
                                endif; ?>
                            </div>
                        </li>
                    <?php endforeach;
                echo ''
                . '</ul>'
            . '</div>';

            $Paginator->ExeFullPaginator("SELECT q.* FROM " . DB_SIMUL_QUEST . " q {$WHERE[0]} WHERE q.ques_title IS NOT NULL {$WHERE[1]} GROUP BY q.ques_id ORDER BY q.ques_date DESC", "{$WHERE[2]}");
            echo $Paginator->getPaginator();
        endif; ?>
    </div>
</div>