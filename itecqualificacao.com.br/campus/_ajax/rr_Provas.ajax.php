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
$CallBack = 'rr_Provas';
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

        // AÇÕES FILTRO 
            case 'filterChange':
                $jSON['content'] = '';
        
                $Read->FullRead("SELECT subj_title, subj_id FROM " . DB_SIMUL_SUBJECTS . " WHERE segment_id = :id", "id={$PostData['segment']}");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Não há nenhum assunto vinculado à essa disciplina", E_USER_ERROR);
                else:
                    $Content = '';
                    foreach ($Read->getResult() as $Question):
                        $Content .= "<option value='{$Question['subj_id']}'>{$Question['subj_title']}</option>";
                    endforeach;
                    $jSON['content'] = $Content;
                endif;
                break;

            case 'filterResult':
                if (!isset($PostData['segment']) || !isset($PostData['category'])):
                    $jSON['trigger'] = AjaxErro("Selecione todos os campos para continuar!", E_USER_NOTICE);
                else:
                    $_SESSION['campus']['filter'] = $PostData;
                    $jSON['trigger'] = AjaxErro("Organizando resultados ....");
                    $jSON['redirect'] = 'dashboard.php?wc=base/home';
                endif;
                break;


        // AÇÕES DO EAD
            case 'proofTaskCheck':
                $jSON['autocheck'] = EAD_STUDENT_CLASS_AUTO_CHECK;
                $studend_class_id = (!empty($_SESSION['wc_student_class']) ? $_SESSION['wc_student_class'] : null);
                $start_time = (!empty($_SESSION['wc_student_task']) ? $_SESSION['wc_student_task'] : null);
                $user_id = (!empty($_SESSION['userLogin']['user_id']) ? $_SESSION['userLogin']['user_id'] : null);
                $end_time = 0;
    
                if ($studend_class_id && $start_time && $user_id):
                    $Read->FullRead("SELECT class_time FROM " . DB_EAD_CLASSES . " WHERE class_id = (SELECT class_id FROM " . DB_EAD_STUDENT_CLASSES . " WHERE user_id = :user AND student_class_id = :class AND student_class_free IS NULL)", "user={$user_id}&class={$studend_class_id}");
    
                    if ($Read->getResult()):
    
                        //SAVE CLASS TIME
                        $ClassTotalTime = $Read->getResult()[0]['class_time'];
    
                        if (EAD_STUDENT_CLASS_PERCENT):
                            $end_time = ceil(($start_time + ($Read->getResult()[0]['class_time'] * 60) * (EAD_STUDENT_CLASS_PERCENT / 100)));
                            $ClassTotalTime = floor($ClassTotalTime * (EAD_STUDENT_CLASS_PERCENT / 100));
                        endif;
    
                        if (EAD_STUDENT_CLASS_AUTO_CHECK):
                            if (time() >= $end_time):
                                $UpdateStudenClass = ['student_class_free' => 1, "student_class_check" => date("Y-m-d H:i:s")];
                                $Update->ExeUpdate(DB_EAD_STUDENT_CLASSES, $UpdateStudenClass, "WHERE student_class_id = :class", "class={$studend_class_id}");
                                $jSON['check'] = "<i class='flaticon2-checkmark'></i> " . date("d/m/Y H\hi");
                                $jSON['stop'] = true;
                                break;
                            endif;
                        endif;
    
                        if (time() > $end_time && !EAD_STUDENT_CLASS_AUTO_CHECK):
                            $UpdateStudenClass = ['student_class_free' => 1];
                            $Update->ExeUpdate(DB_EAD_STUDENT_CLASSES, $UpdateStudenClass, "WHERE student_class_id = :class", "class={$studend_class_id}");
                            $jSON['aprove'] = true;
                            $jSON['stop'] = true;
                            break;
                        else:
                            $Read->FullRead("SELECT student_class_seconds FROM " . DB_EAD_STUDENT_CLASSES . " WHERE student_class_id = :st_class", "st_class={$studend_class_id}");
                            if ($Read->getResult()):
                                $student_class_seconds = ['student_class_seconds' => $Read->getResult()[0]['student_class_seconds'] + 10];
                                $Update->ExeUpdate(DB_EAD_STUDENT_CLASSES, $student_class_seconds, "WHERE student_class_id = :st_class", "st_class={$studend_class_id}");
    
                                //RECOVER USER LAST VIEW TIME
                                $ClassFreeTime = floor($Read->getResult()[0]['student_class_seconds'] / 60);
                                if ($ClassFreeTime >= $ClassTotalTime):
                                    if (EAD_STUDENT_CLASS_AUTO_CHECK):
                                        $UpdateStudenClass = ['student_class_free' => 1, "student_class_check" => date("Y-m-d H:i:s")];
                                        $Update->ExeUpdate(DB_EAD_STUDENT_CLASSES, $UpdateStudenClass, "WHERE student_class_id = :class", "class={$studend_class_id}");
                                        $jSON['check'] = "<i class='flaticon2-checkmark'></i> " . date("d/m/Y H\hi");
                                        $jSON['stop'] = true;
                                        break;
                                    else:
                                        $UpdateStudenClass = ['student_class_free' => 1];
                                        $Update->ExeUpdate(DB_EAD_STUDENT_CLASSES, $UpdateStudenClass, "WHERE student_class_id = :class", "class={$studend_class_id}");
                                        $jSON['aprove'] = true;
                                        $jSON['stop'] = true;
                                        break;
                                    endif;
                                else:
                                    $jSON['waiting'] = true;
                                endif;
                            else:
                                $jSON['waiting'] = true;
                            endif;
                        endif;
                    else:
                        $jSON['stop'] = true;
                        break;
                    endif;
                else:
                    $jSON['stop'] = true;
                    break;
                endif;
                break;

            case 'proofTaskToggle':
                $studend_class_id = (!empty($_SESSION['wc_student_class']) ? $_SESSION['wc_student_class'] : null);
                $user_id = (!empty($_SESSION['userLogin']['user_id']) ? $_SESSION['userLogin']['user_id'] : null);

                if (!$user_id || !$studend_class_id):
                    $jSON['trigger'] = AjaxErro("Desculpe, não foi possível identificar seu login ou a tarefa acessada. As aulas devem ser feitas uma de cada vez.</p><p><b>EVITE ESSE ERRO:</b> Para evitar esse erro procure não abrir mais de uma aula em abas ao mesmo tempo.</p><p><a href='' class='btn btn_red icon-loop2' title=''>Atualizar Página Agora!</a></p><p>Por favor, atualize sua página e tente concluir novamente!", E_USER_ERROR);
                else:
                    $Read->FullRead("SELECT "
                        . "c.student_class_check "
                        . "FROM " . DB_EAD_STUDENT_CLASSES . " c "
                        . "INNER JOIN " . DB_EAD_CLASSES . " eadc ON eadc.class_id = c.class_id "
                        . "WHERE c.student_class_id = :class", "class={$studend_class_id}"
                    );
                    if ($Read->getResult()):
                        if (!empty($Read->getResult()[0]['student_class_check'])):
                            $UpdateStudenClass = ["student_class_check" => null];
                            $Update->ExeUpdate(DB_EAD_STUDENT_CLASSES, $UpdateStudenClass, "WHERE student_class_id = :class", "class={$studend_class_id}");
                            $jSON['trigger'] = AjaxErro("Aula marcada como pendente", E_USER_NOTICE);
                            $jSON['uncheck'] = true;
                        else:
                            $UpdateStudenClass = ['student_class_free' => 1, "student_class_check" => date("Y-m-d H:i:s")];
                            $Update->ExeUpdate(DB_EAD_STUDENT_CLASSES, $UpdateStudenClass, "WHERE student_class_id = :class", "class={$studend_class_id}");
                            $jSON['trigger'] = AjaxErro("<b> Aula concluída</b>");
                            $jSON['check'] = "<i class='flaticon2-checkmark'></i> " . date("d/m/Y H\hi");
                        endif;
                    else:
                        $jSON['trigger'] = AjaxErro("Tarefa não identificada! Atualize a página e tente novamente!", E_USER_ERROR);
                    endif;
                endif;
                break;
        
        
        // AÇÕES DAS PROVAS EAD
            case 'proofPlay':
                $Proof = $PostData['id'];
                $Read->FullRead("SELECT "
                    . "c.course_name "
                    . "FROM " . DB_SIMUL_PROOFS . " p "
                    . "INNER JOIN " . DB_EAD_COURSES . " c ON c.course_id = p.course_id "
                    . "WHERE pr_id = :pr", "pr={$Proof}"
                );
                if (!$Read->getResult()):
                    $jSON['error'] = "Erro ao processar! Atualize a tela e tente novamente!";
                else:
                    unset($_SESSION['student_course']);
                    $_SESSION['student_proof'] = $Proof;
                    $jSON['success'] = "Redirecionando para prova!";
                    $jSON['redirect'] = "dashboard.php?wc=cursos/prova&c={$Read->getResult()[0]['course_name']}&init=true";
                endif;
                break;



        // AÇÕES DAS QUESTÕES
            case 'questionMark':
                $Read->ExeRead(DB_SIMUL_QUEST_RESPONSES, "WHERE ques_id = :q AND user_id = :us", "us={$_SESSION['userLogin']['user_id']}&q={$PostData['question']}");
                if ($Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Você já respondeu essa questão", E_USER_NOTICE);
                elseif (in_array('', $PostData) || empty($PostData['response'])):
                    $jSON['trigger'] = AjaxErro("Por favor, selecione uma opção para continuar", E_USER_ERROR);
                else:
                    $Read->FullRead("SELECT "
                        . "o.opt_correct_answer, q.ques_obs "
                        . "FROM " . DB_SIMUL_QUEST . " q "
                        . "INNER JOIN " . DB_SIMUL_QUEST_OPT . " o ON o.opt_id = :opt "
                        . "WHERE q.ques_id = :q", "q={$PostData['question']}&opt={$PostData['response']}"
                    );
                    if (!$Read->getResult()):
                        $jSON['trigger'] = AjaxErro("Oops, algo deu errado ao responder essa questão!", E_USER_ERROR);
                    else:
                        $CorrectData = $Read->getResult()[0];
                        $Correct = $Read->getResult()[0]['opt_correct_answer'];
                        $NewMark = [
                            'res_status' => $Correct,
                            'user_id' => $_SESSION['userLogin']['user_id'],
                            'ques_id' => $PostData['question'],
                            'opt_id' => $PostData['response']
                        ];
                        
                        $Create->ExeCreate(DB_SIMUL_QUEST_RESPONSES, $NewMark);
                        if ($Create->getResult()):
                            $Content = '';
                            if ($Correct):
                                $Content = ''
                                . "<div class='result winner p-4'>"
                                    . "<h2><i class='flaticon2-laptop'></i> PARABÉNS VOCÊ ACERTOU</h2>"
                                    . $CorrectData['ques_obs']
                                . "</div>";
                            else:
                                $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$PostData['question']}");
                                $C=1;
                                $Options = range('A', 'Z');
                                foreach ($Read->getResult() as $Opt):
                                    $Option = $Options[($C - 1)];
                                    
                                    if ($Opt['opt_correct_answer'] == 1):
                                        $CorrAnswer['opt_content'] = $Opt['opt_content'];
                                        $CorrAnswer['option'] = $Option;
                                    endif;
                                    $C++;
                                endforeach;

                                $Content = ''
                                . "<div class='result lose p-4'>"
                                    . "<h2><i class='flaticon2-exclamation'></i> VOCÊ ERROU</h2>"
                                    . $CorrectData['ques_obs']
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
                            $jSON['callback'] = "setResponse('{$PostData['question']}', '" .($Correct ? 'winner' : 'lose'). "')";
                            $jSON['divcontent']["#q-{$PostData['question']} .j_ques-result"] = $Content;
                        endif;
                    endif;
                endif;
                break;

            case 'questionErrorModal':
                $Read->ExeRead(DB_SIMUL_QUEST_ERRORS, "WHERE user_id = :id AND ques_id = :q", "id={$_SESSION['userLogin']['user_id']}&q={$PostData['id']}");
                if ($Read->getResult()):
                    $Content = ''
                    . '<div class="alert alert-outline-primary">'
                        . '<div class="alert-icon"><i class="flaticon-warning"></i></div>'
                        . '<div class="alert-text">' .($Read->getResult()[0]['error_content']). '</div>'
                    . '</div>'
                    . "<p>Essa informação foi reportada por você. Nossa equipe " .($Read->getResult()[0]['error_status'] == 1 ? ' já analisou ': ' ainda não analisou '). " seu feedback.</p>";

                    $Footer = '<button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>';

                else:
                    $Content = ''
                    . '<form name="modal-form" action="" method="post" enctype="multipart/form-data">'
                        . '<input type="hidden" name="callback" value="rr_Provas"/>'
                        . '<input type="hidden" name="callback_action" value="questionError"/>'
                        . "<input type='hidden' name='question' value='{$PostData['id']}'/>"
                    
                        . '<div class="form-group">'
                            . '<label>Informe o que a questão tem de errado:</label>'
                            . "<textarea class='form-control' name='content' rows='5'></textarea>"
                        . '</div>'
                    
                        . "<img class='form_load d-none' load='true' alt='Enviando Requisição!' title='Enviando Requisição!' src='./_img/load.gif'/>"
                    . '</form>';
                    
                    $Footer = ''
                        . '<button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>'
                        . '<button type="button" class="btn btn-primary j_sendFormModal">Reportar</button>';
                    
                endif;

                $jSON['modal'] = [
                    'icon' => '<i class="flaticon2-warning"></i>',
                    'title' => 'Reportar erro',
                    'content' => $Content,
                    'footer' => $Footer
                ];
                break;

            case 'questionError':
                if (in_array('', $PostData) || strlen($PostData['content']) < 10):
                    $jSON['trigger'] = AjaxErro("Por favor, preencha o campo de texto para continuar (escreva um texto maior)", E_USER_ERROR);
                else:
                    $Report = [
                        'error_content' => '<p>' . nl2br($PostData['content']) . '</p>',
                        'user_id' => $_SESSION['userLogin']['user_id'],
                        'ques_id' => (int) $PostData['question'],
                    ];
                    $Create->ExeCreate(DB_SIMUL_QUEST_ERRORS, $Report);
                    if ($Create->getResult()):
                        $jSON['trigger'] = AjaxErro("Pronto! Nossa equipe será informada sobre o erro!<br><br>Obrigado pelo seu feedback");
                    else:
                        $jSON['trigger'] = AjaxErro("Oops! Algo deu errado, entre em contato com noss suporte via ". SITE_ADDR_EMAIL);
                    endif;
                    $jSON['forceclick'] = '*[data-dismiss="modal"]';
                endif;
                break;

            case 'questionCommentsModal':
                $Content = ''
                . "<div class='kt-chat' style='max-height:300px' id='chat-aside'>"
                    . "<div class='kt-scroll kt-scroll--pull ps ps--active-y' data-mobile-height='300' >"
                        . "<div class='kt-chat__messages'>";
                            $Read->FullRead("SELECT "
                                . "q.*, u.user_name, u.user_lastname, u.user_thumb  "
                                . "FROM " . DB_SIMUL_QUEST_MESSAGES . " q "
                                . "INNER JOIN " . DB_USERS . " u ON u.user_id = u.user_id "
                                . "WHERE q.ques_id = :q GROUP BY q.msg_id ORDER BY msg_date ASC ", "&q={$PostData['id']}"
                            );
                            if (!$Read->getResult()):
                                $Content .= ""
                                . '<div class="alert alert-solid-brand alert-bold">'
                                    . '<div class="alert-text">Ainda não existem comentários sobre essa questão!</div>'
                                . '</div>';
                            else:
                                foreach ($Read->getResult() as $Msg):
                                    extract($Msg);

                                    $Now = new Datetime();
                                    $Ago = new Datetime(date("Y-m-d H:i:s", strtotime($msg_date)));
                                    $Diff = $Now->diff($Ago);

                                    if ($Diff->format('%d') >= 1):
                                        $Diff = $Diff->format('%d') . ($Diff->format('%d') == 1 ? ' dia': ' dias');
                                    elseif ($Diff->format('%h') >= 1):
                                        $Diff = $Diff->format('%h') . ($Diff->format('%h') == 1 ? ' hora': ' horas');
                                    else:
                                        $Diff = $Diff->format('%i') . ($Diff->format('%i') == 1 ? ' minuto': ' minutos');
                                    endif;

                                    $UserThumb = BASE . '/tim.php?src=campus/_img/no_avatar.jpg&w=50&h=50';
                                    if (file_exists("../../uploads/{$user_thumb}") && !is_dir("../../uploads/{$user_thumb}")):
                                        $UserThumb = BASE . "/tim.php?src=uploads/{$user_thumb}&w=50&h=50";
                                    endif;

                                    $Content .= ''
                                    . "<div class='kt-chat__message'>"
                                        . "<div class='kt-chat__user'>"
                                            . "<span class='kt-media kt-media--circle kt-media--sm'> "
                                                . "<img src='{$UserThumb}'>"
                                            . "</span>"
                                            . "<a class='kt-chat__username' style='pointer-events:none'>{$user_name} {$user_lastname}</a>"
                                            . "<span class='kt-chat__datetime'>{$Diff}</span>"
                                        . "</div>"
                                        . "<div class='kt-chat__text kt-bg-light-success'>{$msg_content}</div>"
                                    . "</div>";
                                endforeach;
                            endif;
                        $Content .= ''
                        . "</div>"
                    . "</div>"
                . "</div>"
                . "<hr>"
                . '<form name="modal-form" action="" method="post" enctype="multipart/form-data">'
                    . '<input type="hidden" name="callback" value="rr_Provas"/>'
                    . '<input type="hidden" name="callback_action" value="questionComments"/>'
                    . "<input type='hidden' name='ques' value='{$PostData['id']}'/>"
                    . '<div class="form-group mce-height">'
                        . '<label>Deixe seu comentário:</label>'
                        . "<textarea class='form-control work_mce_basic' name='content' rows='5'></textarea>"
                    . '</div>'
                    . "<img class='form_load d-none' load='true' alt='Enviando Requisição!' title='Enviando Requisição!' src='./_img/load.gif'/>"
                . '</form>';
                
                $jSON['modal'] = [
                    'icon' => '<i class="flaticon2-group"></i>',
                    'size' => 'large',
                    'title' => 'Comentários',
                    'content' => $Content,
                    'footer' => ''
                        . '<button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>'
                        . '<button type="button" class="btn btn-primary j_sendFormModal">Comentar</button>',
                    'callback' => ['plugginTinyBasic', 'KTAppChat.init']
                ];
                break;

            case 'questionComments':
                $Message = (string) $PostData['content'];
                
                $Read->ExeRead(DB_SIMUL_QUEST, "WHERE ques_id = :id", "id={$PostData['ques']}");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Oops! Houve um erro ao encontrar a questão! Atualize a página e tente novamente!", E_USER_ERROR);
                else:
                    unset($PostData);

                    $Question = $Read->getResult()[0]['ques_id'];
                    $Read->ExeRead(DB_SIMUL_QUEST_MESSAGES, "WHERE user_id = :id AND ques_id = :q", "id={$_SESSION['userLogin']['user_id']}&q={$Question}");
                    if ($Read->getResult()):
                        $jSON['trigger'] = AjaxErro("Oops! Você já comentou nesta questão!", E_USER_NOTICE);
                    else:
                        $NewComm = [
                            'user_id' => $_SESSION['userLogin']['user_id'],
                            'msg_content' => $Message,
                            'ques_id' => $Question
                        ];
                        $Create->ExeCreate(DB_SIMUL_QUEST_MESSAGES, $NewComm);
                        $jSON['trigger'] = AjaxErro("Obrigado pelo seu comentário {$_SESSION['userLogin']['user_name']}!");
                        $jSON['forceclick'] = '*[data-dismiss="modal"]';
                    endif;
                endif;
                break;




        // ABRIR ESTATISTICAS DE QUESTAO
            case 'questionStats':
                $Read->FullRead("SELECT q.ques_id, "
                    . "(SELECT COUNT(r.res_id) FROM " .DB_SIMUL_QUEST_RESPONSES. " r WHERE r.ques_id = q.ques_id) AS Total, "
                    . "(SELECT COUNT(r.res_id) FROM " .DB_SIMUL_QUEST_RESPONSES. " r WHERE r.ques_id = q.ques_id AND r.res_status = 1) AS Acertos "
                    . "FROM " . DB_SIMUL_QUEST . " q "
                    . "WHERE q.ques_id = :id", "id={$PostData['id']}"
                );
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Ooops, algo deu errado ao buscar essa questão. Tente novamente!", E_USER_ERROR);
                else:
                    $Result = $Read->getResult()[0];

                    // Pizza com média de erros e acertos
                    $cartPizza[] = [
                        "title" => "Erros",
                        "data" => ($Result['Total'] - $Result['Acertos']),
                    ];
    
                    $cartPizza[] = [
                        "title" => "Acertos",
                        "data" => $Result['Acertos']
                    ];
                    
                    // Lista de alternativas mais respondidas
                    $Read->FullRead("SELECT o.*, "
                        . "(SELECT COUNT(r.res_id) FROM " .DB_SIMUL_QUEST_RESPONSES. " r WHERE r.opt_id = o.opt_id) AS Total "
                        . "FROM " . DB_SIMUL_QUEST_OPT . " o "
                        . "WHERE o.ques_id = :id ORDER BY o.opt_order ASC", "id={$PostData['id']}"
                    );
                    if ($Read->getResult()):
                        $C=1;
                        $Letters = range('A', 'Z');
                        $cartBar = array();
                        foreach ($Read->getResult() as $Data):
                            $Option = $Letters[($C - 1)];
                            $cartBar[] = [
                                "option" => $Option,
                                "marks" => $Data['Total']
                            ];
                            $C++;
                        endforeach;
                    endif;
    
                    $Content = ''
                    . "<p class='text-center'><b>Média de Erros e Acertos</b></p>"
                    . '<div id="kt_amcharts_12" style="height:278px;"></div>'
                    . "<p class='text-center mt-5'><b>Alternativas mais respondidas</b></p>"
                    . '<div id="kt_amcharts_1" style="height:200px;"></div>';
                    
                    $jSON['modal'] = [
                        'icon' => '<i class="flaticon2-refresh-1"></i>',
                        'size' => 'medium',
                        'title' => 'Estatísticas',
                        'content' => $Content,
                        'footer' => '<div class="text-center w-100"><button type="button" class="btn btn-primary" data-dismiss="modal">Fechar Estatísticas</button></div>',
                        'callback' => ['callChart(' .json_encode($cartBar). ', ' .json_encode($cartPizza). ')']
                    ];
                endif;



                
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
