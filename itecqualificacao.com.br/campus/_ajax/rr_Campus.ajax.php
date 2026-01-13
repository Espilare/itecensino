<?php

session_start();
require '../../_app/Config.inc.php';

if (!APP_EAD || empty($_SESSION['userLogin']) || empty($_SESSION['userLogin']['user_level'])):
    $jSON['trigger'] = AjaxErro('<b class="icon-warning">OPPSSS:</b> Você não tem permissão para essa ação ou não está logado como administrador!', E_USER_ERROR);
    echo json_encode($jSON);
    die;
endif;

usleep(50000);

//DEFINE O CALLBACK E RECUPERA O POST
$jSON = null;
$CallBack = 'rr_Campus';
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

            case 'supportNew':
                $studend_class_id = (!empty($_SESSION['wc_student_class']) ? $_SESSION['wc_student_class'] : null);

                //ALL CHECK
                if (empty($_SESSION['userLogin'])):
                    $jSON['redirect'] = BASE . "/campus/login/restrito";
                    break;
                elseif (!$studend_class_id):
                    $jSON['trigger'] = AjaxErro("<b>Aula não identificada!</b> <br/>Desculpe {$_SESSION['userLogin']['user_name']}, para enviar sua dúvida antes atualize a página", E_USER_NOTICE);
                    break;
                elseif (empty($PostData['ticket_content'])):
                    $jSON['trigger'] = AjaxErro("<b>O que quer perguntar {$_SESSION['userLogin']['user_name']}?</b><br/>Para enviar uma dúvida, é preciso escrever sua dúvida :)", E_USER_NOTICE);
                    break;
                endif;

                //VALIDATE TICKET
                $TicketContent = $PostData['ticket_content'];

                if (empty($TicketContent)):
                    $jSON['trigger'] = AjaxErro("Tarefa não identificada {$_SESSION['userLogin']['user_name']},", "Atualize a página e tente enviar sua dúvida novamente!", E_USER_NOTICE);
                else:
                    $Read->FullRead("SELECT course_id, class_id FROM " . DB_EAD_STUDENT_CLASSES . " WHERE student_class_id = :class", "class={$studend_class_id}");
                    if (!$Read->getResult()):
                        $jSON['trigger'] = AjaxErro("<b>Aula não identificada!</b> <br/>Desculpe {$_SESSION['userLogin']['user_name']}, para enviar sua dúvida antes atualize a página", E_USER_NOTICE);
                    else:
                        $SupportClass = $Read->getResult()[0];

                        //CREATE SUPPORT OR RESPONSE
                        $Read->FullRead("SELECT user_id, support_id FROM " . DB_EAD_SUPPORT . " WHERE user_id = :user AND class_id = :class", "user={$_SESSION['userLogin']['user_id']}&class={$SupportClass['class_id']}");
                        if (!$Read->getResult()):
                            $CreateTicket = ['user_id' => $_SESSION['userLogin']['user_id'], 'enrollment_id' => $_SESSION['wc_student_enrollment_id'], 'class_id' => $SupportClass['class_id'], 'support_content' => $TicketContent, 'support_status' => 1, 'support_open' => date("Y-m-d H:i:s")];
                            $Create->ExeCreate(DB_EAD_SUPPORT, $CreateTicket);

                            $UserThumb = "../../uploads/{$_SESSION['userLogin']['user_thumb']}";
                            $SuportUserThumb = (file_exists($UserThumb) && !is_dir($UserThumb) ? "uploads/{$_SESSION['userLogin']['user_thumb']}" : false);

                            $Content = ''
                            . "<div class='kt-portlet kt-portlet--support mb-0' id='{$Create->getResult()}'>"
                                . "<div class='kt-portlet__body'>"
                                    . "<div class='kt-widget kt-widget--user-profile-3'>"
                                        . "<div class='kt-widget__top'>";
                                            if ($SuportUserThumb):
                                                $Content .= "<div class='kt-widget__media'><img src='".BASE."/tim.php?src={$SuportUserThumb}&w=280&h=280'></div>";
                                            else: 
                                                $Letters = array();
                                                $Letters[0] = substr($_SESSION['userLogin']['user_name'], 0, 1);
                                                $Letters[1] = substr($_SESSION['userLogin']['user_lastname'], 0, 1);
                                                $Content .= "<div class='kt-widget__pic kt-widget__pic--primary kt-font-primary kt-font-bolder kt-font-light'>" . implode('', $Letters) . "</div>";
                                            endif; 
                                            $Content .= ''
                                            . "<div class='kt-widget__content'>"
                                                . "<div class='kt-widget__head'>"
                                                    . "<div class='kt-widget__user'>"
                                                        . "<span class='kt-widget__username mr-3'>"
                                                            . "<b class='kt-font-boldest'>{$_SESSION['userLogin']['user_name']} {$_SESSION['userLogin']['user_lastname']}</b>"
                                                            . "<span class='kt-font-md ml-2'>perguntou dia " . date('d/m/Y H\hi') . "</span>"
                                                        . "</span><span class='kt-badge kt-badge--bolder kt-badge kt-badge--inline kt-badge--unified-danger'>EM ABERTO</span>"
                                                    . "</div>"
                                                . "</div>"
                                                . "<div class='kt-widget__info mt-4'>"
                                                    . "<div class='kt-widget__desc kt-font-lg'>{$TicketContent}</div>"
                                                . "</div>"
                                            . "</div>"
                                        . "</div>"
                                    . "</div>"
                                . "</div>"
                            . "</div>";
                            $jSON['prepend']['.j_support'] = $Content;
                            $jSON['trigger'] = AjaxErro("<b>Sucesso!</b><br/>Pronto {$_SESSION['userLogin']['user_name']}, agora basta aguardar uma resposta do nosso suporte :)");

                            //ALERT TUTOR FOR NEW TICKET
                            if (EAD_TASK_SUPPORT_EMAIL && Check::Email(EAD_TASK_SUPPORT_EMAIL)):
                                $Read->FullRead("SELECT course_title FROM " . DB_EAD_COURSES . " WHERE course_id = (SELECT course_id FROM " . DB_EAD_STUDENT_CLASSES . " WHERE student_class_id = :class)", "class={$studend_class_id}");
                                $MailCourseTitle = ($Read->getResult() ? $Read->getResult()[0]['course_title'] : 'N/A');

                                $Read->FullRead("SELECT class_title, class_name FROM " . DB_EAD_CLASSES . " WHERE class_id = (SELECT class_id FROM " . DB_EAD_STUDENT_CLASSES . " WHERE student_class_id = :class)", "class={$studend_class_id}");
                                $MailClassTitle = ($Read->getResult() ? $Read->getResult()[0]['class_title'] : 'N/A');
                                $MailClassName = ($Read->getResult() ? $Read->getResult()[0]['class_name'] : 'N/A');

                                require '../_tpl/Client.email.php';
                                $MailBody = "
                                    <p style='font-size: 1.4em;'>Nova dúvida para responder,</p>
                                    <p>{$_SESSION['userLogin']['user_name']} acabou de enviar uma dúvida na aula <b>{$MailClassTitle}</b> do curso <b>{$MailCourseTitle}.</b></p>
                                    <p><b>IMPORTANTE:</b> Quanto antes responder as dúvidas, melhor é a avaliação de seus alunos para o suporte prestado!</p>
                                    <p style='font-size: 1.2em;'><b><a href='" . BASE . "/campus/tarefa/{$MailClassName}#{$Create->getResult()}' title='Responder dúvida agora!'>RESPONDER AGORA!</a></b></p>
                                    <p>Você também pode responder todas as dúvidas de forma otimizada no menu suporte da plataforma!</p>
                                    <p>...</p>
                                    <p><b>Dúvida de {$_SESSION['userLogin']['user_name']}:</b> {$TicketContent}</p>
                                    <p>...</p>
                                    <p>Este e-mail automático não deve ser respondido!</p>
                                ";

                                $MailContent = str_replace("#mail_body#", $MailBody, $MailContent);
                                $Email = new Email;
                                $Email->EnviarMontando("#" . str_pad($Create->getResult(), 4, 0, 0) . " - Nova dúvida em aberto!", $MailContent, SITE_NAME, MAIL_USER, MAIL_SENDER, EAD_TASK_SUPPORT_EMAIL);
                            endif;
                        else:
                            $SupportResponseId = $Read->getResult()[0]['support_id'];
                            $CreateResponse = ['user_id' => $_SESSION['userLogin']['user_id'], 'enrollment_id' => $_SESSION['wc_student_enrollment_id'], 'support_id' => $SupportResponseId, 'response_content' => $TicketContent, 'response_open' => date("Y-m-d H:i:s")];
                            $Create->ExeCreate(DB_EAD_SUPPORT_REPLY, $CreateResponse);

                            $UpdateTicket = ['support_status' => 1, 'support_reply' => date("Y-m-d H:i:s"), 'support_close' => null, 'support_review' => null, 'support_comment' => null];
                            $Update->ExeUpdate(DB_EAD_SUPPORT, $UpdateTicket, "WHERE support_id = :support", "support={$Read->getResult()[0]['support_id']}");

                            $UserThumb = "../../uploads/{$_SESSION['userLogin']['user_thumb']}";
                            $SuportUserThumb = (file_exists($UserThumb) && !is_dir($UserThumb) ? "uploads/{$_SESSION['userLogin']['user_thumb']}" : false);

                            $Content = ''
                            . "<div class='kt-portlet kt-portlet--support mb-0 mb-0 ml-5 response' id='{$Create->getResult()}'>"
                                . "<div class='kt-portlet__body'>"
                                    . "<div class='kt-widget kt-widget--user-profile-3'>"
                                        . "<div class='kt-widget__top'>";
                                            if ($SuportUserThumb):
                                                $Content .= "<div class='kt-widget__media'><img src='".BASE."/tim.php?src={$SuportUserThumb}&w=280&h=280'></div>";
                                            else: 
                                                $Letters = array();
                                                $Letters[0] = substr($_SESSION['userLogin']['user_name'], 0, 1);
                                                $Letters[1] = substr($_SESSION['userLogin']['user_lastname'], 0, 1);
                                                $Content .= "<div class='kt-widget__pic kt-widget__pic--primary kt-font-primary kt-font-bolder kt-font-light'>" . implode('', $Letters) . "</div>";
                                            endif; 
                                            $Content .= ''
                                            . "<div class='kt-widget__content'>"
                                                . "<div class='kt-widget__head'>"
                                                    . "<div class='kt-widget__user'>"
                                                        . "<span class='kt-widget__username mr-3'>"
                                                            . "<b class='kt-font-boldest'>{$_SESSION['userLogin']['user_name']} {$_SESSION['userLogin']['user_lastname']}</b>"
                                                            . "<span class='kt-font-md ml-2'>respondeu em " . date('d/m/Y H\hi') . "</span>"
                                                        . "</span>"
                                                    . "</div>"
                                                . "</div>"
                                                . "<div class='kt-widget__info mt-4'>"
                                                    . "<div class='kt-widget__desc kt-font-lg'>{$TicketContent}</div>"
                                                . "</div>"
                                            . "</div>"
                                        . "</div>"
                                    . "</div>"
                                . "</div>"
                            . "</div>";
                            $jSON['append'][".j_support-response"] = $Content;
                            $jSON['trigger'] = AjaxErro("<b>Sucesso!</b><br/>Pronto {$_SESSION['userLogin']['user_name']}, agora basta aguardar uma resposta do nosso suporte :)");

                            //ALERT TUTOR FOR RESPONSE
                            if (EAD_TASK_SUPPORT_EMAIL && Check::Email(EAD_TASK_SUPPORT_EMAIL)):
                                $Read->FullRead("SELECT course_title FROM " . DB_EAD_COURSES . " WHERE course_id = (SELECT course_id FROM " . DB_EAD_STUDENT_CLASSES . " WHERE student_class_id = :class)", "class={$studend_class_id}");
                                $MailCourseTitle = ($Read->getResult() ? $Read->getResult()[0]['course_title'] : 'N/A');

                                $Read->FullRead("SELECT class_title, class_name FROM " . DB_EAD_CLASSES . " WHERE class_id = (SELECT class_id FROM " . DB_EAD_STUDENT_CLASSES . " WHERE student_class_id = :class)", "class={$studend_class_id}");
                                $MailClassTitle = ($Read->getResult() ? $Read->getResult()[0]['class_title'] : 'N/A');
                                $MailClassName = ($Read->getResult() ? $Read->getResult()[0]['class_name'] : 'N/A');

                                require '../_tpl/Client.email.php';
                                $MailBody = "
                                    <p style='font-size: 1.4em;'>Nova resposta em uma dúvida,</p>
                                    <p>{$_SESSION['userLogin']['user_name']} acabou de enviar uma resposta em sua dúvida da aula <b>{$MailClassTitle}</b> no curso <b>{$MailCourseTitle}.</b></p>
                                    <p><b>IMPORTANTE:</b> Quanto antes responder as dúvidas, melhor é a avaliação de seus alunos para o suporte prestado!</p>
                                    <p style='font-size: 1.2em;'><b><a href='" . BASE . "/campus/tarefa/{$MailClassName}#{$SupportResponseId}' title='Responder dúvida agora!'>RESPONDER AGORA!</a></b></p>
                                    <p>Você também pode responder todas as dúvidas de forma otimizada no menu suporte da plataforma!</p>
                                    <p>...</p>
                                    <p><b>Resposta de {$_SESSION['userLogin']['user_name']}:</b> {$TicketContent}</p>
                                    <p>...</p>
                                    <p>Este e-mail automático não deve ser respondido!</p>
                                ";

                                $MailContent = str_replace("#mail_body#", $MailBody, $MailContent);
                                $Email = new Email;
                                $Email->EnviarMontando("#" . str_pad($SupportResponseId, 4, 0, 0) . " - Nova resposta em uma dúvida!", $MailContent, SITE_NAME, MAIL_USER, MAIL_SENDER, EAD_TASK_SUPPORT_EMAIL);
                            endif;
                        endif;
                        $jSON['clear'] = true;
                    endif;
                endif;
                break;

            case 'supportResponseModal':
                $Content = ''
                . '<form name="modal-form" class="support-modal" action="" method="post" enctype="multipart/form-data">'
                    . '<input type="hidden" name="callback" value="rr_Campus"/>'
                    . '<input type="hidden" name="callback_action" value="supportResponse"/>'
                    . "<input type='hidden' name='support_id' value='{$PostData['id']}'/>"
                
                    . '<div class="form-group">'
                        . '<label>Escreva sua resposta:</label>'
                        . "<textarea class='work_mce_basic' name='ticket_content'/>"
                    . '</div>'
                    . "<img class='form_load d-none' load='true' alt='Enviando Requisição!' title='Enviando Requisição!' src='./_img/load.gif'/>"
                . '</form>';
                
                $jSON['modal'] = [
                    'icon' => '<i class="fas fa-comment-dots"></i>',
                    'title' => 'Adicionar Resposta',
                    'content' => $Content,
                    'footer' => ''
                        . '<button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>'
                        . '<button type="button" class="btn btn-primary j_sendFormModal"><i class="fas fa-comment-dots"></i> Enviar Resposta</button>',
                    'callback' => ['plugginTinyBasic']
                ];
                break;

            case 'supportResponse':
                $support_id = (!empty($PostData['support_id']) ? $PostData['support_id'] : null);
                $studend_class_id = (!empty($_SESSION['wc_student_class']) ? $_SESSION['wc_student_class'] : null);

                if (empty($_SESSION['userLogin'])):
                    $jSON['redirect'] = BASE . "/campus/login/restrito";
                    break;
                elseif (!$support_id || !$studend_class_id):
                    $jSON['trigger'] = AjaxErro("<b>Aula não identificada!</b><br/>Desculpe {$_SESSION['userLogin']['user_name']}, para avaliar o suporte, antes atualize a página :/", E_USER_ERROR);
                    break;
                endif;

                if (empty($PostData['ticket_content'])):
                    $jSON['trigger'] = AjaxErro("Oppsss {$_SESSION['userLogin']['user_name']}, você esqueceu de escrever sua resposta!", E_USER_NOTICE);
                else:
                    //VALIDATE TICKET CONTENT
                    $PregContent = preg_replace("/<p[^>]*>[\s|&nbsp;\ ]*<\/p>/", '', $PostData['ticket_content']);
                    $TicketContent = str_replace("\r\n", "", $PregContent);

                    //VALID THUMB
                    $UserThumb = "../../uploads/{$_SESSION['userLogin']['user_thumb']}";
                    $SuportUserThumb = (file_exists($UserThumb) && !is_dir($UserThumb) ? "uploads/{$_SESSION['userLogin']['user_thumb']}" : null);

                    //READ USER
                    $Read->FullRead("SELECT user_id FROM " . DB_EAD_SUPPORT . " WHERE support_id = :support", "support={$support_id}");
                    $UserResponderId = $Read->getResult()[0]['user_id'];

                    if (!$Read->getResult()):
                        $jSON['trigger'] = AjaxErro("Desculpe {$_SESSION['userLogin']['user_name']}, mas não foi possível identificar a dúvida. Recarregue a página!", E_USER_ERROR);
                        break;
                    endif;

                    //RESPONSE UPDATE STATUS
                    $SetSupportStatus = 1;
                    if ($UserResponderId != $_SESSION['userLogin']['user_id'] || $_SESSION['userLogin']['user_level'] > 5):
                        if ($_SESSION['userLogin']['user_level'] > 5):
                            //REPLY BY ADMIN
                            $SetSupportStatus = 2;
                        else:
                            //REPLY BY OTHER STUDENT
                            $SetSupportStatus = (EAD_TASK_SUPPORT_STUDENT_RESPONSE ? 2 : 1);
                        endif;
                    endif;

                    //RESPONSE UPDATE DATA
                    $ReponseUpdate = ['support_status' => $SetSupportStatus, 'support_reply' => date("Y-m-d H:i:s"), 'support_close' => null, 'support_review' => null, 'support_comment' => null];
                    $Update->ExeUpdate(DB_EAD_SUPPORT, $ReponseUpdate, "WHERE support_id = :support", "support={$support_id}");

                    //REPLY CREATE
                    $CreateReply = ['user_id' => $_SESSION['userLogin']['user_id'], 'enrollment_id' => $_SESSION['wc_student_enrollment_id'], 'support_id' => $support_id, 'response_content' => $TicketContent, 'response_open' => date("Y-m-d H:i:s")];
                    $Create->ExeCreate(DB_EAD_SUPPORT_REPLY, $CreateReply);

                    if ($UserResponderId == $_SESSION['userLogin']['user_id']):
                        //ALERT ADMIN :: Avisa admin sobre novo ticket!
                        if (EAD_TASK_SUPPORT_EMAIL && Check::Email(EAD_TASK_SUPPORT_EMAIL)):
                            $Read->FullRead("SELECT course_title FROM " . DB_EAD_COURSES . " WHERE course_id = (SELECT course_id FROM " . DB_EAD_STUDENT_CLASSES . " WHERE student_class_id = :class)", "class={$studend_class_id}");
                            $MailCourseTitle = ($Read->getResult() ? $Read->getResult()[0]['course_title'] : 'N/A');

                            $Read->FullRead("SELECT class_title, class_name FROM " . DB_EAD_CLASSES . " WHERE class_id = (SELECT class_id FROM " . DB_EAD_STUDENT_CLASSES . " WHERE student_class_id = :class)", "class={$studend_class_id}");
                            $MailClassTitle = ($Read->getResult() ? $Read->getResult()[0]['class_title'] : 'N/A');
                            $MailClassName = ($Read->getResult() ? $Read->getResult()[0]['class_name'] : 'N/A');

                            require '../_tpl/Client.email.php';
                            $MailBody = "
                                    <p style='font-size: 1.4em;'>Nova resposta em uma dúvida,</p>
                                    <p>{$_SESSION['userLogin']['user_name']} acabou de enviar uma resposta em sua dúvida da aula <b>{$MailClassTitle}</b> no curso <b>{$MailCourseTitle}.</b></p>
                                    <p><b>IMPORTANTE:</b> Quanto antes responder as dúvidas, melhor é a avaliação de seus alunos para o suporte prestado!</p>
                                    <p style='font-size: 1.2em;'><b><a href='" . BASE . "/campus/tarefa/{$MailClassName}#{$support_id}' title='Responder dúvida agora!'>RESPONDER AGORA!</a></b></p>
                                    <p>Você também pode responder todas as dúvidas de forma otimizada no menu suporte da plataforma!</p>
                                    <p>...</p>
                                    <p><b>Resposta de {$_SESSION['userLogin']['user_name']}:</b> {$TicketContent}</p>
                                    <p>...</p>
                                    <p>Este e-mail automático não deve ser respondido!</p>
                                ";

                            $MailContent = str_replace("#mail_body#", $MailBody, $MailContent);
                            $Email = new Email;
                            $Email->EnviarMontando("#" . str_pad($support_id, 4, 0, 0) . " - Nova resposta em uma dúvida!", $MailContent, SITE_NAME, MAIL_USER, MAIL_SENDER, EAD_TASK_SUPPORT_EMAIL);
                        endif;
                    else:
                        //ALERT RESPONDER :: Avisa aluno sobre nova resposta!
                        $Read->FullRead("SELECT user_name, user_lastname, user_email, user_genre FROM " . DB_USERS . " WHERE user_id = :user", "user={$UserResponderId}");
                        $UserResponderData = $Read->getResult()[0];
                        $UserGenreString = ($Read->getResult()[0]['user_genre'] == 1 ? 'o' : 'a');

                        $Read->FullRead("SELECT course_title FROM " . DB_EAD_COURSES . " WHERE course_id = (SELECT course_id FROM " . DB_EAD_STUDENT_CLASSES . " WHERE student_class_id = :class)", "class={$studend_class_id}");
                        $MailCourseTitle = ($Read->getResult() ? $Read->getResult()[0]['course_title'] : 'N/A');

                        $Read->FullRead("SELECT class_title, class_name FROM " . DB_EAD_CLASSES . " WHERE class_id = (SELECT class_id FROM " . DB_EAD_STUDENT_CLASSES . " WHERE student_class_id = :class)", "class={$studend_class_id}");
                        $MailClassTitle = ($Read->getResult() ? $Read->getResult()[0]['class_title'] : 'N/A');
                        $MailClassName = ($Read->getResult() ? $Read->getResult()[0]['class_name'] : 'N/A');

                        require '../_tpl/Client.email.php';
                        $MailBody = "
                            <p style='font-size: 1.4em;'>Prezad{$UserGenreString} {$UserResponderData['user_name']},</p>
                            <p>{$_SESSION['userLogin']['user_name']} acabou de enviar uma resposta em sua dúvida!</p>
                            <p>Para responder, efetue <a href='" . BASE . "/campus' title='Acessar minha conta na plataforma!'>login aqui</a> e acesse a aula <b>{$MailClassTitle}</b> do curso <b>{$MailCourseTitle}.</b></p>
                            <p>Já esta logad{$UserGenreString} na plataforma? Então acesse diretamente <a href='" . BASE . "/campus/tarefa/{$MailClassName}#{$support_id}' title='Acessar aula {$MailClassTitle}!'>clicando aqui!</a></p>
                            <p><b>IMPORTANTE:</b> Para concluir sua dúvida envie sua avaliação no ticket, ou adicione outra resposta para tirar mais dúvidas!</p>
                            <p>...</p>
                            <p>Se tiver qualquer problema, não deixe de responder este e-mail!</p>
                        ";

                        $MailContent = str_replace("#mail_body#", $MailBody, $MailContent);
                        $Email = new Email;
                        $Email->EnviarMontando("#" . str_pad($support_id, 4, 0, 0) . " - Sua dúvida foi respondida!", $MailContent, MAIL_SENDER, MAIL_USER, "{$UserResponderData['user_name']} {$UserResponderData['user_lastname']}", $UserResponderData['user_email']);
                    endif;

                    //RETURN REPLY
                    $Content = ''
                    . "<div class='kt-portlet kt-portlet--support mb-0 mb-0 ml-5 response' id='{$Create->getResult()}'>"
                        . "<div class='kt-portlet__body'>"
                            . "<div class='kt-widget kt-widget--user-profile-3'>"
                                . "<div class='kt-widget__top'>";
                                    if ($SuportUserThumb):
                                        $Content .= "<div class='kt-widget__media'><img src='".BASE."/tim.php?src={$SuportUserThumb}&w=280&h=280'></div>";
                                    else: 
                                        $Letters = array();
                                        $Letters[0] = substr($_SESSION['userLogin']['user_name'], 0, 1);
                                        $Letters[1] = substr($_SESSION['userLogin']['user_lastname'], 0, 1);
                                        $Content .= "<div class='kt-widget__pic kt-widget__pic--primary kt-font-primary kt-font-bolder kt-font-light'>" . implode('', $Letters) . "</div>";
                                    endif; 
                                    $Content .= ''
                                    . "<div class='kt-widget__content'>"
                                        . "<div class='kt-widget__head'>"
                                            . "<div class='kt-widget__user'>"
                                                . "<span class='kt-widget__username mr-3'>"
                                                    . "<b class='kt-font-boldest'>{$_SESSION['userLogin']['user_name']} {$_SESSION['userLogin']['user_lastname']}</b>"
                                                    . "<span class='kt-font-md ml-2'>respondeu em " . date('d/m/Y H\hi') . "</span>"
                                                . "</span>"
                                            . "</div>"
                                        . "</div>"
                                        . "<div class='kt-widget__info mt-4'>"
                                            . "<div class='kt-widget__desc kt-font-lg'>{$TicketContent}</div>"
                                        . "</div>"
                                    . "</div>"
                                . "</div>"
                            . "</div>"
                        . "</div>"
                    . "</div>";
                    $jSON['append'][".j_support-response"] = $Content;
                    $jSON['trigger'] = AjaxErro("<b>Sucesso!</b><br/>Pronto {$_SESSION['userLogin']['user_name']}, agora basta aguardar uma resposta do nosso suporte :)");
                    $jSON['forceclick'] = "[data-dismiss='modal']";
                    $jSON['clear'] = true;
                endif;
                break;

            case 'supportRatingModal':
                $Content = ''
                . '<form name="modal-form" class="support-modal" action="" method="post" enctype="multipart/form-data">'
                    . '<input type="hidden" name="callback" value="rr_Campus"/>'
                    . '<input type="hidden" name="callback_action" value="supportRating"/>'
                    . "<input type='hidden' name='support_id' value='{$PostData['id']}'/>"
                    
                    . "<div class='sup-rating text-center row d-flex align-items-center justify-content-center'>"
                        . "<div class='label-moji'>"
                            . "<input id='rate1' type='radio' name='support_review' value='1'>"
                        . "<label for='rate1' class='lbl lbl-rate1'>Péssimo</label>"
                        . "</div>"
                        . "<div class='label-moji'>"
                            . "<input id='rate2' type='radio' name='support_review' value='2'>"
                        . "<label for='rate2' class='lbl lbl-rate2'>Ruim</label>"
                        . "</div>"
                        . "<div class='label-moji'>"
                            . "<input id='rate3' type='radio' name='support_review' value='3'>"
                        . "<label for='rate3' class='lbl lbl-rate3'>Bom</label>"
                        . "</div>"
                        . "<div class='label-moji'>"
                            . "<input id='rate4' type='radio' name='support_review' value='4'>"
                        . "<label for='rate4' class='lbl lbl-rate4'>Ótimo</label>"
                        . "</div>"
                        . "<div class='label-moji'>"
                            . "<input id='rate5' type='radio' name='support_review' value='5' checked>"
                            . "<label for='rate5' class='lbl lbl-rate5'>Sensacional</label>"
                        . "</div>"
                    . "</div>"
                
                    . '<div class="form-group">'
                        . '<label class="d-block text-center kt-font-lg">Diga algo sobre como foi sua experiência com o suporte:</label>'
                        . "<textarea class='work_mce_basic' name='support_comment'/>"
                    . '</div>'
                    . "<img class='form_load d-none' load='true' alt='Enviando Requisição!' title='Enviando Requisição!' src='./_img/load.gif'/>"
                . '</form>';
                
                $jSON['modal'] = [
                    'title' => 'Avaliação de Suporte',
                    'content' => $Content,
                    'footer' => ''
                        . '<button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>'
                        . '<button type="button" class="btn btn-primary j_sendFormModal"><b>Avaliar Suporte</b></button>',
                    'callback' => ['plugginTinyBasic']
                ];
                break;

            case 'supportRating':
                $support_id = (!empty($PostData['support_id']) ? $PostData['support_id'] : null);
                $studend_class_id = (!empty($_SESSION['wc_student_class']) ? $_SESSION['wc_student_class'] : null);
    
                if (empty($_SESSION['userLogin'])):
                    $jSON['redirect'] = BASE . "/campus/login/restrito";
                    break;
                elseif (!$support_id || !$studend_class_id):
                    $jSON['trigger'] = AjaxErro("<b>Aula não identificada!</b><br/>Desculpe {$_SESSION['userLogin']['user_name']}, para avaliar o suporte, antes atualize a página :/", E_USER_ERROR);
                    break;
                endif;
    
                if (empty($PostData['support_review'])):
                    $jSON['trigger'] = AjaxErro("Para avaliar o suporte é preciso selecionar a nota :)", E_USER_NOTICE);
                else:
                    $PostData['support_status'] = 3;
                    $PostData['support_close'] = date("Y-m-d H:i:s");
                    unset($PostData['support_id']);
                    $Update->ExeUpdate(DB_EAD_SUPPORT, $PostData, "WHERE support_id = :support AND user_id = :user", "support={$support_id}&user={$_SESSION['userLogin']['user_id']}");
    
                    if (!empty($PostData['support_comment'])) {
                        //ALERT TUTOR FOR RESPONSE
                        if (EAD_TASK_SUPPORT_EMAIL && Check::Email(EAD_TASK_SUPPORT_EMAIL)):
                            $Read->FullRead("SELECT course_title FROM " . DB_EAD_COURSES . " WHERE course_id = (SELECT course_id FROM " . DB_EAD_STUDENT_CLASSES . " WHERE student_class_id = :class)", "class={$studend_class_id}");
                            $MailCourseTitle = ($Read->getResult() ? $Read->getResult()[0]['course_title'] : 'N/A');
    
                            $Read->FullRead("SELECT class_title FROM " . DB_EAD_CLASSES . " WHERE class_id = (SELECT class_id FROM " . DB_EAD_STUDENT_CLASSES . " WHERE student_class_id = :class)", "class={$studend_class_id}");
                            $MailClassTitle = ($Read->getResult() ? $Read->getResult()[0]['class_title'] : 'N/A');
    
                            require '../_tpl/Client.email.php';
                            $MailBody = "
                                    <p style='font-size: 1.4em;'>Nova avaliação de suporte,</p>
                                    <p>{$_SESSION['userLogin']['user_name']} enviou um feedback sobre o suporte recebido na aula <b>{$MailClassTitle}</b> do curso <b>{$MailCourseTitle}.</b></p>
                                    <p>A nota para o suporte recebido foi {$PostData['support_review']} de 5!</p>
                                    <p>...</p>
                                    <p><b>Feedback de {$_SESSION['userLogin']['user_name']}:</b></p>
                                    <p>" . nl2br($PostData['support_comment']) . "</p>
                                    <p>...</p>
                                    <p><b>Dados de contato:</b></p>
                                    <p>
                                      Nome: {$_SESSION['userLogin']['user_name']} {$_SESSION['userLogin']['user_lastname']}<br>
                                      E-mail: {$_SESSION['userLogin']['user_email']}<br>
                                      Celular: {$_SESSION['userLogin']['user_cell']}<br>
                                      Telefone: {$_SESSION['userLogin']['user_telephone']} 
                                    </p>
                                    <p>...</p>
                                    <p>Este e-mail automático não deve ser respondido!</p>
                                ";
    
                            $MailContent = str_replace("#mail_body#", $MailBody, $MailContent);
                            $Email = new Email;
                            $Email->EnviarMontando("#" . str_pad($support_id, 4, 0, 0) . " - Feedback do suporte!", $MailContent, SITE_NAME, MAIL_USER, MAIL_SENDER, MAIL_USER);
                        endif;
                    }

                    $ReviewPositive = '<span class="fas fa-star kt-font-success"></span>';
                    $ReviewNegative = '<span class="fas fa-star kt-font-danger" style="opacity:.8"></span>';
                    $ReviewTicket = str_repeat($ReviewPositive, $PostData['support_review']) . str_repeat($ReviewNegative, 5 - $PostData['support_review']);
    
                    $jSON['trigger'] = AjaxErro("Obrigado pela sua avaliação {$_SESSION['userLogin']['user_name']}<br/><br/>Suporte concluído! Se precisar você pode adicionar outra resposta");
                    $jSON['forceclick'] = "[data-dismiss='modal']";
                    $jSON['clear'] = true;
                    $jSON['divcontent']['.j_review_target'] = $ReviewTicket;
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
