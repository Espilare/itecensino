<?php
$AdminLevel = LEVEL_WC_SERVICO;
if (!APP_SERVICO || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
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

$ServiceId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($ServiceId):
    $Read->ExeRead(DB_SERVICO, "WHERE service_id = :id", "id={$ServiceId}");
    if ($Read->getResult()):
        $FormData = array_map('htmlspecialchars', $Read->getResult()[0]);
        extract($FormData);
    else:
        $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, você tentou editar um serviço que não existe ou que foi removido recentemente!";
        header('Location: dashboard.php?wc=posts/home');
    endif;
else:
    $ServiceCreate = ['service_status' => 0];
    $Create->ExeCreate(DB_SERVICO, $ServiceCreate);
    header('Location: dashboard.php?wc=services/create&id=' . $Create->getResult());
endif;
?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-new-tab"><?= $service_title ? $service_title : "Novo Serviço"; ?></h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=posts/home">Serviços</a>
            <span class="crumb">/</span>
            Gerenciar Serviços
        </p>
    </div>

    <div class="dashboard_header_search">
        <a target="_blank" title="Ver no site" href="<?= BASE; ?>/servico/<?= $service_name; ?>"
           class="wc_view btn btn_green icon-eye">Ver serviço no site!</a>
    </div>
</header>

<div class="workcontrol_imageupload none" id="service_control">
    <div class="workcontrol_imageupload_content">
        <form name="workcontrol_post_upload" action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="callback" value="Services"/>
            <input type="hidden" name="callback_action" value="sendimage"/>
            <input type="hidden" name="service_id" value="<?= $ServiceId; ?>"/>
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
                <span class="workcontrol_imageupload_close icon-cancel-circle btn btn_red" id="service_control"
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

    <form class="auto_save" name="service_create" action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="callback" value="Services"/>
        <input type="hidden" name="callback_action" value="manager"/>
        <input type="hidden" name="service_id" value="<?= $ServiceId; ?>"/>

        <div class="box box70">
            <div class="panel_header default">
                <h2 class="icon-blog">Dados sobre o serviço</h2>
            </div>
            <div class="panel">
                <label class="label">
                    <span class="legend">Título:</span>
                    <input style="font-size: 1.4em;" type="text" name="service_title" value="<?= $service_title; ?>"
                           required/>
                </label>

                <label class="label">
                    <span class="legend">Subtítulo:</span>
                    <textarea style="font-size: 1.2em;" name="service_subtitle" rows="3"
                              required><?= $service_subtitle; ?></textarea>
                </label>

                <label class="label">
                    <span class="legend">Capa: (JPG <?= IMAGE_W; ?>x<?= IMAGE_H; ?>px)</span>
                    <input type="file" class="wc_loadimage" name="service_cover"/>
                </label>


                <label class="label">
                    <span class="legend">Para quem?:</span>
                    <textarea class="work_mce" rows="20" name="service_for_who"><?= $service_for_who; ?></textarea>
                </label>
                <label class="label">
                    <span class="legend">Resultado esperado:</span>
                    <textarea class="work_mce" rows="20" name="service_result"><?= $service_result; ?></textarea>
                </label>
                <label class="label">
                    <span class="legend">Como?</span>
                    <textarea class="work_mce" rows="20" name="service_how"><?= $service_how; ?></textarea>
                </label>
            </div>
        </div>

        <div class="box box30">

            <div class="service_create_cover">
                <div class="upload_progress none">0%</div>
                <?php
                $ServiceCover = (!empty($service_cover) && file_exists("../uploads/{$service_cover}") && !is_dir("../uploads/{$service_cover}") ? "uploads/{$service_cover}" : 'admin/_img/no_image.jpg');
                ?>
                <img class="post_thumb service_cover" alt="Capa" title="Capa"
                     src="../tim.php?src=<?= $ServiceCover; ?>&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"
                     default="../tim.php?src=<?= $ServiceCover; ?>&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"/>
            </div>

            <div class="panel_header default">
                <h2>Publicar:</h2>
            </div>

            <div class="panel">
                <div class="m_top">&nbsp;</div>
                <div class="wc_actions" style="text-align: center">
                    <label class="label_check label_publish <?= ($service_status == 1 ? 'active' : ''); ?>"><input
                                style="margin-top: -1px;" type="checkbox" value="1"
                                name="service_status" <?= ($service_status == 1 ? 'checked' : ''); ?>> Publicar Agora!</label>
                    <button name="public" value="1" class="btn btn_green icon-share">ATUALIZAR</button>
                    <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!"
                         title="Enviando Requisição!" src="_img/load.gif"/>
                </div>
                <div class="clear"></div>

                <?php
                $URLSHARE = "/servico/{$service_name}";
                require '_tpl/Share.wc.php';
                ?>
            </div>
        </div>
    </form>
</div>