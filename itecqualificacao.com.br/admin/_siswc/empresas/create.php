<?php
$AdminLevel = LEVEL_WC_EMPRESA;
if (!APP_EMPRESA || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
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


$EmpresaId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($EmpresaId):
    $Read->ExeRead(DB_EMPRESAS, "WHERE empresa_id = :id", "id={$EmpresaId}");
    if ($Read->getResult()):
        $FormData = array_map('htmlspecialchars', $Read->getResult()[0]);
        extract($FormData);
    else:
        $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, você tentou editar uma empresaa que não existe ou que foi removido recentemente!";
        header('Location: dashboard.php?wc=empresas/home');
    endif;
else:
    $AgendaCreate = ['empresa_status' => 0];
    $Create->ExeCreate(DB_EMPRESAS, $AgendaCreate);
    header('Location: dashboard.php?wc=empresas/create&id=' . $Create->getResult());
endif;
?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-office"><?= $empresa_title ? $empresa_title : "Nova Empresa"; ?></h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=empresas/home">Revendas</a>
            <span class="crumb">/</span>
            Gerenciar Revendas
        </p>
    </div>

    <div class="dashboard_header_search">
        <a target="_blank" title="Ver no site" href="<?= BASE; ?>/empresax/<?= $empresa_name; ?>"
           class="wc_view btn btn_green icon-eye">Ver Revenda no site!</a>
    </div>
</header>

<div class="workcontrol_imageupload none" id="empresa_control">
    <div class="workcontrol_imageupload_content">
        <form name="workcontrol_empresa_upload" action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="callback" value="Empresas"/>
            <input type="hidden" name="callback_action" value="sendimage"/>
            <input type="hidden" name="empresa_id" value="<?= $EmpresaId; ?>"/>
            <div class="upload_progress none"
                 style="padding: 5px; background: #00B594; color: #fff; width: 0%; text-align: center; max-width: 100%;">
                0%
            </div>
            <div style="overflow: auto; max-height: 300px;">
                <img class="image image_default" alt="Nova Imagem" title="Nova Imagem"
                     src="../tim.php?src=admin/_img/no_image.jpg&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"
                     default="../tim.php?src=admin/_img/no_image.jpg&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"/>
            </div>
            <div class="workcontrol_imageupload_actions">
                <input class="wc_loadimage" type="file" name="image" required/>
                <span class="workcontrol_imageupload_close icon-cancel-circle btn btn_red" id="empresa_control"
                      style="margin-right: 8px;">Fechar</span>
                <button class="btn btn_green icon-image">Enviar e Inserir!</button>
                <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!"
                     title="Enviando Requisição!" src="_img/load.gif"/>
            </div>
            <div class="clear"></div>
        </form>
    </div>
</div>

<div class="dashboard_content">

    <form class="auto_save" name="empresa_create" action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="callback" value="Empresas"/>
        <input type="hidden" name="callback_action" value="manager"/>
        <input type="hidden" name="empresa_id" value="<?= $EmpresaId; ?>"/>

        <div class="box box70">
            <div class="panel_header default">
                <h2 class="icon-office">Dados sobre a Revenda</h2>
            </div>
            <div class="panel">
                <label class="label">
                    <span class="legend">Nome da Revenda:</span>
                    <input style="font-size: 1.4em;" type="text" name="empresa_title" value="<?= $empresa_title; ?>"
                           required/>
                </label>

                <label class="label">
                    <span class="legend">Imagen da empresa: (JPG <?= IMAGE_W; ?>x<?= IMAGE_H; ?>px)</span>
                    <input type="file" class="wc_loadimage" name="empresa_cover"/>
                </label>

                <label class="label box box100">
                    <span class="legend">Ramo de atividade:</span>
                    <input type="text" name="empresa_atividade" value="<?= $empresa_atividade; ?>"/>
                </label>

                <label class="label box box50">
                    <span class="legend">Nome do Responsável:</span>
                    <input type="text" name="empresa_responsavel" value="<?= $empresa_responsavel; ?>"/>
                </label>

                <label class="label box box50">
                    <span class="legend">Celular:</span>
                    <input class="formPhone" type="text" name="empresa_celular" value="<?= $empresa_celular; ?>"/>
                </label>

                <label class="label box box50">
                    <span class="legend">Telefone Comercial 1:</span>
                    <input class="formPhone" type="text" name="empresa_telefone1" value="<?= $empresa_telefone1; ?>"/>
                </label>
                <label class="label box box50">
                    <span class="legend">Telefone Comercial 2:</span>
                    <input class="formPhone" type="text" name="empresa_telefone2" value="<?= $empresa_telefone2; ?>"/>
                </label>

                <label class="label box box50">
                    <span class="legend">Site da Empresa:</span>
                    <input style="font-size: 1.2em;" type="url" name="empresa_site" value="<?= $empresa_site; ?>"
                           placeholder="Informe o site da empresa partindo de http://"/>
                </label>
                <label class="label box box50">
                    <span class="legend">E-mail:</span>
                    <input style="font-size: 1.2em;" type="email" name="empresa_email" value="<?= $empresa_email; ?>"
                           placeholder="Informe o email da empresa."/>
                </label>

                <label class="label">
                    <span class="legend">Facebook:</span>
                    <input style="font-size: 1.2em;" type="text" name="empresa_face" value="<?= $empresa_face; ?>"/>
                </label>

                <?php if (APP_LINK_POSTS): ?>
                    <label class="label">
                        <span class="legend">Link Alternativo (Opcional):</span>
                        <input type="text" name="empresa_name" value="<?= $empresa_name; ?>"
                               placeholder="Link da empresa:"/>
                    </label>
                <?php endif; ?>

                <label class="label">
                    <span class="legend">Informações gerais da Revenda:</span>
                    <textarea class="work_mce" rows="10" name="empresa_content"><?= $empresa_content; ?></textarea>
                </label>
            </div>
        </div>

        <div class="box box30">

            <div class="post_create_cover">
                <div class="upload_progress none">0%</div>
                <?php
                $EmpresaCover = (!empty($empresa_cover) && file_exists("../uploads/{$empresa_cover}") && !is_dir("../uploads/{$empresa_cover}") ? "uploads/{$empresa_cover}" : 'admin/_img/no_image.jpg');
                ?>
                <img class="empresa_cover post_cover" alt="Capa" title="Capa"
                     src="../tim.php?src=<?= $EmpresaCover; ?>&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"
                     default="../tim.php?src=<?= $EmpresaCover; ?>&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"/>
            </div>
            <div class="panel_header default">
                <h2>Endereço da Revenda:</h2>
            </div>

            <label class="label">
                <span class="legend">CEP:</span>
                <input class="formCep wc_getCep" type="text" name="empresa_cep" value="<?= $empresa_cep; ?>"/>
            </label>
            <label class="label">
                <span class="legend">Rua:</span>
                <input class="wc_logradouro" type="text" name="empresa_rua" value="<?= $empresa_rua; ?>"/>
            </label>
            <label class="label">
                <span class="legend">Número:</span>
                <input type="text" name="empresa_numero" value="<?= $empresa_numero; ?>"/>
            </label>
            <label class="label">
                <span class="legend">Complemento:</span>
                <input class="wc_complemento" type="text" name="empresa_complemento"
                       value="<?= $empresa_complemento; ?>"/>
            </label>
            <label class="label">
                <span class="legend">Bairro:</span>
                <input class="wc_bairro" type="text" name="empresa_bairro" value="<?= $empresa_bairro; ?>"/>
            </label>
            <label class="label">
                <span class="legend">Cidade:</span>
                <input class="wc_localidade" type="text" name="empresa_cidade" value="<?= $empresa_cidade; ?>"/>
            </label>
            <label class="label">
                <span class="legend">Estado:</span>
                <input class="wc_uf" type="text" name="empresa_estado" value="<?= $empresa_estado; ?>"/>
            </label>
            <label class="label">
                <span class="legend">País:</span>
                <input name="empresa_pais" value="<?= ($empresa_pais ? $empresa_pais : 'Brasil'); ?>" required/>
            </label>

            <label class="label">
                <span class="legend">Latitude</span>
                <input type="text" name="empresa_lat" readonly value="<?= $empresa_lat; ?>"/>
            </label>
            <label class="label">
                <span class="legend">Longitude</span>
                <input type="text" name="empresa_lng" readonly value="<?= $empresa_lng; ?>"/>
            </label>


            <div class="panel_header default">
                <h2>Publicar:</h2>
            </div>


            <div class="wc_actions" style="text-align: center">
                <label class="label_check label_publish <?= ($empresa_status == 1 ? 'active' : ''); ?>"><input
                            style="margin-top: -1px;" type="checkbox" value="1"
                            name="empresa_status" <?= ($empresa_status == 1 ? 'checked' : ''); ?>> Publicar
                    Agora!</label>
                <button name="public" value="1" class="btn btn_green icon-share">ATUALIZAR</button>
                <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!"
                     title="Enviando Requisição!" src="_img/load.gif"/>
            </div>
            <div class="clear"></div>

            <?php
            $URLSHARE = "/artigo/{$empresa_name}";
            require '_tpl/Share.wc.php';
            ?>
        </div>
    </form>
</div>
