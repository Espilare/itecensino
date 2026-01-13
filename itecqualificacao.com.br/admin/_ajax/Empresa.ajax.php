<?php

session_start();
require '../../_app/Config.inc.php';
$NivelAcess = LEVEL_WC_EMPRESA;

if (!APP_EMPRESA || empty($_SESSION['userLogin']) || empty($_SESSION['userLogin']['user_level']) || $_SESSION['userLogin']['user_level'] < $NivelAcess):
    $jSON['trigger'] = AjaxErro('<b class="icon-warning">OPPSSS:</b> Você não tem permissão para essa ação ou não está logado como administrador!', E_USER_ERROR);
    echo json_encode($jSON);
    die;
endif;

usleep(50000);

//DEFINE O CALLBACK E RECUPERA O POST
$jSON = null;
$CallBack = 'Empresa';
$PostData = filter_input_array(INPUT_POST, FILTER_DEFAULT);

//VALIDA AÇÃO
if ($PostData && $PostData['callback_action'] && $PostData['callback'] == $CallBack):
    //PREPARA OS DADOS
    $Case = $PostData['callback_action'];
    unset($PostData['callback'], $PostData['callback_action']);

    $Read = new Read;
    $Create = new Create;
    $Update = new Update;
    $Delete = new Delete;

    //SELECIONA AÇÃO
    switch ($Case):
        //GERENCIA
        case 'manager':
            $EmpresaId = $PostData['empresa_id'];
            unset($PostData['empresa_id']);
            $ImageResp = (!empty($_FILES['empresa_resp_image']) ? $_FILES['empresa_resp_image'] : null);
            
            $Read->ExeRead(DB_EMPRESA, "WHERE empresa_id = :id", "id={$EmpresaId}");
            $ThisPost = $Read->getResult()[0];

            $PostData['empresa_name'] = (!empty($PostData['empresa_name']) ? Check::Name($PostData['empresa_name']) : Check::Name($PostData['empresa_title']));
            $Read->ExeRead(DB_EMPRESA, "WHERE empresa_id != :id AND empresa_name = :name", "id={$EmpresaId}&name={$PostData['empresa_name']}");
            if ($Read->getResult()):
                $PostData['empresa_name'] = "{$PostData['empresa_name']}-{$EmpresaId}";
            endif;
            $jSON['name'] = $PostData['empresa_name'];

            if (!empty($_FILES['empresa_cover'])):
                $File = $_FILES['empresa_cover'];

                if ($ThisPost['empresa_cover'] && file_exists("../../uploads/{$ThisPost['empresa_cover']}") && !is_dir("../../uploads/{$ThisPost['empresa_cover']}")):
                    unlink("../../uploads/{$ThisPost['empresa_cover']}");
                endif;

                $Upload = new Upload('../../uploads/');
                $Upload->Image($File, $PostData['empresa_name'] . '-' . time(), IMAGE_W);
                if ($Upload->getResult()):
                    $PostData['empresa_cover'] = $Upload->getResult();
                else:
                    $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR CAPA:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG ou PNG para enviar como capa!", E_USER_WARNING);
                    echo json_encode($jSON);
                    return;
                endif;
            else:
                unset($PostData['empresa_cover']);
            endif;

            if (!empty($_FILES['empresa_resp_image'])):
                $File = $_FILES['empresa_resp_image'];

                if ($ThisPost['empresa_resp_image'] && file_exists("../../uploads/{$ThisPost['empresa_resp_image']}") && !is_dir("../../uploads/{$ThisPost['empresa_resp_image']}")):
                    unlink("../../uploads/{$ThisPost['empresa_resp_image']}");
                endif;

                $Upload = new Upload('../../uploads/');
                $Upload->Image($File, $PostData['empresa_resp'] . '-' . time(), IMAGE_W);
                if ($Upload->getResult()):
                    $PostData['empresa_resp_image'] = $Upload->getResult();
                else:
                    $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR CAPA:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG ou PNG para enviar como capa!", E_USER_WARNING);
                    echo json_encode($jSON);
                    return;
                endif;
            else:
                unset($PostData['empresa_resp_image']);
            endif;

            $PostData['empresa_status'] = (!empty($PostData['empresa_status']) ? '1' : '0');
            $PostData['empresa_date'] = (!empty($PostData['empresa_date']) ? Check::Data($PostData['empresa_date']) : date('Y-m-d H:i:s'));

            $Update->ExeUpdate(DB_EMPRESA, $PostData, "WHERE empresa_id = :id", "id={$EmpresaId}");
            $jSON['trigger'] = AjaxErro("<b class='icon-checkmark'>TUDO CERTO: </b> O cadastro de <b>{$PostData['empresa_title']}</b> foi atualizado com sucesso!");
            $jSON['view'] = BASE . "/artigo/{$PostData['empresa_name']}";
            break;

        //DELETA
        case 'delete':
            $EmpresaId = $PostData['del_id'];
            $Read->FullRead("SELECT empresa_cover,empresa_resp_image FROM " . DB_EMPRESA . " WHERE empresa_id = :id", "id={$EmpresaId}");
            if ($Read->getResult()):
                $EmpresaImage = (!empty($Read->getResult()[0]['empresa_cover']) ? $Read->getResult()[0]['empresa_cover'] : null);
                $EmpresaRespImage = (!empty($Read->getResult()[0]['empresa_resp_image']) ? $Read->getResult()[0]['empresa_resp_image'] : null);
                if ($EmpresaImage && file_exists("../../uploads/{$EmpresaImage}") && !is_dir("../../uploads/{$EmpresaImage}")):
                    unlink("../../uploads/{$EmpresaImage}");
                endif;
                if ($EmpresaRespImage && file_exists("../../uploads/{$EmpresaRespImage}") && !is_dir("../../uploads/{$EmpresaRespImage}")):
                    unlink("../../uploads/{$EmpresaRespImage}");
                endif;
            endif;

            $Delete->ExeDelete(DB_EMPRESA, "WHERE empresa_id = :id", "id={$EmpresaId}");
            $jSON['success'] = true;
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
