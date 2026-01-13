<?php
$AdminLevel = LEVEL_WC_ATIVIDADES;
if (!APP_ATIVIDADES || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
    die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>ACESSO NEGADO:</b> Você não esta logado<br>ou não tem permissão para acessar essa página!</div>');
endif;

// AUTO INSTANCE OBJECT READ
if (empty($Read)):
    $Read = new Read;
endif;

// AUTO INSTANCE OBJECT CREATE
if (empty($Create)):
    $Create = new Create;
endif;

$AtvId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($AtvId):
    $Read->ExeRead(DB_ATIVIDADES, "WHERE atv_id = :id", "id={$AtvId}");
    if ($Read->getResult()):
        $FormData = array_map('htmlspecialchars', $Read->getResult()[0]);
        extract($FormData);
    else:
        $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, você tentou editar uma atividade que não existe ou que foi removido recentemente!";
        header('Location: dashboard.php?wc=atividades/home');
    endif;
else:
    $Read->FullRead("SELECT count(atv_id) as Total FROM " . DB_ATIVIDADES . " WHERE atv_status = :st", "st=1");
    if (E_PRODUCT_LIMIT && $Read->getResult()[0]['Total'] >= E_PRODUCT_LIMIT):
        $_SESSION['trigger_controll'] = "<b>LIMITE ATINGIDO:</b>, Olá {$Admin['user_name']}, o limite de atividades para sua loja é " . E_PRODUCT_LIMIT . ". Esse limite foi atingido!<p>Para cadastrar mais atividades entre em contato via " . AGENCY_EMAIL . " e solicite alteração de plano!</p><p><b>Atenciosamente " . AGENCY_NAME . "!</b></p>";
        header('Location: dashboard.php?wc=atividades/home');
    else:
        $AtvCreate = ['atv_created' => date('Y-m-d H:i:s'), 'atv_status' => 0];
        $Create->ExeCreate(DB_ATIVIDADES, $AtvCreate);
        header('Location: dashboard.php?wc=atividades/create&id=' . $Create->getResult());
    endif;
endif;

$Search = filter_input_array(INPUT_POST);
if ($Search && $Search['s']):
    $S = urlencode($Search['s']);
    header("Location: dashboard.php?wc=posts/search&s={$S}");
endif;
?>
<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-new-tab"><?= $atv_title ? $atv_title : 'Nova Atividade'; ?></h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=atividades/home">Atividades</a>
            <span class="crumb">/</span>
            Gerenciar Atividade
        </p>
    </div>
    <div class="dashboard_header_search">
        <?php
        $AtvHeader = (!empty($atv_header) && file_exists("../uploads/{$atv_header}") && !is_dir("../uploads/{$atv_header}") ? "uploads/{$atv_header}" : 'admin/_img/no_image.jpg');
        ?>
        <a title="Horários da Atividade" href="dashboard.php?wc=atividades/horarios&id=<?= $AtvId; ?>&imageheader=<?= $AtvHeader; ?>" class="btn btn_blue icon-alarm">Gerenciar Horários da Atividade</a>
    </div>

</header>

<div class="workcontrol_imageupload none" id="post_control">
    <div class="workcontrol_imageupload_content">
        <form name="workcontrol_post_upload" action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="callback" value="Atividades"/>
            <input type="hidden" name="callback_action" value="sendimage"/>
            <input type="hidden" name="atv_id" value="<?= $AtvId; ?>"/>
            <div class="upload_progress none" style="padding: 5px; background: #00B594; color: #fff; width: 0%; text-align: center; max-width: 100%;">0%</div>
            <div style="overflow: auto; max-height: 300px;">
                <img class="image image_default" alt="Nova Imagem" title="Nova Imagem" src="../tim.php?src=admin/_img/no_image.jpg&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>" default="../tim.php?src=admin/_img/no_image.jpg&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"/>
            </div>
            <div class="workcontrol_imageupload_actions">
                <input class="wc_loadimage" type="file" name="image" required/>
                <span class="workcontrol_imageupload_close icon-cancel-circle btn btn_red" id="post_control" style="margin-right: 8px;">Fechar</span>
                <button class="btn btn_green icon-image">Enviar e Inserir!</button>
                <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
            </div>
            <div class="clear"></div>
        </form>
    </div>
</div>

<div class="dashboard_content single_pdt_form">
    <form class="auto_save" name="manage_pdt" action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="callback" value="Atividades"/>
        <input type="hidden" name="callback_action" value="manager"/>
        <input type="hidden" name="atv_id" value="<?= $AtvId; ?>"/>
        <div class="box box100">
            <div class="upload_progress none">0%</div>
            <?php
            $AtvHeader = (!empty($atv_header) && file_exists("../uploads/{$atv_header}") && !is_dir("../uploads/{$atv_header}") ? "uploads/{$atv_header}" : 'admin/_img/no_image.jpg');
            ?>
            <img class="atv_header" alt="Cabeçalho da atividade" title="Cabeçalho da atividade" src="../tim.php?src=<?= $AtvHeader; ?>&w=<?= HEADER_W; ?>&h=<?= HEADER_H; ?>" default="../tim.php?src=<?= $AtvHeader; ?>&w=<?= HEADER_W; ?>&h=<?= HEADER_H; ?>">
        </div>
        <div class="box box70">
            <div class="box_content">
                <label class="label">
                    <span class="legend">Atividade:</span>
                    <input style="font-size: 1.4em;" type="text" name="atv_title" value="<?= $atv_title; ?>" placeholder="Nome da Atividade:" required/>
                </label>

                <label class="label">
                    <span class="legend">Breve Descrição:</span>
                    <textarea style="font-size: 1.2em;" name="atv_subtitle" rows="3" required><?= $atv_subtitle; ?></textarea>
                </label>

                <?php if (APP_LINK_PRODUCTS): ?>
                    <label class="label">
                        <span class="legend">Link Alternativo (Opcional):</span>
                        <input type="text" name="atv_name" value="<?= $atv_name; ?>" placeholder="Link da Atividade:"/>
                    </label>
                <?php endif; ?>

                <label class="label">
                    <span class="legend">Imagem de Cabeçalho: (JPG <?= HEADER_W; ?>x<?= HEADER_H; ?>px)</span>
                    <input type="file" class="wc_loadimage" name="atv_header"/>
                </label>

                <label class="label">
                    <span class="legend">Capa (JPG <?= AVATAR_W; ?>x<?= AVATAR_H; ?>px):</span>
                    <input type="file" class="wc_loadimage" name="atv_cover"/>
                </label>



                <div class="label_50">
                    <label class="label">
                        <span class="legend">Código:</span>
                        <input type="text" name="atv_code" value="<?= ($atv_code ? $atv_code : str_pad($atv_id, 4, 0, STR_PAD_LEFT)); ?>"/>
                    </label>
                    <label class="label">
                        <span class="legend">Marca/Fabricante:</span>
                        <?php
                        $Read->ExeRead(DB_ATIVIDADES_BRANDS, "ORDER BY brand_title ASC");
                        if (!$Read->getResult()):
                            echo Erro("<span class='icon-warning'>Cadastre algumas marcas ou fabricantes antes de começar!</span>", E_USER_WARNING);
                        else:
                            echo "<select name='atv_brand' required>";
                            echo "<option value=''>Selecione um Fabricante</option>";
                            foreach ($Read->getResult() as $Brand):
                                echo "<option";
                                if ($atv_brand == $Brand['brand_id']):
                                    echo " selected='selected'";
                                endif;
                                echo " value='{$Brand['brand_id']}'>{$Brand['brand_title']}</option>";
                            endforeach;

                            echo "</select>";
                        endif;
                        ?>
                    </label>

                    <!--                    <label class="label">
                                            <span class="legend">Categoria:</span>
                    <?php
                    $Read->ExeRead(DB_ATIVIDADES_CATS, "WHERE cat_parent IS NULL ORDER BY cat_title ASC");
                    if (!$Read->getResult()):
                        echo Erro("<span class='icon-warning'>Cadastre algumas categorias de atividades antes de começar!</span>", E_USER_WARNING);
                    else:
                        echo "<select name='atv_subcategory' class='jwc_product_stock' required>";
                        echo "<option value=''>Selecione uma Categoria</option>";
                        foreach ($Read->getResult() as $Cat):
                            echo "<option disabled='disabled' value='{$Cat['cat_id']}'>{$Cat['cat_title']}</option>";
                            $Read->ExeRead(DB_ATIVIDADES_CATS, "WHERE cat_parent = :id", "id={$Cat['cat_id']}");
                            if (!$Read->getResult()):
                                echo "<option disabled='disabled' value=''>&raquo;&raquo; Cadastre uma categoria nessa sessão!</option>";
                            else:
                                foreach ($Read->getResult() as $SubCat):
                                    echo "<option";
                                    if ($atv_subcategory == $SubCat['cat_id']):
                                        echo " selected='selected'";
                                    endif;
                                    echo " value='{$SubCat['cat_id']}'>&raquo;&raquo; {$SubCat['cat_title']}</option>";
                                endforeach;
                            endif;
                        endforeach;
                        echo "</select>";
                    endif;
                    ?>
                                        </label>-->
                </div>


                <label class="label">
                    <span class="legend">Descrição Completa:</span>
                    <textarea name="atv_content" class="work_mce" rows="10"><?= $atv_content; ?></textarea>
                </label>

                <p class="section">Preço da Atividade:</p>

                <div class="label_50">
                    <label class="label">
                        <span class="legend">Valor da Mensalidade:</span>
                        <input style="font-size: 1.4em;" type="text" name="atv_price" value="<?= $atv_price ? number_format($atv_price, '2', ',', '.') : "0,00"; ?>" placeholder="Preço do Produto:" required/>
                    </label>

                    <label class="label">
                        <span class="legend">Contrato Trimestral:</span>
                        <input style="font-size: 1.4em;" type="text" name="atv_price3" value="<?= $atv_price3 ? number_format($atv_price3, '2', ',', '.') : "0,00"; ?>" placeholder="Contrato Trimestral:" required/>
                    </label>
                </div>
                <div class="label_50">
                    <label class="label">
                        <span class="legend">Contrato Semestral:</span>
                        <input style="font-size: 1.4em;" type="text" name="atv_price6" value="<?= $atv_price6 ? number_format($atv_price6, '2', ',', '.') : "0,00"; ?>" placeholder="Contrato Semestral:" required/>
                    </label>

                    <label class="label">
                        <span class="legend">Contrato Anual:</span>
                        <input style="font-size: 1.4em;" type="text" name="atv_price12" value="<?= $atv_price12 ? number_format($atv_price12, '2', ',', '.') : "0,00"; ?>" placeholder="Contrato Anual:" required/>
                    </label>
                </div>
                <label class="label">
                    <span class="legend">Valor Promocional</span>
                    <input style="font-size: 1.4em;" type="text" name="atv_offer_price" value="<?= $atv_offer_price ? number_format($atv_offer_price, '2', ',', '.') : "0,00"; ?>" placeholder="Preço Promocional:"/>
                </label>

                <label class="label">
                    <span class="legend">Descrição da Promoção:</span>
                    <!--<input style="font-size: 1.4em;" type="text" name="atv_offer_desc" value="<?= $atv_offer_desc; ?>" placeholder="Descrição da Promoção:" required/>-->
                    <textarea style="font-size: 1.4em;" name="atv_offer_desc" rows="3" placeholder="Descrição da Promoção:"></textarea>
                </label>
                <label class="box box50">
                    <span class="legend">Início da Promoção:</span>
                    <input type="text" class="formTime" name="atv_offer_start" value="<?= ($atv_offer_start ? date('d/m/Y H:i', strtotime($atv_offer_start)) : null); ?>"/>
                </label>

                <label class="box box50">
                    <span class="legend">Fim da Promoção:</span>
                    <input type="text" class="formTime" name="atv_offer_end" value="<?= ($atv_offer_end ? date('d/m/Y H:i', strtotime($atv_offer_end)) : null); ?>"/>
                </label>
            </div>
        </div>
        <div class="box box30 fl_right">
            <?php
            $Image = (file_exists("../uploads/{$atv_cover}") && !is_dir("../uploads/{$atv_cover}") ? "uploads/{$atv_cover}" : 'admin/_img/no_image.jpg');
            ?>
            <img class="atv_cover" alt="Capa do Produto" title="Capa do Produto" src="../tim.php?src=<?= $Image; ?>&w=<?= AVATAR_W; ?>&h=<?= AVATAR_H; ?>" default="../tim.php?src=<?= $Image; ?>&w=<?= AVATAR_W; ?>&h=<?= AVATAR_H; ?>">
            <?php
            $Read->ExeRead(DB_ATIVIDADES_GALLERY, "WHERE atv_id = :id", "id={$atv_id}");
            if ($Read->getResult()):
                echo '<div class="pdt_images gallery pdt_single_image">';
                foreach ($Read->getResult() as $Image):
                    $ImageUrl = ($Image['image'] && file_exists("../uploads/{$Image['image']}") && !is_dir("../uploads/{$Image['image']}") ? "../uploads/{$Image['image']}" : '_img/no_image.jpg');
                    echo "<img rel='Products' id='{$Image['id']}' alt='Imagem em {$atv_title}' title='Imagem em {$atv_title}' src='{$ImageUrl}'/>";
                endforeach;
                echo '</div>';
            else:
                echo '<div class="pdt_images gallery pdt_single_image"></div>';
            endif;
            ?>

            <div class="box_content">
                <label class="label">
                    <span class="legend">Fotos Adicionais (JPG <?= AVATAR_W; ?>x<?= AVATAR_H; ?>px):</span>
                    <input type="file" name="image[]" multiple/>
                </label>

                <div class="post_create_categories">


                    <?php
                    $Read->FullRead("SELECT cat_id, cat_title FROM " . DB_ATIVIDADES_CATS . " WHERE cat_parent IS NULL");
                    if (!$Read->getResult()):
                        echo "<br><br>";
                        echo Erro('<span class="al_center icon-price-tags">Não existe categorias cadastradas!</span>', E_USER_WARNING);
                    else:
                        foreach ($Read->getResult() as $Categories):
                            $Read->FullRead("SELECT cat_id, cat_title FROM " . DB_ATIVIDADES_CATS . " WHERE cat_parent = :parent", "parent={$Categories['cat_id']}");
                            if ($Read->getResult()):
                                echo "<p class='post_create_ses font_blue'>Selecione as Categorias da Atividade</p>";
                                echo "<p class='post_create_ses'>{$Categories['cat_title']}</p>";
                                foreach ($Read->getResult() as $SubCategories):
                                    echo "<p class='post_create_cat'><label class='label_check'><input type='checkbox' name='atv_subcategory[]' value='{$SubCategories['cat_id']}'";
                                    if (in_array($SubCategories['cat_id'], explode(',', $atv_subcategory))):
                                        echo " checked";
                                    endif;
                                    echo "> {$SubCategories['cat_title']}</label></p>";
                                endforeach;
                            endif;
                        endforeach;
                    endif;
                    ?>
                </div>




                <div class="m_top">&nbsp;</div>
                <div class="wc_actions" style="text-align: center">
                    <label class="label_check label_publish <?= ($atv_status == 1 ? 'active' : ''); ?>"><input style="margin-top: -1px;" type="checkbox" value="1" name="atv_status" <?= ($atv_status == 1 ? 'checked' : ''); ?>> Publicar Agora!</label>
                    <button name="public" value="1" class="btn btn_green icon-share">ATUALIZAR</button>
                    <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
                </div>
                <!--<div class="clear"></div>-->
                <?php
                $URLSHARE = "/atividade/{$atv_name}";
                require '_tpl/Share.wc.php';
                ?>
            </div>
        </div>
    </form>
    <div class="clear"></div>

</div>
