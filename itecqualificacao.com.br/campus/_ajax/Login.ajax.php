<?php

session_start();
require '../../_app/Config.inc.php';

usleep(50000);

//DEFINE O CALLBACK E RECUPERA O POST
$jSON = null;
$CallBack = 'Login';
$PostData = filter_input_array(INPUT_POST, FILTER_DEFAULT);

//VALIDA AÇÃO
if ($PostData && $PostData['callback_action'] && $PostData['callback'] == $CallBack):
    //PREPARA OS DADOS
    $Case = $PostData['callback_action'];
    unset($PostData['callback'], $PostData['callback_action']);

    //ELIMINA CÓDIGOS
    $PostData = array_map('strip_tags', $PostData);

    //SELECIONA AÇÃO
    switch ($Case):
        //LOGIN

        case 'client_new':
            if (empty($PostData['user_name'])):
                $jSON['trigger'] = AjaxErro("<b class='icon-warning'>OPSS:</b> Informe seu Nome Completo para continuar com seu cadastro!", E_USER_WARNING);
            elseif (empty($PostData['user_document'])):
                $jSON['trigger'] = AjaxErro("<b class='icon-warning'>OPSS:</b> Informe seu CPF para continuar com seu cadastro!", E_USER_WARNING);
            elseif (empty($PostData['user_email'])):
                $jSON['trigger'] = AjaxErro("<b class='icon-warning'>OPSS:</b> Informe seu Email de Acesso para continuar com seu cadastro!", E_USER_WARNING);
            elseif (Check::CPF($PostData['user_document']) != true):
                $jSON['trigger'] = AjaxErro("<b class='icon-warning'>OPSS:</b> O CPF <b>{$PostData['user_document']}</b> informado não é válido!", E_USER_WARNING);
            elseif (empty($PostData['user_password'])):
                $jSON['trigger'] = AjaxErro("<b class='icon-warning'>OPSS:</b> Informe uma Senha de Acesso para continuar com seu cadastro!", E_USER_WARNING);
            else:
                $Read->FullRead("SELECT user_id FROM " . DB_USERS . " WHERE user_email = :email ", "email={$PostData['user_email']}");
                if ($Read->getResult()):
                    $jSON['trigger'] = AjaxErro("<b class='icon-warning'>OPSS:</b> O e-mail <b>{$PostData['user_email']}</b> já está cadastrado na conta de outro usuário!", E_USER_WARNING);
                    echo json_encode($jSON);
                    return;
                endif;

                $Read->FullRead("SELECT user_id FROM " . DB_USERS . " WHERE user_document = :dc ", "dc={$PostData['user_document']}");
                if ($Read->getResult()):
                    $jSON['trigger'] = AjaxErro("<b class='icon-warning'>OPSS:</b> O CPF <b>{$PostData['user_document']}</b> já está cadastrado na conta de outro usuário!", E_USER_WARNING);
                    echo json_encode($jSON);
                    return;
                endif;

                if (strlen($PostData['user_password']) >= 5):
                    $PostData['user_password'] = hash('sha512', $PostData['user_password']);
                else:
                    $jSON['trigger'] = AjaxErro("<b class='icon-warning'>ERRO DE SENHA:</b> A sua senha de acesso deve ter no mínimo 5 caracteres!", E_USER_WARNING);
                    echo json_encode($jSON);
                    return;
                endif;
                
                $sp = explode(" ", $PostData["user_name"]);
                $NewUser = [
                    "user_lastname" => str_replace($sp[0] . " ", "", $PostData["user_name"]),
                    "user_name" => $sp[0],
                    "user_email" => $PostData['user_email'],
                    "user_cell" => $PostData['user_cell'],
                    "user_document" => $PostData['user_document'],
                    "user_registration" => date('Y-m-d H:i:s'),
                    "user_lastupdate" => date('Y-m-d H:i:s'),
                    "user_lastaccess" => date('Y-m-d H:i:s'),
                    "user_password" => $PostData['user_password'],
                    "user_level" => 2 // Proprietario
                ]; unset($PostData);

                $Create = new Create;
                $Create->ExeCreate(DB_USERS, $NewUser);
                if ($Create->getResult()):
                    $UserID = $Create->getResult();
                    if (defined('DB_LOGS')):
                        $NewLog = [
                            'user_id' => $UserID,
                            'register_id' => $UserID,
                            'register_module' => 'APP_USERS_CUSTOM',
                            'log_title' => "Novo usuário cadastrou-se",
                            'log_content' => "{$NewUser['user_name']} {$NewUser['user_lastname']} cadastrou-se no painel do proprietário em " .(date("d/m/Y \à\s H\hi")),
                            'log_type' => 1,
                            'log_date' => date('Y-m-d H:i:s'),
                            'log_status' => '0',
                            'log_for' => 'admin'
                        ]; $Create->ExeCreate(DB_LOGS, $NewLog);

                        $NewLog = [
                            'user_id' => $UserID,
                            'register_module' => 'APP_USERS_CUSTOM',
                            'log_title' => "Seja bem-vindo(a)",
                            'log_content' => "Olá {$NewUser['user_name']}, seja bem-vindo(a) ao painel. Vamos completar seu perfil?",
                            'log_type' => 1,
                            'log_date' => date('Y-m-d H:i:s'),
                            'log_status' => '0',
                            'log_for' => 'user'
                        ]; $Create->ExeCreate(DB_LOGS, $NewLog);
                    endif;

                    require '../_tpl/Mail.email.php';
                    $MailBody = "
                            <p style='font-size: 1.4em;'>Olá {$NewUser['user_name']},</p>
                            <p>Este e-mail é rápido para te dar as boas vindas ao nosso site " .SITE_NAME. "</p>
                            <p>Agora, você pode cadastrar seus imóveis em nossa plataforma, pode trocar mensagens com nossos consultores e muito mais</p>
                            <p>Seja muito bem-vindo(a)!</p>
                        ";
                    $MailContent = str_replace("#mail_body#", $MailBody, $MailContent);
                    $Email = new Email;
                    $Email->EnviarMontando("Bem vindo(a) ao nosso painel!", $MailContent, MAIL_SENDER, MAIL_USER, "{$NewUser['user_name']} {$NewUser['user_lastname']}", $NewUser['user_email']);
                    
                    $Read->ExeRead(DB_USERS, "WHERE user_id = :id", "id={$UserID}");
                    setcookie('workcontrol', $NewUser['user_email'], time() + 2592000, '/');
                    $_SESSION['userLogin'] = $Read->getResult()[0];
                    $jSON['trigger'] = AjaxErro("<b>Olá {$Read->getResult()[0]['user_name']},</b> Seja bem-vindo(a)!");
                    $jSON['redirect'] = 'dashboard.php?wc=home';
                else:
                    $jSON['trigger'] = AjaxErro("<b class='icon-warning'>OPSS:</b> Desculpe. Mas uma ação do sistema não respondeu corretamente. Ao persistir, contate o desenvolvedor!", E_USER_WARNING);
                endif;
            endif;
            break;

        case 'client_login':
            if (in_array('', $PostData)):
                $jSON['trigger'] = AjaxErro('<b>OPPSSS:</b> Informe seu e-mail e senha para logar!', E_USER_NOTICE);
            else:
                if (!Check::Email($PostData['user_email']) || !filter_var($PostData['user_email'], FILTER_VALIDATE_EMAIL)):
                    $jSON['trigger'] = AjaxErro('<b>OPPSSS:</b> E-mail informado não é válido!', E_USER_NOTICE);
                elseif (strlen($PostData['user_password']) < 5):
                    $jSON['trigger'] = AjaxErro('<b>OPPSSS:</b> Senha informada não é compatível!', E_USER_NOTICE);
                else:
                    $Read = new Read;
                    $Read->FullRead("SELECT user_id FROM " . DB_USERS . " WHERE user_email = :email", "email={$PostData['user_email']}");
                    if (!$Read->getResult()):
                        $jSON['trigger'] = AjaxErro('<b>ERRO:</b> E-mail informado não é cadastrado!', E_USER_NOTICE);
                    else:
                        //CRIPTIGRAFA A SENHA
                        $PostData['user_password'] = hash('sha512', $PostData['user_password']);

                        $Read->FullRead("SELECT user_id FROM " . DB_USERS . " WHERE user_email = :email AND user_password = :pass", "email={$PostData['user_email']}&pass={$PostData['user_password']}");
                        if (!$Read->getResult()):
                            $jSON['trigger'] = AjaxErro('<b>ERRO:</b> E-mail e senha não conferem!', E_USER_ERROR);
                        else:
                            $Read->ExeRead(DB_USERS, "WHERE user_email = :email AND user_password = :pass", "email={$PostData['user_email']}&pass={$PostData['user_password']}");
                            if (!$Read->getResult()):
                                $jSON['trigger'] = AjaxErro('<b>ERRO:</b> Você não tem permissão para acessar o painel!', E_USER_ERROR);
                            elseif ($Read->getResult()[0]['user_level'] >= 6):
                                $jSON['trigger'] = AjaxErro("<b>Oops!</b> {$Read->getResult()[0]['user_name']}, você tem acesso de nível " .(getWcLevel($Read->getResult()[0]['user_level'])). "!<br/><br/><small>* Este painel é do aluno!</small>", E_USER_ERROR);
                            else:
                                $Remember = (isset($PostData['user_remember']) ? 1 : null);
                                if ($Remember):
                                    setcookie('workcontrol', $PostData['user_email'], time() + 2592000, '/');
                                else:
                                    setcookie('workcontrol', '', 60, '/');
                                endif;

                                $_SESSION['userLogin'] = $Read->getResult()[0];
                                $jSON['trigger'] = AjaxErro("<b>Olá {$Read->getResult()[0]['user_name']},</b> Seja bem-vindo(a) de volta!");
                                $jSON['redirect'] = 'dashboard.php?wc=home';
                            endif;
                        endif;
                    endif;
                endif;
            endif;
            break;

        case 'admin_recover':
            if (isset($PostData['user_email']) && Check::Email($PostData['user_email']) && filter_var($PostData['user_email'], FILTER_VALIDATE_EMAIL)):
                $Read = new Read;
                $Read->FullRead("SELECT user_id, user_name, user_email, user_password FROM " . DB_USERS . " WHERE user_email = :email AND user_level >= :level", "email={$PostData['user_email']}&level=6");
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro('<b>OPPSSS:</b> E-mail não cadastrado ou não tem permissão para o painel!', E_USER_WARNING);
                else:
                    $CodeReset = "user_id={$Read->getResult()[0]['user_id']}&user_email={$Read->getResult()[0]['user_email']}&user_password={$Read->getResult()[0]['user_password']}";
                    $CodePass = base64_encode($CodeReset);

                    require '../_tpl/Mail.email.php';
                    $BodyMail = "
                    <p style='font-size: 1.5em;'>Olá {$Read->getResult()[0]['user_name']}, recupere sua senha do " . ADMIN_NAME . "!</p>
                    <p>Caso não tenha feito essa solicitação. Por favor ignore esse e-mail e nenhuma ação será tomada quanto aos dados de acesso!</p>
                    <p>Ou para criar uma nova senha de acesso <a title='Criar Nova Senha' href='" . BASE . "/campus/newpass.php?key={$CodePass}'>CLIQUE AQUI!</a>!</p>
                    <p>Você será redirecionado para uma página onde poderá definir uma nova senha de acesso ao painel! Cuide bem dos seus dados.</p>
                    ";
                    $Mensagem = str_replace('#mail_body#', $BodyMail, $MailContent);

                    $Email = new Email;
                    $Email->EnviarMontando('Recupere sua Senha', $Mensagem, ADMIN_NAME, MAIL_USER, $Read->getResult()[0]['user_name'], $Read->getResult()[0]['user_email']);

                    $_SESSION['trigger_login'] = AjaxErro("<b>SUCESSO:</b> Olá {$Read->getResult()[0]['user_name']}, confira o link enviado em seu e-mail para recuperar sua senha!");
                    $jSON['trigger'] = AjaxErro('<b>SUCESSO:</b> O link foi enviado para seu e-mail!');
                    $jSON['redirect'] = './';
                endif;
            else:
                $jSON['trigger'] = AjaxErro('<b>OPPSSS:</b> Infor seu e-mail para recuperar a senha!', E_USER_WARNING);
            endif;
            break;

        case 'admin_newpass':
            if (empty($_SESSION['RecoverPass'])):
            else:
                if (in_array('', $PostData)):
                    $jSON['trigger'] = AjaxErro('<b>OPPSSS:</b> Para redefinir uma nova senha, você deve informar e repetir a mesma logo abaixo!', E_USER_NOTICE);
                elseif (strlen($PostData['user_password']) < 5):
                    $jSON['trigger'] = AjaxErro('<b>ALERTA:</b> Informe uma senha com no mínimo 5 caracteres!', E_USER_WARNING);
                elseif ($PostData['user_password'] != $PostData['user_password_re']):
                    $jSON['trigger'] = AjaxErro('<b>ALERTA:</b> Você deve informar e repetir a mesma senha. Você informou senhas diferentes!', E_USER_WARNING);
                else:
                    $DecodeValidate = base64_decode($_SESSION['RecoverPass']);
                    parse_str($DecodeValidate, $Validate);

                    $Read = new Read;
                    $Read->FullRead("SELECT user_name, user_id FROM " . DB_USERS . " WHERE user_id = :id AND user_email = :email AND user_password = :pass", "id={$Validate['user_id']}&email={$Validate['user_email']}&pass={$Validate['user_password']}");
                    if ($Read->getResult()):
                        $UpdatePass = ['user_password' => hash('sha512', $PostData['user_password'])];
                        $Update = new Update;
                        $Update->ExeUpdate(DB_USERS, $UpdatePass, "WHERE user_id = :id", "id={$Read->getResult()[0]['user_id']}");

                        $_SESSION['trigger_login'] = AjaxErro("<b>INFO:</b> Olá {$Read->getResult()[0]['user_name']}, para logar informe seu e-mail e sua NOVA SENHA de acesso!");
                        $jSON['trigger'] = AjaxErro('<b>SUCESSO:</b> Sua senha foi redefinida!');
                        $jSON['redirect'] = BASE . '/campus';
                    else:
                        $_SESSION['trigger_login'] = AjaxErro("<b>OPPSSS:</b> Você tentou recuperar sua senha com um código de acesso expirado!", E_USER_ERROR);
                        $jSON['trigger'] = AjaxErro('<b>ERRO:</b> Não foi possível redefinir!', E_USER_WARNING);
                        $jSON['redirect'] = './';
                    endif;
                endif;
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
