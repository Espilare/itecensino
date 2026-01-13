<?php

session_start();
require '../../_app/Config.inc.php';
$NivelAcess = LEVEL_WC_SERVICO;

if (!APP_SERVICO || empty($_SESSION['userLogin']) || empty($_SESSION['userLogin']['user_level']) || $_SESSION['userLogin']['user_level'] < $NivelAcess):
    $jSON['trigger'] = AjaxErro('<b class="icon-warning">OPPSSS:</b> Você não tem permissão para essa ação ou não está logado como administrador!', E_USER_ERROR);
    echo json_encode($jSON);
    die;
endif;

usleep(50000);

//DEFINE O CALLBACK E RECUPERA O POST
$jSON = null;
$CallBack = 'Services';
$PostData = filter_input_array(INPUT_POST, FILTER_DEFAULT);

//VALIDA AÇÃO
if ($PostData && $PostData['callback_action'] && $PostData['callback'] == $CallBack):
    //PREPARA OS DADOS
    $Case = $PostData['callback_action'];
    unset($PostData['callback'], $PostData['callback_action']);

    // AUTO INSTANCE OBJECT READ
    if (empty($Read)):
        $Read = new Read;
    endif;

    // AUTO INSTANCE OBJECT CREATE
    if (empty($Create)):
        $Create = new Create;
    endif;

    // AUTO INSTANCE OBJECT UPDATE
    if (empty($Update)):
        $Update = new Update;
    endif;

    // AUTO INSTANCE OBJECT DELETE
    if (empty($Delete)):
        $Delete = new Delete;
    endif;

    //SELECIONA AÇÃO
    switch ($Case):
        //DELETE
        case 'delete':
            $PostData['service_id'] = $PostData['del_id'];
            $Read->FullRead("SELECT service_cover FROM " . DB_SERVICO . " WHERE service_id = :ps", "ps={$PostData['service_id']}");
            if ($Read->getResult() && file_exists("../../uploads/{$Read->getResult()[0]['service_cover']}") && !is_dir("../../uploads/{$Read->getResult()[0]['service_cover']}")):
                unlink("../../uploads/{$Read->getResult()[0]['service_cover']}");
            endif;

            $Delete->ExeDelete(DB_SERVICO, "WHERE service_id = :id", "id={$PostData['service_id']}");
            $jSON['success'] = true;
            break;

        case 'manager':
            $ServiceId = $PostData['service_id'];
            unset($PostData['service_id']);

            $Read->ExeRead(DB_SERVICO, "WHERE service_id = :id", "id={$ServiceId}");
            $ThisService = $Read->getResult()[0];

            $PostData['service_name'] = (!empty($PostData['service_name']) ? Check::Name($PostData['service_name']) : Check::Name($PostData['service_title']));
            $Read->ExeRead(DB_SERVICO, "WHERE service_id != :id AND service_name = :name", "id={$ServiceId}&name={$PostData['service_name']}");
            if ($Read->getResult()):
                $PostData['service_name'] = "{$PostData['service_name']}-{$ServiceId}";
            endif;
            $jSON['name'] = $PostData['service_name'];

            if (!empty($_FILES['service_cover'])):
                $File = $_FILES['service_cover'];

                if ($ThisService['service_cover'] && file_exists("../../uploads/{$ThisService['service_cover']}") && !is_dir("../../uploads/{$ThisService['service_cover']}")):
                    unlink("../../uploads/{$ThisService['service_cover']}");
                endif;

                $Upload = new Upload('../../uploads/');
                $Upload->Image($File, $PostData['service_name'] . '-' . time(), IMAGE_W);
                if ($Upload->getResult()):
                    $PostData['service_cover'] = $Upload->getResult();
                else:
                    $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR CAPA:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG ou PNG para enviar como capa!", E_USER_WARNING);
                    echo json_encode($jSON);
                    return;
                endif;
            else:
                unset($PostData['service_cover']);
            endif;

            $PostData['service_status'] = (!empty($PostData['service_status']) ? '1' : '0');

            $Update->ExeUpdate(DB_SERVICO, $PostData, "WHERE service_id = :id", "id={$ServiceId}");
            $jSON['trigger'] = AjaxErro("<b class='icon-checkmark'>TUDO CERTO: </b> O post <b>{$PostData['service_title']}</b> foi atualizado com sucesso!");
            $jSON['view'] = BASE . "/servico/{$PostData['service_name']}";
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
