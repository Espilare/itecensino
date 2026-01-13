<?php

session_start();
require '../../_app/Config.inc.php';
$NivelAcess = LEVEL_WC_REVIEWS;

if (!APP_REVIEW || empty($_SESSION['userLogin']) || empty($_SESSION['userLogin']['user_level']) || $_SESSION['userLogin']['user_level'] < $NivelAcess):
    $jSON['trigger'] = AjaxErro('<b class="icon-warning">OPPSSS:</b> Você não tem permissão para essa ação ou não está logado como administrador!', E_USER_ERROR);
    echo json_encode($jSON);
    die;
endif;

usleep(50000);

//DEFINE O CALLBACK E RECUPERA O POST
$jSON = null;
$CallBack = 'Reviews';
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
        //GERENCIA
        case 'manager':
            $RevId = $PostData['rev_id'];
            $Image = (!empty($_FILES['rev_author_picture']) ? $_FILES['rev_author_picture'] : null);
//            var_dump($AdsEnd);

            unset($PostData['rev_id'], $PostData['rev_author_picture']);
            $Read->FullRead("SELECT rev_author_picture FROM " . DB_REVIEWS . " WHERE rev_id = :id", "id={$RevId}");

            if (empty($Image) && (!$Read->getResult() || !$Read->getResult()[0]['rev_author_picture'])):
                $jSON['trigger'] = AjaxErro('<b class="icon-warning">ERRO AO CADASTRAR:</b> Favor envie uma imagem de destaque nas medidas de ' . AVATAR_W . 'x' . AVATAR_H . 'px!', E_USER_ERROR);
            elseif (in_array('', $PostData)):
                $jSON['trigger'] = AjaxErro('<b class="icon-warning">ERRO AO CADASTRAR:</b> Para atualizar o destaque, favor preencha todos os campos!', E_USER_ERROR);
                $jSON['error'] = true;
            else:
//                $PostData['slide_date'] = date('Y-m-d H:i:s');
//                $PostData['ads_start'] = Check::Data($PostData['ads_start']);
//                $PostData['ads_end'] = (!empty($AdseEnd) ? Check::Data($AdsEnd) : null);
//                $PostData['ads_end'] = Check::Data($AdsEnd);
                $PostData['rev_status'] = (!empty($PostData['rev_status']) ? $PostData['rev_status'] : '0');

                if (!empty($Image)):
                    if ($Read->getResult() && !empty($Read->getResult()[0]['rev_author_picture']) && file_exists("../../uploads/{$Read->getResult()[0]['rev_author_picture']}") && !is_dir("../../uploads/{$Read->getResult()[0]['rev_author_picture']}")):
                        unlink("../../uploads/{$Read->getResult()[0]['rev_author_picture']}");
                    endif;
                    $Upload = new Upload('../../uploads/');
                    $Upload->Image($Image, Check::Name($PostData['rev_author']), AVATAR_W, 'reviews');
                    $PostData['rev_author_picture'] = $Upload->getResult();
                endif;

                $Update->ExeUpdate(DB_REVIEWS, $PostData, "WHERE rev_id = :id", "id={$RevId}");
                $jSON['trigger'] = AjaxErro("<b class='icon-checkmark'>Tudo certo {$_SESSION['userLogin']['user_name']}</b>: A avalição foi atualizado com sucesso!");
            endif;
            break;

        //DELETA
        case 'delete':
            $RevId = $PostData['del_id'];
            $Read->FullRead("SELECT rev_author_picture FROM " . DB_REVIEWS. " WHERE rev_id = :id", "id={$RevId}");
            if ($Read->getResult()):
                $RevImage = (!empty($Read->getResult()[0]['rev_author_picture']) ? $Read->getResult()[0]['rev_author_picture'] : null);
                if ($RevImage && file_exists("../../uploads/{$RevImage}") && !is_dir("../../uploads/{$RevImage}")):
                    unlink("../../uploads/{$RevImage}");
                endif;
            endif;

            $Delete->ExeDelete(DB_REVIEWS, "WHERE rev_id = :id", "id={$RevId}");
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
