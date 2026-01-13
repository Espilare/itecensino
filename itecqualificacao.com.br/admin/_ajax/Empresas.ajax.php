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

//DEFINE O CALLBACK E RECUPERA O PASTOR
$jSON = null;
$CallBack = 'Empresas';
$EmpresaData = filter_input_array(INPUT_POST, FILTER_DEFAULT);

//VALIDA AÇÃO
if ($EmpresaData && $EmpresaData['callback_action'] && $EmpresaData['callback'] == $CallBack):
    //PREPARA OS DADOS
    $Case = $EmpresaData['callback_action'];
    unset($EmpresaData['callback'], $EmpresaData['callback_action']);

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
            $EmpresaData['empresa_id'] = $EmpresaData['del_id'];
            $Read->FullRead("SELECT empresa_cover FROM " . DB_EMPRESAS . " WHERE empresa_id = :ps", "ps={$EmpresaData['empresa_id']}");
            if ($Read->getResult() && file_exists("../../uploads/{$Read->getResult()[0]['empresa_cover']}") && !is_dir("../../uploads/{$Read->getResult()[0]['empresa_cover']}")):
                unlink("../../uploads/{$Read->getResult()[0]['empresa_cover']}");
            endif;

            $Read->FullRead("SELECT image FROM " . DB_EMPRESAS_IMAGE . " WHERE empresa_id = :ps", "ps={$EmpresaData['empresa_id']}");
            if ($Read->getResult()):
                foreach ($Read->getResult() as $EmpresaImage):
                    $ImageRemove = "../../uploads/{$EmpresaImage['image']}";
                    if (file_exists($ImageRemove) && !is_dir($ImageRemove)):
                        unlink($ImageRemove);
                    endif;
                endforeach;
            endif;

            $Delete->ExeDelete(DB_EMPRESAS, "WHERE empresa_id = :id", "id={$EmpresaData['empresa_id']}");
            $Delete->ExeDelete(DB_EMPRESAS_IMAGE, "WHERE empresa_id = :id", "id={$EmpresaData['empresa_id']}");
            $jSON['success'] = true;
            break;

        //CRIA E EDITA
        case 'manager':
            $EmpresaId = $EmpresaData['empresa_id'];
            unset($EmpresaData['empresa_id']);

            $Read->ExeRead(DB_EMPRESAS, "WHERE empresa_id = :id", "id={$EmpresaId}");
            $ThisEmpresa = $Read->getResult()[0];

            $EmpresaData['empresa_name'] = (!empty($EmpresaData['empresa_name']) ? Check::Name($EmpresaData['empresa_name']) : Check::Name($EmpresaData['empresa_title']));
            $Read->ExeRead(DB_EMPRESAS, "WHERE empresa_id != :id AND empresa_name = :name", "id={$EmpresaId}&name={$EmpresaData['empresa_name']}");
            if ($Read->getResult()):
                $EmpresaData['empresa_name'] = "{$EmpresaData['empresa_name']}-{$EmpresaId}";
            endif;
            $jSON['name'] = $EmpresaData['empresa_name'];

            if (!empty($_FILES['empresa_cover'])):
                $File = $_FILES['empresa_cover'];

                if ($ThisEmpresa['empresa_cover'] && file_exists("../../uploads/{$ThisEmpresa['empresa_cover']}") && !is_dir("../../uploads/{$ThisEmpresa['empresa_cover']}")):
                    unlink("../../uploads/{$ThisEmpresa['empresa_cover']}");
                endif;

                $Upload = new Upload('../../uploads/');
                $Upload->Image($File, $EmpresaData['empresa_name'] . '-' . time(), IMAGE_W);
                if ($Upload->getResult()):
                    $EmpresaData['empresa_cover'] = $Upload->getResult();
                else:
                    $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR CAPA:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG ou PNG para enviar como capa!", E_USER_WARNING);
                    echo json_encode($jSON);
                    return;
                endif;
            else:
                unset($EmpresaData['empresa_cover']);
            endif;
            $maps = new GoogleMaps;
            if ($EmpresaData['empresa_numero'] != '' && $EmpresaData['empresa_rua'] != '' && $EmpresaData['empresa_bairro'] != '' && $EmpresaData['empresa_cidade'] != '' && $EmpresaData['empresa_estado'] != '' && $EmpresaData['empresa_pais'] != ''):
                $Address = $EmpresaData['empresa_numero'] . ', ' . $EmpresaData['empresa_rua'] . ', ' . $EmpresaData['empresa_bairro'] . ', ' . $EmpresaData['empresa_cidade'] . ', ' . $EmpresaData['empresa_estado'] . ', ' . $EmpresaData['empresa_pais'];
                $maps->setAddress($Address);
                if ($maps->getLatLng() != 'error'):
                    $EmpresaData['empresa_lat'] = $maps->getLatLng()->lat;
                    $EmpresaData['empresa_lng'] = $maps->getLatLng()->lng;
                else:
                    $EmpresaData['empresa_lat'] = null;
                    $EmpresaData['empresa_lng'] = null;

                endif;
            else:
                $EmpresaData['empresa_lat'] = null;
                $EmpresaData['empresa_lng'] = null;
            endif;
            $EmpresaData['empresa_status'] = (!empty($EmpresaData['empresa_status']) ? '1' : '0');
            $EmpresaData['empresa_datainicio'] = (!empty($EmpresaData['empresa_datainicio']) ? Check::Data($EmpresaData['empresa_datainicio']) : date('Y-m-d H:i:s'));
            $EmpresaData['empresa_datafim'] = (!empty($EmpresaData['empresa_datafim']) ? Check::Data($EmpresaData['empresa_datafim']) : date('Y-m-d H:i:s'));
            $Update->ExeUpdate(DB_EMPRESAS, $EmpresaData, "WHERE empresa_id = :id", "id={$EmpresaId}");
            $jSON['trigger'] = AjaxErro("<b class='icon-checkmark'>TUDO CERTO: </b> A empresa <b>{$EmpresaData['empresa_title']}</b> foi atualizada com sucesso!");
            $jSON['view'] = BASE . "/artigo/{$EmpresaData['empresa_name']}";
            break;

        case 'sendimage':
            $NewImage = $_FILES['image'];
            $Read->FullRead("SELECT empresa_title, empresa_name FROM " . DB_EMPRESAS . " WHERE empresa_id = :id", "id={$EmpresaData['empresa_id']}");
            if (!$Read->getResult()):
                $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR IMAGEM:</b> Desculpe {$_SESSION['userLogin']['user_name']}, mas não foi possível identificar a empresa vinculada!", E_USER_WARNING);
            else:
                $Upload = new Upload('../../uploads/');
                $Upload->Image($NewImage, $EmpresaData['empresa_id'] . '-' . time(), IMAGE_W);
                if ($Upload->getResult()):
                    $EmpresaData['image'] = $Upload->getResult();
                    $Create->ExeCreate(DB_EMPRESAS_IMAGE, $EmpresaData);
                    $jSON['tinyMCE'] = "<img title='{$Read->getResult()[0]['empresa_title']}' alt='{$Read->getResult()[0]['empresa_title']}' src='../uploads/{$EmpresaData['image']}'/>";
                else:
                    $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR IMAGEM:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG ou PNG para inserir na agenda!", E_USER_WARNING);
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
