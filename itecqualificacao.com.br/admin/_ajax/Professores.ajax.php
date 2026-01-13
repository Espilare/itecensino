<?php

session_start();
require '../../_app/Config.inc.php';
$NivelAcess = LEVEL_WC_PROFESSOR;

if (!APP_PROFESSOR || empty($_SESSION['userLogin']) || empty($_SESSION['userLogin']['user_level']) || $_SESSION['userLogin']['user_level'] < $NivelAcess):
    $jSON['trigger'] = AjaxErro('<b class="icon-warning">OPPSSS:</b> Você não tem permissão para essa ação ou não está logado como administrador!', E_USER_ERROR);
    echo json_encode($jSON);
    die;
endif;

usleep(50000);

//DEFINE O CALLBACK E RECUPERA O PASTOR
$jSON = null;
$CallBack = 'Professores';
$ProfessorData = filter_input_array(INPUT_POST, FILTER_DEFAULT);

//VALIDA AÇÃO
if ($ProfessorData && $ProfessorData['callback_action'] && $ProfessorData['callback'] == $CallBack):
    //PREPARA OS DADOS
    $Case = $ProfessorData['callback_action'];
    unset($ProfessorData['callback'], $ProfessorData['callback_action']);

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
            $ProfessorData['professor_id'] = $ProfessorData['del_id'];
            $Read->FullRead("SELECT professor_cover FROM " . DB_PROFESSORES . " WHERE professor_id = :ps", "ps={$ProfessorData['professor_id']}");
            if ($Read->getResult() && file_exists("../../uploads/{$Read->getResult()[0]['professor_cover']}") && !is_dir("../../uploads/{$Read->getResult()[0]['professor_cover']}")):
                unlink("../../uploads/{$Read->getResult()[0]['professor_cover']}");
            endif;

            $Read->FullRead("SELECT image FROM " . DB_PROFESSORES_IMAGE . " WHERE professor_id = :ps", "ps={$ProfessorData['professor_id']}");
            if ($Read->getResult()):
                foreach ($Read->getResult() as $ProfessorImage):
                    $ImageRemove = "../../uploads/{$ProfessorImage['image']}";
                    if (file_exists($ImageRemove) && !is_dir($ImageRemove)):
                        unlink($ImageRemove);
                    endif;
                endforeach;
            endif;

            $Delete->ExeDelete(DB_PROFESSORES, "WHERE professor_id = :id", "id={$ProfessorData['professor_id']}");
            $Delete->ExeDelete(DB_PROFESSORES_IMAGE, "WHERE professor_id = :id", "id={$ProfessorData['professor_id']}");
            $jSON['success'] = true;
            break;

        case 'manager':
            $ProfessorId = $ProfessorData['professor_id'];
            unset($ProfessorData['professor_id']);

            $Read->ExeRead(DB_PROFESSORES, "WHERE professor_id = :id", "id={$ProfessorId}");
            $ThisProfessor = $Read->getResult()[0];

            $ProfessorData['professor_name'] = (!empty($ProfessorData['professor_name']) ? Check::Name($ProfessorData['professor_name']) : Check::Name($ProfessorData['professor_title']));
            $Read->ExeRead(DB_PROFESSORES, "WHERE professor_id != :id AND professor_name = :name", "id={$ProfessorId}&name={$ProfessorData['professor_name']}");
            if ($Read->getResult()):
                $ProfessorData['professor_name'] = "{$ProfessorData['professor_name']}-{$ProfessorId}";
            endif;
            $jSON['name'] = $ProfessorData['professor_name'];

            if (!empty($_FILES['professor_cover'])):
                $File = $_FILES['professor_cover'];

                if ($ThisProfessor['professor_cover'] && file_exists("../../uploads/{$ThisProfessor['professor_cover']}") && !is_dir("../../uploads/{$ThisProfessor['professor_cover']}")):
                    unlink("../../uploads/{$ThisProfessor['professor_cover']}");
                endif;

                $Upload = new Upload('../../uploads/');
                $Upload->Image($File, $ProfessorData['professor_name'] . '-' . time(), IMAGE_W);
                if ($Upload->getResult()):
                    $ProfessorData['professor_cover'] = $Upload->getResult();
                else:
                    $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR CAPA:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG ou PNG para enviar como capa!", E_USER_WARNING);
                    echo json_encode($jSON);
                    return;
                endif;
            else:
                unset($ProfessorData['professor_cover']);
            endif;

            $ProfessorData['professor_status'] = (!empty($ProfessorData['professor_status']) ? '1' : '0');
            $ProfessorData['professor_date_inicio'] = (!empty($ProfessorData['professor_date_inicio']) ? Check::Data($ProfessorData['professor_date_inicio']) : date('Y-m-d H:i:s'));
            $ProfessorData['professor_date_fim'] = (!empty($ProfessorData['professor_date_fim']) ? Check::Data($ProfessorData['professor_date_fim']) : null);
            $ProfessorData['professor_atividade'] = (!empty($ProfessorData['professor_atividade']) ? implode(',', $ProfessorData['professor_atividade']) : null);
            $Update->ExeUpdate(DB_PROFESSORES, $ProfessorData, "WHERE professor_id = :id", "id={$ProfessorId}");
            $jSON['trigger'] = AjaxErro("<b class='icon-checkmark'>TUDO CERTO: </b> O professor <b>{$ProfessorData['professor_title']}</b> foi atualizado com sucesso!");
            $jSON['view'] = BASE . "/artigo/{$ProfessorData['professor_name']}";
            break;

        case 'sendimage':
            $NewImage = $_FILES['image'];
            $Read->FullRead("SELECT professor_title, professor_name FROM " . DB_PROFESSORES . " WHERE professor_id = :id", "id={$ProfessorData['professor_id']}");
            if (!$Read->getResult()):
                $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR IMAGEM:</b> Desculpe {$_SESSION['userLogin']['user_name']}, mas não foi possível identificar o professor vinculado!", E_USER_WARNING);
            else:
                $Upload = new Upload('../../uploads/');
                $Upload->Image($NewImage, $ProfessorData['professor_id'] . '-' . time(), IMAGE_W);
                if ($Upload->getResult()):
                    $ProfessorData['image'] = $Upload->getResult();
                    $Create->ExeCreate(DB_PROFESSORES_IMAGE, $ProfessorData);
                    $jSON['tinyMCE'] = "<img title='{$Read->getResult()[0]['professor_title']}' alt='{$Read->getResult()[0]['professor_title']}' src='../uploads/{$ProfessorData['image']}'/>";
                else:
                    $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR IMAGEM:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG ou PNG para inserir no professor!", E_USER_WARNING);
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
