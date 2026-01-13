<?php

session_start();
require '../../_app/Config.inc.php';

// if (!APP_USERS_CUSTOM || empty($_SESSION['userLogin'])):
//     $jSON['trigger'] = AjaxErro('<b class="icon-warning">OPPSSS:</b> Você não tem permissão para essa ação ou não está logado(a)', E_USER_ERROR);
//     echo json_encode($jSON);
//     return;
//     die;
// endif;

usleep(50000);

//DEFINE O CALLBACK E RECUPERA O POST
$jSON = null;
$CallBack = 'Users';
$PostData = filter_input_array(INPUT_POST, FILTER_DEFAULT);

//VALIDA AÇÃO
if ($PostData && $PostData['callback_action'] && $PostData['callback'] == $CallBack):
    //PREPARA OS DADOS
    $Case = $PostData['callback_action'];
    unset($PostData['callback'], $PostData['callback_action']);

    if (empty($Read)): $Read = new Read; endif;
    if (empty($Create)): $Create = new Create; endif;
    if (empty($Update)): $Update = new Update; endif;
    if (empty($Delete)): $Delete = new Delete; endif;
    $Upload = new Upload('../../uploads/');

    //SELECIONA AÇÃO
    switch ($Case):

    // GESTAO DO USUARIO
        case 'manager':
            $UserId = $_SESSION['userLogin']['user_id'];
            unset($PostData['user_id'], $PostData['user_thumb']);

            $Read->ExeRead(DB_USERS, "WHERE user_id = :id", "id={$UserId}");
            if (!$Read->getResult()):
                $jSON['redirect'] = BASE;
                echo json_encode($jSON);
                return;
            endif;

            $Read->FullRead("SELECT user_id FROM " . DB_USERS . " WHERE user_email = :email AND user_id != :id", "email={$PostData['user_email']}&id={$UserId}");
            if ($Read->getResult()):
                $jSON['trigger'] = AjaxErro("<b class='icon-warning'>OPSS:</b> Olá {$_SESSION['userLogin']['user_name']}. O e-mail <b>{$PostData['user_email']}</b> já está cadastrado na conta de outro usuário!", E_USER_WARNING);
            else:
                $Read->FullRead("SELECT user_id FROM " . DB_USERS . " WHERE user_document = :dc AND user_id != :id", "dc={$PostData['user_document']}&id={$UserId}");
                if ($Read->getResult() && !empty($PostData['user_document'])):
                    $jSON['trigger'] = AjaxErro("<b class='icon-warning'>OPSS:</b> Olá {$_SESSION['userLogin']['user_name']}. O CPF <b>{$PostData['user_document']}</b> já está cadastrado na conta de outro usuário!", E_USER_WARNING);
                else:
                    
                    if (!empty($PostData['user_password'])):
                        if (strlen($PostData['user_password']) >= 5):
                            $PostData['user_password'] = hash('sha512', $PostData['user_password']);
                        else:
                            $jSON['trigger'] = AjaxErro("<b class='icon-warning'>ERRO DE SENHA:</b> Olá {$_SESSION['userLogin']['user_name']}, a senha deve ter no mínimo 5 caracteres para ser redefinida!", E_USER_WARNING);
                            echo json_encode($jSON);
                            return;
                        endif;
                    else:
                        unset($PostData['user_password']);
                    endif;

                    $PostData['user_datebirth'] = (!empty($PostData['user_datebirth']) ? Check::Nascimento($PostData['user_datebirth']) : null);
                    unset($PostData['user_level']);
                    
                    //ATUALIZA USUÁRIO
                    $Update->ExeUpdate(DB_USERS, $PostData, "WHERE user_id = :id", "id={$UserId}");
                    if ($Update->getResult()):
                        $jSON['trigger'] = !empty($jSON['trigger']) ? $jSON['trigger'] : AjaxErro("<b class='icon-checkmark'>Perfil atualizado com sucesso</b>");

                        $Read->ExeRead(DB_USERS, "WHERE user_id = :id", "id={$UserId}");
                        if ($Read->getResult()):
                            $_SESSION['userLogin'] = $Read->getResult()[0];
                        endif;
                    endif;
                endif;
            endif;
            break;

        case 'managerThumb':
            $UserId = $_SESSION['userLogin']['user_id'];
            unset($PostData['user_id'], $PostData['user_thumb']);

            $Read->ExeRead(DB_USERS, "WHERE user_id = :id", "id={$UserId}");
            if (!$Read->getResult()):
                $jSON['redirect'] = BASE;
                echo json_encode($jSON);
                return;
            else:
                $UserData = $Read->getResult()[0];
            endif;

            if (!empty($_FILES['user_thumb'])):
                $UserThumb = $_FILES['user_thumb'];
                if ($UserData['user_thumb']):
                    if (file_exists("../../uploads/{$UserData['user_thumb']}") && !is_dir("../../uploads/{$UserData['user_thumb']}")):
                        unlink("../../uploads/{$UserData['user_thumb']}");
                    endif;
                endif;

                $Upload->Image($UserThumb, $UserData['user_id'] . "-" . Check::Name($UserData['user_name'] . $UserData['user_lastname']) . '-' . time(), 600);
                if ($Upload->getResult()):
                    $PostData['user_thumb'] = $Upload->getResult();
                else:
                    $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR FOTO:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG ou PNG para enviar como foto!", E_USER_WARNING);
                    echo json_encode($jSON);
                    return;
                endif;
            endif;

            //ATUALIZA USUÁRIO
            $Update->ExeUpdate(DB_USERS, $PostData, "WHERE user_id = :id", "id={$UserId}");
            if ($Update->getResult()):
                $jSON['trigger'] = AjaxErro("<b class='icon-checkmark'>Imagem de Perfil atualizada com sucesso</b>");
                $jSON['showtrigger'] = true;
                $jSON['redirect'] = 'dashboard.php?wc=user/profile';
                $_SESSION['userLogin']['user_thumb'] = $PostData['user_thumb'];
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
