<?php
$AdminLevel = LEVEL_WC_EMPRESA;
if (!APP_EMPRESA || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
    die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>ACESSO NEGADO:</b> Você não esta logado<br>ou não tem permissão para acessar essa página!</div>');
endif;

$Read = new Read;
$Create = new Create;

$EmpresaId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($EmpresaId):
    $Read->ExeRead(DB_EMPRESA, "WHERE empresa_id = :id", "id={$EmpresaId}");
    if ($Read->getResult()):
        $FormData = array_map('htmlspecialchars', $Read->getResult()[0]);
        extract($FormData);
    else:
        $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, você tentou editar uma empresa que não existe ou que foi removida recentemente!";
        header('Location: dashboard.php?wc=empresa/home');
    endif;
else:
    $EmpresaCreate = ['empresa_date' => date('Y-m-d H:i:s')];
    $Create->ExeCreate(DB_EMPRESA, $EmpresaCreate);
    header('Location: dashboard.php?wc=empresa/create&id=' . $Create->getResult());
endif;
?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-camera"><?= $empresa_title ? $empresa_title : 'Nova Empresa'; ?></h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=empresa/home">Empresa</a>
            <span class="crumb">/</span>
            Gerenciar Empresa
        </p>
    </div>

    <div class="dashboard_header_search">
        <a title="Ver Empresas!" href="dashboard.php?wc=empresa/home" class="btn btn_blue icon-eye">Ver Empresa!</a>
        <a title="Nova Empressa!" href="dashboard.php?wc=empresa/create" class="btn btn_green icon-plus">Adicionar Empresa!</a>
    </div>
</header>

<div class="dashboard_content">
    <form name="empresa_create" action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="callback" value="Empresa"/>
        <input type="hidden" name="callback_action" value="manager"/>
        <input type="hidden" name="empresa_id" value="<?= $EmpresaId; ?>"/>

        <article class="box box100">
            <div class="box_content empresa_create">


                <article class ="box box70">
                    <h1>DADOS DA EMPRESA</h1>
                    <label class="label">
                        <span class="legend">Nome da Empresa:</span>
                        <input style="font-size: 1.5em;" type="text" name="empresa_title" value="<?= $empresa_title; ?>"  required/>
                    </label>

                    <label class="label">
                        <span class="legend">Descrição:</span>
                        <textarea style="font-size: 1.2em;" name="empresa_subtitle" rows="3"  ><?= $empresa_subtitle; ?></textarea>
                    </label>
                    <label class="label">
                        <span class="legend">Vídeo: (opcional)</span>
                        <input style="font-size: 1.2em;" type="text" name="empresa_video" value="<?= $empresa_video; ?>"/>
                    </label>

                    <label class="label">
                        <span class="legend">Link do projeto: (<?= BASE; ?>/<b>destino</b>)</span>
                        <input style="font-size: 1.2em;" type="text" name="empresa_link" value="<?= $empresa_link; ?>"  />
                    </label>
                      <?php if (APP_LINK_POSTS): ?>
                    <label class="label">
                        <span class="legend">Link Alternativo (Opcional):</span>
                        <input type="text" name="empresa_name" value="<?= $empresa_name; ?>" placeholder="Link da Empresa:"/>
                    </label>
                <?php endif; ?>
                    
                    <h1>RESPONSÁVEL DA EMPRESA</h1>
                    <div class="label">
                        <label class="label30">
                            <span class="legend">Nome do Responsável:</span>
                            <input style="font-size: 1.2em;" type="text" name="empresa_resp" value="<?= $empresa_resp; ?>" />
                        </label>

                        <label class="label70">
                            <span class="legend">Depoimento</span>
                            <textarea style="font-size: 1.2em;" name="empresa_resp_dep" rows="3" ><?= $empresa_resp_dep; ?></textarea>
                        </label>

                        <p></p>
                    </div>
                </article><article class ="box box30">
                    <div class="slide_create_cover">
                        <div class="upload_progress none">0%</div>
                        <?php
                        $EmpresaCover = (!empty($empresa_cover) && file_exists("../uploads/{$empresa_cover}") && !is_dir("../uploads/{$empresa_cover}") ? "uploads/{$empresa_cover}" : 'admin/_img/no_image.jpg');
                        ?>
                        <img class="empresa_cover post_cover" alt="Capa" title="Capa" src="../tim.php?src=<?= $EmpresaCover; ?>&w=<?= AVATAR_W; ?>&h=<?= AVATAR_H; ?>" default="../tim.php?src=<?= $EmpresaCover; ?>&w=<?= AVATAR_W; ?>&h=<?= AVATAR_H; ?>"/>
                    </div>

                    <label class="label m_top">
                        <span class="legend">Capa: (JPG <?= AVATAR_W; ?>x<?= AVATAR_H; ?>px)</span>
                        <input type="file" class="wc_loadimage" name="empresa_cover"/>
                    </label>

                    <div class="slide_create_cover">
                        <div class="upload_progress none">0%</div>
                        <?php
                        $EmpresaRespCover = (!empty($empresa_resp_image) && file_exists("../uploads/{$empresa_resp_image}") && !is_dir("../uploads/{$empresa_resp_image}") ? "uploads/{$empresa_resp_image}" : 'admin/_img/no_image.jpg');
                        ?>
                        <img class="empresa_resp_image post_cover" alt="Capa" title="Capa" src="../tim.php?src=<?= $EmpresaRespCover; ?>&w=<?= AVATAR_W; ?>&h=<?= AVATAR_H; ?>" default="../tim.php?src=<?= $EmpresaRespCover; ?>&w=<?= AVATAR_W; ?>&h=<?= AVATAR_H; ?>"/>
                    </div>

                    <label class="label m_top">
                        <span class="legend">Capa: (JPG <?= AVATAR_W; ?>x<?= AVATAR_H; ?>px)</span>
                        <input type="file" class="wc_loadimage" name="empresa_resp_image"/>
                    </label>

                    <div class="wc_actions" style="text-align: right">
                        <label class="label_check label_publish <?= ($empresa_status == 1 ? 'active' : ''); ?>"><input style="margin-top: -1px;" type="checkbox" value="1" name="empresa_status" <?= ($empresa_status == 1 ? 'checked' : ''); ?>> Publicar Agora!</label>
                        <button name="public" value="1" class="btn btn_green icon-share" style="margin-left: 5px;">Atualizar Empresa!</button>
                        <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
                    </div>

                </article>



                <div class="clear"></div>

            </div>
        </article>
    </form>
</div>


