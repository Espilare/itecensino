<?php

session_start();
require '../../_app/Config.inc.php';
$NivelAcess = LEVEL_WC_ATIVIDADES;

if (!APP_ATIVIDADES || empty($_SESSION['userLogin']) || empty($_SESSION['userLogin']['user_level']) || $_SESSION['userLogin']['user_level'] < $NivelAcess):
    $jSON['trigger'] = AjaxErro('<b class="icon-warning">OPSS:</b> Você não tem permissão para essa ação ou não está logado como administrador!', E_USER_ERROR);
    echo json_encode($jSON);
    die;
endif;

usleep(50000);

//DEFINE O CALLBACK E RECUPERA O POST
$jSON = null;
$CallBack = 'Atividades';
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
        case 'manager':
            $AtvId = $PostData['atv_id'];
            $PostData['atv_status'] = (!empty($PostData['atv_status']) ? $PostData['atv_status'] : '0');
            $Read->ExeRead(DB_ATIVIDADES, "WHERE atv_id = :id", "id={$AtvId}");
            if (!$Read->getResult()):
                $jSON['trigger'] = AjaxErro("<b class='icon-warning'>Erro ao atualizar:</b> Desculpe {$_SESSION['userLogin']['user_name']}, mas não foi possível consultar a atividade. Experimente atualizar a página!", E_USER_WARNING);
            elseif (!empty($PostData['atv_offer_start']) && (!Check::Data($PostData['atv_offer_start']) || !Check::Data($PostData['atv_offer_end']))):
                $jSON['trigger'] = AjaxErro("<b class='icon-warning'>Erro ao atualizar:</b> Desculpe {$_SESSION['userLogin']['user_name']}, mas a(s) data(s) de oferta foi informada com erro de calendário. Veja isso!", E_USER_WARNING);
            else:
                $Atividade = $Read->getResult()[0];
                unset($PostData['atv_id'], $PostData['atv_cover'], $PostData['atv_header'], $PostData['image']);

                $PostData['atv_price'] = str_replace(',', '.', str_replace('.', '', $PostData['atv_price']));
                $PostData['atv_price3'] = str_replace(',', '.', str_replace('.', '', $PostData['atv_price3']));
                $PostData['atv_price6'] = str_replace(',', '.', str_replace('.', '', $PostData['atv_price6']));
                $PostData['atv_price12'] = str_replace(',', '.', str_replace('.', '', $PostData['atv_price12']));
                $PostData['atv_offer_price'] = ($PostData['atv_offer_price'] ? str_replace(',', '.', str_replace('.', '', $PostData['atv_offer_price'])) : null);
                $PostData['atv_name'] = (!empty($PostData['atv_name']) ? Check::Name($PostData['atv_name']) : Check::Name($PostData['atv_title']));
                $PostData['atv_subcategory'] = (!empty($PostData['atv_subcategory']) ? implode(',', $PostData['atv_subcategory']) : null);


                if (!empty($_FILES['atv_cover'])):
                    $File = $_FILES['atv_cover'];

                    if ($Atividade['atv_cover'] && file_exists("../../uploads/{$Atividade['atv_cover']}") && !is_dir("../../uploads/{$Atividade['atv_cover']}")):
                        unlink("../../uploads/{$Atividade['atv_cover']}");
                    endif;

                    $Upload->Image($File, "{$AtvId}-{$PostData['atv_name']}-" . time(), 1000);
                    if ($Upload->getResult()):
                        $PostData['atv_cover'] = $Upload->getResult();
                    else:
                        $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR CAPA:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG de 1000x1000px para a capa!", E_USER_WARNING);
                        echo json_encode($jSON);
                        return;
                    endif;
                endif;

                if (!empty($_FILES['atv_header'])):
                    $FileHeader = $_FILES['atv_header'];

                    if ($Atividade['atv_header'] && file_exists("../../uploads/{$Atividade['atv_header']}") && !is_dir("../../uploads/{$Atividade['atv_header']}")):
                        unlink("../../uploads/{$Atividade['atv_header']}");
                    endif;

                    $Upload->Image($FileHeader, "{$AtvId}-{$PostData['atv_name']}-" . time(), 1000);
                    if ($Upload->getResult()):
                        $PostData['atv_header'] = $Upload->getResult();
                    else:
                        $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR CAPA:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG de 1000x1000px para a capa!", E_USER_WARNING);
                        echo json_encode($jSON);
                        return;
                    endif;
                endif;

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
                        $Upload->Image($UploadFile, "{$AtvId}-{$gbLoop}-" . time() . base64_encode(time()), 1000);
                        if ($Upload->getResult()):
                            $gbCreate = ['atv_id' => $AtvId, "image" => $Upload->getResult()];
                            $Create->ExeCreate(DB_ATIVIDADES_GALLERY, $gbCreate);
                            $jSON['gallery'] .= "<img rel='Products' id='{$Create->getResult()}' alt='Imagem em {$PostData['atv_title']}' title='Imagem em {$PostData['atv_title']}' src='../uploads/{$Upload->getResult()}'/>";
                        endif;
                    endforeach;
                endif;

                if (isset($PostData['atv_subcategory'])):
                    $Read->FullRead("SELECT cat_parent FROM " . DB_ATIVIDADES_CATS . " WHERE cat_id = :id", "id={$PostData['atv_subcategory']}");
                    $PostData['atv_category'] = ($Read->getResult() ? $Read->getResult()[0]['cat_parent'] : null);
                endif;

                $Read->FullRead("SELECT atv_id FROM " . DB_ATIVIDADES . " WHERE atv_name = :nm AND atv_id != :id", "nm={$PostData['atv_name']}&id={$AtvId}");
                if ($Read->getResult()):
                    $PostData['atv_name'] = "{$PostData['atv_name']}-{$AtvId}";
                endif;

                $jSON['name'] = $PostData['atv_name'];
                $jSON['trigger'] = AjaxErro("<span class='icon-checkmark'><b>ATIVIDADE ATUALIZADA:</b> Olá {$_SESSION['userLogin']['user_name']}. A atividade {$PostData['atv_title']} foi atualizado com sucesso!<span>");

//                $Read->FullRead("SELECT count(atv_id) as Total FROM " . DB_ATIVIDADES . " WHERE atv_status = :st", "st=1");
//                if (E_ATIVIDADES_LIMIT && $Read->getResult()[0]['Total'] >= E_ATIVIDADES_LIMIT && $PostData['atv_status'] == 1):
//                    $jSON['trigger'] = AjaxErro("<span class='icon-warning'><b>IMPORTANTE:</b> A atividade não foi colocado a venda pois seu limite de atividades (" . E_ATIVIDADES_LIMIT . ") está ultrapassado. Entre em contato via " . AGENCY_EMAIL . " para alterar seu plano!</span><p class='icon-checkmark'>A atividade {$PostData['atv_title']} foi atualizado com sucesso!</p>");
//                    $PostData['atv_status'] = '0';
//                endif;

                $Read->FullRead("SELECT atv_id FROM " . DB_ATIVIDADES . " WHERE atv_code = :code AND atv_id != :id", "code={$PostData['atv_code']}&id={$AtvId}");
                if ($Read->getResult()):
                    $jSON['trigger'] = AjaxErro("<span class='icon-warning'><b>OPPSSS:</b> Já existe uma atividade cadastrado com o código {$PostData['atv_code']}, favor altere o código deste atividade!</span>", E_USER_WARNING);
                    $PostData['atv_code'] = str_pad($AtvId, 7, 0, STR_PAD_LEFT);
                    $PostData['atv_status'] = '0';
                endif;

                $PostData['atv_offer_start'] = (!empty($PostData['atv_offer_start']) && Check::Data($PostData['atv_offer_start']) ? Check::Data($PostData['atv_offer_start']) : null);
                $PostData['atv_offer_end'] = (!empty($PostData['atv_offer_end']) && Check::Data($PostData['atv_offer_end']) ? Check::Data($PostData['atv_offer_end']) : null);

                $PostData['atv_status'] = (!empty($PostData['atv_status']) ? '1' : '0');

                $Update->ExeUpdate(DB_ATIVIDADES, $PostData, "WHERE atv_id = :id", "id={$AtvId}");
                $jSON['view'] = BASE . '/atividade/' . $PostData['atv_name'];
            endif;
            break;

        case 'sendimage':
            $NewImage = $_FILES['image'];
            $Read->FullRead("SELECT atv_title, atv_name FROM " . DB_ATIVIDADES . " WHERE atv_id = :id", "id={$PostData['atv_id']}");
            if (!$Read->getResult()):
                $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR IMAGEM:</b> Desculpe {$_SESSION['userLogin']['user_name']}, mas não foi possível identificar a atividade vinculado!", E_USER_WARNING);
            else:
                $Upload = new Upload('../../uploads/');
                $Upload->Image($NewImage, $PostData['atv_id'] . '-' . time(), IMAGE_W);
                if ($Upload->getResult()):
                    $PostData['atv_id'] = $PostData['atv_id'];
                    $PostData['image'] = $Upload->getResult();
                    unset($PostData['atv_id']);

                    $Create->ExeCreate(DB_ATIVIDADES_IMAGE, $PostData);
                    $jSON['tinyMCE'] = "<img title='{$Read->getResult()[0]['atv_title']}' alt='{$Read->getResult()[0]['atv_title']}' src='../uploads/{$PostData['image']}'/>";
                else:
                    $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR IMAGEM:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG ou PNG para inserir na atividade!", E_USER_WARNING);
                endif;
            endif;
            break;

        case 'delete':
            $AtvId = $PostData['del_id'];
            $Read->FullRead("SELECT atv_id FROM " . DB_ORCAMENTO_ATIVIDADES . " WHERE atv_id = :id", "id={$AtvId}");
            $AtvOrder = $Read->getResult();

            $Read->ExeRead(DB_ATIVIDADES, "WHERE atv_id = :id", "id={$AtvId}");
            if ($AtvOrder):
                $jSON['trigger'] = AjaxErro("<b class='icon-warning'>OPSS:</b> Desculpe {$_SESSION['userLogin']['user_name']}. Não foi possível deletar pois existem pedidos para essa atividade!", E_USER_WARNING);
            elseif (!$Read->getResult()):
                $jSON['trigger'] = AjaxErro("<b class='icon-warning'>OPSS:</b> Desculpe {$_SESSION['userLogin']['user_name']}. Não foi possível deletar pois a atividade não existe ou foi removido recentemente!", E_USER_WARNING);
            else:
                $Atividade = $Read->getResult()[0];
                $AtvCover = "../../uploads/{$Atividade['atv_cover']}";
                $AtvHeader = "../../uploads/{$Atividade['atv_header']}";

                if (file_exists($AtvCover) && !is_dir($AtvCover)):
                    unlink($AtvCover);
                endif;
                if (file_exists($AtvHeader) && !is_dir($AtvHeader)):
                    unlink($AtvHeader);
                endif;

                $Read->ExeRead(DB_ATIVIDADES_IMAGE, "WHERE atv_id = :id", "id={$Atividade['atv_id']}");
                if ($Read->getResult()):
                    foreach ($Read->getResult() as $AtvImage):
                        $AtvImageIs = "../../uploads/{$AtvImage['image']}";
                        if (file_exists($AtvImageIs) && !is_dir($AtvImageIs)):
                            unlink($AtvImageIs);
                        endif;
                    endforeach;
                    $Delete->ExeDelete(DB_ATIVIDADES_IMAGE, "WHERE atv_id = :id", "id={$Atividade['atv_id']}");
                endif;

                $Read->ExeRead(DB_ATIVIDADES_GALLERY, "WHERE atv_id = :id", "id={$Atividade['atv_id']}");
                if ($Read->getResult()):
                    foreach ($Read->getResult() as $AtvGB):
                        $AtvGBImage = "../../uploads/{$AtvGB['image']}";
                        if (file_exists($AtvGBImage) && !is_dir($AtvGBImage)):
                            unlink($AtvGBImage);
                        endif;
                    endforeach;
                    $Delete->ExeDelete(DB_ATIVIDADES_GALLERY, "WHERE atv_id = :id", "id={$Atividade['atv_id']}");
                endif;

                $Delete->ExeDelete(DB_ATIVIDADES, "WHERE atv_id = :id", "id={$Atividade['atv_id']}");
                $Delete->ExeDelete(DB_COMMENTS, "WHERE atv_id = :id", "id={$Atividade['atv_id']}");
                $Delete->ExeDelete(DB_ATIVIDADES_HORARIO, "WHERE atv_id = :id", "id={$Atividade['atv_id']}");
                $jSON['success'] = true;
            endif;
            break;

        case 'gbremove':
            $Read->FullRead("SELECT image FROM " . DB_ATIVIDADES_GALLERY . " WHERE id = :id", "id={$PostData['img']}");
            if ($Read->getResult()):
                $ImageRemove = "../../uploads/{$Read->getResult()[0]['image']}";
                if (file_exists($ImageRemove) && !is_dir($ImageRemove)):
                    unlink($ImageRemove);
                endif;
                $Delete->ExeDelete(DB_ATIVIDADES_GALLERY, "WHERE id = :id", "id={$PostData['img']}");
                $jSON['success'] = true;
            endif;
            break;

        case 'cat_manager':
            $PostData = array_map('strip_tags', $PostData);
            $CatId = $PostData['cat_id'];
            unset($PostData['cat_id'], $PostData['cat_cover'], $PostData['cat_header']);

            $PostData['cat_name'] = Check::Name($PostData['cat_title']);
            $PostData['cat_parent'] = ($PostData['cat_parent'] ? $PostData['cat_parent'] : null);
            $PostData['cat_sizes'] = (!empty($PostData['cat_sizes']) && $PostData['cat_sizes'] != 'default' ? mb_strtoupper($PostData['cat_sizes']) : null);

            $Read->ExeRead(DB_ATIVIDADES_CATS, "WHERE cat_id = :id", "id={$CatId}");
            $Categoria = $Read->getResult()[0];

            if (!empty($_FILES['cat_cover'])):
                $File = $_FILES['cat_cover'];

                if ($Categoria['cat_cover'] && file_exists("../../uploads/{$Categoria['cat_cover']}") && !is_dir("../../uploads/{$Categoria['cat_cover']}")):
                    unlink("../../uploads/{$Categoria['cat_cover']}");
                endif;

                $Upload->Image($File, "{$CatId}-{$PostData['cat_name']}-" . time(), 1000);
                if ($Upload->getResult()):
                    $PostData['cat_cover'] = $Upload->getResult();
                else:
                    $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR CAPA:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG de 500x500px para a capa!", E_USER_WARNING);
                    echo json_encode($jSON);
                    return;
                endif;
            endif;

            if (!empty($_FILES['cat_header'])):
                $File = $_FILES['cat_header'];

                if ($Categoria['cat_header'] && file_exists("../../uploads/{$Categoria['cat_header']}") && !is_dir("../../uploads/{$Categoria['cat_header']}")):
                    unlink("../../uploads/{$Categoria['cat_header']}");
                endif;

                $Upload->Image($File, "{$CatId}-{$PostData['cat_name']}-" . time(), 1000);
                if ($Upload->getResult()):
                    $PostData['cat_header'] = $Upload->getResult();
                else:
                    $jSON['trigger'] = AjaxErro("<b class='icon-image'>ERRO AO ENVIAR IMAGEM DE CABEÇALHO:</b> Olá {$_SESSION['userLogin']['user_name']}, selecione uma imagem JPG de 1920x300px para a Cebeçalho!", E_USER_WARNING);
                    echo json_encode($jSON);
                    return;
                endif;
            endif;

            $Read->FullRead("SELECT cat_id FROM " . DB_ATIVIDADES_CATS . " WHERE cat_name = :cn AND cat_id != :ci", "cn={$PostData['cat_name']}&ci={$CatId}");
            if ($Read->getResult()):
                $PostData['cat_name'] = $PostData['cat_name'] . '-' . $CatId;

            endif;
            $Read->FullRead("SELECT cat_id FROM " . DB_ATIVIDADES_CATS . " WHERE cat_parent = :ci", "ci={$CatId}");

            if ($Read->getResult() && !empty($PostData['cat_parent'])):
                $jSON['trigger'] = AjaxErro("<b class='icon-warning'>OPPSSS: </b> {$_SESSION['userLogin']['user_name']}, uma categoria PAI (que possui subcategorias) não pode ser atribuida como subcategoria", E_USER_WARNING);
            else:
                $Update->ExeUpdate(DB_ATIVIDADES_CATS, $PostData, "WHERE cat_id = :id", "id={$CatId}");
                $jSON['trigger'] = AjaxErro("<b class='icon-checkmark'>TUDO CERTO: </b> A categoria <b>{$PostData['cat_title']}</b> foi atualizada com sucesso!");
            endif;

            break;

        case 'cat_delete':
            $CatId = $PostData['del_id'];
            $Read->FullRead("SELECT atv_id FROM " . DB_ATIVIDADES . " WHERE atv_category = :cat OR atv_subcategory = :cat", "cat={$CatId}");
            if ($Read->getResult()):
                $jSON['trigger'] = AjaxErro("<b class='icon-info'>OPSS: </b>Desculpe {$_SESSION['userLogin']['user_name']}, mas não é possível remover categorias com atividades cadastrados nela!", E_USER_WARNING);
            else:
                $Read->FullRead("SELECT cat_id FROM " . DB_ATIVIDADES_CATS . " WHERE cat_parent = :cat", "cat={$CatId}");
                if ($Read->getResult()):
                    $jSON['trigger'] = AjaxErro("<b class='icon-info'>OPSS: </b>Desculpe {$_SESSION['userLogin']['user_name']}, mas não é possível remover categorias com subcategorias ligadas a ela!", E_USER_WARNING);
                else:
                    $Read->ExeRead(DB_ATIVIDADES_CATS, "WHERE cat_id = :cat", "cat={$CatId}");
                    $Categoria = $Read->getResult()[0];
                    $CatCover = "../../uploads/{$Categoria['cat_cover']}";
                    $CatHeader = "../../uploads/{$Categoria['cat_header']}";

                    if (file_exists($CatCover) && !is_dir($CatCover)):
                        unlink($CatCover);
                    endif;
                    if (file_exists($CatHeader) && !is_dir($CatHeader)):
                        unlink($CatHeader);
                    endif;

                    $Delete->ExeDelete(DB_ATIVIDADES_CATS, "WHERE cat_id = :cat", "cat={$CatId}");
                    $jSON['success'] = true;
                endif;
            endif;
            break;

        case 'cat_sizes':
            $CatId = $PostData['catId'];
            $CatSizes = E_ATIVIDADES_SIZE;
            $Read->FullRead("SELECT cat_sizes FROM " . DB_ATIVIDADES_CATS . " WHERE cat_id = :id", "id={$CatId}");
            if ($Read->getResult() && !empty($Read->getResult()[0]['cat_sizes'])):
                $CatSizes = $Read->getResult()[0]['cat_sizes'];
            endif;

            $EachCatSizes = explode(',', $CatSizes);
            $jSON['cat_sizes'] = null;
            foreach ($EachCatSizes as $Size):
                $AtvId = $PostData['pdtId'];
                $Size = trim(rtrim($Size));
                $Read->FullRead("SELECT stock_inventory, stock_sold FROM " . DB_ATIVIDADES_STOCK . " WHERE atv_id = :pdt AND stock_code = :key", "pdt={$AtvId}&key={$Size}");
                if ($Read->getResult()):
                    $jSON['cat_sizes'] .= "<label><span class='size'>{$Size}:</span><input name='{$Size}' type='number' min='0' value='{$Read->getResult()[0]['stock_inventory']}'><span class='cart'><b class='icon-cart'>" . str_pad($Read->getResult()[0]['stock_sold'], 2, 0, 0) . "</b></span></label>";
                else:
                    $jSON['cat_sizes'] .= "<label><span class='size'>{$Size}:</span><input name='{$Size}' type='number' min='0' value='0'><span class='cart'><b class='icon-cart'>00</b></span></label>";
                endif;
            endforeach;
            break;

        case 'brand_manager':
            $BrandId = $PostData['brand_id'];
            $PostData['brand_name'] = Check::Name($PostData['brand_title']);

            $Read->FullRead("SELECT brand_id FROM " . DB_ATIVIDADES_BRANDS . " WHERE brand_name = :nm AND brand_id != :id", "nm={$PostData['brand_name']}&id={$BrandId}");
            if ($Read->getResult()):
                $PostData['brand_name'] = "{$PostData['brand_name']}-{$BrandId}";
            endif;

            unset($PostData['brand_id']);
            $Update->ExeUpdate(DB_ATIVIDADES_BRANDS, $PostData, "WHERE brand_id = :id", "id={$BrandId}");
            $jSON['trigger'] = AjaxErro("<b class='icon-checkmark'>TUDO CERTO: </b> A marca ou fabricante <b>{$PostData['brand_title']}</b> foi atualizada com sucesso!");
            break;

        case 'brand_remove':
            $BrandId = $PostData['del_id'];
            $Read->FullRead("SELECT atv_id FROM " . DB_ATIVIDADES . " WHERE atv_brand = :brand", "brand={$BrandId}");
            if ($Read->getResult()):
                $jSON['trigger'] = AjaxErro("<b class='icon-info'>OPSS: </b>Desculpe {$_SESSION['userLogin']['user_name']}, mas não é possível remover uma marca quando existem atividades cadastrados com ela!", E_USER_WARNING);
            else:
                $Delete->ExeDelete(DB_ATIVIDADES_BRANDS, "WHERE brand_id = :brand", "brand={$BrandId}");
                $jSON['success'] = true;
            endif;
            break;

        case 'cupom_manage':
            if (in_array('', $PostData)):
                $jSON['trigger'] = AjaxErro("<b class='icon-info'>OPSS:</b> Favor, preencha todos os campos para atualizar o cupom de desconto!", E_USER_WARNING);
            elseif (!Check::Data($PostData['cp_start']) || !Check::Data($PostData['cp_end'])):
                $jSON['trigger'] = AjaxErro("<b class='icon-info'>OPSS:</b> A data de início ou de término parecem não estar válidas!", E_USER_WARNING);
            else:
                $CouponId = $PostData['cp_id'];
                unset($PostData['cp_id']);

                $PostData['cp_start'] = (!empty($PostData['cp_start']) ? Check::Data($PostData['cp_start']) : date('Y-m-d H:i:s'));
                $PostData['cp_end'] = (!empty($PostData['cp_end']) ? Check::Data($PostData['cp_end']) : date('Y-m-d H:i:s', strtotime("+30days")));
                $Update->ExeUpdate(DB_ATIVIDADES_COUPONS, $PostData, "WHERE cp_id = :id", "id={$CouponId}");
                $jSON['trigger'] = AjaxErro("<b class='icon-info'>Tudo pronto:</b> Seu cupom de {$PostData['cp_discount']}% de desconto foi cadastrado com sucesso!");
            endif;
            break;

        case 'coupon_remove':
            $Delete->ExeDelete(DB_ATIVIDADES_COUPONS, "WHERE cp_id = :del_id", "del_id={$PostData['del_id']}");
            $jSON['success'] = true;
            break;

        case 'atv_stock':
            $AtvId = $PostData['atv_id'];
            unset($PostData['atv_id']);

            $SockTotal = 0;
            $jSON['res'] = null;
            foreach ($PostData as $SizeKey => $SizeValue):
                $SockTotal += $SizeValue;
                $SizeKey = str_replace("_", " ", $SizeKey);

                $Read->FullRead("SELECT stock_inventory FROM " . DB_ATIVIDADES_STOCK . " WHERE atv_id = :pd AND stock_code = :cd", "pd={$AtvId}&cd={$SizeKey}");
                if (!$Read->getResult() && $SizeValue >= 1):
                    $CreateStock = ['atv_id' => $AtvId, 'stock_code' => "{$SizeKey}", 'stock_inventory' => $SizeValue, 'stock_sold' => 0];
                    $Create->ExeCreate(DB_ATIVIDADES_STOCK, $CreateStock);
                else:
                    $UpdateStock = ['stock_inventory' => $SizeValue];
                    $Update->ExeUpdate(DB_ATIVIDADES_STOCK, $UpdateStock, "WHERE atv_id = :pd AND stock_code = :cd", "pd={$AtvId}&cd={$SizeKey}");
                endif;
            endforeach;

            //REMOVE NOT RELATED STOCK
            $StockRelated = str_replace("_", " ", "'" . implode("', '", array_keys($PostData)) . "'");
            $Delete->ExeDelete(DB_ATIVIDADES_STOCK, "WHERE atv_id = :id AND stock_code NOT IN({$StockRelated})", "id={$AtvId}");

            //CLEAR ZERO STOCK
            $Delete->ExeDelete(DB_ATIVIDADES_STOCK, "WHERE atv_id = :id AND stock_inventory = '0' AND stock_sold = '0'", "id={$AtvId}");

            //UPDATE GENERAL STOCK
            $UpdateGeneralStock = ['atv_inventory' => $SockTotal];
            $Update->ExeUpdate(DB_ATIVIDADES, $UpdateGeneralStock, "WHERE atv_id = :id", "id={$AtvId}");

            $jSON['content'] = $SockTotal;
            $jSON['trigger'] = "<div class='trigger trigger_success trigger_ajax'><b class='icon icon-checkmark'>Estoque atualizado com sucesso!</b></div>";
            break;

        case 'hora_create':
            //VERIFICA CAMPOS EM BRANCO
            if (in_array('', $PostData)):
                $jSON['trigger'] = AjaxErro("<span class='icon-warning al_center ds_block'>Para cadastrar um novo horário, preencha todos os campos!</span>", E_USER_WARNING);
                break;
            endif;

            $HoraCreate = [
                'atv_id' => $PostData['atv_id'],
                'hora_dias' => $PostData['hora_dias'],
                'hora_inicio' => $PostData['hora_inicio'],
                'hora_fim' => $PostData['hora_fim'],
            ];

            $Create->ExeCreate(DB_ATIVIDADES_HORARIO, $HoraCreate);
            $HoraId = $Create->getResult();

            $jSON['content_add'] = "<div class='hr_single_hora' id='{$HoraId}'>"
                    . "<p class='row title'>{$PostData['hora_dias']}</p>"
                    . "<p class='row'>{$PostData['hora_inicio']}</p>"
                    . "<p class='row'>{$PostData['hora_fim']}</p>"
                    . "<p class='row al_right'>"
                    . "<span class='btn btn_blue icon-pencil2 icon-notext hr_edit wc_tooltip' id='{$HoraId}' data-c='Atividades' data-ca='hora_get'><span class='wc_tooltip_balloon'>Editar Dados de {$PostData['hora_dias']}!</span></span>"
                    . "<span rel='hr_single_hora' class='j_delete_action btn btn_red wc_tooltip icon-cancel-circle icon-notext' id='{$HoraId}'><span class='wc_tooltip_balloon'>Excluir Dados de {$PostData['hora_dias']}!</span></span>"
                    . "<span rel='hr_single_hora' callback='Atividades' callback_action='hora_delete' class='j_delete_action_confirm btn btn_yellow icon-warning' style='display: none;' id='{$HoraId}'>Deletar Horário?</span>"
                    . "</p>"
                    . "</div>";

            $jSON['trigger'] = AjaxErro("<span class='icon-checkmark al_center ds_block'>O horário {$PostData['hora_dias']} foi cadastrado com sucesso!</span>");
            $jSON['clear'] = true;
            break;

        case 'hora_get':
            $Read->ExeRead(DB_ATIVIDADES_HORARIO, " WHERE hora_id = :id ", "id={$PostData['return_id']}");


            if (!$Read->getResult()):
                $jSON['trigger'] = AjaxErro("<span class='icon-warning al_center ds_block'>Desculpe, mas não foi possível obter o horário!</span>", E_USER_WARNING);
            else:
                $Horario = $Read->getResult()[0];

                $jSON['form'] = '.jhr_form';
                $jSON['result'] = $Horario;
            endif;
            break;

        case 'hora_update':
            $HoraId = $PostData['hora_id'];
            $HoraUpdate = [
                'atv_id' => $PostData['atv_id'],
                'hora_dias' => $PostData['hora_dias'],
                'hora_inicio' => $PostData['hora_inicio'],
                'hora_fim' => $PostData['hora_fim'],
            ];
            $Update->ExeUpdate(DB_ATIVIDADES_HORARIO, $HoraUpdate, "WHERE hora_id = :id", "id={$HoraId}");

            $jSON['content'] = ["#{$HoraId}.hr_single_hora", "<p class='row title'>{$PostData['hora_dias']} </p>"
                . "<p class='row'>{$PostData['hora_inicio']}</p>"
                . "<p class='row'>{$PostData['hora_fim']}</p>"
                . "<p class='row al_right'>"
                . "<span class='btn btn_blue icon-pencil2 icon-notext hr_edit wc_tooltip' id='{$HoraId}' data-c='Atividades' data-ca='hora_get'><span class='wc_tooltip_balloon'>Editar Dados de {$PostData['hora_dias']}!</span></span>"
                . "<span rel='hr_single_hora' class='j_delete_action btn btn_red wc_tooltip icon-cancel-circle icon-notext' id='{$HoraId}'><span class='wc_tooltip_balloon'>Excluir Dados de {$PostData['hora_dias']}!</span></span>"
                . "<span rel='hr_single_hora' callback='Atividades' callback_action='hora_delete' class='j_delete_action_confirm btn btn_yellow icon-warning' style='display: none;' id='{$HoraId}'>Deletar Horário?</span>"
                . "</p>"];

            $jSON['trigger'] = AjaxErro("<span class='icon-checkmark al_center ds_block'>O Horário {$PostData['hora_dias']} foi atualizado com sucesso!</span>");

            break;

        case 'hora_delete':
            $Delete->ExeDelete(DB_ATIVIDADES_HORARIO, "WHERE hora_id = :id", "id={$PostData['del_id']}");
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
