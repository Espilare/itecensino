<?php
$AdminLevel = LEVEL_WC_PROJETO;
if (!APP_PROJETO || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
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

$ProjetoId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($ProjetoId):
    $Read->ExeRead(DB_PROJETO, "WHERE projeto_id = :id", "id={$ProjetoId}");
    if ($Read->getResult()):
        $FormData = array_map('htmlspecialchars', $Read->getResult()[0]);
        extract($FormData);
    else:
        $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, você tentou editar um projeot que não existe ou que foi removido recentemente!";
        header('Location: dashboard.php?wc=projeto/home');
    endif;
else:
    $ProjetoCreate = ['projeto_date' => date('Y-m-d H:i:s'), 'projeto_status' => 0,];
    $Create->ExeCreate(DB_PROJETO, $ProjetoCreate);
    header('Location: dashboard.php?wc=projeto/create&id=' . $Create->getResult());
endif;
?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-stack"><?= $projeto_title ? $projeto_title : "Novo projeto"; ?></h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=projeto/home">Projeto</a>
            <span class="crumb">/</span>
            Gerenciar Projeto
        </p>
    </div>

    <div class="dashboard_header_search">
        <a target="_blank" title="Ver no site" href="<?= BASE; ?>/case/<?= $projeto_name; ?>" class="wc_view btn btn_green icon-eye">Ver projeto no site!</a>
    </div>
</header>

<div class="workcontrol_imageupload none" id="projeto_control">
    <div class="workcontrol_imageupload_content">
        <form name="workcontrol_projeto_upload" action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="callback" value="Projeto"/>
            <input type="hidden" name="callback_action" value="sendimage"/>
            <input type="hidden" name="projeto_id" value="<?= $ProjetoId; ?>"/>
            <div class="upload_progress none" style="padding: 5px; background: #00B594; color: #fff; width: 0%; text-align: center; max-width: 100%;">0%</div>
            <div style="overflow: auto; max-height: 300px;">
                <img class="image image_default" alt="Nova Imagem" title="Nova Imagem" src="../tim.php?src=admin/_img/no_image.jpg&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>" default="../tim.php?src=admin/_img/no_image.jpg&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"/>
            </div>
            <div class="workcontrol_imageupload_actions">
                <input class="wc_loadimage" type="file" name="image" required/>
                <span class="workcontrol_imageupload_close icon-cancel-circle btn btn_red" id="projeto_control" style="margin-right: 8px;">Fechar</span>
                <button class="btn btn_green icon-image">Enviar e Inserir!</button>
                <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
            </div>
            <div class="clear"></div>
        </form>
    </div>
</div>

<div class="dashboard_content">

    <form class="auto_save" name="projeto_create" action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="callback" value="Projeto"/>
        <input type="hidden" name="callback_action" value="manager"/>
        <input type="hidden" name="projeto_id" value="<?= $ProjetoId; ?>"/>

        <div class="box box70">
            <div class="panel_header default">
                <h2 class="icon-stack">Dados sobre o projeto</h2>
            </div>
            <div class="panel">
                <label class="label">
                    <span class="legend">Título do Projeto:</span>
                    <input style="font-size: 1.4em;" type="text" name="projeto_title" value="<?= $projeto_title; ?>" required/>
                </label>

                <label class="label">
                    <span class="legend">Subtítulo:</span>
                    <textarea style="font-size: 1.2em;" name="projeto_subtitle" rows="3" required><?= $projeto_subtitle; ?></textarea>
                </label>

                <label class="label">
                    <span class="legend">TAGS:</span>
                    <input style="font-size: 1.2em;" type="text" name="projeto_tags" value="<?= $projeto_tags; ?>" list="tags"/>

                    <datalist id="tags">
                        <?php
                        $Read->FullRead("SELECT DISTINCT upper(projeto_tags) as projeto_tags FROM " . DB_PROJETO . " WHERE projeto_tags IS NOT NULL AND projeto_tags != ''");
                        foreach ($Read->getResult() as $tags):
                            echo '<option value="' . $tags['projeto_tags'] . '">';
                        endforeach;
                        ?>
                    </datalist>
                </label>

                <?php if (APP_LINK_POSTS): ?>
                    <label class="label">
                        <span class="legend">Link Alternativo (Opcional):</span>
                        <input type="text" name="projeto_name" value="<?= $projeto_name; ?>" placeholder="Link do Projeto:"/>
                    </label>
                <?php endif; ?>

                <label class="label">
                    <span class="legend">Capa: (JPG <?= IMAGE_W; ?>x<?= IMAGE_H; ?>px)</span>
                    <input type="file" class="wc_loadimage" name="projeto_cover"/>
                </label>

                <label class="label">
                    <span class="legend">Vídeo: (opcional)</span>
                    <input style="font-size: 1.2em;" type="text" name="projeto_video" value="<?= $projeto_video; ?>"/>
                </label>


                <label class="label">
                    <span class="legend">Cliente:</span>
                    <?php
                    $Read->ExeRead(DB_EMPRESA, "ORDER BY empresa_title ASC");
                    if (!$Read->getResult()):
                        echo Erro("<span class='icon-warning'>Cadastre algumas empresas antes de começar!</span>", E_USER_WARNING);
                    else:
                        echo "<select name='projeto_cliente' required>";
                        echo "<option value=''>Selecione uma empresa</option>";
                        foreach ($Read->getResult() as $Brand):
                            echo "<option";
                            if ($projeto_cliente == $Brand['empresa_id']):
                                echo " selected='selected'";
                            endif;
                            echo " value='{$Brand['empresa_id']}'>{$Brand['empresa_title']}</option>";
                        endforeach;

                        echo "</select>";
                    endif;
                    ?>
                </label>

                <label class="label">
                    <span class="legend">Link do projeto:</span>
                    <input style="font-size: 1.2em;" type="url" name="projeto_link" value="<?= $projeto_link; ?>" placeholder="Informe um link do projeto patindo de  http://"/>
                </label>



                <label class="label">
                    <span class="legend">Descrição do Projeto:</span>
                    <textarea class="work_mce" rows="50" name="projeto_content"><?= $projeto_content; ?></textarea>
                </label>
            </div>
        </div>

        <div class="box box30">

            <div class="projeto_create_cover">
                <div class="upload_progress none">0%</div>
                <?php
                $PostCover = (!empty($projeto_cover) && file_exists("../uploads/{$projeto_cover}") && !is_dir("../uploads/{$projeto_cover}") ? "uploads/{$projeto_cover}" : 'admin/_img/no_image.jpg');
                ?>
                <img class="projeto_thumb projeto_cover" alt="Capa" title="Capa" src="../tim.php?src=<?= $PostCover; ?>&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>" default="../tim.php?src=<?= $PostCover; ?>&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"/>
                <?php
                $Read->ExeRead(DB_PROJETO_GALLERY, "WHERE projetogallery_id = :id", "id={$projeto_id}");
                if ($Read->getResult()):
                    echo '<div class="pdt_images gallery pdt_single_image">';
                    foreach ($Read->getResult() as $Image):
                        $ImageUrl = ($Image['image'] && file_exists("../uploads/{$Image['image']}") && !is_dir("../uploads/{$Image['image']}") ? "../uploads/{$Image['image']}" : '_img/no_image.jpg');
                        echo "<img rel='Projeto' id='{$Image['id']}' alt='Imagem em {$projeto_title}' title='Imagem em {$projeto_title}' src='{$ImageUrl}'/>";
                    endforeach;
                    echo '</div>';
                else:
                    echo '<div class="pdt_images gallery pdt_single_image"></div>';
                endif;
                ?>
            </div>
            <label class = "label">
                <span class = "legend">Fotos Adicionais (JPG <?= IMAGE_W ?>x<?= IMAGE_H; ?>px):</span>
                <input type="file" name="image[]" multiple/>
            </label>

            <div class="post_create_categories">
                <select name="projeto_category" required>
                    <option value="" disabled="disabled" selected="selected">Selecione uma seção:</option>
                    <?php
                    $Read->FullRead("SELECT category_id, category_title FROM " . DB_PROJETO_CATEGORIES . " WHERE category_parent IS NULL");
                    if (!$Read->getResult()):
                        echo '<option value="" disabled="disabled">Não existem sessões cadastradas!</option>';
                    else:
                        foreach ($Read->getResult() as $CatPai):
                            echo "<option";
                            if ($projeto_category == $CatPai['category_id']):
                                echo " selected='selected'";
                            endif;
                            echo " value='{$CatPai['category_id']}'>{$CatPai['category_title']}</option>";
                        endforeach;
                    endif;
                    ?>
                </select>

                <?php
                $Read->FullRead("SELECT category_id, category_title FROM " . DB_PROJETO_CATEGORIES . " WHERE category_parent IS NULL");
                if (!$Read->getResult()):
                    echo "<br><br>";
                    echo Erro('<span class="al_center icon-price-tags">Não existe categorias cadastradas!</span>', E_USER_WARNING);
                else:
                    foreach ($Read->getResult() as $Categories):
                        $Read->FullRead("SELECT category_id, category_title FROM " . DB_PROJETO_CATEGORIES . " WHERE category_parent = :parent", "parent={$Categories['category_id']}");
                        if ($Read->getResult()):
                            echo "<p class='posts_create_ses'>{$Categories['category_title']}</p>";
                            foreach ($Read->getResult() as $SubCategories):
                                echo "<p class='posts_create_cat'><label class='label_check'><input type='checkbox' name='projeto_category_parent[]' value='{$SubCategories['category_id']}'";
                                if (in_array($SubCategories['category_id'], explode(',', $projeto_category_parent))):
                                    echo " checked";
                                endif;
                                echo "> {$SubCategories['category_title']}</label></p>";
                            endforeach;
                        endif;
                    endforeach;
                endif;
                ?>
            </div>

            <div class="panel_header default">
                <h2>Publicar:</h2>
            </div>

            <div class="panel">

                <?php
                if (APP_POSTS_INSTANT_ARTICLE):

                endif;
                ?>

                <label class="label">
                    <span class="legend">DIA:</span>
                    <input type="text" class="jwc_datepicker" data-timepicker="true" readonly="readonly" name="projeto_date" value="<?= $projeto_date ? date('d/m/Y H:i', strtotime($projeto_date)) : date('d/m/Y H:i'); ?>" required/>
                </label>


                <div class="m_top">&nbsp;</div>
                <div class="wc_actions" style="text-align: center">
                    <label class="label_check label_publish <?= ($projeto_status == 1 ? 'active' : ''); ?>"><input style="margin-top: -1px;" type="checkbox" value="1" name="projeto_status" <?= ($projeto_status == 1 ? 'checked' : ''); ?>> Publicar Agora!</label>
                    <button name="public" value="1" class="btn btn_green icon-share">ATUALIZAR</button>
                    <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
                </div>
                <div class="clear"></div>

                <?php
                $URLSHARE = "/projeto/{$projeto_name}";
                require '_tpl/Share.wc.php';
                ?>
            </div>
        </div>
    </form>
</div>