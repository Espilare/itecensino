<?php

session_start();
require '../../_app/Config.inc.php';
$NivelAcess = LEVEL_WC_ATIVIDADES_ORCAMENTO;

if (!APP_ATIVIDADES || empty($_SESSION['userLogin']) || empty($_SESSION['userLogin']['user_level']) || $_SESSION['userLogin']['user_level'] < $NivelAcess):
    $jSON['trigger'] = AjaxErro('<b class="icon-warning">OPSS:</b> Você não tem permissão para essa ação ou não está logado como administrador!', E_USER_ERROR);
    echo json_encode($jSON);
    die;
endif;

usleep(50000);

//DEFINE O CALLBACK E RECUPERA O POST
$jSON = null;
$CallBack = 'Orcamentos';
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
        case 'manager':
            $OrcId = $PostData['orc_id'];
            $OrcStatus = $PostData['orc_status'];
            $Read->ExeRead(DB_ORCAMENTO, "WHERE orc_id = :orc", "orc={$OrcId}");
            if (!$Read->getResult()):
                $jSON['trigger'] = AjaxErro("<span class='icon-warning'>Opss {$_SESSION['userLogin']['user_name']}. Você está tentando gerenciar um pedido que não existe ou foi removido!</span>", E_USER_WARNING);
            else:
                $PostData['orc_date'] = (!empty($PostData['orc_date']) ? Check::Data($PostData['orc_date']) : date('Y-m-d H:i:s'));
                $PostData['orc_update'] = (!empty($PostData['orc_update']) ? Check::Data($PostData['orc_update']) : date('Y-m-d H:i:s'));

                $Update->ExeUpdate(DB_ORCAMENTO, $PostData, "WHERE orc_id = :orc", "orc={$OrcId}");

                if (empty($jSON['trigger'])):
                    $jSON['trigger'] = AjaxErro("<b class='icon-checkmark'>Orçamento Atualizado com Sucesso!</b>");
                endif;
            endif;
            break;

        case 'cancel':
            $orc_id = $PostData['orc_id'];

            $Read->ExeRead(DB_ORCAMENTO, "WHERE orc_id = :ord", "ord={$orc_id}");
            extract($Read->getResult()[0]);

            //ORDER CANCEL
            if ($orc_status != 5):
                $UpdateOrc = ['orc_status' => 5, 'orc_update' => date('Y-m-d H:i:s')];
                $Update->ExeUpdate(DB_ORCAMENTO, $UpdateOrc, "WHERE orc_id = :orc", "orc={$orc_id}");
            endif;
            $jSON['success'] = true;
            $jSON['trigger'] = AjaxErro("<b class='icon-warning'>ORÇAMENTO CANCELADO</b> !");
            break;

        case 'delete':
            $Delete->ExeDelete(DB_ORCAMENTO, "WHERE orc_id = :orc", "orc={$PostData['del_id']}");
            $jSON['trigger'] = AjaxErro('<b class="icon-checkmark">ORÇAMENTO REMOVIDO COM SUCESSO!</b> <a style="font-size: 0.8em; margin-left: 10px" class="btn btn_green" href="dashboard.php?wc=orcamentos/home" title="Ver Orçamentos">VER PEDIDOS!</a>');
            break;

        case 'acao_create':
            //VERIFICA CAMPOS EM BRANCO
            if (in_array('', $PostData)):
                $jSON['trigger'] = AjaxErro("<span class='icon-warning al_center ds_block'>Para cadastrar uma nova ação, preencha todos os campos!</span>", E_USER_WARNING);
                break;
            endif;

            $AcaoCreate = [
                'orc_id' => $PostData['orc_id'],
                'acao_date' => (!empty($PostData['acao_date']) ? Check::Data($PostData['acao_date']) : date('Y-m-d H:i:s')),
                'acao_desc' => $PostData['acao_desc'],
                'acao_author' => $PostData['acao_author'],
            ];

            $Create->ExeCreate(DB_ORCAMENTO_ACAO, $AcaoCreate);
            $AcaoId = $Create->getResult();
            $Read->ExeRead(DB_USERS, "WHERE user_id = :puser", "puser={$PostData['acao_author']}");
            if ($Read->getResult()):
                $User = $Read->getResult()[0];
            endif;

            $jSON['content_add'] = "<div class='hr_single_hora' id='{$AcaoId}'>"
                    . "<p class='row title'> {$PostData['acao_date']} </p>"
                    . "<p class='row'>{$PostData['acao_desc']}</p>"
                    . "<p class='row'>{$User['user_name']}</p>"
                    . "<p class='row al_right'>"
                    . "<span class='btn btn_blue icon-pencil2 icon-notext hr_edit wc_tooltip' id='{$AcaoId}' data-c='Orcamentos' data-ca='acao_get'><span class='wc_tooltip_balloon'>Editar Dados de {$PostData['acao_date']}!</span></span>"
                    . "<span rel='hr_single_hora' class='j_delete_action btn btn_red wc_tooltip icon-cancel-circle icon-notext' id='{$AcaoId}'><span class='wc_tooltip_balloon'>Excluir Dados de {$PostData['acao_date']}!</span></span>"
                    . "<span rel='hr_single_hora' callback='Orcamentos' callback_action='acao_delete' class='j_delete_action_confirm btn btn_yellow icon-warning' style='display: none;' id='{$AcaoId}'>Deletar Ação?</span>"
                    . "</p>"
                    . "</div>";



            $jSON['trigger2'] = AjaxErro("<span class='icon-checkmark al_center ds_block'>A Ação foi cadastrada com sucesso!</span>");
            $jSON['clear'] = true;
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
                'acao_date' => Check::Data($PostData['acao_date']),
                'acao_desc' => $PostData['acao_desc'],
                'acao_author' => $PostData['acao_author'],
            ];
            $Update->ExeUpdate(DB_ORCAMENTO_ACAO, $AcaoUpdate, "WHERE acao_id = :id", "id={$AcaoId}");

            $Read->ExeRead(DB_USERS, "WHERE user_id = :puser", "puser={$PostData['acao_author']}");
            if ($Read->getResult()):
                $User = $Read->getResult()[0];
            endif;

            $jSON['trigger'] = AjaxErro("<span class='icon-checkmark al_center ds_block'>O Horário {$PostData['acao_date']} foi atualizado com sucesso!</span>");
            $jSON['content'] = ["#{$AcaoId}.hr_single_hora",  "<p class='row title'> {$PostData['acao_date']} </p>"
                . "<p class='row'>{$PostData['acao_desc']}</p>"
                . "<p class='row'>{$User['user_name']}</p>"
                . "<p class='row al_right'>"
                . "<span class='btn btn_blue icon-pencil2 icon-notext hr_edit wc_tooltip' id='{$AcaoId}' data-c='Orcamentos' data-ca='acao_get'><span class='wc_tooltip_balloon'>Editar Dados de {$PostData['acao_date']}!</span></span>"
                . "<span rel='hr_single_hora' class='j_delete_action btn btn_red wc_tooltip icon-cancel-circle icon-notext' id='{$AcaoId}'><span class='wc_tooltip_balloon'>Excluir Dados de {$PostData['acao_date']}!</span></span>"
                . "<span rel='hr_single_hora' callback='Orcamentos' callback_action='acao_delete' class='j_delete_action_confirm btn btn_yellow icon-warning' style='display: none;' id='{$AcaoId}'>Deletar Ação?</span>"
                . "</p>"];

            break;

        case 'acao_delete':
            $Delete->ExeDelete(DB_ORCAMENTO_ACAO, "WHERE acao_id = :id", "id={$PostData['del_id']}");
            $jSON['success'] = true;
            break;




//        case 'wcOrderCreateApp':
//        
//
//            //ADDR SET
//            if (!empty($PostData['setAddr'])):
//                $_SESSION['oderCreate']['addr_id'] = $PostData['setAddr'];
//            endif;
//
//            //SEARCH PRODUTCTS
//            if (!empty($PostData['PdtSearch'])):
//                $PdtSearch = $PostData['PdtSearch'];
//                $Read->FullRead("SELECT stock_id, pdt_id, stock_code, stock_inventory FROM " . DB_PDT_STOCK . " WHERE stock_inventory >= 1 AND pdt_id IN(SELECT pdt_id FROM " . DB_PDT . " WHERE pdt_title LIKE '%' :s '%' OR pdt_code LIKE '%' :s '%') ORDER BY stock_inventory DESC LIMIT 5", "s={$PdtSearch}");
//                if (!$Read->getResult()):
//                    $jSON['result'] = "<div class='trigger trigger_info' style='display: block; margin: 15px 0 0 0;'>Não foram encontratos produtos para os termpos {$PdtSearch}!</div>";
//                else:
//                    $jSON['result'] = null;
//                    foreach ($Read->getResult() as $Stock):
//                        $Read->FullRead("SELECT pdt_title, pdt_cover, pdt_price, pdt_offer_price, pdt_offer_start, pdt_offer_end FROM " . DB_PDT . " WHERE pdt_id = :id", "id={$Stock['pdt_id']}");
//                        if ($Read->getResult()):
//                            extract($Read->getResult()[0]);
//
//                            $PdtPrice = null;
//                            if ($pdt_offer_price && $pdt_offer_start <= date('Y-m-d H:i:s') && $pdt_offer_end >= date('Y-m-d H:i:s')):
//                                $PdtPrice = $pdt_offer_price;
//                            else:
//                                $PdtPrice = $pdt_price;
//                            endif;
//
//                            $ForSelect = null;
//                            for ($FC = 1; $FC <= $Stock['stock_inventory']; $FC++):
//                                $ForSelect .= "<option value='{$FC}'>" . str_pad($FC, 3, 0, 0) . "</option>";
//                            endfor;
//                            $jSON['result'] .= "<article class='wc_order_create_item jwc_order_create_add' id='{$Stock['stock_id']}'>
//                            <img src='../tim.php?src=uploads/{$pdt_cover}&w=180' alt='{$pdt_title}' title='{$pdt_title}'/><header>
//                                <h1>{$pdt_title} <span>Tamanho: {$Stock['stock_code']}</span></h1>
//                                <p>R$ " . number_format($PdtPrice, 2, ',', '.') . " - <span>{$Stock['stock_inventory']} em estoque</span></p>
//                            </header><div class='add'>
//                                <select name='pdt_inventory'>{$ForSelect}</select><span id='{$Stock['stock_id']}' class='btn btn_green'><b>ADD</b></span>
//                            </div></article>";
//                        endif;
//                    endforeach;
//                endif;
//            endif;
//
//            //ADD TO CARD
//            if (!empty($PostData['StockId'])):
//                $StockId = $PostData['StockId'];
//                $StockQtd = $PostData['StockQtd'];
//                $Read->ExeRead(DB_PDT, "WHERE pdt_id = (SELECT pdt_id FROM " . DB_PDT_STOCK . " WHERE stock_id = :id AND stock_inventory >= :st)", "id={$StockId}&st={$StockQtd}");
//                $Product = $Read->getResult();
//
//                if ($Product):
//                    $jSON['trigger'] = AjaxErro("( √ ) <b>{$StockQtd}</b> unidades do produto <b>{$Product[0]['pdt_title']}</b> adicionadas com sucesso!<p>( ! ) Quando terminar basta finalizar o pedido!</p>");
//                    $_SESSION['oderCreate']['item'][$StockId] = $StockQtd;
//
//                    $jSON['result'] = null;
//                    $CartTotalItems = 0;
//                    $CartTotalPrice = 0;
//                    foreach ($_SESSION['oderCreate']['item'] as $Pdt => $Qtd):
//                        $Read->ExeRead(DB_PDT_STOCK, "WHERE stock_id = :id", "id={$Pdt}");
//                        extract($Read->getResult()[0]);
//
//                        $Read->ExeRead(DB_PDT, "WHERE pdt_id = :st", "st={$pdt_id}");
//                        extract($Read->getResult()[0]);
//
//                        if ($pdt_offer_price && $pdt_offer_start <= date('Y-m-d H:i:s') && $pdt_offer_end >= date('Y-m-d H:i:s')):
//                            $PdtPrice = $pdt_offer_price;
//                        else:
//                            $PdtPrice = $pdt_price;
//                        endif;
//
//                        $jSON['result'] .= "<article class='item_{$Pdt} wc_ordercreate_itemcart'>
//                                <h1>{$pdt_title} <span>Tamanho: {$stock_code}</span>
//                             </h1><p class='col'>
//                                {$Qtd} x R$ " . number_format($PdtPrice, 2, ',', '.') . "
//                             </p><p class='col'>
//                                R$ " . number_format($PdtPrice * $Qtd, 2, ',', '.') . "</p><p class='col'>
//                                <span id='{$Pdt}' class='btn btn_red jwc_order_create_item_remove'>X</span>
//                              </p></article>";
//
//                        //CART TOTAL
//                        $CartTotalItems += $Qtd;
//                        $CartTotalPrice += $PdtPrice * $Qtd;
//                    endforeach;
//                    $_SESSION['oderCreate']['order_price'] = $CartTotalPrice;
//
//                    $jSON['result'] .= "<div class='wc_ordercreate_totalcart'>";
//                    $jSON['result'] .= "<p>{$CartTotalItems} produtos</p>";
//                    $jSON['result'] .= "<p>Total: R$ " . number_format($CartTotalPrice, 2, ',', '.') . "</p>";
//                    $jSON['result'] .= "<p><span class='btn btn_green jwc_orderapp_finish_order'>FINALIZAR PEDIDO</span></p>";
//                    $jSON['result'] .= "</div>";
//                else:
//                    $jSON['trigger'] = AjaxErro("<b>( X )</b> O produto que você tentou adicionar não existe ou esta fora do estoque informado!", E_USER_WARNING);
//                endif;
//            endif;
//
//            //REMOVE
//            if (!empty($PostData['Remove'])):
//                unset($_SESSION['oderCreate']['item'][$PostData['Remove']]);
//
//                $jSON['result'] = null;
//                $CartTotalItems = 0;
//                $CartTotalPrice = 0;
//                foreach ($_SESSION['oderCreate']['item'] as $Pdt => $Qtd):
//                    $Read->ExeRead(DB_PDT_STOCK, "WHERE stock_id = :id", "id={$Pdt}");
//                    extract($Read->getResult()[0]);
//
//                    $Read->ExeRead(DB_PDT, "WHERE pdt_id = :st", "st={$pdt_id}");
//                    extract($Read->getResult()[0]);
//
//                    if ($pdt_offer_price && $pdt_offer_start <= date('Y-m-d H:i:s') && $pdt_offer_end >= date('Y-m-d H:i:s')):
//                        $PdtPrice = $pdt_offer_price;
//                    else:
//                        $PdtPrice = $pdt_price;
//                    endif;
//
//                    $jSON['result'] .= "<article class='item_{$Pdt} wc_ordercreate_itemcart'>
//                                <h1>{$pdt_title} <span>Tamanho: {$stock_code}</span>
//                             </h1><p class='col'>
//                                {$Qtd} x R$ " . number_format($PdtPrice, 2, ',', '.') . "
//                             </p><p class='col'>
//                                R$ " . number_format($PdtPrice * $Qtd, 2, ',', '.') . "</p><p class='col'>
//                                <span id='{$Pdt}' class='btn btn_red jwc_order_create_item_remove'>X</span>
//                              </p></article>";
//
//                    //CART TOTAL
//                    $CartTotalItems += $Qtd;
//                    $CartTotalPrice += $PdtPrice * $Qtd;
//                endforeach;
//                $_SESSION['oderCreate']['order_price'] = $CartTotalPrice;
//
//                $jSON['result'] .= "<div class='wc_ordercreate_totalcart'>";
//                $jSON['result'] .= "<p>{$CartTotalItems} produtos</p>";
//                $jSON['result'] .= "<p>Total: R$ " . number_format($CartTotalPrice, 2, ',', '.') . "</p>";
//                $jSON['result'] .= "<p><span class='btn btn_green jwc_orderapp_finish_order'>FINALIZAR PEDIDO</span></p>";
//                $jSON['result'] .= "</div>";
//            endif;
//            break;
//
//        //CASE ORDER
//        case 'OrderAppFinish':
//            $CartTotal = 0;
//            $HeightTotal = 0;
//            $WidthTotal = 0;
//            $DepthTotal = 0;
//            $WeightTotal = 0;
//            $AmountTotal = 0;
//            foreach ($_SESSION['oderCreate']['item'] as $ItemId => $ItemAmount):
//                $Read->ExeRead(DB_PDT, "WHERE pdt_id = (SELECT pdt_id FROM " . DB_PDT_STOCK . " WHERE stock_id = :id)", "id={$ItemId}");
//                if (!$Read->getResult()):
//                    unset($_SESSION['oderCreate']['item']);
//                else:
//                    extract($Read->getResult()[0]);
//                    $CartTotal += ($pdt_offer_price && $pdt_offer_start <= date('Y-m-d H:i:s') && $pdt_offer_end >= date('Y-m-d H:i:s') ? $pdt_offer_price : $pdt_price) * $ItemAmount;
//                    //$HeightTotal = ($HeightTotal < $pdt_dimension_heigth ? $pdt_dimension_heigth : $HeightTotal);
//                    $HeightTotal += $pdt_dimension_heigth * $ItemAmount;
//                    $WidthTotal += $pdt_dimension_width * $ItemAmount;
//                    $DepthTotal += $pdt_dimension_depth * $ItemAmount;
//                    $WeightTotal += $pdt_dimension_weight * $ItemAmount;
//                    $AmountTotal += $ItemAmount;
//                endif;
//            endforeach;
//
//            $CartTotalShip = number_format($CartTotal, '2', ',', '');
//            $WeightTotalShip = floatval($WeightTotal / 1000);
//            $HeightTotalShip = ($HeightTotal >= 2 ? $HeightTotal : 2);
//            $WidthTotalShip = ($WidthTotal / $AmountTotal >= 11 ? $WidthTotal / $AmountTotal : 11);
//            $DepthTotalShip = ($DepthTotal / $AmountTotal >= 16 ? $DepthTotal / $AmountTotal : 16);
//
//            $data['nCdEmpresa'] = (!empty(ECOMMERCE_SHIPMENT_CDEMPRESA) ? ECOMMERCE_SHIPMENT_CDEMPRESA : 0);
//            $data['sDsSenha'] = (!empty(ECOMMERCE_SHIPMENT_CDSENHA) ? ECOMMERCE_SHIPMENT_CDSENHA : 0);
//            $data['sCepOrigem'] = str_replace('-', '', SITE_ADDR_ZIP);
//
//            $Read->FullRead("SELECT addr_zipcode FROM " . DB_USERS_ADDR . " WHERE addr_id = :addr", "addr={$_SESSION['oderCreate']['addr_id']}");
//            $ZipCode = (!empty($Read->getResult()[0]['addr_zipcode']) ? $Read->getResult()[0]['addr_zipcode'] : '00000-000');
//            $data['sCepDestino'] = str_replace('-', '', $ZipCode);
//            $data['nVlPeso'] = $WeightTotalShip;
//            $data['nCdFormato'] = ECOMMERCE_SHIPMENT_FORMAT;
//            $data['nVlComprimento'] = $DepthTotalShip;
//            $data['nVlAltura'] = $HeightTotalShip;
//            $data['nVlLargura'] = $WidthTotalShip;
//            $data['nVlDiametro'] = '0';
//            $data['sCdMaoPropria'] = (ECOMMERCE_SHIPMENT_OWN_HAND == 1 || ECOMMERCE_SHIPMENT_OWN_HAND == 's' ? 's' : 'n');
//            $data['nVlValorDeclarado'] = (ECOMMERCE_SHIPMENT_DECLARE ? $CartTotalShip : '0');
//            $data['sCdAvisoRecebimento'] = (ECOMMERCE_SHIPMENT_ALERT ? 's' : 'n');
//            $data['StrRetorno'] = 'xml';
//            $data['nCdServico'] = ECOMMERCE_SHIPMENT_SERVICE;
//            $data = http_build_query($data);
//
//            $url = 'http://ws.correios.com.br/calculador/CalcPrecoPrazo.aspx';
//            $curl = curl_init($url . '?' . $data);
//            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
//            $result = curl_exec($curl);
//            $resultXml = simplexml_load_string($result);
//
//            //RETIRADA E LOCAL:
//            $jSON['cart_shipment'] = "<li><label><input type='radio' name='shipment' value='0' id='10005'><span>Retirar na loja - R$ 0,00</span></label></li>";
//            if (ECOMMERCE_SHIPMENT_LOCAL):
//                $City = json_decode(file_get_contents("https://viacep.com.br/ws/" . str_replace('-', '', $ZipCode) . "/json/"));
//                if (!empty($City) && !empty($City->localidade) && $City->localidade == ECOMMERCE_SHIPMENT_LOCAL):
//                    $jSON['cart_shipment'] .= "<li><label><input type='radio' name='shipment' value='" . ECOMMERCE_SHIPMENT_LOCAL_PRICE . "' id='10004'><span>Taxa de entrega: R$ " . number_format(ECOMMERCE_SHIPMENT_LOCAL_PRICE, 2, ',', '.') . "</span></label></li>";
//                endif;
//            endif;
//
//            //FRETE FIXO:
//            if (ECOMMERCE_SHIPMENT_FIXED):
//                $jSON['cart_shipment'] .= "<li><label><input type='radio' name='shipment' value='" . ECOMMERCE_SHIPMENT_FIXED_PRICE . "' id='10003'><span>Frete Fixo: 01 a " . str_pad(ECOMMERCE_SHIPMENT_DELAY + ECOMMERCE_SHIPMENT_FIXED_DAYS, 2, 0, 0) . " dias úteis - R$ " . number_format(ECOMMERCE_SHIPMENT_FIXED_PRICE, 2, ',', '.') . "</span></label></li>";
//            endif;
//
//            //CORREIOS:
//            foreach ($resultXml->cServico as $row) :
//                if ($row->Erro == 0) :
//                    $jSON['cart_shipment'] .= "<li><label><input type='radio' name='shipment' value='" . str_replace(',', '.', $row->Valor) . "' id='{$row->Codigo}'><span>" . getShipmentTag(intval($row->Codigo)) . ": 01 a " . str_pad($row->PrazoEntrega + ECOMMERCE_SHIPMENT_DELAY, 2, 0, 0) . " dias úteis - R$ {$row->Valor}</span></label></li>";
//                endif;
//            endforeach;
//
//            if (!empty($row->Erro) && $row->Erro == '-3'):
//                $jSON['trigger'] = AjaxErro("<b>OPPSSS:</b> O CEP digitado não foi encontrado na base dos correios. Confira isso :)", E_USER_WARNING);
//                $ErroZip = true;
//            endif;
//
//            //TRANSPORTADORA:
//            $CompanyPrice = $CartTotal * (ECOMMERCE_SHIPMENT_COMPANY_VAL / 100);
//            if (ECOMMERCE_SHIPMENT_COMPANY && $CompanyPrice >= ECOMMERCE_SHIPMENT_COMPANY_PRICE && empty($ErroZip)):
//                $jSON['cart_shipment'] .= "<li><label><input type='radio' name='shipment' value='{$CompanyPrice}' id='10001'><span>Transportadora: 01 a " . str_pad(ECOMMERCE_SHIPMENT_DELAY + ECOMMERCE_SHIPMENT_COMPANY_DAYS, 2, 0, 0) . " dias úteis - R$ " . number_format($CompanyPrice, '2', ',', '.') . "</span></label></li>";
//            endif;
//
//            //GRATUITO POR VALOR:
//            if (ECOMMERCE_SHIPMENT_FREE && $_SESSION['oderCreate']['order_price'] > ECOMMERCE_SHIPMENT_FREE && empty($ErroZip)):
//                $jSON['cart_shipment'] .= "<li><label><input type='radio' name='shipment' value='0' id='10002'><span>Gratuito: 01 a " . str_pad(ECOMMERCE_SHIPMENT_DELAY + ECOMMERCE_SHIPMENT_FREE_DAYS, 2, 0, 0) . " dias úteis - R$ 0,00</span></label></li>";
//            endif;
//
//            $jSON['wc_cart_total'] = number_format($_SESSION['oderCreate']['order_price'], '2', ',', '.');
//            $jSON['success'] = true;
//            break;
//
//        //ORDER CREATE
//        case 'AppOrderCreate':
//            if (!empty($PostData['action']) && $PostData['action'] == 'setship'):
//                $_SESSION['oderCreate']['order_shipcode'] = $PostData['ShipCode'];
//                $_SESSION['oderCreate']['order_shipprice'] = $PostData['ShipValue'];
//            endif;
//
//            if (!empty($PostData['action']) && $PostData['action'] == 'setcupom'):
//                $_SESSION['oderCreate']['order_coupon'] = $PostData['OrderDisount'];
//            endif;
//
//            $OrderCupom = (!empty($_SESSION['oderCreate']['order_coupon']) ? $_SESSION['oderCreate']['order_coupon'] / 100 : 0);
//            $OrderShip = (!empty($_SESSION['oderCreate']['order_shipprice']) ? $_SESSION['oderCreate']['order_shipprice'] : 0);
//            $OrderCupomValue = ($OrderCupom != 0 ? ($_SESSION['oderCreate']['order_price'] + $OrderShip) * $OrderCupom : 0);
//
//            $jSON['wc_cart_cupom'] = number_format(($_SESSION['oderCreate']['order_price'] + $OrderShip) * $OrderCupom, '2', ',', '.');
//            $jSON['wc_cart_total'] = number_format(($_SESSION['oderCreate']['order_price'] + $OrderShip) - $OrderCupomValue, '2', ',', '.');
//            $jSON['success'] = true;
//
//            if (!empty($PostData['action']) && $PostData['action'] == 'create'):
//                if (empty($_SESSION['oderCreate']['order_shipcode']) || !isset($_SESSION['oderCreate']['order_shipprice'])):
//                    $jSON['trigger'] = AjaxErro("<b class='icon-warning'>ERRO AO CRIAR PEDIDO:</b> Por favor, selecione o tipo de frete para criar o pedido!", E_USER_WARNING);
//                else:
//                    $OrderCreate = $_SESSION['oderCreate'];
//                    unset($OrderCreate['item'], $OrderCreate['addr_id']);
//                    $OrderCreate['order_addr'] = $_SESSION['oderCreate']['addr_id'];
//                    $OrderCreate['order_price'] = ($_SESSION['oderCreate']['order_price'] + $OrderShip) - $OrderCupomValue;
//                    $OrderCreate['order_status'] = 3;
//                    $OrderCreate['order_payment'] = 1;
//                    $OrderCreate['order_date'] = date('Y-m-d H:i:s');
//                    $OrderCreate['order_update'] = date('Y-m-d H:i:s');
//
//                    $Create->ExeCreate(DB_ORDERS, $OrderCreate);
//                    $OrderId = $Create->getResult();
//                    $OrderCreateItem = array();
//                    foreach ($_SESSION['oderCreate']['item'] as $Item => $Qtd):
//                        $Read->FullRead("SELECT pdt_id, pdt_title, pdt_price, pdt_offer_price, pdt_offer_start, pdt_offer_end FROM " . DB_PDT . " WHERE pdt_id = (SELECT pdt_id FROM " . DB_PDT_STOCK . " WHERE stock_id = :st)", "st={$Item}");
//                        if ($Read->getResult()):
//                            extract($Read->getResult()[0]);
//                            if ($pdt_offer_price && $pdt_offer_start <= date('Y-m-d H:i:s') && $pdt_offer_end >= date('Y-m-d H:i:s')):
//                                $PdtPrice = $pdt_offer_price;
//                            else:
//                                $PdtPrice = $pdt_price;
//                            endif;
//
//                            $OrderCreateItem[] = [
//                                'order_id' => $OrderId,
//                                'pdt_id' => $pdt_id,
//                                'stock_id' => $Item,
//                                'item_name' => $pdt_title,
//                                'item_price' => $PdtPrice,
//                                'item_amount' => $Qtd,
//                            ];
//                        endif;
//                    endforeach;
//                    $Create->ExeCreateMulti(DB_ORDERS_ITEMS, $OrderCreateItem);
//                    $jSON['wc_cart_link'] = "dashboard.php?wc=orders/order&id={$OrderId}";
//                    $jSON['wc_cart_pay'] = BASE . "/pedido/pagamento/" . base64_encode($OrderId) . "#cart";
//
//                    unset($_SESSION['oderCreate']);
//                endif;
//            endif;
//            break;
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
