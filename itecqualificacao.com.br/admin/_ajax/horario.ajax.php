<?php

//require '../_app/Config.inc.php';

$jSON = array();
$getPost = filter_input_array(INPUT_POST, FILTER_DEFAULT);

if (empty($getPost['callback_action'])):
    $jSON['trigger'] = AjaxErro("<span class='icon-cross al_center ds_block'>Uma ação não foi selecionada no formulário!</span>", E_USER_ERROR);
else:
    $PostData = array_map("strip_tags", $getPost);
    $Action = $PostData['callback_action'];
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

    switch ($Action):
        case 'hora_create':
            //VERIFICA CAMPOS EM BRANCO
            if (in_array('', $PostData)):
                $jSON['trigger'] = AjaxErro("<span class='icon-warning al_center ds_block'>Para cadastrar um novo horário, preencha todos os campos!</span>", E_USER_WARNING);
                break;
            endif;

            
            $HoraCreate = [
                'hora_dias' => $PostData['hora_dias'],
                'hora_inicio' => $PostData['hora_inicio'],
                'hora_fim' => $PostData['hora_fim'],
                'hora_status' => $PostData['hora_status'],
            ];

            $Create->ExeCreate(DB_ATIVIDADES_HORARIO, $HoraCreate);
            $HoraId = $Create->getResult();

            $jSON['content_add'] = "<div class='wc_single_user wc_single_user_add' id='{$HoraId}'>"
                    . "<p class='row title'>{$PostData['hora_dias']}</p>"
                    . "<p class='row'>{$PostData['hora_inicio']}</p>"
                    . "<p class='row'>{$PostData['hora_fim']}</p>"
                    . "<p class='row al_right'>"
                    . "<span class='btn btn_blue icon-pencil2 icon-notext wc_edit wc_tooltip' id='{$HoraId}' data-c='Horario' data-ca='hora_get'><span class='wc_tooltip_balloon'>Editar Dados de {$PostData['hora_dias']}!</span></span>"
                    . "<span class='btn btn_red icon-cross icon-notext wc_delete wc_tooltip' id='{$HoraId}' data-c='Horario' data-ca='hora_delete'><span class='wc_tooltip_balloon'>Deletar Dados de {$PostData['hora_dias']}!</span></span>"
                    . "</p>"
                    . "</div>";

            $jSON['trigger'] = AjaxErro("<span class='icon-checkmark al_center ds_block'>O horário {$PostData['user_name']} foi cadastrado com sucesso!</span>");
            $jSON['clear'] = true;
            break;

        case 'hora_get':
            $Read->FullRead("SELECT hora_id FROM " . DB_ATIVIDADES_HORARIO . " WHERE hora_id = :id ", "id={$HoraId}");

            if (!$Read->getResult()):
                $jSON['trigger'] = AjaxErro("<span class='icon-warning al_center ds_block'>Desculpe, mas não foi possível obter o horário!</span>", E_USER_WARNING);
            else:
                $User = $Read->getResult()[0];

                $jSON['form'] = '.jwc_form';
                $jSON['result'] = $Horario;
            endif;
            break;

        case 'hora_update':
            $HoraId = $PostData['hora_id'];


            $HoraUpdate = [
                'hora_dias' => $PostData['hora_dias'],
                'hora_inicio' => $PostData['hora_inicio'],
                'hora_fim' => $PostData['hora_fim'],
                'hora_status' => $PostData['hora_status'],
            ];
            $Update->ExeUpdate(DB_ATIVIDADES_HORARIO, $HoraUpdate, "WHERE hora_id = :id", "id={$HoraId}");

            $jSON['trigger'] = AjaxErro("<span class='icon-checkmark al_center ds_block'>O Horário {$PostData['hora_dias']} foi atualizado com sucesso!</span>");
            $jSON['content'] = ["#{$UserId}.wc_single_user", "<p class='row title'>{$PostData['hora_dias']} </p>"
                . "<p class='row'>{$PostData['hora_inicio']}</p>"
                . "<p class='row'>{$PostData['hora_fim']}</p>"
                . "<p class='row al_right'>"
                . "<span class='btn btn_blue icon-pencil2 icon-notext wc_edit wc_tooltip' id='{$HoraId}' data-c='Horario' data-ca='hora_get'><span class='wc_tooltip_balloon'>Editar Dados de {$PostData['hora_dias']}!</span></span>"
                . "<span class='btn btn_red icon-cross icon-notext wc_delete wc_tooltip' id='{$HoraId}' data-c='Horario' data-ca='hora_delete'><span class='wc_tooltip_balloon'>Deletar Dados de {$PostData['hora_dias']}!</span></span>"
                . "</p>"];
            break;

        case 'hora_delete':
            $Delete->ExeDelete(DB_ATIVIDADES_HORARIO, "WHERE hora_id = :id", "id={$PostData['hora_id']}");
            $jSON['success'] = true;
            break;

        default :
            $jSON['trigger'] = AjaxErro("<span class='icon-cross al_center ds_block'>Uma ação não foi selecionada no formulário!</span>", E_USER_ERROR);
            break;
    endswitch;
endif;

echo json_encode($jSON);
