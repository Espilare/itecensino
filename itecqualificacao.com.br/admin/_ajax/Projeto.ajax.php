<?php

session_start();
require '../../_app/Config.inc.php';
$NivelAcess = LEVEL_WC_POSTS;

if (!APP_PROJETO || empty($_SESSION['userLogin']) || empty($_SESSION['userLogin']['user_level']) || $_SESSION['userLogin']['user_level'] < $NivelAcess):
    $jSON['trigger'] = AjaxErro('<b class="icon-warning">OPPSSS:</b> Você não tem permissão para essa ação ou não está logado como administrador!', E_USER_ERROR);
    echo json_encode($jSON);
    die;
endif;

usleep(50000);

//DEFINE O CALLBACK E RECUPERA O POST
$jSON = null;
$CallBack = 'Projeto';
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
    $Upload = new Upload('../../uploads/');
    //SELECIONA AÇÃO
    switch ($Case):
        //DELETE
        case 'delete':
            $PostData['projeto_id'] = $PostData['del_id'];
            $Read->FullRead("SELECT projeto_cover FROM " . DB_PROJETO . " WHERE projeto_id = :ps", "ps={$PostData['projeto_id']}");
            if ($Read->getResult() && file_exists("../../uploads/{$Read->getResult()[0]['projeto_cover']}") && !is_dir("../../uploads/{$Read->getResult()[0]['projeto_cover']}")):
                unlink("../../uploads/{$Read->getResult()[0]['projeto_cover']}");
            endif;

            $Read->FullRead("SELECT image FROM " . DB_PROJETO_IMAGES . " WHERE projeto_id = :ps", "ps={$PostData['projeto_id']}");
            if ($Read->getResult()):
                foreach ($Read->getResult() as $ProjetoImage):
                    $ImageRemove = "../../uploads/{$ProjetoImage['image']}";
                    if (file_exists($ImageRemove) && !is_dir($ImageRemove)):
                        unlink($ImageRemove);
                    endif;
                endforeach;
            endif;

            $Read->ExeRead(DB_PROJETO_GALLERY, "WHERE projetogallery_id = :id", "id={$PostData['projeto_id']}");
            if ($Read->getResult()):
                foreach ($Read->getResult() as $PdtGB):
                    $PdtGBImage = "../../uploads/{$PdtGB['image']}";
                    if (file_exists($PdtGBImage) && !is_dir($PdtGBImage)):
                        unlink($PdtGBImage);
                    endif;
                endforeach;
                $Delete->ExeDelete(DB_PROJETO_GALLERY, "WHERE projetogallery_id = :id", "id={$PostData['projeto_id']}");
            endif;

            $Delete->ExeDelete(DB_PROJETO, "WHERE projeto_id = :id", "id={$PostData['projeto_id']}");
            $Delete->ExeDelete(DB_PROJETO_IMAGES, "WHERE projeto_id = :id", "id={$PostData['projeto_id']}");
            $jSON['success'] = true;
            break;

        case 'gbremove':
            $Read->FullRead("SELECT image FROM " . DB_PROJETO_GALLERY . " WHERE id = :id", "id={$PostData['img']}");
            if ($Read->getResult()):
                $ImageRemove = "../../uploads/{$Read->getResult()[0]['image']}";
                if (file_exists($ImageRemove) && !is_dir($ImageRemove)):
                    unlink($ImageRemove);
                endif;
                $Delete->ExeDelete(DB_PROJETO_GALLERY, "WHERE id = :id", "id={$PostData['img']}");
                $jSON['success'] = true;
            endif;
            break;

        case 'manager':
            $ProjetoId = $PostData['projeto_id'];
            unset($PostData['projeto_id']);

            $Read->ExeRead(DB_PROJETO, "WHERE projeto_id = :id", "id={$ProjetoId}");
            $ThisPost = $Read->getResult()[0];

            $PostData['projeto_name'] = (!empty($PostData['projeto_name']) ? Check::Name($PostData['projeto_name']) : Check::Name($PostData['projeto_title']));
            $Read->ExeRead(DB_PROJETO, "WHERE projeto_id != :id AND projeto_name = :name", "id={$ProjetoId}&name={$PostData['projeto_name']}");
            if ($Read->getResult()):
                $PostData['projeto_name'] = "{$PostData['projeto_name']}-{$ProjetoId}";
            endif;
            $jSON['name'] = $PostData['projeto_name'];

            if (!empty($_FILES['projeto_cover'])):
                $File = $_FILES['projeto_cover'];

                if ($ThisPost['projeto_cover'] && file_exists("../../uploads/{$ThisPost['projeto_cover']}") && !is_dir("../../uploads/{$ThisPost['projeto_cover']}")):
                    unlink("../../uploads/{$ThisPost['projeto_cover']}");
                endif;

                $Upload = new Upload('../../uploads/');
                $Upload->Image($File, $PostData['projeto_name'] . '-' . time(), IMAGE_W);
                if ($Upload->getResult()):
                    $PostData['projeto_cover'] = $Upload->getResult();
                else:
                    $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR CAPA:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG ou PNG para enviar como capa!", E_USER_WARNING);
                    echo json_encode($jSON);
                    return;
                endif;
            else:
                unset($PostData['projeto_cover']);
            endif;

            //gallery

            if (!empty($_FILES['image'])):
                $File = $_FILES['image'];
                $gbFile = array();
                $gbCount = count($File['type']);
                $gbKeys = array_keys($File);
                $gbLoop = 0;

                for ($gb = 0; $gb < $gbCount; $gb++):
                    foreach ($gbKeys as $Keys):
                        $gbFiles[$gb][$Keys] = $File[$Keys][$gb];
                    endforeach;
                endfor;

                $jSON['gallery'] = null;
                foreach ($gbFiles as $UploadFile):
                    $gbLoop ++;
                    $Upload->Image($UploadFile, "{$ProjetoId}-{$gbLoop}-" . time() . base64_encode(time()), 1000);
                    if ($Upload->getResult()):
                        $gbCreate = ['projetogallery_id' => $ProjetoId, "image" => $Upload->getResult()];
                        $Create->ExeCreate(DB_PROJETO_GALLERY, $gbCreate);
                        $jSON['gallery'] .= "<img rel='Posts' id='{$Create->getResult()}' alt='Imagem em {$PostData['projeto_title']}' title='Imagem em {$PostData['projeto_title']}' src='../uploads/{$Upload->getResult()}'/>";
                    endif;
                endforeach;
            else:
                unset($PostData['image']);
            endif;
            //fim gallery


            $PostData['projeto_status'] = (!empty($PostData['projeto_status']) ? '1' : '0');
            $PostData['projeto_date'] = (!empty($PostData['projeto_date']) ? Check::Data($PostData['projeto_date']) : date('Y-m-d H:i:s'));
            $PostData['projeto_category_parent'] = (!empty($PostData['projeto_category_parent']) ? implode(',', $PostData['projeto_category_parent']) : null);
            $Update->ExeUpdate(DB_PROJETO, $PostData, "WHERE projeto_id = :id", "id={$ProjetoId}");
            $jSON['trigger'] = AjaxErro("<b class='icon-checkmark'>TUDO CERTO: </b> O post <b>{$PostData['projeto_title']}</b> foi atualizado com sucesso!");
            $jSON['view'] = BASE . "/artigo/{$PostData['projeto_name']}";
            break;

        case 'sendimage':
            $NewImage = $_FILES['image'];
            $Read->FullRead("SELECT projeto_title, projeto_name FROM " . DB_PROJETO . " WHERE projeto_id = :id", "id={$PostData['projeto_id']}");
            if (!$Read->getResult()):
                $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR IMAGEM:</b> Desculpe {$_SESSION['userLogin']['user_name']}, mas não foi possível identificar o projeto vinculado!", E_USER_WARNING);
            else:
                $Upload = new Upload('../../uploads/');
                $Upload->Image($NewImage, $PostData['projeto_id'] . '-' . time(), 918);
                if ($Upload->getResult()):
                    $PostData['image'] = $Upload->getResult();
                    $Create->ExeCreate(DB_PROJETO_IMAGES, $PostData);
                    $jSON['tinyMCE'] = "<img title='{$Read->getResult()[0]['projeto_title']}' alt='{$Read->getResult()[0]['projeto_title']}' src='../uploads/{$PostData['image']}'/>";
                else:
                    $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR IMAGEM:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG ou PNG para inserir no post!", E_USER_WARNING);
                endif;
            endif;
            break;

        case 'category_add':
            $PostData = array_map('strip_tags', $PostData);
            $CatId = $PostData['category_id'];
            unset($PostData['category_id']);

            $PostData['category_name'] = Check::Name($PostData['category_title']);
            $PostData['category_parent'] = ($PostData['category_parent'] ? $PostData['category_parent'] : null);

            $Read->FullRead("SELECT category_id FROM " . DB_PROJETO_CATEGORIES . " WHERE category_name = :cn AND category_id != :ci", "cn={$PostData['category_name']}&ci={$CatId}");
            if ($Read->getResult()):
                $PostData['category_name'] = $PostData['category_name'] . '-' . $CatId;
            endif;

            $Read->FullRead("SELECT category_id FROM " . DB_PROJETO_CATEGORIES . " WHERE category_parent = :ci", "ci={$CatId}");
            if ($Read->getResult() && !empty($PostData['category_parent'])):
                $jSON['trigger'] = AjaxErro("<b class='icon-warning'>OPPSSS: </b> {$_SESSION['userLogin']['user_name']}, uma categoria PAI (que possui subcategorias) não pode ser atribuida como subcategoria", E_USER_WARNING);
            else:
                $Update->ExeUpdate(DB_PROJETO_CATEGORIES, $PostData, "WHERE category_id = :id", "id={$CatId}");
                $jSON['trigger'] = AjaxErro("<b class='icon-checkmark'>TUDO CERTO: </b> A categoria <b>{$PostData['category_title']}</b> foi atualizada com sucesso!");
            endif;
            break;

        case 'category_remove':
            $PostData['category_id'] = $PostData['del_id'];
            $Read->FullRead("SELECT category_title, category_id FROM " . DB_PROJETO_CATEGORIES . " WHERE category_parent = :cat", "cat={$PostData['category_id']}");

            if ($Read->getResult()):
                $jSON['trigger'] = AjaxErro("<b class='icon-notification'>OPPSSS: </b> Olá {$_SESSION['userLogin']['user_name']}, para deletar uma categoria certifique-se que ela não tem subcategoria cadastradas!", E_USER_WARNING);
            else:
                $Read->FullRead("SELECT projeto_id FROM " . DB_PROJETO . " WHERE projeto_category = :cat OR FIND_IN_SET(:cat, projeto_category_parent)", "cat={$PostData['category_id']}");
                if ($Read->getResult()):
                    $jSON['trigger'] = AjaxErro("<b class='icon-warning'>{$Read->getRowCount()} POST(S): </b> Olá {$_SESSION['userLogin']['user_name']}, não é possível remover categorias quando existem posts cadastrados na mesma!", E_USER_WARNING);
                else:
                    $Delete->ExeDelete(DB_PROJETO_CATEGORIES, "WHERE category_id = :cat", "cat={$PostData['category_id']}");
                    $jSON['success'] = true;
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
