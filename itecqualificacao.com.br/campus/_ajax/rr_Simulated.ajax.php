<?php

session_start();
require '../../_app/Config.inc.php';

if (!APP_SIMULATED || empty($_SESSION['userLogin']) || empty($_SESSION['userLogin']['user_level'])):
    $jSON['trigger'] = AjaxErro('<b class="icon-warning">OPPSSS:</b> Você não tem permissão para essa ação ou não está logado como administrador!', E_USER_ERROR);
    echo json_encode($jSON);
    die;
endif;

usleep(50000);

//DEFINE O CALLBACK E RECUPERA O POST
$jSON = null;
$CallBack = 'rr_Simulated';
$PostData = filter_input_array(INPUT_POST, FILTER_DEFAULT);

if (empty($Read)): $Read = new Read; endif;
if (empty($Create)): $Create = new Create; endif;
if (empty($Update)): $Update = new Update; endif;
if (empty($Delete)): $Delete = new Delete; endif;

// VERIFICA TIPO DE INPUT (get ou post)
if (!empty($PostData)):
    if ($PostData && $PostData['callback_action'] && $PostData['callback'] == $CallBack):
        //PREPARA OS DADOS
        $Case = $PostData['callback_action'];
        unset($PostData['callback'], $PostData['callback_action']);

        switch ($Case):

            case 'simulatedCheck':
                // GET CURRENT SESSION SIMULATED 
                if (empty($_SESSION['student_course']) && empty($_SESSION['student_proof'])):
                    $jSON['trigger'] = AjaxErro("Não foi possível encontrar o registro da prova na qual você está marcando esta opção! Atualize a página e tente novamente", E_USER_ERROR);
                else:
                    if (!empty($_SESSION['student_course'])):
                        $Read->FullRead("SELECT course_id FROM " . DB_SIMUL . " WHERE course_id = :course", "course={$_SESSION['student_course']}");
                        $Proof = $Read->getResult()[0]['course_id'];
                    elseif (!empty($_SESSION['student_proof'])):
                        $Read->FullRead("SELECT pr_id, course_id FROM " . DB_SIMUL_PROOFS . " WHERE pr_id = :p", "p={$_SESSION['student_proof']}");
                        $Proof = $Read->getResult()[0]['pr_id'];
                        $Course = $Read->getResult()[0]['course_id'];
                    endif;

                    // GET QUESTION & OPTION SELECTED
                    if (in_array("", $PostData)):
                        $jSON['trigger'] = AjaxErro("Houve um erro inesperado ao selecionar uma opção do simulado! Caso o erro persista entre em contato com nossa equipe", E_USER_ERROR);
                    else:
                        if (!empty($_SESSION['student_course'])):
                            //VALID ENROLLMENT SIMULATED
                            $Read->ExeRead(DB_SIMUL_ENROLLMENTS, "WHERE course_id = :sim AND user_id = :usr", "sim={$Proof}&usr={$_SESSION['userLogin']['user_id']}");
                            if (!$Read->getResult()):
                                $jSON['trigger'] = AjaxErro("Houve um problema ao indentificar o seu acesso ao simulado! Por favor, atualize a página e tente novamente", E_USER_ERROR);
                                echo json_encode($jSON);
                                return;
                            else:
                                extract($Read->getResult()[0]);
                                //CHECK ENROLLMENT EXPIRED
                                if (!empty($enrollment_bonus)):
                                    $Read->LinkResult(DB_SIMUL_ENROLLMENTS, "enrollment_id", $enrollment_bonus, 'enrollment_end');
                                    if (!empty($Read->getResult()) && !empty($Read->getResult()[0]['enrollment_end']) && time() >= strtotime($Read->getResult()[0]['enrollment_end'])):
                                        $jSON['trigger'] = AjaxErro("Desculpe, mas para continuar com este simulado bônus o acesso ao simulado que liberou o mesmo não pode estar expirado", E_USER_ERROR);
                                        echo json_encode($jSON);
                                        return;
                                    endif;
                                elseif (!empty($enrollment_end) && time() >= strtotime($enrollment_end)):
                                    $jSON['trigger'] = AjaxErro('Desculpe, mas seu acesso a este simulado expirou em ' . date("d/m/y \a\s H\hi", strtotime($enrollment_end)) . ".", E_USER_ERROR);
                                    echo json_encode($jSON);
                                    return;
                                endif;
                            endif;

                        elseif (!empty($_SESSION['student_proof'])):

                            //VALID ENROLLMENT PROOF
                            $Read->ExeRead(DB_EAD_ENROLLMENTS, "WHERE course_id = :course AND user_id = :user", "course={$Course}&user={$_SESSION['userLogin']['user_id']}");
                            if (!$Read->getResult()):
                                $jSON['trigger'] = AjaxErro("Houve um problema ao indentificar o seu acesso à prova! Por favor, atualize a página e tente novamente", E_USER_ERROR);
                                echo json_encode($jSON);
                                return;
                            else:
                                extract($Read->getResult()[0]);                            
                                //CHECK ENROLLMENT EXPIRED
                                if (!empty($enrollment_bonus)):
                                    $Read->LinkResult(DB_EAD_ENROLLMENTS, "enrollment_id", $enrollment_bonus, 'enrollment_end');
                                    if (!empty($Read->getResult()) && !empty($Read->getResult()[0]['enrollment_end']) && time() >= strtotime($Read->getResult()[0]['enrollment_end'])):
                                        $jSON['trigger'] = AjaxErro("Desculpe, mas para continuar com esta prova bônus o acesso à prova que liberou o mesmo não pode estar expirado", E_USER_ERROR);
                                        echo json_encode($jSON);
                                        return;
                                    endif;
                                elseif (!empty($enrollment_end) && time() >= strtotime($enrollment_end)):
                                    $jSON['trigger'] = AjaxErro('Desculpe, mas seu acesso a esta prova expirou em ' . date("d/m/y \a\s H\hi", strtotime($enrollment_end)) . ".", E_USER_ERROR);
                                    echo json_encode($jSON);
                                    return;
                                endif;
                            endif;
                        endif;
    
                        //SET OPTION IN DB
                        $Read->ExeRead(DB_SIMUL_PROOF, "WHERE proof_question = :quest AND student_class_id = :class", "quest={$PostData['question']}&class={$_SESSION['student_class']}");
                        if ($Read->getResult()):
                            $UpdProof['proof_option'] = $PostData['response'];
                            $Update->ExeUpdate(DB_SIMUL_PROOF, $UpdProof, "WHERE proof_id = :id", "id={$Read->getResult()[0]['proof_id']}");
                        else:
                            $NewProof = [
                                'proof_question' => $PostData['question'],
                                'proof_option' => $PostData['response'],
                                'student_class_id' => $_SESSION['student_class']
                            ];
                            $Create->ExeCreate(DB_SIMUL_PROOF, $NewProof);
                        endif;
                        $jSON['success'] = true;
                    endif;
                endif;
                break;

            case 'simulatedFixTimer': // ok 
                if (empty($_SESSION['student_class'])):
                    $jSON['trigger'] = AjaxErro("Houve um erro inesperado durante a realização do seu simulado! Entre em contato com nossa equipe informando este erro", E_USER_ERROR);
                    $jSON['redirect'] = BASE . "/campus";
                else:
                    $UpdateStudenClass['student_class_time_left'] = $PostData['tm'];
                    $Update->ExeUpdate(DB_SIMUL_CLASSES, $UpdateStudenClass, "WHERE student_class_id = :class", "class={$_SESSION['student_class']}");
                    $jSON['success'] = true;
                endif;
                break;
                
        case 'simulatedEnd': // ok 

            if (empty($_SESSION['student_course']) && empty($_SESSION['student_proof'])):
                $jSON['trigger'] = AjaxErro("Não foi possível encontrar o simulado ao qual você está marcando esta opção! Atualize a página e tente novamente", E_USER_ERROR);
            else:                
                if (!empty($PostData['time'])):
                    if (!empty($_SESSION['student_course'])):
                        $Success = "Simulado finalizado";
                        $Redirect = "dashboard.php?wc=simulados/correcao&s=";
                    elseif (!empty($_SESSION['student_proof'])):
                        $Success = "Prova finalizada";
                        $Redirect = "dashboard.php?wc=cursos/correcao&p=";
                    endif;

                    $UpdateStudenClass['student_class_time_left'] = $PostData['time'];
                    $jSON['refresh'] = $_SESSION['student_class'];
                else:
                    if (!empty($_SESSION['student_course'])):
                        $Read->FullRead("SELECT "
                            . "s.course_timer, s.course_type, cl.student_class_play "
                            . "FROM " . DB_SIMUL_CLASSES . " cl "
                            . "INNER JOIN " . DB_SIMUL . " s ON s.course_id = cl.simulated_id "
                            . "WHERE cl.student_class_id = :class", "class={$_SESSION['student_class']}"
                        );
                        $Success = "Simulado finalizado";
                        $Redirect = "dashboard.php?wc=simulados/correcao&s=";
                        $TimeOut = date("Y-m-d H:i:s", strtotime("+{$Read->getResult()[0]['course_timer']} minutes", strtotime($Read->getResult()[0]['student_class_play'])));
                        
                    elseif (!empty($_SESSION['student_proof'])):
                        $Read->FullRead("SELECT "
                            . "p.pr_timer, p.pr_type, cl.student_class_play "
                            . "FROM " . DB_SIMUL_CLASSES . " cl "
                            . "INNER JOIN " . DB_SIMUL_PROOFS . " p ON p.pr_id = cl.pr_id "
                            . "WHERE cl.student_class_id = :class", "class={$_SESSION['student_class']}"
                        );
                        
                        $Success = "Prova finalizada";
                        $Redirect = "dashboard.php?wc=cursos/correcao&p=";
                        $TimeOut = date("Y-m-d H:i:s", strtotime("+{$Read->getResult()[0]['pr_timer']} minutes", strtotime($Read->getResult()[0]['student_class_play'])));
                    endif;

                    $data_inicio = new DateTime(date("Y-m-d H:i:s"));
                    $data_fim = new DateTime($TimeOut);
                    $dateInterval = $data_inicio->diff($data_fim);
                    
                    $TimeOut = str_pad($dateInterval->h, 2, '0', STR_PAD_LEFT) . ':' . str_pad($dateInterval->i, 2, '0', STR_PAD_LEFT) . ':' . str_pad($dateInterval->s, 2, '0', STR_PAD_LEFT);
                    $UpdateStudenClass['student_class_time_left'] = $TimeOut;
                endif;

                $UpdateStudenClass['student_class_check'] = 1;
                $UpdateStudenClass['student_class_stop'] = date("Y-m-d H:i:s");
                $Update->ExeUpdate(DB_SIMUL_CLASSES, $UpdateStudenClass, "WHERE student_class_id = :class", "class={$_SESSION['student_class']}");

                $jSON['success'] = "{$Success}!<br/><br/>Redirecionando para a página de correção";
                $jSON['redirect'] = "{$Redirect}{$_SESSION['student_class']}";
            endif;
            break;



        endswitch;

        //RETORNA O CALLBACK 
        if ($jSON):
            echo json_encode($jSON);
        else:
            $jSON['trigger'] = AjaxErro('<b class="icon-warning">OPSS:</b> Desculpe. Mas uma ação do sistema não respondeu corretamente. Ao persistir, contate o desenvolvedor!', E_USER_ERROR);
            echo json_encode($jSON);
        endif;
    else:
        //ACESSO DIRETO
        die('<br><br><br><center><h1>Acesso Restrito!</h1></center>');
    endif;
endif;
