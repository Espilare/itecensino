<?php


require '_sis/base/files/autoload.inc.php';



$Clear = filter_input(INPUT_GET, 'filter', FILTER_VALIDATE_INT);
if (isset($Clear)):
    unset($_SESSION['campus']['filter']);
endif;

$Filter = isset($_SESSION['campus']['filter']) ? $_SESSION['campus']['filter'] : false;
// var_dump($Filter);

?>

<div class="kt-subheader kt-grid__item" id="kt_subheader">
    <div class="kt-container kt-container--fluid ">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                <?= SIMULATED_QUESBASE_NAME ?> Disponíveis
            </h3>
            <span class="kt-subheader__separator kt-subheader__separator--v d-none d-sm-inline-block"></span>
            <div class="kt-subheader__group" id="kt_subheader_search">
                <span class="kt-subheader__desc" id="kt_subheader_total">
                    <?= SITE_NAME ?>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="kt-container kt-container--fluid kt-grid__item kt-grid__item--fluid">
    <div class="row pg-provas">
        <div class="col-lg-12">
            <div class="kt-portlet pg-provas--filter">
                <div class="kt-portlet__head">
                    
                    <div class="kt-portlet__head-toolbar">
                        <form action="" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="callback" value="rr_Provas"/>
                            <input type="hidden" name="callback_action" value="filterResult"/>

                            <div class="row pt-3 pb-3 mr-0">
                                <div class="col-lg-6 mb-lg-2">
                                    <div class="form-group d-flex flex-lg-nowrap row mb-2">
                                        <label class="col-lg-auto col-form-label">Modo de exibição</label>
                                        <div class="col-lg">
                                            <select name="show" class="customSelect" placeholder="Quais questões exibir ?">
                                                <option value="all" <?= (!empty($Filter['show']) && $Filter['show'] == 'all') ? 'selected' : '' ?>>Exibir todas as questões</option>
                                                <option value="nores" <?= (!empty($Filter['show']) && $Filter['show'] != 'all') ? 'selected' : '' ?>>Exibir questões não respondidas</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 mb-lg-2 pr-lg-0">
                                    <div class="form-group d-flex flex-lg-nowrap row mb-2">
                                        <label class="col-lg-auto col-form-label">Disciplina</label>
                                        <div class="col-lg">
                                            <select name="category" class="customSelect j_filter-step1" placeholder="Disciplina">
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
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg">
                                    <div class="form-group d-flex flex-lg-nowrap row mb-0">
                                        <label class="col-lg-auto col-form-label">Assunto</label>
                                        <div class="col-lg">
                                            <select name="segment[]" class="customSelect j_filter-step2" placeholder="Disciplina" multiple="multiple">
                                                <?php
                                                if ($Filter):
                                                    $Read->FullRead("SELECT subj_title, subj_id FROM " . DB_SIMUL_SUBJECTS . " WHERE segment_id = :id", "id={$Filter['category']}");
                                                    if ($Read->getResult()):
                                                        foreach ($Read->getResult() as $Question):
                                                            echo "<option value='{$Question['subj_id']}' " .(array_search($Question['subj_id'], $Filter['segment']) !== false ? 'selected' : ''). ">{$Question['subj_title']}</option>";
                                                        endforeach;
                                                    endif;
                                                else:
                                                    echo '<option value="null" disabled>Selecione a disciplina antes!</option>';
                                                endif; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-auto pr-lg-0">
                                    <button class="btn btn-success"><i class="fas fa-search"></i> Filtrar</button>
                                    <?php
                                    if ($Filter):
                                        echo '<a class="btn btn-icon btn-danger" data-toggle="tooltip" title="Limpar" href="dashboard.php?wc=base/home&filter=clear"><i class="flaticon-refresh"></i></a>';
                                    endif; ?>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12 mt-2">
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <span class="kt-portlet__head-icon">
                            <i class="flaticon2-calendar-5"></i>
                        </span>
                        <h3 class="kt-portlet__head-title">
                            Lista de <?= SIMULATED_QUESBASE_NAME ?>
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <?php
                    $getPage = filter_input(INPUT_GET, 'pg', FILTER_VALIDATE_INT);
                    $Page = ($getPage ? $getPage : 1);
                    $Paginator = new Pager("dashboard.php?wc=base/home&pg=", '<<', '>>', 5);
                    $Paginator->ExePager($Page, 14);

                    $AllQuestions = array();
                    $WHERE[0] = '';
                    $WHERE[1] = '';
                    $WHERE[2] = '';
                    if ($Filter):
                        $Segments = implode(',', $Filter['segment']);

                        $WHERE[0] = ''
                        . "INNER JOIN " . DB_SIMUL_SUBJECTS_CONN . " c ON (c.ques_id = q.ques_id AND FIND_IN_SET(c.subj_id, :subj)) "
                        . ($Filter['show'] != 'all' ? "LEFT JOIN " . DB_SIMUL_QUEST_RESPONSES . " re ON (re.user_id = :us AND re.ques_id = q.ques_id) " : '');
                        $WHERE[1] = "AND q.segment_id = :s" . ($Filter['show'] != 'all' ? " AND re.res_id IS NULL " : '');
                        $WHERE[2] = "s={$Filter['category']}&subj={$Segments}" . ($Filter['show'] != 'all' ? "&us={$_SESSION['userLogin']['user_id']}" : '');
                    endif;

                    $Read->FullRead("SELECT "
                        . "q.*, s.segment_title "
                        . "FROM " . DB_SIMUL_QUEST . " q {$WHERE[0]} "
                        . "INNER JOIN " . DB_SIMUL_SEGMENTS . " s ON s.segment_id = q.segment_id "
                        . "WHERE q.ques_title IS NOT NULL AND q.ques_status = 1 AND q.pr_id IS NULL AND q.simulated_id IS NULL {$WHERE[1]} GROUP BY q.ques_id ORDER BY q.ques_date DESC LIMIT :limit OFFSET :offset", "{$WHERE[2]}&limit={$Paginator->getLimit()}&offset={$Paginator->getOffset()}"
                    );

                    if (!$Read->getResult()):
                        $Paginator->ExeFullPaginator("SELECT "
                            . "q.*, s.segment_title "
                            . "FROM " . DB_SIMUL_QUEST . " q {$WHERE[0]} "
                            . "INNER JOIN " . DB_SIMUL_SEGMENTS . " s ON s.segment_id = q.segment_id "
                            . "WHERE q.ques_title IS NOT NULL AND q.pr_id IS NULL AND q.simulated_id IS NULL {$WHERE[1]} GROUP BY q.ques_id ORDER BY q.ques_date DESC", "{$WHERE[2]}"
                        );
                        $Pagination = str_replace(
                            ['<ul class="paginator">', '<li><span class="active">'], ['<ul class="kt-pagination__links mt-5 mb-4 w-100">', '<li class="kt-pagination__link--active"><span>'], $Paginator->getPaginator()
                        );
                        echo Erro(($getPage > 1 ? "Não há mais questões para exibir" : "Ops, ainda não temos nenhuma questão cadastrada aqui"), E_USER_NOTICE);
                        echo "<div class='kt-pagination kt-pagination--info'>{$Pagination}</div>";
                    else:
                        $Count = $Paginator->getOffset() + 1;
                        foreach ($Read->getResult() as $Questions):
                            extract($Questions);

                            // RESPONSE
                            $Read->ExeRead(DB_SIMUL_QUEST_RESPONSES, "WHERE user_id = :us AND ques_id = :q", "q={$ques_id}&us={$_SESSION['userLogin']['user_id']}");
                            $Result = $Read->getResult() ? $Read->getResult()[0] : false; 
                            
                            // ASSUNTOS RELACIONADOS
                            $Read->FullRead("SELECT "
                                . "s.subj_title "
                                . "FROM " . DB_SIMUL_SUBJECTS_CONN . " conn "
                                . "LEFT JOIN " . DB_SIMUL_SUBJECTS . " s ON s.subj_id = conn.subj_id "
                                . "WHERE conn.ques_id = :q", "q={$ques_id}"
                            );
                            $Subjects = $Read->getResult(); ?>

                            <div class="proof mb-4" id="q-<?= $ques_id ?>">
                                <div class="row d-flex align-items-stretch">
                                    <div class="col-md-8 pr-0 position-relative">
                                        <div class="proof-number pr-4"><b><?= $Count ?></b> Questão #<?= str_pad($ques_id, 4, '0', STR_PAD_LEFT) ?> <span class="pl-3 pr-3">&bull;</span> <?= $segment_title ?></div>
                                        <div class="proof-question <?= $Result ? ($Result['res_status'] == 1 ? 'winner':'lose') : '' ?> j_result p-4">
                                            <h1 class="title"><?= $ques_title ?></h1>
                                            <div class="description"><?= $ques_desc ?></div>
                                                                    
                                            <form action="" method="post" enctype="multipart/form-data">
                                                <input type="hidden" name="callback" value="rr_Provas"/>
                                                <input type="hidden" name="callback_action" value="questionMark"/>
                                                <input type="hidden" name="question" value="<?= $ques_id ?>"/>

                                                <ul class="options p-0">
                                                    <?php
                                                    $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$ques_id}");
                                                    if (!$Read->getResult()):
                                                        echo Erro("Adicione as opções à essa questão!", E_USER_NOTICE);
                                                    else:
                                                        $C=1;
                                                        $Options = range('A', 'Z');
                                                        foreach ($Read->getResult() as $Opt):
                                                            $Option = $Options[($C - 1)];

                                                            if (!empty($Result) && $Result['opt_id'] == $Opt['opt_id']):
                                                                $Checked = true;
                                                            else:
                                                                $Checked = false;
                                                            endif;

                                                            if ($Opt['opt_correct_answer'] == 1):
                                                                $CorrAnswer = $Opt;
                                                                $CorrAnswer['option'] = $Option;
                                                            endif;

                                                            echo ''
                                                            . "<li class='row mb-4 d-flex align-items-center " .($Checked ? 'checked' : ''). "'>"
                                                                . "<div class='col-auto'>"
                                                                    . "<input id='q{$ques_id}-{$Option}' type='radio' name='response' value='{$Opt['opt_id']}'>"
                                                                    . "<label for='q{$ques_id}-{$Option}' class='checkme'>{$Option}</label>"
                                                                . "</div>"
                                                                . "<div class='col'>"
                                                                    . "<div class='question'>{$Opt['opt_content']}</div>"
                                                                . "</div>"
                                                            . "</li>";
                                                            $C++;
                                                        endforeach;
                                                    endif; ?>
                                                </ul>
                                            </form>

                                            <div class="j_ques-result">
                                                <?php
                                                if (!empty($Result)):
                                                    if ($Result['res_status'] == 1):
                                                        echo ''
                                                        . "<div class='result winner p-4'>"
                                                            . "<h2><i class='flaticon2-laptop'></i> PARABÉNS VOCÊ ACERTOU</h2>"
                                                            . $ques_obs
                                                        . "</div>";
                                                    else:
                                                        echo ''
                                                        . "<div class='result lose p-4'>"
                                                            . "<h2><i class='flaticon2-exclamation'></i> VOCÊ ERROU</h2>{$ques_obs}"
                                                            . "<span>Resposta certa</span>"
                                                            . "<div class='options'>"
                                                                . "<div class='row mb-0 d-flex align-items-center'>"
                                                                    . "<div class='col-auto'>"
                                                                        . "<label class='checkme'>{$CorrAnswer['option']}</label>"
                                                                    . "</div>"
                                                                    . "<div class='col pl-0'>"
                                                                        . "<div class='question'>{$CorrAnswer['opt_content']}</div>"
                                                                    . "</div>"
                                                                . "</div>"
                                                            . "</div>"
                                                        . "</div>";
                                                    endif;
                                                endif; ?>
                                            </div>
                                        </div>
                                        <div class="proff-footer">
                                            <div class="row d-flex align-items-center p-4">
                                                <div class="col">
                                                    <div class="row">
                                                        <div class="col-auto">
                                                            <a href="#0" class="brand j_ajaxModal" callback="rr_Provas" callback_action="questionCommentsModal" callback_id="<?= $ques_id ?>"><i class="flaticon2-group"></i> Comentários</a>
                                                        </div>
                                                        <div class="col-auto">
                                                            <a href="#0" class="brand ml-3 j_ajaxModal" callback="rr_Provas" callback_action="questionStats" callback_id="<?= $ques_id ?>"><i class="flaticon2-pie-chart-4"></i> Estatísticas</a>
                                                        </div>
                                                        <div class="col-auto">
                                                            <a href="#0" class="brand ml-3 j_ajaxModal" callback="rr_Provas" callback_action="questionErrorModal" callback_id="<?= $ques_id ?>"><i class="flaticon2-speaker"></i> Notificar Erro</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <button class="btn btn-success j_response"><b>RESPONDER</b></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 pl-0">
                                        <div class="proof-details p-4">
                                            <span>ANO</span>
                                            <p><?= $ques_base_year ?></p>

                                            <span>BANCA ORGANIZADORA</span>
                                            <p><?= $ques_base_examining_board ?></p>

                                            <span>ÓRGÃO</span>
                                            <p><?= $ques_base_examining_authority ?></p>

                                            <span>PROVA REFERÊNCIA</span>
                                            <p><?= $ques_base_proof ?></p>

                                            <hr>
                                            <span>ASSUNTOS RELACIONADOS</span>

                                            <ul class="pl-4">
                                                <?php
                                                foreach ($Subjects as $Data):
                                                    echo "<li>{$Data['subj_title']}</li>";
                                                endforeach; ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                            $Count++;
                        endforeach;

                        $Paginator->ExeFullPaginator("SELECT "
                            . "q.*, s.segment_title "
                            . "FROM " . DB_SIMUL_QUEST . " q {$WHERE[0]} "
                            . "INNER JOIN " . DB_SIMUL_SEGMENTS . " s ON s.segment_id = q.segment_id "
                            . "WHERE q.ques_title IS NOT NULL AND q.pr_id IS NULL AND q.simulated_id IS NULL {$WHERE[1]} GROUP BY q.ques_id ORDER BY q.ques_date DESC", "{$WHERE[2]}"
                        );
                        $Pagination = str_replace(
                            ['<ul class="paginator">', '<li><span class="active">'], ['<ul class="kt-pagination__links mt-5 mb-4 w-100">', '<li class="kt-pagination__link--active"><span>'], $Paginator->getPaginator()
                        );
                        echo "<div class='kt-pagination kt-pagination--info'>{$Pagination}</div>";
                    endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
