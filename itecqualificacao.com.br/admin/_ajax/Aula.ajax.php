<?php

session_start();
require '../../_app/Config.inc.php';
//$NivelAcess = LEVEL_WC_ATIVIDADES_ORCAMENTO;
$NivelAcess = 0;

if (!APP_ATIVIDADES || empty($_SESSION['userLogin']) || empty($_SESSION['userLogin']['user_level']) || $_SESSION['userLogin']['user_level'] < $NivelAcess):
    $jSON['trigger'] = AjaxErro('<b class="icon-warning">OPSS:</b> Você não tem permissão para essa ação ou não está logado como administrador!', E_USER_ERROR);
    echo json_encode($jSON);
    die;
endif;

usleep(50000);

//DEFINE O CALLBACK E RECUPERA O POST
$jSON = null;
$CallBack = 'Aula';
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

    $Email = new Email;
    $Upload = new Upload('../../uploads/');

//SELECIONA AÇÃO
    switch ($Case):
//        case 'manager':
//            $OrcId = $PostData['orc_id'];
//            $OrcStatus = $PostData['orc_status'];
//            $Read->ExeRead(DB_ORCAMENTO, "WHERE orc_id = :orc", "orc={$OrcId}");
//            if (!$Read->getResult()):
//                $jSON['trigger'] = AjaxErro("<span class='icon-warning'>Opss {$_SESSION['userLogin']['user_name']}. Você está tentando gerenciar um pedido que não existe ou foi removido!</span>", E_USER_WARNING);
//            else:
//                $PostData['orc_date'] = (!empty($PostData['orc_date']) ? Check::Data($PostData['orc_date']) : date('Y-m-d H:i:s'));
//                $PostData['orc_update'] = (!empty($PostData['orc_update']) ? Check::Data($PostData['orc_update']) : date('Y-m-d H:i:s'));
//
//                $Update->ExeUpdate(DB_ORCAMENTO, $PostData, "WHERE orc_id = :orc", "orc={$OrcId}");
//
//                if (empty($jSON['trigger'])):
//                    $jSON['trigger'] = AjaxErro("<b class='icon-checkmark'>Orçamento Atualizado com Sucesso!</b>");
//                endif;
//            endif;
//            break;
//
//        case 'cancel':
//            $orc_id = $PostData['orc_id'];
//
//            $Read->ExeRead(DB_ORCAMENTO, "WHERE orc_id = :ord", "ord={$orc_id}");
//            extract($Read->getResult()[0]);
//
//            //ORDER CANCEL
//            if ($orc_status != 5):
//                $UpdateOrc = ['orc_status' => 5, 'orc_update' => date('Y-m-d H:i:s')];
//                $Update->ExeUpdate(DB_ORCAMENTO, $UpdateOrc, "WHERE orc_id = :orc", "orc={$orc_id}");
//            endif;
//            $jSON['success'] = true;
//            $jSON['trigger'] = AjaxErro("<b class='icon-warning'>ORÇAMENTO CANCELADO</b> !");
//            break;
//
//        case 'delete':
//            $Delete->ExeDelete(DB_ORCAMENTO, "WHERE orc_id = :orc", "orc={$PostData['del_id']}");
//            $jSON['trigger'] = AjaxErro('<b class="icon-checkmark">ORÇAMENTO REMOVIDO COM SUCESSO!</b> <a style="font-size: 0.8em; margin-left: 10px" class="btn btn_green" href="dashboard.php?wc=orcamentos/home" title="Ver Orçamentos">VER PEDIDOS!</a>');
//            break;

        case 'acao_create':
            //VERIFICA CAMPOS EM BRANCO
            if (in_array('', $PostData)):
                $jSON['trigger'] = AjaxErro("<span class='icon-warning al_center ds_block'>Para cadastrar uma nova ação, preencha todos os campos!</span>", E_USER_WARNING);
                break;
            endif;

            $AcaoCreate = [
                'orc_id' => $PostData['orc_id'],
                'acao_atv' => $PostData['acao_atv'],
                'acao_date' => (!empty($PostData['acao_date']) ? Check::Data($PostData['acao_date']) : date('Y-m-d H:i:s')),
                'acao_desc' => $PostData['acao_desc'],
                'acao_author' => $PostData['acao_author'],
                'acao_tipo' => $PostData['acao_tipo'],
            ];

            $Create->ExeCreate(DB_ORCAMENTO_ACAO, $AcaoCreate);
            $AcaoId = $Create->getResult();
            $Read->ExeRead(DB_USERS, "WHERE user_id = :puser", "puser={$PostData['acao_author']}");
            if ($Read->getResult()):
                $User = $Read->getResult()[0];
            endif;
            $Read->ExeRead(DB_ATIVIDADES, "WHERE atv_id = :atv", "atv={$PostData['acao_atv']}");
            if ($Read->getResult()):
                $Atividade = $Read->getResult()[0];
            endif;

            $jSON['content_add'] = "<div class='hr_single_hora' id='{$AcaoId}'>"
                    . "<p class='row title'> {$PostData['acao_date']} </p>"
//                    . "<p class='row title'> {$Atividade['atv_title']} </p>"
                    . "<p class='row'>{$PostData['acao_desc']}</p>"
                    . "<p class='row'>{$User['user_name']}</p>"
                    . "<p class='row al_right'>"
                    . "<span class='btn btn_blue icon-pencil2 fa fa-edit hr_edit wc_tooltip' id='{$AcaoId}' data-c='Orcamentos' data-ca='acao_get' style='font-size: 1.5em;'><span class='wc_tooltip_balloon'>Editar Dados de {$PostData['acao_date']}!</span></span>"
                    . "<span rel='hr_single_hora' class='j_delete_action btn btn_red wc_tooltip fa fa-trash' id='{$AcaoId}' style='font-size: 1.5em;'><span class='wc_tooltip_balloon'>Excluir Dados de {$PostData['acao_date']}!</span></span>"
                    . "<span rel='hr_single_hora' callback='Aula' callback_action='acao_delete' class='j_delete_action_confirm btn btn_yellow icon-warning' style='display: none; font-size:1.2em;' id='{$AcaoId}'>Deletar Agenda?</span>"
                    . "</p>"
                    . "</div>";

            $jSON['trigger'] = AjaxErro('<p class="icon-checkmark al_center ds_block">Tudo pronto:A aula foi agendada com sucesso!</p>', E_USER_NOTICE);

            $jSON['clear'] = true;

//            Envia e-mail da agenda da aula grátis
//
//            if ($PostData['acao_tipo'] == 1 && !$PostData[acao_mail_completed]):
//                //ENVIA E-MAIL DE AULA AGENDADA
//                $BodyMail = "<p style='font-size: 1.2em;'>Caro(a) {$User['user_name']},</p>";
//                $BodyMail .= "<p>Este e-mail rápido é para informar que sua aula experimental da atividade {$Atividade[atv_title]} foi agendada para o dia {$PostData['acao_date']}!</p>";
//                $BodyMail .= "<p>A " . SITE_NAME . " gostaria de lhe agradecer mais uma vez pela preferência.</p>";
//                $BodyMail .= "<p>Pretendemos lhen proporcionar uma experiência agradável e ter o prazer de ter você como nosso cliente.</p>";
//                $BodyMail .= "<hr>";
//                $BodyMail .= "<p>Segue nossos planos e plomoções especiais de pagamento para esta atividade</p>";
//                $BodyMail .= "<p>Plano Mensal: {$Atividade[atv_price]} {</p>";
//                $BodyMail .= "<p>Plano Trimestral: {$Atividade[atv_price3]} {</p>";
//                $BodyMail .= "<p>Plano Semestral: {$Atividade[atv_price6]} {</p>";
//                $BodyMail .= "<p>Plano Anual: {$Atividade[atv_price12]} {</p>";
//                $BodyMail .= "<p>Plano Promocional: {$Atividade[atv_offer_price]} {</p>";
//                $BodyMail .= "<p>Descrição da Promoção: {$Atividade[atv_offer_desc]} {</p>";
//                $BodyMail .= "<hr>";
//                $BodyMail .= "<hr>";
//                $BodyMail .= "<p>Qualquer dúvida não deixe de entrar em contato {$Client['user_name']}. Obrigado por sua preferência mais uma vez...</p>";
//                $BodyMail .= "<p><i>Atenciosamente " . SITE_NAME . "!</i></p>";
//
//                require  '../admin/_tpl/Client.email.php';
//                $Mensagem = str_replace('#mail_body#', $BodyMail, $MailContent);
//                $Email->EnviarMontando("Aula experimental agendada" , $Mensagem, SITE_NAME, MAIL_USER, "{$User['user_name']} {$User['user_lastname']}", $User['user_email']);
//            endif;
////Impede envio dubplicado de e-mail de concluído
//            $PostData['acao_mail_completed'] = 1;

            break;

        case 'acao_get':
            $Read->ExeRead(DB_ORCAMENTO_ACAO, "WHERE acao_id = :id ", "id={$PostData['return_id']}");
            if (!$Read->getResult()):
                $jSON['trigger'] = AjaxErro("<span class='icon-warning al_center ds_block'>Desculpe, mas não foi possível obter a ação!</span>", E_USER_WARNING);
            else:
                $Acao = $Read->getResult()[0];
                $Acao['acao_date'] = date("d/m/Y", strtotime($Acao['acao_date']));
                $jSON['form'] = '.jhr_form';
                $jSON['result'] = $Acao;
            endif;
            break;

        case 'acao_update':
            $AcaoId = $PostData['acao_id'];
            $AcaoUpdate = [
                'acao_id' => $PostData['acao_id'],
                'acao_atv' => $PostData['acao_atv'],
                'acao_date' => Check::Data($PostData['acao_date']),
                'acao_desc' => $PostData['acao_desc'],
                'acao_author' => $PostData['acao_author'],
            ];
            $Update->ExeUpdate(DB_ORCAMENTO_ACAO, $AcaoUpdate, "WHERE acao_id = :id", "id={$AcaoId}");

            $Read->ExeRead(DB_USERS, "WHERE user_id = :puser", "puser={$PostData['acao_author']}");
            if ($Read->getResult()):
                $User = $Read->getResult()[0];
            endif;
            $Read->ExeRead(DB_ATIVIDADES, "WHERE atv_id = :atv", "atv={$PostData['acao_atv']}");
            if ($Read->getResult()):
                $Atividade = $Read->getResult()[0];
            endif;

            $jSON['trigger'] = AjaxErro("<span class='icon-checkmark al_center ds_block'>A agenda {$PostData['acao_date']} foi atualizada com sucesso!</span>");
            $jSON['content'] = ["#{$AcaoId}.hr_single_hora", "<p class='row title'> {$PostData['acao_date']} </p>"
//                . "<p class='row title'> {$Atividade['atv_title']} </p>"
                . "<p class = 'row'>{$PostData['acao_desc']}</p>"
                . "<p class = 'row'>{$User['user_name']}</p>"
                . "<p class = 'row al_right'>"
                . "<span class = 'btn btn_blue icon-pencil2 fa fa-edit hr_edit wc_tooltip' id = '{$AcaoId}' data-c = 'Orcamentos' data-ca = 'acao_get' style='font-size: 1.5em;'><span class = 'wc_tooltip_balloon'>Editar Dados de {$PostData['acao_date']}!</span></span>"
                . "<span rel = 'hr_single_hora' class = 'j_delete_action btn btn_red wc_tooltip fa fa-trash icon-notext' id = '{$AcaoId}' style='font-size: 1.5em;'><span class = 'wc_tooltip_balloon'>Excluir Dados de {$PostData['acao_date']}!</span></span>"
                . "<span rel = 'hr_single_hora' callback = 'Aula' callback_action = 'acao_delete' class = 'j_delete_action_confirm btn btn_yellow icon-warning' style = 'display: none; font-size:1.2em;'' id = '{$AcaoId}'>Deletar Agenda?</span>"
                . "</p>"];

            break;

        case 'acao_delete':
//            $Delete->ExeDelete(DB_ORCAMENTO_ACAO, "WHERE acao_id = :id", "id = {$PostData['del_id']} ");
            $Delete->ExeDelete(DB_ORCAMENTO_ACAO, "WHERE acao_id = :id", "id={$PostData['del_id']}");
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
