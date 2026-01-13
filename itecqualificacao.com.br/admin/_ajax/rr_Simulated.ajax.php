<?php

session_start();
require '../../_app/Config.inc.php';
$NivelAcess = LEVEL_SIMULATED;

if (empty($_SESSION['userLogin']) || empty($_SESSION['userLogin']['user_level']) || $_SESSION['userLogin']['user_level'] < $NivelAcess):
    $jSON['trigger'] = AjaxErro('<b class="icon-warning">OPPSSS:</b> Você não tem permissão para essa ação ou não está logado como administrador!', E_USER_ERROR);
    echo json_encode($jSON);
    die;
endif;

//DEFINE O CALLBACK E RECUPERA O POST
$jSON = null;
$CallBack = 'rr_Simulated';
$PostData = filter_input_array(INPUT_POST, FILTER_DEFAULT);

if (empty($Read)): $Read = new Read; endif;
if (empty($Create)): $Create = new Create; endif;
if (empty($Update)): $Update = new Update; endif;
if (empty($Delete)): $Delete = new Delete; endif;
$Upload = new Upload('../../uploads/');


if (empty($PostData)):
    $Search = filter_input(INPUT_GET, 'term', FILTER_DEFAULT);
    $SetCategory = filter_input(INPUT_GET, 'loadSegment', FILTER_DEFAULT);
    $Category = !empty($_SESSION['simulateds']['admin']['segment_id']) ? $_SESSION['simulateds']['admin']['segment_id'] : null;

    if (!empty($Search) && !empty($Category)):
        $Read->FullRead("SELECT DISTINCT subj_title FROM " . DB_SIMUL_SUBJECTS . " WHERE subj_title LIKE '%' :tag '%' AND segment_id = :cat", "tag={$Search}&cat={$Category}");
        if ($Read->getResult()):
            $jSON = array();
            foreach ($Read->getResult() as $Data):
                $jSON[] = $Data['subj_title'];
            endforeach;
        else:
            return;
        endif;
    elseif (!empty($SetCategory)):
        $_SESSION['simulateds']['admin']['segment_id'] = $SetCategory;
    else:
        return;
    endif;
else:
    //VALIDA AÇÃO
    if ($PostData && $PostData['callback_action'] && $PostData['callback'] == $CallBack):
        //PREPARA OS DADOS
        $Case = $PostData['callback_action'];
        unset($PostData['callback'], $PostData['callback_action']);


        //SELECIONA AÇÃO
        switch ($Case):

            // -------------------
            // AÇÕES DE PROVAS EAD
            // -------------------
            case 'proofNewModal': // ok 
                $course_id = $PostData['id'];
                $Content = ''
                    . '<div class="j_models">'
                    . "<div class='label_50 m_top'>"
                    . "<label class='label'><a style='display:block' href='dashboard.php?wc=simulated/proof_create&course={$course_id}' class='btn btn_blue icon-file-empty'>Prova em branco</a></label>"
                    . "<label class='label'><a style='display:block' href='#0' id='{$course_id}' class='btn btn_blue icon-copy j_ajaxModal' callback_id='{$course_id}' callback='rr_Simulated' callback_action='proofGetModels'>Reaproveirar Prova</a></label>"
                    . "</div><div class='clear'></div>"
                    . '</div>';
                $jSON['modal'] = [
                    'icon' => '',
                    'title' => 'Adicionar Prova',
                    'content' => $Content,
                    'footer' => "<div style='text-align:center'><a class='j_ajaxModalClose'>Cancelar</a></div>"
                ];
                break;

            case 'proofGetModels':
                $Course = $PostData['id'];
                $NoProofs = true;
                unset($PostData);

                $Content = '<div class="modal-couses--list">';
                $Read->FullRead("SELECT c.* FROM " . DB_EAD_COURSES . " c WHERE course_status = :st ORDER BY c.course_order ASC", "st=1");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Oops, ainda não há cursos ativos no sistema! Adicione cursos ou ative-os para continuar!", E_USER_ERROR);
                else:
                    // LISTA DE CURSOS
                    foreach ($Read->getResult() as $CS):
                        extract($CS);
                        $CourseProofs = '';

                        $Read->FullRead("SELECT COUNT(class_id) AS ClassCount, SUM(class_time) AS ClassTime FROM " . DB_EAD_CLASSES . " WHERE module_id IN(SELECT module_id FROM " . DB_EAD_MODULES . " WHERE course_id = :cs)", "cs={$course_id}");
                        $ClassCount = $Read->getResult()[0]['ClassCount'];

                        $Read->ExeRead(DB_EAD_MODULES, "WHERE course_id = :id ORDER BY module_order ASC", "id={$course_id}");
                        $CourseProofs .= "<h2 class='course--title m_top'>{$course_title}</h2>";

                        // LISTA DE MÓDULOS
                        if ($Read->getResult()):
                            foreach ($Read->getResult() as $Module):
                                extract($Module);

                                $Read->ExeRead(DB_SIMUL_PROOFS, "WHERE module_id = :id", "id={$module_id}");
                                if ($Read->getResult()):
                                    foreach ($Read->getResult() as $Simul):
                                        extract($Simul);

                                        // COUNT OPTIONS
                                        $Read->FullRead("SELECT COUNT(ques_id) AS OptionsCount FROM " . DB_SIMUL_QUEST . " WHERE pr_id = :id", "id={$pr_id}");
                                        $OptionsCount = $Read->getResult()[0]['OptionsCount'];

                                        // COUNT TIME
                                        if (!empty($pr_timer)):
                                            $Horas = floor($pr_timer / 60);
                                            $Minutos = $pr_timer % 60;
                                            $CourseTime = $Horas . " hora" . ($Horas != 1 ? 's' : '') . ' e ' . $Minutos . ($Minutos != 1 ? ' minutos' : 'minuto');
                                        else:
                                            $CourseTime = "não informado";
                                        endif;

                                        if ($OptionsCount >= 1):
                                            $CourseProofs .= ''
                                                . '<section class="course--item">'
                                                . "<h2 class='test--title'><span>Módulo</span> &bull; {$module_title}</h2>"
                                                . "<div class='course--description'>" . (Check::Words($pr_desc, 20)) . "</div>"
                                                . '<div class="label_50">'
                                                . "<div class='label'>Tempo de prova: {$CourseTime}</div>"
                                                . "<div class='label'>Total de questões: {$OptionsCount}</div>"
                                                . '</div><div class="clear"></div>'
                                                . "<a href='#0' class='btn btn_green btn_small j_swal_action' data-confirm-text='Selecionar Modelo ?' data-confirm-message='Ao confirmar, a prova será utilizada como modelo para criação de uma nova prova (imagens não serão copiadas)!<br/> Quer mesmo continuar ?' callback='rr_Simulated' callback_action='proofFromModel' id='{$Course}-{$pr_id}'>Selecionar como modelo</a>"
                                                . '</section>';
                                            $NoProofs = false;
                                        else:
                                            $CourseProofs .= ''
                                                . '<section class="course--item">'
                                                . "<h2 class='test--title'>Nenhuma prova neste curso</h2>"
                                                . '</section>';
                                        endif;
                                    endforeach;
                                endif;
                            endforeach;
                        endif;

                        // OBTEM A PROVA GERAL
                        $Read->ExeRead(DB_SIMUL_PROOFS, "WHERE course_id = :id AND module_id IS NULL", "id={$course_id}");
                        if ($Read->getResult()):
                            extract($Read->getResult()[0]);

                            // COUNT TIME
                            if (!empty($pr_timer)):
                                $Horas = floor($pr_timer / 60);
                                $Minutos = $pr_timer % 60;
                                $CourseTime = $Horas . " hora" . ($Horas != 1 ? 's' : '') . ' e ' . $Minutos . ($Minutos != 1 ? ' minutos' : 'minuto');
                            else:
                                $CourseTime = "não informado";
                            endif;

                            // COUNT OPTIONS
                            $Read->FullRead("SELECT COUNT(ques_id) AS OptionsCount FROM " . DB_SIMUL_QUEST . " WHERE pr_id = :id", "id={$pr_id}");
                            $OptionsCount = $Read->getResult()[0]['OptionsCount'];

                            if ($OptionsCount >= 1):
                                $CourseProofs .= ''
                                    . '<section class="course--item">'
                                    . "<h2 class='test--title'><span>Prova Geral</span> &bull; {$course_title}</h2>"
                                    . "<div class='course--description'>" . (Check::Words($pr_desc, 20)) . "</div>"
                                    . '<div class="label_50">'
                                    . "<div class='label'>Tempo de prova: {$CourseTime}</div>"
                                    . "<div class='label'>Total de questões: {$OptionsCount}</div>"
                                    . '</div><div class="clear"></div>'
                                    . "<a href='#0' class='btn btn_green btn_small j_swal_action' data-confirm-text='Selecionar Modelo ?' data-confirm-message='Ao confirmar, a prova será utilizada como modelo para criação de uma nova prova (imagens não serão copiadas)!<br/> Quer mesmo continuar ?' callback='rr_Simulated' callback_action='proofFromModel' id='{$Course}-{$Simul['pr_id']}'>Selecionar como modelo</a>"
                                    . '</section>';
                                $NoProofs = false;
                            endif;
                        endif;

                        if (!$NoProofs):
                            $Content .= $CourseProofs;
                        endif;
                    endforeach;
                endif;
                $Content .= '</div> <p><small>Somente provas ativas e que possuem no mínimo uma questão são aptas para usar como modelo. Sempre alimente a prova com questões caso ela não esteja aparecendo na lista acima!</small></p>';

                if ($NoProofs):
                    $jSON['trigger'] = AjaxErro("<b class='icon-info'>Oops</b>! No momento não há provas aptas para serem utilizadas como modelo! Para usar uma prova como modelo ela deve ter no mínimo uma questão cadastrada!", E_USER_ERROR);
                else:
                    $jSON['divcontent'] = ['.j_models' => $Content];
                endif;
                break;

            case 'proofFromModel': // ok 
                $Data = explode('-', $PostData['id']);
                $Course = $Data[0];
                $Proof = $Data[1];
                unset($PostData);

                $Read->ExeRead(DB_SIMUL_PROOFS, "WHERE pr_id = :id", "id={$Proof}");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("<b class='icon-info'>Oops</b>! Algo deu errado!<br/>A prova que você escolheu para ser usada como modelo não foi encontrada no sistema! Atualize a tela e tente novamente!", E_USER_ERROR);
                else:
                    $NewProof = $Read->getResult()[0];
                    unset($NewProof['pr_id']);
                    $NewProof['pr_pdf'] = null;
                    $NewProof['pr_created'] = date('Y-m-d H:i:s');
                    $NewProof['pr_author'] = $_SESSION['userLogin']['user_id'];
                    $NewProof['pr_status'] = 0;
                    $NewProof['course_id'] = $Course;
                    $NewProof['module_id'] = null;

                    $Create->ExeCreate(DB_SIMUL_PROOFS, $NewProof);
                    $NewProofID = $Create->getResult();
                    if ($NewProofID):
                        $Read->ExeRead(DB_SIMUL_QUEST, "WHERE pr_id = :id ORDER BY ques_id ASC", "id={$Proof}");
                        if ($Read->getResult()):
                            $COUNT = 1;

                            // Cadastra as perguntas
                            foreach ($Read->getResult() as $Quests):
                                $NewProofQuest = $Quests['ques_id'];
                                unset($Quests['ques_id']);
                                $Quests['pr_id'] = $NewProofID;
                                $Quests['ques_date'] = date('Y-m-d H:i:s');

                                $Create->ExeCreate(DB_SIMUL_QUEST, $Quests);
                                $QuestionID = $Create->getResult();
                                if ($QuestionID):

                                    // Cadastra as opções
                                    $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$NewProofQuest}");
                                    if ($Read->getResult()):
                                        $NewProofQuest = array();
                                        foreach ($Read->getResult() as $Options):
                                            unset($Options['opt_id']);
                                            $Options['ques_id'] = $QuestionID;

                                            $NewProofQuest[] = $Options;
                                        endforeach;
                                        $Create->ExeCreateMulti(DB_SIMUL_QUEST_OPT, $NewProofQuest);
                                    endif;
                                endif;
                            endforeach;
                        endif;
                    endif;

                    $jSON['success'] = "Prova copiada com sucesso! Redirecionando ...";
                    $jSON['redirect'] = "dashboard.php?wc=simulated/proof_create&id={$NewProofID}";
                endif;
                break;

            case 'proofManager':
                $ProofID = $PostData['pr_id'];
                unset($PostData['pr_id']);

                $Read->ExeRead(DB_SIMUL_PROOFS, "WHERE pr_id = :pr", "pr={$ProofID}");
                $ThisProof = $Read->getResult()[0];

                if (empty($PostData['module_id'])):
                    $Read->ExeRead(DB_SIMUL_PROOFS, "WHERE pr_id != :s AND course_id = :c AND module_id IS NULL", "s={$ProofID}&c={$PostData['course_id']}");
                    if ($Read->getResult()):
                        $jSON['trigger'] = AjaxErro("Oops {$_SESSION['userLogin']['user_name']}! É obrigatório selecionar um módulo para vincular essa prova!<br><br><small>Motivo: já consta no sistema uma Prova Geral para este curso!</small>", E_USER_ERROR);
                        echo json_encode($jSON);
                        return;
                    endif;
                elseif (!empty($PostData['module_id'])):
                    $Read->ExeRead(DB_SIMUL_PROOFS, "WHERE pr_id != :s AND module_id = :m ", "s={$ProofID}&m={$PostData['module_id']}");
                    if ($Read->getResult()):
                        $jSON['trigger'] = AjaxErro("Oops {$_SESSION['userLogin']['user_name']}! Selecione outro módulo para vincular essa prova!<br><br><small>Motivo: já consta no sistema uma Prova vinculada à este módulo! Só é permitido uma prova por módulo!</small>", E_USER_ERROR);
                        echo json_encode($jSON);
                        return;
                    endif;
                endif;

                if (empty($PostData['course_id'])):
                    $jSON['trigger'] = AjaxErro("Oops {$_SESSION['userLogin']['user_name']}! Selecione um curso para vincular essa prova!", E_USER_ERROR);
                    echo json_encode($jSON);
                    return;
                elseif (empty($PostData['pr_type']) || $PostData['pr_type'] == ''):
                    $jSON['trigger'] = AjaxErro("Oops {$_SESSION['userLogin']['user_name']}! Selecione o tipo (matriz) da prova!<br/><br/>Ela serve para calcular a nota final da prova</small>", E_USER_ERROR);
                    echo json_encode($jSON);
                    return;
                endif;

                $PostData['pr_status'] = !empty($PostData['pr_status']) ? 1 : 0;
                $PostData['pr_name'] = Check::Name($PostData['pr_title']);

                $Update->ExeUpdate(DB_SIMUL_PROOFS, $PostData, "WHERE pr_id = :simulated", "simulated={$ProofID}");
                $jSON['trigger'] = (!empty($jSON['trigger']) ? $jSON['trigger'] : AjaxErro("<b>Sucesso:</b> Os dados gerais da prova foram atualizados!"));
                break;

            case 'proofGetModules': // ok 
                $Read->ExeRead(DB_EAD_MODULES, "WHERE course_id = :id", "id={$PostData['id']}");
                if (!$Read->getResult()):
                    $Modules = '<select name="module_id"><option disabled selected value="">Este curso não possui módulos</option></select>';
                else:
                    $Modules = '<select name="module_id"><option value="" selected>Nenhum Módulo (prova geral)</option>';
                    foreach ($Read->getResult() as $Module):
                        $Modules .= "<option value='{$Module['module_id']}'>{$Module['module_title']}</option>";
                    endforeach;
                    $Modules .= '</select>';
                endif;
                $jSON['content']['.j_modules'] = $Modules;
                break;

            case 'proofMaterial': // ok 
                $ProofID = $PostData['pr_id'];
                unset($PostData['pr_id']);

                $Read->ExeRead(DB_SIMUL_PROOFS, "WHERE pr_id = :pr", "pr={$ProofID}");
                $ThisProof = $Read->getResult()[0];

                // Send PDF
                if (!empty($_FILES['pr_pdf'])):
                    $File = $_FILES['pr_pdf'];

                    if ($ThisProof['pr_pdf'] && file_exists("../../uploads/{$ThisProof['pr_pdf']}") && !is_dir("../../uploads/{$ThisProof['pr_pdf']}")):
                        unlink("../../uploads/{$ThisProof['pr_pdf']}");
                    endif;

                    $Upload = new Upload('../../uploads/');
                    $Upload->File($File, (!empty($ThisProof['pr_title']) ? Check::Name($ThisProof['pr_title']) : '') . '-' . time(), 'materials', 5);

                    if ($Upload->getResult()):
                        $PostData['pr_pdf'] = $Upload->getResult();
                        $jSON['trigger'] = AjaxErro("Material de apoio atualizado!");
                        $jSON['divcontent'] = ['.j_filePDF' =>
                            '<div class="input-file mini" style="width: calc(100% - 90px);">'
                            . '<label for="pdf" class="icon-file-pdf">Clique para alterar o .pdf</label>'
                            . "<input id='pdf' type='file' name='pr_pdf' value='{$PostData['pr_pdf']}'/>"
                            . '</div>'
                            . "<a href='" . BASE . "/uploads/{$PostData['pr_pdf']}' target='_blank' class='btn btn-file btn_green icon-file-pdf icon-notext wc_tooltip'><span>Ver .pdf</span></a> "
                            . "<a href='javascript:void(0)' class='icon-bin btn-file btn btn_red wc_tooltip icon-notext j_swal_action' callback='rr_Simulated' callback_action='deleteProofPDF' id='{$ProofID}' data-confirm-text='Deletar Material ?'><span>Deletar .pdf</span></a>"
                        ];
                    else:
                        $jSON['trigger'] = AjaxErro("<b class='icon-file-pdf'>ERRO AO ENVIAR MATERIAL:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione um arquivo no formato PDF para enviar como material de apoio!", E_USER_ERROR);
                        echo json_encode($jSON);
                        return;
                    endif;
                else:
                    unset($PostData['pr_pdf']);
                endif;

                $Update->ExeUpdate(DB_SIMUL_PROOFS, $PostData, "WHERE pr_id = :pr", "pr={$ProofID}");
                $jSON['trigger'] = !empty($jSON['trigger']) ? $jSON['trigger'] : AjaxErro("Prova atualizada!");
                break;

            case 'deleteProofPDF': // ok 
                $Read->ExeRead(DB_SIMUL_PROOFS, "WHERE pr_id = :pro", "pro={$PostData['id']}");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Não foi possível deletar o arquivo .pdf pois não encontramos a prova! Atualize a tela e tente novamente!", E_USER_ERROR);
                else:
                    $ThisProof = $Read->getResult()[0];

                    if (file_exists("../../uploads/{$ThisProof['pr_pdf']}") && !is_dir("../../uploads/{$ThisProof['pr_pdf']}")):
                        unlink("../../uploads/{$ThisProof['pr_pdf']}");

                        $Update->ExeUpdate(DB_SIMUL_PROOFS, ['pr_pdf' => null], "WHERE pr_id = :pro", "pro={$PostData['id']}");
                        $jSON['trigger'] = AjaxErro("Material .pdf deletado com sucesso!");
                        $jSON['redirect'] = "dashboard.php?wc=simulated/proof_create&id={$PostData['id']}&t=" . strtotime(date("H:i:s")) . '#time';
                    endif;
                endif;
                break;

            case 'proofManagerTime':
                $ProofID = $PostData['pr_id'];
                unset($PostData['pr_id']);

                $Read->ExeRead(DB_SIMUL_PROOFS, "WHERE pr_id = :pr", "pr={$ProofID}");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Não foi possível identificar a prova!", E_USER_ERROR);
                else:
                    if ($PostData['pr_timer_type'] == '1' && empty($PostData['pr_timer'])):
                        $jSON['trigger'] = AjaxErro("O campo TEMPO MÁXIMO DE PROVA é obrigatório!", E_USER_ERROR);
                        echo json_encode($jSON);
                        return;
                    elseif ($PostData['pr_timer_type'] == '2' && (empty($PostData['pr_timer_datein']) || empty($PostData['pr_timer_dateout']))):
                        $jSON['trigger'] = AjaxErro("Os campos de Data / Hora de início e fim são obrigatórios!", E_USER_ERROR);
                        echo json_encode($jSON);
                        return;
                    endif;

                    if ($PostData['pr_timer_type'] == 1):
                        $Hora = explode(":", $PostData['pr_timer']);
                        $Minutos = $Hora[0];
                        $Minutos = $Minutos * 60;
                        $Minutos = $Minutos + $Hora[1];
                        $PostData['pr_timer'] = $Minutos;
                    else:
                        $PostData['pr_timer'] = null;
                    endif;

                    $PostData['pr_timer_datein'] = $PostData['pr_timer_type'] == 2 ? Check::Data($PostData['pr_timer_datein']) : null;
                    $PostData['pr_timer_dateout'] = $PostData['pr_timer_type'] == 2 ? Check::Data($PostData['pr_timer_dateout']) : null;

                    $Update->ExeUpdate(DB_SIMUL_PROOFS, $PostData, "WHERE pr_id = :course", "course={$ProofID}");
                    $jSON['trigger'] = AjaxErro("Controle de tempo do simulado atualizado!");
                endif;
                break;


            case 'proofDelete': // ok 
                $Proof = $PostData['id'];
                unset($PostData);

                $Read->FullRead("SELECT "
                    . "c.pr_id, c.pr_pdf, c.course_id, "
                    . "(SELECT COUNT(proof_id) FROM " . DB_SIMUL_PROOF . " WHERE proof_question = q.ques_id) AS Proofs "
                    . "FROM " . DB_SIMUL_PROOFS . " c "
                    . "LEFT JOIN " . DB_SIMUL_QUEST . " q ON q.pr_id = c.pr_id "
                    . "WHERE c.pr_id = :id GROUP BY c.pr_id", "id={$Proof}"
                );
                $Data = $Read->getResult()[0];

                // VERIFICA SE JÁ TIVERAM PROVAS FEITAS (por causa das notas)
                if ($Data['Proofs'] >= 1):
                    $jSON['error'] = "Oops, não é possível deletar uma prova quando seus alunos já obteram a nota a partir da prova!";
                else:
                    // DELETA PDF DA PROVA 
                    $ThisPDF = $Data['pr_pdf'];
                    if ($ThisPDF && file_exists("../../uploads/{$ThisPDF}") && !is_dir("../../uploads/{$ThisPDF}")):
                        unlink("../../uploads/{$ThisPDF}");
                    endif;

                    // DELETAR IMAGEM DAS QUESTÕES
                    $Read->FullRead("SELECT ques_id FROM " . DB_SIMUL_QUEST . " WHERE pr_id = :id", "id={$Proof}");
                    if ($Read->getResult()):
                        foreach ($Read->getResult() as $Ques):
                            $Read->FullRead("SELECT id, image FROM " . DB_SIMUL_QUEST_GALLERY . " WHERE question_id = :id", "id={$Ques['ques_id']}");
                            if ($Read->getResult()):
                                foreach ($Read->getResult() as $Image):
                                    $ThisImage = $Image['image'];
                                    if ($ThisImage && file_exists("../../uploads/{$ThisImage}") && !is_dir("../../uploads/{$ThisImage}")):
                                        unlink("../../uploads/{$ThisImage}");
                                    endif;
                                    $Delete->ExeDelete(DB_SIMUL_QUEST_GALLERY, "WHERE id = :id", "id={$Image['id']}");
                                endforeach;
                            endif;

                            // DELETAR IMAGENS DAS OPÇÕES
                            $Read->FullRead("SELECT opt_id FROM " . DB_SIMUL_QUEST_OPT . " WHERE ques_id = :id", "id={$Ques['ques_id']}");
                            if ($Read->getResult()):
                                foreach ($Read->getResult() as $Opt):
                                    $Read->FullRead("SELECT id, image FROM " . DB_SIMUL_QUEST_GALLERY . " WHERE opt_id = :id", "id={$Opt['opt_id']}");
                                    if ($Read->getResult()):
                                        foreach ($Read->getResult() as $Quest):
                                            $ThisImage = $Quest['image'];
                                            if ($ThisImage && file_exists("../../uploads/{$ThisImage}") && !is_dir("../../uploads/{$ThisImage}")):
                                                unlink("../../uploads/{$ThisImage}");
                                            endif;
                                            $Delete->ExeDelete(DB_SIMUL_QUEST_GALLERY, "WHERE id = :id", "id={$Quest['id']}");
                                        endforeach;
                                    endif;

                                    // DELETA AS OPÇÕES
                                    $Delete->ExeDelete(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id", "id={$Ques['ques_id']}");
                                endforeach;
                            endif;
                        endforeach;
                    endif;

                    $Delete->ExeDelete(DB_SIMUL_QUEST, "WHERE pr_id = :id", "id={$Proof}");
                    $Delete->ExeDelete(DB_SIMUL_PROOFS, "WHERE pr_id = :id", "id={$Proof}");

                    if ($Delete->getResult()):
                        $jSON['success'] = 'Prova deletada com sucesso! Redirecionando...';
                        $jSON['redirect'] = "dashboard.php?wc=teach/courses_create&id={$Data['course_id']}#simulated";
                    endif;
                endif;
                break;


            // ---------------
            // AÇÕES SIMULADOS
            // ---------------
            case 'deleteSimulated': // ok 
                $Course = $PostData['id'];
                unset($PostData);

                $Read->FullRead("SELECT "
                    . "c.course_id, c.course_cover, c.course_pdf, "
                    . "(SELECT COUNT(i.id) FROM " . DB_SIMUL_ORDERS_ITEMS . " i INNER JOIN " . DB_SIMUL_ORDERS . " o ON o.order_id = i.order_id WHERE i.simulated_id = :id AND o.order_status = 1) AS Orders, "
                    . "(SELECT COUNT(proof_id) FROM " . DB_SIMUL_PROOF . " WHERE proof_question = q.ques_id) AS Proofs "
                    . "FROM " . DB_SIMUL . " c "
                    . "LEFT JOIN " . DB_SIMUL_QUEST . " q ON q.simulated_id = c.course_id "
                    . "WHERE c.course_id = :id GROUP BY c.course_id", "id={$Course}"
                );
                $Data = $Read->getResult()[0];

                // VERIFICA SE HÁ COMPRAS VINCULADAS AO SIMULADO 
                if ($Data['Orders'] >= 1):
                    $jSON['error'] = "Oops, não é possível deletar um simulado quando há compras vinculadas à ele!";

                // VERIFICA SE JÁ TIVERAM PROVAS FEITAS (por causa do ranking)
                elseif ($Data['Proofs'] >= 1):
                    $jSON['error'] = "Oops, não é possível deletar um simulado quando há provas já realizadas vinculadas à ele!";
                else:
                    // DELETA IMAGEM PRINCIPAL DA PROVA 
                    $ThisImage = $Data['course_cover'];
                    if ($ThisImage && file_exists("../../uploads/{$ThisImage}") && !is_dir("../../uploads/{$ThisImage}")):
                        unlink("../../uploads/{$ThisImage}");
                    endif;

                    // DELETA PDF DA PROVA 
                    $ThisPDF = $Data['course_pdf'];
                    if ($ThisPDF && file_exists("../../uploads/{$ThisPDF}") && !is_dir("../../uploads/{$ThisPDF}")):
                        unlink("../../uploads/{$ThisPDF}");
                    endif;

                    // DELETAR IMAGEM DAS QUESTÕES
                    $Read->FullRead("SELECT ques_id FROM " . DB_SIMUL_QUEST . " WHERE simulated_id = :id", "id={$Course}");
                    if ($Read->getResult()):
                        foreach ($Read->getResult() as $Ques):
                            $Read->FullRead("SELECT id, image FROM " . DB_SIMUL_QUEST_GALLERY . " WHERE question_id = :id", "id={$Ques['ques_id']}");
                            if ($Read->getResult()):
                                foreach ($Read->getResult() as $Image):
                                    $ThisImage = $Image['image'];
                                    if ($ThisImage && file_exists("../../uploads/{$ThisImage}") && !is_dir("../../uploads/{$ThisImage}")):
                                        unlink("../../uploads/{$ThisImage}");
                                    endif;
                                    $Delete->ExeDelete(DB_SIMUL_QUEST_GALLERY, "WHERE id = :id", "id={$Image['id']}");
                                endforeach;
                            endif;

                            // DELETAR IMAGENS DAS OPÇÕES
                            $Read->FullRead("SELECT opt_id FROM " . DB_SIMUL_QUEST_OPT . " WHERE ques_id = :id", "id={$Ques['ques_id']}");
                            if ($Read->getResult()):
                                foreach ($Read->getResult() as $Opt):
                                    $Read->FullRead("SELECT id, image FROM " . DB_SIMUL_QUEST_GALLERY . " WHERE opt_id = :id", "id={$Opt['opt_id']}");
                                    if ($Read->getResult()):
                                        foreach ($Read->getResult() as $Quest):
                                            $ThisImage = $Quest['image'];
                                            if ($ThisImage && file_exists("../../uploads/{$ThisImage}") && !is_dir("../../uploads/{$ThisImage}")):
                                                unlink("../../uploads/{$ThisImage}");
                                            endif;
                                            $Delete->ExeDelete(DB_SIMUL_QUEST_GALLERY, "WHERE id = :id", "id={$Quest['id']}");
                                        endforeach;
                                    endif;

                                    // DELETA AS OPÇÕES
                                    $Delete->ExeDelete(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id", "id={$Ques['ques_id']}");
                                endforeach;
                            endif;
                        endforeach;
                    endif;

                    $Delete->ExeDelete(DB_SIMUL_QUEST, "WHERE simulated_id = :id", "id={$Course}");
                    $Delete->ExeDelete(DB_SIMUL, "WHERE course_id = :id", "id={$Course}");
                    if ($Delete->getResult()):
                        $jSON['redirect'] = 'dashboard.php?wc=simulated/home';
                        $jSON['success'] = 'Prova deletada com sucesso! Redirecionando...';
                    endif;
                endif;
                break;

            case 'managerSimulated': // ok 
                $SimuId = $PostData['course_id'];
                unset($PostData['course_id']);

                $Read->ExeRead(DB_SIMUL, "WHERE course_id=:course", "course={$SimuId}");
                $ThisSimul = $Read->getResult()[0];

                $PostData['course_name'] = !empty($PostData['course_name']) && $ThisSimul['course_title'] == $PostData['course_title'] ? $PostData['course_name'] : Check::Name($PostData['course_title']);
                $PostData['course_vendor_price'] = str_replace(',', '.', str_replace('.', '', $PostData['course_vendor_price']));
                $PostData['course_status'] = !empty($PostData['course_status']) ? $PostData['course_status'] : 0;

                if ($ThisSimul['course_title'] != $PostData['course_title']):
                    $jSON['inpuval'] = $PostData['course_name'];
                endif;

                $Update->ExeUpdate(DB_SIMUL, $PostData, "WHERE course_id=:course", "course={$SimuId}");
                $jSON['trigger'] = AjaxErro("<b>Sucesso:</b> Os dados gerais do simulado foram atualizados!");
                break;

            case 'filesSimulated': // ok 
                $SimuId = $PostData['course_id'];
                unset($PostData['course_id']);

                $Read->ExeRead(DB_SIMUL, "WHERE course_id = :course", "course={$SimuId}");
                $ThisSimul = $Read->getResult()[0];

                // Send cover
                if (!empty($_FILES['course_cover'])):
                    $File = $_FILES['course_cover'];

                    if ($ThisSimul['course_cover'] && file_exists("../../uploads/{$ThisSimul['course_cover']}") && !is_dir("../../uploads/{$ThisSimul['course_cover']}")):
                        unlink("../../uploads/{$ThisSimul['course_cover']}");
                    endif;

                    $Upload = new Upload('../../uploads/');
                    $Upload->Image($File, $ThisSimul['course_name'] . '-' . time(), IMAGE_W, 'courses');
                    if ($Upload->getResult()):
                        $PostData['course_cover'] = $Upload->getResult();
                        $jSON['trigger'] = AjaxErro("Capa do simulado alterado!");
                    else:
                        $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR CAPA:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG ou PNG para enviar como capa!", E_USER_WARNING);
                        echo json_encode($jSON);
                        return;
                    endif;
                else:
                    unset($PostData['course_cover']);
                endif;

                // Send PDF
                if (!empty($_FILES['course_pdf'])):
                    $File = $_FILES['course_pdf'];

                    if ($ThisSimul['course_pdf'] && file_exists("../../uploads/{$ThisSimul['course_pdf']}") && !is_dir("../../uploads/{$ThisSimul['course_pdf']}")):
                        unlink("../../uploads/{$ThisSimul['course_pdf']}");
                    endif;

                    $Upload = new Upload('../../uploads/');
                    $Upload->File($File, $ThisSimul['course_name'] . '-' . time(), 'materials', 5);

                    if ($Upload->getResult()):
                        $PostData['course_pdf'] = $Upload->getResult();
                        $jSON['trigger'] = AjaxErro("Material do simulado alterado!");
                        $jSON['divcontent'] = ['.j_filePDF' =>
                            '<div class="input-file mini" style="width: calc(100% - 90px);">'
                            . '<label for="pdf" class="icon-file-pdf">Clique para alterar o .pdf</label>'
                            . "<input id='pdf' type='file' name='course_pdf' value='{$PostData['course_pdf']}'/>"
                            . '</div>'
                            . "<a href='" . BASE . "/uploads/{$PostData['course_pdf']}' target='_blank' class='btn btn-file btn_green icon-file-pdf icon-notext wc_tooltip'><span>Ver .pdf</span></a> "
                            . "<a href='javascript:void(0)' class='icon-bin btn-file btn btn_red wc_tooltip icon-notext j_swal_action' callback='rr_Simulated' callback_action='deleteSimulatedPDF' id='{$SimuId}' data-confirm-text='Deletar Material ?'><span>Deletar .pdf</span></a>"
                        ];
                    else:
                        $jSON['trigger'] = AjaxErro("<b class='icon-file-pdf'>ERRO AO ENVIAR MATERIAL:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione um arquivo no formato PDF para enviar como material de apoio!", E_USER_ERROR);
                        echo json_encode($jSON);
                        return;
                    endif;
                else:
                    unset($PostData['course_pdf']);
                endif;

                // PROOF MATRIX
                if (!empty($PostData['course_type']) && $ThisSimul['course_type'] != $PostData['course_type']):
                    $jSON['redirect'] = '#questions';
                endif;

                $Update->ExeUpdate(DB_SIMUL, $PostData, "WHERE course_id=:course", "course={$SimuId}");
                $jSON['trigger'] = !empty($jSON['trigger']) ? $jSON['trigger'] : AjaxErro("Simulado atualizado!");
                break;


            case 'deleteSimulatedPDF': // ok 
                $Read->ExeRead(DB_SIMUL, "WHERE course_id = :course", "course={$PostData['id']}");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Não foi possível deletar o arquivo .pdf pois não encontramos o simulado! Atualize a tela e tente novamente!", E_USER_ERROR);
                else:
                    $ThisSimul = $Read->getResult()[0];
                    if (file_exists("../../uploads/{$ThisSimul['course_pdf']}") && !is_dir("../../uploads/{$ThisSimul['course_pdf']}")):
                        unlink("../../uploads/{$ThisSimul['course_pdf']}");
                    endif;

                    $jSON['trigger'] = AjaxErro("Material .pdf deletado com sucesso!");
                    $jSON['redirect'] = "dashboard.php?wc=simulated/create&id={$PostData['id']}&t=" . strtotime(date("H:i:s")) . '#time';
                    $Update->ExeUpdate(DB_SIMUL, ['course_pdf' => null], "WHERE course_id = :s", "s={$PostData['id']}");
                endif;
                break;


            case 'simulManagerTime':
                $SimuId = $PostData['course_id'];
                unset($PostData['course_id']);

                $Read->ExeRead(DB_SIMUL, "WHERE course_id = :course", "course={$SimuId}");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Não foi possível identificar o simulado!", E_USER_ERROR);
                else:
                    $ThisSimul = $Read->getResult()[0];

                    if ($PostData['course_timer_type'] == '1' && empty($PostData['course_timer'])):
                        $jSON['trigger'] = AjaxErro("O campo TEMPO MÁXIMO DE PROVA é obrigatório!", E_USER_ERROR);
                        echo json_encode($jSON);
                        return;
                    elseif ($PostData['course_timer_type'] == '2' && (empty($PostData['course_timer_datein']) || empty($PostData['course_timer_dateout']))):
                        $jSON['trigger'] = AjaxErro("Os campos de Data / Hora de início e fim são obrigatórios!", E_USER_ERROR);
                        echo json_encode($jSON);
                        return;
                    endif;

                    if ($PostData['course_timer_type'] == 1):
                        $Hora = explode(":", $PostData['course_timer']);
                        $Minutos = $Hora[0];
                        $Minutos = $Minutos * 60;
                        $Minutos = $Minutos + $Hora[1];
                        $PostData['course_timer'] = $Minutos;
                    else:
                        $PostData['course_timer'] = null;
                    endif;

                    $PostData['course_timer_datein'] = $PostData['course_timer_type'] == 2 ? Check::Data($PostData['course_timer_datein']) : null;
                    $PostData['course_timer_dateout'] = $PostData['course_timer_type'] == 2 ? Check::Data($PostData['course_timer_dateout']) : null;

                    $Update->ExeUpdate(DB_SIMUL, $PostData, "WHERE course_id = :course", "course={$SimuId}");
                    $jSON['trigger'] = AjaxErro("Controle de tempo do simulado atualizado!");
                endif;
                break;

            case 'releaseSimulated':
                $SimuId = $PostData['course_id'];
                unset($PostData['course_id']);

                $PostData['course_release'] = (string)$PostData['course_release'];
                $PostData['course_release'] = ($PostData['course_release'] != '') ? $PostData['course_release'] : null;
                $PostData['course_release_date'] = (!empty($PostData['course_release_date']) ? Check::Data($PostData['course_release_date']) : null);

                if (!empty($PostData['course_release_date']) && $PostData['course_release'] != ''):
                    $jSON['trigger'] = AjaxErro("Preencha apenas um campo informando quando o simulado deverá ser liberado!", E_USER_ERROR);
                else:
                    $Update->ExeUpdate(DB_SIMUL, $PostData, "WHERE course_id=:course", "course={$SimuId}");
                    $jSON['trigger'] = AjaxErro("<b>Sucesso:</b> Os dados de liberação do simulado foram atualizados!");
                endif;
                break;

            // AÇÕES DE BONUS
            case 'bonusAdd':
                $Read->ExeRead(DB_SIMUL_BONUS, "WHERE simulated_id = :id AND bonus_simulated_id = :bn", "id={$PostData['course_id']}&bn={$PostData['bonus_simulated_id']}");
                if ($Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Este simulado já está vinculado como bônus");
                else:
                    $Content = '';

                    $PostData['bonus_date'] = date('Y-m-d H:i:s');
                    $PostData['simulated_id'] = $PostData['course_id'];
                    unset($PostData['course_id']);

                    $Create->ExeCreate(DB_SIMUL_BONUS, $PostData);
                    if ($Create->getResult()):
                        $Read->ExeRead(DB_SIMUL_BONUS, "WHERE simulated_id = :id", "id={$PostData['simulated_id']}");
                        if ($Read->getResult()):
                            foreach ($Read->getResult() as $Bonus):

                                // GET SIMULATED DATA
                                $Read->ExeRead(DB_SIMUL, "WHERE course_id = :id", "id={$Bonus['bonus_simulated_id']}");
                                $Sim = ($Read->getResult()) ? $Read->getResult()[0] : null;

                                $Content .= ''
                                    . "<article class='box box33 students_gerent_course' style='margin:0;' id='{$Bonus['bonus_id']}'>"
                                    . "<img src='../tim.php?src=uploads/{$Sim['course_cover']}&w=250' style='width:100%'/>"
                                    . '<div class="students_gerent_course_content">'
                                    . "<h1>{$Sim['course_title']}</h1>"
                                    . ($Bonus['bonus_type'] == 1 ? "<p>[1] Liberado separadamente</p>" : "<p>[2] Liberado somente como bônus</p>")
                                    . '</div>'
                                    . '<div class="students_gerent_course_actions">'
                                    . "<span rel='students_gerent_course' class='j_swal_action icon-cancel-circle btn btn_red' id='{$Bonus['bonus_id']}' callback='Custom_Simulated' callback_action='bonusDelete' data-confirm-text='Excluir Bonus ?' data-confirm-message='Essa ação irá impossibilitar que novas compras vinculem este simulado como bônus! Mas, compras já feitas continuarão acessando o simulado como bônus'><b>Excluir Bônus</b></span>"
                                    . '</div>'
                                    . '</article>';
                            endforeach;
                        endif;
                        $jSON['divcontent']['.j_bonus'] = $Content;
                    endif;
                endif;
                break;

            case 'bonusDelete':
                $Delete->ExeDelete(DB_SIMUL_BONUS, "WHERE bonus_id = :id", "id={$PostData['id']}");
                $jSON['success'] = "Bônus deletado com sucesso!";
                break;

            case 'simulDeleteQuestion':
                $Question = explode('-', $PostData['id']);
                $Type = $Question[0];
                $Question = $Question[1];
                unset($PostData);

                $Read->FullRead("SELECT "
                    . "q.pr_id, q.simulated_id, "
                    . "(SELECT COUNT(proof_id) FROM " . DB_SIMUL_PROOF . " WHERE proof_question = :id) AS TotalQuestions "
                    . "FROM " . DB_SIMUL_QUEST . " q "
                    . "WHERE q.ques_id = :id", "id={$Question}"
                );

                if ($Read->getResult()[0]['TotalQuestions'] >= 1):
                    $jSON['error'] = "Não é possível deletar uma questão quando algum aluno já realizou a prova! Deletar a questão irá influenciar no resultado do aluno que já realizou a prova!<br/><br/><small>Se quiser realmente deletar essa questão, você deve antes deletar todas as provas relacionadas à essa questão e notificar seus alunos para que refaçam a prova de acordo com as novas questões</small> ";
                else:
                    // DELETAR IMAGEM DA QUESTÃO
                    $Read->FullRead("SELECT id, image FROM " . DB_SIMUL_QUEST_GALLERY . " WHERE question_id = :id", "id={$Question}");
                    if ($Read->getResult()):
                        foreach ($Read->getResult() as $Quest):
                            $ThisImage = $Quest['image'];
                            if ($ThisImage && file_exists("../../uploads/{$ThisImage}") && !is_dir("../../uploads/{$ThisImage}")):
                                unlink("../../uploads/{$ThisImage}");
                            endif;
                            $Delete->ExeDelete(DB_SIMUL_QUEST_GALLERY, "WHERE id = :id", "id={$Quest['id']}");
                        endforeach;
                    endif;

                    // DELETAR IMAGENS DAS OPÇÕES DESSA QUESTÃO
                    $Read->FullRead("SELECT opt_id FROM " . DB_SIMUL_QUEST_OPT . " WHERE ques_id = :id", "id={$Question}");
                    if ($Read->getResult()):
                        foreach ($Read->getResult() as $Opt):
                            $Read->FullRead("SELECT id, image FROM " . DB_SIMUL_QUEST_GALLERY . " WHERE opt_id = :id", "id={$Opt['opt_id']}");
                            if ($Read->getResult()):
                                foreach ($Read->getResult() as $Quest):
                                    $ThisImage = $Quest['image'];
                                    if ($ThisImage && file_exists("../../uploads/{$ThisImage}") && !is_dir("../../uploads/{$ThisImage}")):
                                        unlink("../../uploads/{$ThisImage}");
                                    endif;
                                    $Delete->ExeDelete(DB_SIMUL_QUEST_GALLERY, "WHERE id = :id", "id={$Quest['id']}");
                                endforeach;
                            endif;

                            // DELETA AS OPÇÕES
                            $Delete->ExeDelete(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id", "id={$Question}");
                        endforeach;
                    endif;

                    if ($Type == 'b'):
                        $Delete->ExeDelete(DB_SIMUL_QUEST_RESPONSES, "WHERE ques_id = :id", "id={$Question}");
                        $Delete->ExeDelete(DB_SIMUL_QUEST_MESSAGES, "WHERE ques_id = :id", "id={$Question}");
                        $Delete->ExeDelete(DB_SIMUL_QUEST_ERRORS, "WHERE ques_id = :id", "id={$Question}");
                        $Delete->ExeDelete(DB_SIMUL_SUBJECTS_CONN, "WHERE ques_id = :id", "id={$Question}");
                        $jSON['redirect'] = 'dashboard.php?wc=simulated/base_home';
                    endif;

                    $Delete->ExeDelete(DB_SIMUL_QUEST, "WHERE ques_id = :id", "id={$Question}");
                    if ($Delete->getResult()):
                        $jSON['success'] = "Questão deletada com sucesso!";
                    endif;
                endif;
                break;

            case 'reorderSimulateds': // ok 
                if (is_array($PostData['data'])):
                    foreach ($PostData['data'] as $RE):
                        $UpdateSegment = ['course_order' => $RE[1]];
                        $Update->ExeUpdate(DB_SIMUL, $UpdateSegment, "WHERE course_id = :seg", "seg={$RE[0]}");
                    endforeach;
                    $jSON['trigger'] = AjaxErro("Re-ordenação bem sucedida!");
                endif;
                break;

            // GESTÃO DE MATÉRIAS
            case 'modalNewSegment': // ok 
                $Content = ''
                    . '<form name="new-segment" action="" method="post" enctype="multipart/form-data">'
                    . '<input type="hidden" name="callback" value="rr_Simulated"/>'
                    . '<input type="hidden" name="callback_action" value="newSegment"/>'

                    . '<div class="label_50">'
                    . '<label class="label">'
                    . '<span class="legend">Título:</span>'
                    . '<input name="segment_title"/>'
                    . '</label>'
                    . '<label class="label">'
                    . '<span class="legend">Ícone <a href="dashboard.php?wc=config/samples#icons" target="_blank">ver ícones</a></span>'
                    . '<input name="segment_icon"/>'
                    . '</label>'
                    . '<div class="clear"></div>'
                    . '</div>'
                    . '<label class="label">'
                    . '<span class="legend">Descrição:</span>'
                    . '<textarea name="segment_desc" style="font-size:1em" rows="4"></textarea>'
                    . '</label>'
                    . "<img class='form_load none' load='true' style='margin-left:10px;' alt='Enviando Requisição!' title='Enviando Requisição!' src='./_img/load.gif'/>"
                    . '</form>';

                $jSON['modal'] = [
                    'icon' => 'tree',
                    'title' => 'Novo Segmento',
                    'content' => $Content,
                    'footer' => "<a class='fl_left j_ajaxModalClose'>Cancelar</a><div class='fl_right'><a class='btn btn_green btn-rounded j_sendFormModal'>CADASTRAR</a></div>"
                ];
                break;

            case 'newSegment': // ok 
                $PostData['segment_created'] = date('Y-m-d H:i:s');
                $PostData['segment_name'] = Check::Name($PostData['segment_title']);

                $Read->ExeRead(DB_SIMUL_SEGMENTS, "WHERE segment_name = :name", "name={$PostData['segment_name']}");
                if ($Read->getResult()):
                    $jSON['trigger'] = AjaxErro("<b class='icon-warning'>ERRO!</b> Já existe um segmento com este mesmo nome! Verifique!", E_USER_ERROR);
                else:
                    $Create->ExeCreate(DB_SIMUL_SEGMENTS, $PostData);
                    if ($Create->getResult()):
                        $jSON['trigger'] = AjaxErro("<b class='icon-checkmark'></b> Segmento criado com sucesso!");
                        $jSON['forceclick'] = '.j_ajaxModalClose';

                        $jSON['redirect'] = 'dashboard.php?wc=simulated/base_categories';
                    endif;
                endif;
                break;

            case 'modalManageSegment': // ok 
                // GET SEGMENT
                $Read->ExeRead(DB_SIMUL_SEGMENTS, "WHERE segment_id = :id", "id={$PostData['id']}");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("<b class='icon-warning'>ERRO!</b> Não foi possível editar o Segmento solicitado! Atualize a página e tente novamente!", E_USER_ERROR);
                else:
                    extract($Read->getResult()[0]);
                    $Content = ''
                        . '<form name="new-segment" action="" method="post" enctype="multipart/form-data">'
                        . '<input type="hidden" name="callback" value="rr_Simulated"/>'
                        . '<input type="hidden" name="callback_action" value="managerSegment"/>'
                        . "<input type='hidden' name='segment_id' value='{$segment_id}'/>"

                        . '<div class="label_50">'
                        . '<label class="label">'
                        . '<span class="legend">Título:</span>'
                        . "<input name='segment_title' value='{$segment_title}'/>"
                        . '</label>'
                        . '<label class="label">'
                        . '<span class="legend">Ícone <a href="dashboard.php?wc=config/samples#icons" target="_blank">ver ícones</a></span>'
                        . "<input name='segment_icon' value='{$segment_icon}'/>"
                        . '</label>'
                        . '<div class="clear"></div>'
                        . '</div>'
                        . '<label class="label">'
                        . '<span class="legend">Descrição:</span>'
                        . "<textarea name='segment_desc' style='font-size:1em' rows='4'>{$segment_desc}</textarea>"
                        . '</label>'
                        . "<img class='form_load none' load='true' style='margin-left:10px;' alt='Enviando Requisição!' title='Enviando Requisição!' src='./_img/load.gif'/>"
                        . '</form>';

                    $jSON['modal'] = [
                        'icon' => 'tree',
                        'title' => 'Editar ' . $segment_title,
                        'content' => $Content,
                        'footer' => "<a class='fl_left btn btn_red icon-bin j_swal_action' id='{$segment_id}' rel='segment_single' callback='rr_Simulated' callback_action='deleteSegment' data-confirm-text='Deletar Segmento ?' data-confirm-message='Ao deletar um segmento certifique-se de que ele não possui simulados cadastrados! Essa ação é irreversível!'>EXCLUIR</a><div class='fl_right'><a class='btn btn_green j_sendFormModal'>ATUALIZAR</a></div>"
                    ];
                endif;
                break;

            case 'managerSegment': // ok 
                $Segment = $PostData['segment_id'];
                unset($PostData['segment_id']);

                $PostData['segment_name'] = Check::Name($PostData['segment_title']);
                $Update->ExeUpdate(DB_SIMUL_SEGMENTS, $PostData, "WHERE segment_id = :seg", "seg={$Segment}");
                if ($Update->getResult()):
                    $jSON['trigger'] = AjaxErro("Atualizado com sucesso!");
                    $jSON['forceclick'] = '.j_ajaxModalClose';

                    $jSON['redirect'] = 'dashboard.php?wc=simulated/base_categories';
                endif;
                break;

            case 'deleteSegment':
                $Read->ExeRead(DB_SIMUL, "WHERE course_segment = :seg", "seg={$PostData['id']}");
                if ($Read->getResult()):
                    $jSON['error'] = "No momento este segmento <b>possui {$Read->getRowCount()} simulados</b> vinculados! Não é possível deletar um segmento que possui simulados vinculados!";
                else:
                    $Delete->ExeDelete(DB_SIMUL_SEGMENTS, "WHERE segment_id = :id", "id={$PostData['id']}");
                    if ($Delete->getResult()):
                        $jSON['success'] = 'Segmento deletado com sucesso';
                        $jSON['forceclick'] = '.j_ajaxModalClose';
                    endif;
                endif;
                break;

            case 'reorderSegments': // ok 
                if (is_array($PostData['data'])):
                    foreach ($PostData['data'] as $RE):
                        $UpdateSegment = ['segment_order' => $RE[1]];
                        $Update->ExeUpdate(DB_SIMUL_SEGMENTS, $UpdateSegment, "WHERE segment_id = :seg", "seg={$RE[0]}");
                    endforeach;

                    $jSON['trigger'] = AjaxErro("Re-ordenação bem sucedida!");
                endif;
                break;
            // ----------------
            // BASE DE QUESTOES
            // ----------------

            // AÇÕES DO FILTRO
            case 'filterChange':
                $jSON['content'] = '';

                $Read->FullRead("SELECT subj_title, subj_id FROM " . DB_SIMUL_SUBJECTS . " WHERE segment_id = :id", "id={$PostData['segment']}");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Não há nenhuma questão vinculada a essa matéria", E_USER_ERROR);
                else:
                    $Content = '<ul>';
                    foreach ($Read->getResult() as $Question):
                        $Content .= ''
                            . "<li class='ds_inblock' style='margin:0 10px 10px 0'><label class='iCheck'>"
                            . "<input type='checkbox' name='segment[]' value='{$Question['subj_id']}'>"
                            . "<span> {$Question['subj_title']}</span>"
                            . "</label></li>";
                    endforeach;
                    $jSON['content'] = $Content . '</ul>';
                endif;
                break;

            case 'filterResult':
                if (!isset($PostData['category']) || !isset($PostData['segment'])):
                    $jSON['trigger'] = AjaxErro("Selecione todos os campos para continuar!", E_USER_NOTICE);
                else:
                    $_SESSION['admin']['filter'] = $PostData;
                    $jSON['redirect'] = 'dashboard.php?wc=simulated/base_home';
                endif;
                break;

            case 'questionDelete':
                $Ques = $PostData['id'];
                unset($PostData);

                // DELETA IMAGENS DAS OPÇÕES
                $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id", "id={$Ques}");
                if ($Read->getResult()):
                    foreach ($Read->getResult() as $Opt):
                        $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE opt_id = :id", "id={$Opt['opt_id']}");
                        if ($Read->getResult()):
                            foreach ($Read->getResult() as $OptGallery):
                                if ($OptGallery['image'] && file_exists("../../uploads/{$OptGallery['image']}") && !is_dir("../../uploads/{$OptGallery['image']}")):
                                    unlink("../../uploads/{$OptGallery['image']}");
                                endif;
                            endforeach;
                            $Delete->ExeDelete(DB_SIMUL_QUEST_GALLERY, "WHERE opt_id = :id", "id={$Opt['opt_id']}");
                        endif;
                    endforeach;
                endif;

                // DELETA IMAGENS DA QUESTÃO
                $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE question_id = :id", "id={$Ques}");
                if ($Read->getResult()):
                    foreach ($Read->getResult() as $QuesGallery):
                        if ($QuesGallery['image'] && file_exists("../../uploads/{$QuesGallery['image']}") && !is_dir("../../uploads/{$QuesGallery['image']}")):
                            unlink("../../uploads/{$QuesGallery['image']}");
                        endif;
                    endforeach;
                    $Delete->ExeDelete(DB_SIMUL_QUEST_GALLERY, "WHERE question_id = :id", "id={$Ques}");
                endif;

                // DELETA TUDO RELACIONADO A QUESTÃO
                $Delete->ExeDelete(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id", "id={$Ques}");
                $Delete->ExeDelete(DB_SIMUL_QUEST_RESPONSES, "WHERE ques_id = :id", "id={$Ques}");
                $Delete->ExeDelete(DB_SIMUL_QUEST_MESSAGES, "WHERE ques_id = :id", "id={$Ques}");
                $Delete->ExeDelete(DB_SIMUL_QUEST_ERRORS, "WHERE ques_id = :id", "id={$Ques}");
                $Delete->ExeDelete(DB_SIMUL_SUBJECTS_CONN, "WHERE ques_id = :id", "id={$Ques}");
                $Delete->ExeDelete(DB_SIMUL_QUEST, "WHERE ques_id = :id", "id={$Ques}");
                $jSON['success'] = "Questão deletada com sucesso!";
                $jSON['redirect'] = 'dashboard.php?wc=simulated/base_home';
                break;

            case 'questionErrorCheck':
                $Update->ExeUpdate(DB_SIMUL_QUEST_ERRORS, ['error_status' => 1], "WHERE error_id = :id", "id={$PostData['id']}");
                $jSON['success'] = "Erro marcado como concluído";
                break;

            case 'questionErrorDelete':
                $Delete->ExeDelete(DB_SIMUL_QUEST_MESSAGES, "WHERE msg_id = :id", "id={$PostData['id']}");
                $jSON['success'] = "Mensagem deletada do sistema!";
                break;

            case 'questionSubjectManagerModal':
                $Read->ExeRead(DB_SIMUL_SUBJECTS, "WHERE subj_id = :id", "id={$PostData['id']}");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Assunto não encontrado", E_USER_ERROR);
                else:
                    extract($Read->getResult()[0]);

                    $Content = ''
                        . '<form name="modal-form" action="" method="post" enctype="multipart/form-data">'
                        . '<input type="hidden" name="callback" value="Custom_Simulated"/>'
                        . '<input type="hidden" name="callback_action" value="questionSubjectManager"/>'
                        . "<input type='hidden' name='subj_id' value='{$PostData['id']}'/>"
                        . '<label class="label">'
                        . '<span class="legend">Nome do Assunto:</span>'
                        . "<input name='subj_title' value='{$subj_title}'/>"
                        . '</label>'
                        . "<img class='form_load none' load='true' style='margin-left:10px;' alt='Enviando Requisição!' title='Enviando Requisição!' src='./_img/load.gif'/>"
                        . '</form>';

                    $jSON['modal'] = [
                        'icon' => 'pencil',
                        'title' => 'Gerenciar Assunto',
                        'content' => $Content,
                        'footer' => "<a class='fl_left j_ajaxModalClose'>Cancelar</a><div class='fl_right'><a class='btn btn_green j_sendFormModal'>ATUALIZAR</a></div>"
                    ];
                endif;
                break;

            case 'questionSubjectManager':
                if (in_array('', $PostData)):
                    $jSON['trigger'] = AjaxErro("O nome do assunto é um campo obrigatório!", E_USER_ERROR);
                else:
                    $Subj = $PostData['subj_id'];
                    unset($PostData['subj_id']);

                    $Update->ExeUpdate(DB_SIMUL_SUBJECTS, $PostData, "WHERE subj_id = :id", "id={$Subj}");
                    $jSON['trigger'] = AjaxErro("Assunto atualizado!");
                    $jSON['redirect'] = 'dashboard.php?wc=simulated/base_subjects';
                endif;
                break;

            case 'questionSubjectDelete':
                $Delete->ExeDelete(DB_SIMUL_SUBJECTS_CONN, "WHERE subj_id = :id", "id={$PostData['id']}");
                $Delete->ExeDelete(DB_SIMUL_SUBJECTS, "WHERE subj_id = :id", "id={$PostData['id']}");
                $jSON['success'] = "Assunto deletado da base de questões!";
                break;


            // ---------------
            // FUNÇÕES GLOBAIS
            // ---------------
            case 'simulModalNewQuestion': // ok 
                $ThisID = $PostData['id'];
                unset($PostData);

                if (strstr($ThisID, 'p-')):
                    $ID = str_replace('p-', '', $ThisID);
                    $ID = "<input type='hidden' name='pr_id' value='" . ($ID) . "'/>";
                else:
                    // SIMULADO
                    $Read->ExeRead(DB_SIMUL, "WHERE course_id = :si", "si={$ThisID}");
                    if ($Read->getResult()):
                        $_SESSION['simulateds']['admin']['segment_id'] = $Read->getResult()[0]['course_segment'];
                    endif;
                    $ID = "<input type='hidden' name='simulated_id' value='{$ThisID}'/>";
                endif;

                $Content = ''
                    . '<form name="new-segment" action="" method="post" enctype="multipart/form-data">'
                    . '<input type="hidden" name="callback" value="rr_Simulated"/>'
                    . '<input type="hidden" name="callback_action" value="simulNewQuestion"/>'
                    . ($ID)

                    . '<label class="label">'
                    . '<span class="legend">Nome da Questão:</span>'
                    . "<input name='ques_title'/>"
                    . '</label>'
                    . '<label class="label">'
                    . '<span class="legend">PESO da Questão</span>'
                    . "<select name='ques_weight' style='font-size:1.05em'>";
                foreach (quesWeight() as $Key => $Value):
                    $Content .= "<option value='{$Key}' " . ($Key == '1.00' ? 'selected' : '') . ">{$Value}</option>";
                endforeach;
                $Content .= ''
                    . "</select>"
                    . '</label>';

                if (!strstr($ThisID, 'p-')):
                    $Content .= ''
                        . '<label class="label">'
                        . '<span class="legend">Assuntos</span>'
                        . "<input type='text' class='input-tag-subjects' name='ques_subjects'/>"
                        . '</label>';
                endif;

                $Content .= ''
                    . '<label class="label">'
                    . '<span class="legend">Descreva a pergunta a ser feita na questão:</span>'
                    . "<textarea class='work_mce_basic' name='ques_desc' rows='8'></textarea>"
                    . '</label>'

                    . '<div class="questions-ul">'
                    . '<div class="question-obs">'
                    . '<label>'
                    . '<span class="legend">Observação sobre a resposta correta:</span>'
                    . "<div class='obs'>"
                    . "<textarea class='work_mce_basic' name='ques_obs' rows='8'></textarea>"
                    . "</div>"
                    . '</label>'
                    . '</div>'
                    . '</div>'
                    . "<img class='form_load none' load='true' style='margin-left:10px;' alt='Enviando Requisição!' title='Enviando Requisição!' src='./_img/load.gif'/>"
                    . '</form>';

                $jSON['modal'] = [
                    'icon' => 'pencil',
                    'title' => 'Adicionar Questão',
                    'content' => $Content,
                    'footer' => "<a class='fl_left j_ajaxModalClose'>Cancelar</a><div class='fl_right'><a class='btn btn_green j_sendFormModal'>ADICIONAR QUESTÃO</a></div>",
                    'callback' => ['plugginTiny', 'plugginTagSubjects']
                ];
                break;

            case 'simulNewQuestion':
                $PostData['ques_date'] = date('Y-m-d H:i:s');

                $Create->ExeCreate(DB_SIMUL_QUEST, $PostData);
                if ($Create->getResult()):
                    $jSON['trigger'] = AjaxErro("<b class='icon-checkmark'></b> Questão criada com sucesso!");
                    $jSON['forceclick'] = '.j_ajaxModalClose';

                    if (!empty($PostData['pr_id'])):
                        $jSON['redirect'] = "dashboard.php?wc=simulated/proof_create&id={$PostData['pr_id']}&t=" . time() . '#questions';
                    elseif (!empty($PostData['simulated_id'])):
                        $jSON['redirect'] = "dashboard.php?wc=simulated/create&id={$PostData['simulated_id']}&t=" . time() . '#questions';
                    endif;
                endif;
                break;

            case 'simulModalManageQuestion':
                $QuesID = $PostData['id'];
                unset($PostData);

                $Read->FullRead("SELECT "
                    . "q.*, s.course_segment "
                    . "FROM " . DB_SIMUL_QUEST . " q "
                    . "LEFT JOIN " . DB_SIMUL . " s ON s.course_id = q.simulated_id "
                    . "WHERE q.ques_id = :id", "id={$QuesID}"
                );
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Questão não encontrada", E_USER_ERROR);
                    echo json_encode($jSON);
                    return;
                else:
                    extract($Read->getResult()[0]);

                    if (!empty($pr_id)):
                        $CustomData = ''
                            . "<input type='hidden' name='proof' value='true'/>";
                    elseif (!empty($simulated_id)):
                        $CustomData = ''
                            . (!empty($course_segment) ? '<input type="hidden" name="nosubject" value="1"/>' : '')
                            . "<input type='hidden' name='segment_id' value='" . (!empty($course_segment) ? $course_segment : $segment_id) . "'/>";
                    endif;

                    $Content = ''
                        . '<form name="new-segment" action="" method="post" enctype="multipart/form-data">'
                        . '<input type="hidden" name="callback" value="rr_Simulated"/>'
                        . '<input type="hidden" name="callback_action" value="simulManageQuestion"/>'
                        . "<input type='hidden' name='ques_id' value='{$QuesID}'/>"
                        . ($CustomData)

                        . '<label class="label">'
                        . '<span class="legend">Nome da Questão:</span>'
                        . "<input name='ques_title' style='font-size:1.05em' value='{$ques_title}' style='font-size:1.05em'/>"
                        . '</label>'

                        . '<label class="label">'
                        . '<span class="legend">PESO da Questão</span>'
                        . "<select name='ques_weight'>";
                    foreach (quesWeight() as $Key => $Value):
                        $Content .= "<option value='{$Key}' " . ($ques_weight == $Key ? 'selected' : '') . ">{$Value}</option>";
                    endforeach;
                    $Content .= ''
                        . "</select>"
                        . '</label>';

                    if (!empty($simulated_id)):
                        $Content .= ''
                            . '<label class="label">'
                            . '<span class="legend">Assuntos</span>'
                            . "<input type='text' class='input-tag-subjects' name='ques_subjects' value='{$ques_subjects}'/>"
                            . '</label>'
                            . "<div class='clear'>&nbsp;</div>";
                    endif;
                    $Content .= ''
                        . '<label class="label">'
                        . '<span class="legend">Descreva a pergunta a ser feita na questão:</span>'
                        . "<textarea class='work_mce_basic' name='ques_desc' rows='8'>{$ques_desc}</textarea>"
                        . '</label>'
                        . '<div class="questions-ul">'
                        . '<div class="question-obs">'
                        . '<label>'
                        . '<span class="legend">Observação sobre a resposta correta:</span>'
                        . "<div class='obs'>"
                        . "<textarea class='work_mce_basic' name='ques_obs' rows='8'>{$ques_obs}</textarea>"
                        . "</div>"
                        . '</label>'
                        . '</div>'
                        . '</div>'
                        . "<img class='form_load none' load='true' style='margin-left:10px;' alt='Enviando Requisição!' title='Enviando Requisição!' src='./_img/load.gif'/>"
                        . '</form>';

                    $jSON['modal'] = [
                        'icon' => 'pencil',
                        'title' => 'Editar Questão',
                        'content' => $Content,
                        'footer' => "<a class='fl_left j_ajaxModalClose'>Cancelar</a><div class='fl_right'><a class='btn btn_green j_sendFormModal'>ATUALIZAR</a></div>",
                        'callback' => ['plugginTiny', 'plugginTagSubjects']
                    ];
                endif;
                break;

            case 'simulManageQuestion':
                $QuesID = $PostData['ques_id'];
                $Noupdate = !empty($PostData['noupdate']) ? 0 : 1;
                $Nostatus = !empty($PostData['nostatus']) ? 0 : 1;
                $Nosubject = !empty($PostData['nosubject']) ? 1 : 0;
                unset($PostData['ques_id'], $PostData['noupdate'], $PostData['nostatus'], $PostData['nosubject']);

                if ($Nostatus):
                    $PostData['ques_status'] = !empty($PostData['ques_status']) ? 1 : 0;

                    // VERIFICA SE ALGUMA OPÇÃO FOI MARCADA COMO CORRETA
                    $Required = true;
                    $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$QuesID}");
                    if ($Read->getResult()):
                        foreach ($Read->getResult() as $Option):
                            if ($Option['opt_correct_answer'] == 1):
                                $Required = false;
                            endif;
                        endforeach;
                    endif;

                    if ($Required && $PostData['ques_status'] == 1):
                        $jSON['trigger'] = AjaxErro("Você precisa informar uma opção correta para essa questão antes de ativá-la!<br/><br/><b>* O status continua como inativa</b>", E_USER_ERROR);
                        $PostData['ques_status'] = 0;
                    endif;
                endif;

                if (!empty($PostData['proof'])):
                    $Nosubject = 1;
                    $Nostatus = 0;
                    unset($PostData['proof']);
                endif;

                // MANAGE SUBJECTS
                if (!empty($PostData['ques_subjects']) && !empty($PostData['segment_id'])):
                    $AllSubjects = explode(',', $PostData['ques_subjects']);
                    $SubjectList = array();

                    foreach ($AllSubjects as $Title):
                        $Read->ExeRead(DB_SIMUL_SUBJECTS, "WHERE subj_title = :t", "t={$Title}");
                        if (!$Read->getResult()):
                            $Create->ExeCreate(DB_SIMUL_SUBJECTS, ['segment_id' => $PostData['segment_id'], 'subj_title' => $Title]);
                            $SubjectList[$Create->getResult()] = $Title;
                        else:
                            $SubjectList[$Read->getResult()[0]['subj_id']] = $Title;
                        endif;
                    endforeach;

                    // VINCULA ASSUNTO À QUESTÃO
                    $Delete->ExeDelete(DB_SIMUL_SUBJECTS_CONN, "WHERE ques_id = :q", "q={$QuesID}");
                    foreach ($SubjectList as $Key => $Value):
                        $Create->ExeCreate(DB_SIMUL_SUBJECTS_CONN, ['subj_id' => $Key, 'ques_id' => $QuesID]);
                    endforeach;

                elseif ((empty($PostData['segment_id']) && $Nostatus) || !$Nosubject):
                    $jSON['trigger'] = AjaxErro("Selecione a matéria antes de atualizar!", E_USER_ERROR);
                    echo json_encode($jSON);
                    return;
                endif;

                // var_dump($Nostatus , !$Nosubject);

                $Update->ExeUpdate(DB_SIMUL_QUEST, $PostData, "WHERE ques_id = :id", "id={$QuesID}");
                if ($Update->getResult()):

                    // ATUALIZA INFORMACOES DA QUESTÃO
                    if ($Noupdate):
                        $jSON['content'] = [
                            "#q-{$QuesID} h1" => $PostData['ques_title'],
                            "#q-{$QuesID} > .description" => $PostData['ques_desc'],
                            "#q-{$QuesID} .legend-weight" => quesWeight($PostData['ques_weight']),
                            "#q-{$QuesID} .legend-category" => (!empty($SubjectList) ? implode(', ', $SubjectList) : null),
                            "#q-{$QuesID} .question-obs .obs" => $PostData['ques_obs'],
                        ];
                    endif;

                    $jSON['trigger'] = isset($jSON['trigger']) ? $jSON['trigger'] : AjaxErro("Dados da questão atualizados com sucesso!");
                    $jSON['forceclick'] = '.j_ajaxModalClose';
                endif;
                break;

            case 'simulThumbQuestion':
                $Question = $PostData['ques_id'];
                unset($PostData['ques_id']);

                // GET QUESTION
                $Read->FullRead("SELECT ques_title FROM " . DB_SIMUL_QUEST . " WHERE ques_id = :id", "id={$Question}");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Desculpe mas a questão não foi encontrada! Por favor atualize a tela e tente enviar a imagem novamente!", E_USER_ERROR);
                    $jSON['showtrigger'] = true;
                else:
                    $ThisQuestion = $Read->getResult()[0];
                    $Image = (!empty($_FILES['image']) ? $_FILES['image'] : null);

                    if (!empty($Image)):
                        if (empty($Upload)):
                            $Upload = new Upload('../../uploads/');
                        endif;

                        $File = $Image;
                        $GallList = null;
                        $gbFile = array();
                        $gbCount = count($File['type']);
                        $gbKeys = array_keys($File);

                        for ($gb = 0; $gb < $gbCount; $gb++):
                            foreach ($gbKeys as $Keys):
                                $gbFiles[$gb][$Keys] = $File[$Keys][$gb];
                            endforeach;
                        endfor;
                        foreach ($gbFiles as $UploadFile):
                            // GET GB LOOP
                            $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE question_id = :id", "id={$Question}");
                            $gbLoop = ($Read->getResult()) ? ($Read->getRowCount() + 1) : 1;

                            $Upload->Image($UploadFile, Check::Name($ThisQuestion['ques_title']) . "-{$gbLoop}-" . time(), IMAGE_W, 'questions');
                            if ($Upload->getResult()):
                                $gbCreate = ['question_id' => $Question, "image" => $Upload->getResult(), "description" => 'Imagem ' . $gbLoop];
                                $Create->ExeCreate(DB_SIMUL_QUEST_GALLERY, $gbCreate);

                                $GallList .= ''
                                    . "<li class='single_img' id='{$Create->getResult()}'>"
                                    . "<a target='_blank' href='" . BASE . "/uploads/{$Upload->getResult()}'>"
                                    . "<img src='../tim.php?src=uploads/{$Upload->getResult()}&w=400&h=250'>"
                                    . "</a>"
                                    . "<div class='thumb-actions'>"
                                    . "<input name='description' class='thumb-input j_editDescription' callback_action='simulThumbQuestionDescr' value='{$gbCreate['description']}'>"
                                    . "<span rel='single_img' class='thumb-del icon-bin icon-notext wc_tooltip j_swal_action' callback='Custom_Simulated' callback_action='simulThumbQuestionDelete' id='{$Create->getResult()}' data-confirm-text='Deletar Imagem ?'><span>Deletar imagem</span></span>"
                                    . "</div>"
                                    . "</li>";
                            endif;
                        endforeach;
                        $jSON['divappend'] = ["#{$Question}.j_questionGal" => $GallList];
                    endif;
                endif;
                break;

            case 'simulThumbQuestionDescr': // ok 
                $ImageID = $PostData['id'];
                unset($PostData['id']);
                $Update->ExeUpdate(DB_SIMUL_QUEST_GALLERY, $PostData, "WHERE id = :id", "id={$ImageID}");
                $jSON['trigger'] = AjaxErro("Descrição da imagem alterada com sucesso!");
                break;

            case 'simulThumbQuestionDelete':
                $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE id = :id", "id={$PostData['id']}");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Não foi possível deletar esta imagem pois não a encontramos no sistema! Atualize a tela e tente novamente!", E_USER_ERROR);
                else:
                    $ThisImage = $Read->getResult()[0];
                    if ($ThisImage['image'] && file_exists("../../uploads/{$ThisImage['image']}") && !is_dir("../../uploads/{$ThisImage['image']}")):
                        unlink("../../uploads/{$ThisImage['image']}");
                    endif;
                    $Delete->ExeDelete(DB_SIMUL_QUEST_GALLERY, "WHERE id = :id", "id={$PostData['id']}");
                    $jSON['success'] = "Imagem deletada com sucesso!";
                endif;
                break;

            case 'simulReorderQuestion':
                if (is_array($PostData['Data'])):
                    foreach ($PostData['Data'] as $RE):
                        if (strpos($RE[0], 'q') === 0):
                            $OptID = explode('-', $RE[0]);
                            $OptID = $OptID[1];
                            $UpdateOption = ['ques_order' => $RE[1]];
                            $Update->ExeUpdate(DB_SIMUL_QUEST, $UpdateOption, "WHERE ques_id = :id", "id={$OptID}");
                            if ($Update->getResult()):
                                $jSON['trigger'] = AjaxErro("Ordenação bem sucedida! Atualize a página para atualizar a lista de questões");
                            endif;
                        endif;
                    endforeach;
                endif;
                break;


            // AÇÕES DAS OPÇÕES MULTIPLA ESCOLHA
            case 'optionNewModal':
                $SimulID = $PostData['id'];
                unset($PostData);

                $Content = ''
                    . '<form name="new-segment" action="" method="post" enctype="multipart/form-data">'
                    . '<input type="hidden" name="callback" value="rr_Simulated"/>'
                    . '<input type="hidden" name="callback_action" value="optionNew"/>'
                    . "<input type='hidden' name='ques_id' value='{$SimulID}'/>"

                    . '<label class="label">'
                    . '<span class="legend">Conteúdo da opção:</span>'
                    . "<textarea class='work_mce_basic' name='opt_content' rows='5'></textarea>"
                    . '</label>'
                    . "<img class='form_load none' load='true' style='margin-left:10px;' alt='Enviando Requisição!' title='Enviando Requisição!' src='./_img/load.gif'/>"
                    . '</form>';

                $jSON['modal'] = [
                    'icon' => '',
                    'title' => 'Adicionar Opção',
                    'content' => $Content,
                    'footer' => "<a class='fl_left j_ajaxModalClose'>Cancelar</a><div class='fl_right'><a class='btn btn_green j_sendFormModal'>ADICIONAR OPÇÃO</a></div>",
                    'callback' => ['plugginTiny']
                ];
                break;

            case 'optionNew': // ok 
                $Read->FullRead("SELECT opt_order FROM " . DB_SIMUL_QUEST_OPT . " WHERE ques_id = :id ORDER BY opt_order DESC", "id={$PostData['ques_id']}");
                $PostData['opt_order'] = ($Read->getRowCount()) ? $Read->getRowCount() + 1 : 1;


                //TODO: validar se a data é menor que o início do período de provas
                $dateNow = strtotime(date('Y-m-d H:i:s'));
                if (isset($pr_timer_datein) && strtotime($pr_timer_datein) < $dateNow):
                    $jSON['trigger'] = AjaxErro("<b>OPPSS {$Admin['user_name']}</b>, você não pode alterar uma prova após o início do período de realização da mesma!", E_USER_NOTICE);
                    $jSON['showtrigger'] = true;
                    return;
                endif;


                $Create->ExeCreate(DB_SIMUL_QUEST_OPT, $PostData);
                if ($Create->getResult()):
                    $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id", "id={$PostData['ques_id']}");
                    if ($Read->getResult()):
                        $Options = '';
                        foreach ($Read->getResult() as $Quest):
                            extract($Quest);

                            $Options .= ''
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
                                $Options .= "<ul class='thumbs-list j_optionGal' id='{$opt_id}'></ul>";
                            else:
                                $Options .= "<ul class='thumbs-list j_optionGal' id='{$opt_id}'>";
                                foreach ($Read->getResult() as $Thumb):
                                    $Options .= ''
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
                                $Options .= "</ul>";
                            endif;
                            $Options .= "</div>"
                                . "</div>";
                        endforeach;
                    endif;

                    $jSON['trigger'] = AjaxErro("Questão incluída com sucesso!");
                    $jSON['forceclick'] = '.j_ajaxModalClose';
                    $jSON['divcontent'] = ["#q-{$PostData['ques_id']} .j_options" => $Options];
                endif;
                break;

            case 'optionManagerModal': // ok 
                $OptID = $PostData['id'];
                unset($PostData);

                $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE opt_id = :id", "id={$OptID}");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("<b>ERRO!</b> Ocorreu um erro ao buscar informações da opção na qual você quis realizar a edição!<br/><br/><small>Atualize a tela e tente novamente!</small>", E_USER_ERROR);
                else:
                    $Content = ''
                        . '<form name="new-segment" action="" method="post" enctype="multipart/form-data">'
                        . '<input type="hidden" name="callback" value="rr_Simulated"/>'
                        . '<input type="hidden" name="callback_action" value="optionManager"/>'
                        . "<input type='hidden' name='opt_id' value='{$OptID}'/>"

                        . '<label class="label">'
                        . '<span class="legend">Conteúdo da opção:</span>'
                        . "<textarea class='work_mce_basic' name='opt_content' rows='5'>{$Read->getResult()[0]['opt_content']}</textarea>"
                        . '</label>'
                        . "<img class='form_load none' load='true' style='margin-left:10px;' alt='Enviando Requisição!' title='Enviando Requisição!' src='./_img/load.gif'/>"
                        . '</form>';

                    $jSON['modal'] = [
                        'icon' => '',
                        'title' => 'Editar Opção',
                        'content' => $Content,
                        'footer' => "<a class='fl_left j_ajaxModalClose'>Cancelar</a><div class='fl_right'><a class='btn btn_green j_sendFormModal'>ATUALIZAR OPÇÃO</a></div>",
                        'callback' => ['plugginTiny']
                    ];
                endif;
                break;

            case 'optionManager': // ok 
                $OptID = $PostData['opt_id'];
                unset($PostData['opt_id']);

                $Read->FullRead("SELECT ques_id FROM " . DB_SIMUL_QUEST_OPT . " WHERE opt_id = :id", "id={$OptID}");
                $Question = $Read->getResult()[0]['ques_id'];

                $Update->ExeUpdate(DB_SIMUL_QUEST_OPT, $PostData, "WHERE opt_id = :seg", "seg={$OptID}");
                if ($Update->getResult()):
                    $jSON['trigger'] = AjaxErro("Opção atualizada com sucesso!");
                    $jSON['forceclick'] = '.j_ajaxModalClose';
                    $jSON['divcontent'] = [".j_options #{$Question}-{$OptID} .description" => $PostData['opt_content']];
                endif;
                break;

            case 'optionReorder': // ok 
                if (is_array($PostData['Data'])):
                    foreach ($PostData['Data'] as $RE):
                        $OptID = explode('-', $RE[0]);
                        $OptID = $OptID[1];
                        $UpdateOption = ['opt_order' => $RE[1]];
                        $Update->ExeUpdate(DB_SIMUL_QUEST_OPT, $UpdateOption, "WHERE opt_id = :id", "id={$OptID}");
                    endforeach;

                    $jSON['sucess'] = true;
                endif;
                break;

            case 'optionMarkSure': // ok 
                $OPT = explode('-', $PostData['option']);
                $QUES = $OPT[0];
                $OPT = $OPT[1];

                $Reset['opt_correct_answer'] = 0;
                $UpdOption['opt_correct_answer'] = 1;

                $Update->ExeUpdate(DB_SIMUL_QUEST_OPT, $Reset, "WHERE ques_id = :q AND opt_id != :id", "id={$OPT}&q={$QUES}");
                $Update->ExeUpdate(DB_SIMUL_QUEST_OPT, $UpdOption, "WHERE ques_id = :q AND opt_id = :id", "id={$OPT}&q={$QUES}");


                $jSON['trigger'] = AjaxErro("Opção marcada como correta!");
                $jSON['success'] = true;
                break;

            case 'optionDelete': // ok 
                $OPT = explode('-', $PostData['id']);
                $OPT = $OPT[1];

                $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE opt_id = :id", "id={$OPT}");
                if ($Read->getResult()):
                    $Delete->ExeDelete(DB_SIMUL_QUEST_OPT, "WHERE opt_id = :id", "id={$OPT}");
                    $jSON['success'] = "Questão deletada com sucesso!";
                endif;
                break;


            case 'optionThumbQuestion': // ok 
                $Option = $PostData['opt_id'];
                unset($PostData['opt_id']);

                // GET QUESTION
                $Read->FullRead("SELECT opt_id FROM " . DB_SIMUL_QUEST_OPT . " WHERE opt_id = :id", "id={$Option}");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Desculpe mas a opção não foi encontrada! Por favor atualize a tela e tente enviar a imagem novamente!", E_USER_ERROR);
                    $jSON['showtrigger'] = true;
                else:
                    $Image = (!empty($_FILES['image']) ? $_FILES['image'] : null);

                    if (!empty($Image)):
                        if (empty($Upload)):
                            $Upload = new Upload('../../uploads/');
                        endif;

                        $File = $Image;
                        $GallList = null;
                        $gbFile = array();
                        $gbCount = count($File['type']);
                        $gbKeys = array_keys($File);

                        for ($gb = 0; $gb < $gbCount; $gb++):
                            foreach ($gbKeys as $Keys):
                                $gbFiles[$gb][$Keys] = $File[$Keys][$gb];
                            endforeach;
                        endfor;
                        foreach ($gbFiles as $UploadFile):
                            // GET GB LOOP
                            $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE opt_id = :id", "id={$Option}");
                            $gbLoop = ($Read->getResult()) ? ($Read->getRowCount() + 1) : 1;

                            $Upload->Image($UploadFile, "option-{$Option}-gb{$gbLoop}-" . time(), IMAGE_W, 'questions');
                            if ($Upload->getResult()):
                                $gbCreate = ['opt_id' => $Option, "image" => $Upload->getResult(), "description" => 'Imagem ' . $gbLoop];
                                $Create->ExeCreate(DB_SIMUL_QUEST_GALLERY, $gbCreate);

                                $GallList .= ''
                                    . "<li class='single_img' id='{$Create->getResult()}'>"
                                    . "<a target='_blank' href='" . BASE . "/uploads/{$Upload->getResult()}'>"
                                    . "<img src='../tim.php?src=uploads/{$Upload->getResult()}&w=400&h=250'>"
                                    . "</a>"
                                    . "<div class='thumb-actions'>"
                                    . "<input name='description' class='thumb-input j_editDescription' callback_action='optionThumbQuestionDescr' value='{$gbCreate['description']}'>"
                                    . "<span rel='single_img' class='thumb-del icon-bin icon-notext wc_tooltip j_swal_action' callback='rr_Simulated' callback_action='optionThumbQuestionDelete' id='{$Create->getResult()}' data-confirm-text='Deletar Imagem ?'><span>Deletar imagem</span></span>"
                                    . "</div>"
                                    . "</li>";
                            endif;
                        endforeach;
                        $jSON['divappend'] = ["#{$Option}.j_optionGal" => $GallList];
                    endif;
                endif;
                break;

            case 'optionThumbQuestionDescr': // ok 
                $ImageID = $PostData['id'];
                unset($PostData['id']);
                $Update->ExeUpdate(DB_SIMUL_QUEST_GALLERY, $PostData, "WHERE id = :id", "id={$ImageID}");
                $jSON['trigger'] = AjaxErro("Descrição da imagem alterada com sucesso!");
                break;

            case 'optionThumbQuestionDelete':
                $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE id = :id", "id={$PostData['id']}");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Não foi possível deletar esta imagem pois não a encontramos no sistema! Atualize a tela e tente novamente!", E_USER_ERROR);
                else:
                    $ThisImage = $Read->getResult()[0];
                    if ($ThisImage['image'] && file_exists("../../uploads/{$ThisImage['image']}") && !is_dir("../../uploads/{$ThisImage['image']}")):
                        unlink("../../uploads/{$ThisImage['image']}");
                    endif;
                    $Delete->ExeDelete(DB_SIMUL_QUEST_GALLERY, "WHERE id = :id", "id={$PostData['id']}");
                    $jSON['success'] = "Imagem deletada com sucesso!";
                endif;
                break;


        endswitch;
    else:
        //ACESSO DIRETO
        die('<br><br><br><center><h1>Acesso Restrito!</h1></center>');
    endif;
endif;

//RETORNA O CALLBACK
if ($jSON):
    echo json_encode($jSON);
else:
    $jSON['trigger'] = AjaxErro('<b class="icon-warning">OPSS:</b> Desculpe. Mas uma ação do sistema não respondeu corretamente. Ao persistir, contate o desenvolvedor!', E_USER_ERROR);
    echo json_encode($jSON);
endif;