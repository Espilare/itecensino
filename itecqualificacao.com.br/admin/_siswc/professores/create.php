<?php
$AdminLevel = LEVEL_WC_PROFESSOR;
if (!APP_PROFESSOR || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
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


$ProfessorId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($ProfessorId):
    $Read->ExeRead(DB_PROFESSORES, "WHERE professor_id = :id", "id={$ProfessorId}");
    if ($Read->getResult()):
        $FormData = array_map('htmlspecialchars', $Read->getResult()[0]);
        extract($FormData);
    else:
        $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, você tentou editar um professor que não existe ou que foi removido recentemente!";
        header('Location: dashboard.php?wc=professores/home');
    endif;
else:
    $ProfessorCreate = ['professor_status' => 0];
    $Create->ExeCreate(DB_PROFESSORES, $ProfessorCreate);
    header('Location: dashboard.php?wc=professores/create&id=' . $Create->getResult());
endif;
?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-cool"><?= $professor_title ? $professor_title : "Novo Professor"; ?></h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=professores/home">Professores</a>
            <span class="crumb">/</span>
            Gerenciar Professor
        </p>
    </div>

    <div class="dashboard_header_search">
        <a target="_blank" title="Ver no site" href="<?= BASE; ?>/professorx/<?= $professor_name; ?>" class="wc_view btn btn_green icon-eye">Ver professor no site!</a>
    </div>
</header>

<div class="workcontrol_imageupload none" id="professor_control">
    <div class="workcontrol_imageupload_content">
        <form name="workcontrol_professor_upload" action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="callback" value="Professores"/>
            <input type="hidden" name="callback_action" value="sendimage"/>
            <input type="hidden" name="professor_id" value="<?= $ProfessorId; ?>"/>
            <div class="upload_progress none" style="padding: 5px; background: #00B594; color: #fff; width: 0%; text-align: center; max-width: 100%;">0%</div>
            <div style="overflow: auto; max-height: 300px;">
                <img class="image image_default" alt="Nova Imagem" title="Nova Imagem" src="../tim.php?src=admin/_img/no_image.jpg&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>" default="../tim.php?src=admin/_img/no_image.jpg&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"/>
            </div>
            <div class="workcontrol_imageupload_actions">
                <input class="wc_loadimage" type="file" name="image" required/>
                <span class="workcontrol_imageupload_close icon-cancel-circle btn btn_red" id="professor_control" style="margin-right: 8px;">Fechar</span>
                <button class="btn btn_green icon-image">Enviar e Inserir!</button>
                <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
            </div>
            <div class="clear"></div>
        </form>
    </div>
</div>

<div class="dashboard_content">

    <form class="auto_save" name="professor_create" action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="callback" value="Professores"/>
        <input type="hidden" name="callback_action" value="manager"/>
        <input type="hidden" name="professor_id" value="<?= $ProfessorId; ?>"/>

        <div class="box box70">
            <div class="panel_header default">
                <h2 class="icon-cool">Dados sobre o Professor</h2>
            </div>
            <div class="panel">
                <label class="label">
                    <span class="legend">Nome Completo:</span>
                    <input style="font-size: 1.4em;" type="text" name="professor_title" value="<?= $professor_title; ?>" required/>
                </label>

                <label class="label">
                    <span class="legend">Foto: (JPG <?= IMAGE_W; ?>x<?= IMAGE_H; ?>px)</span>
                    <input type="file" class="wc_loadimage" name="professor_cover"/>
                </label>

                <label class="label">
                    <span class="legend">Vídeo: (opcional)</span>
                    <input style="font-size: 1.2em;" type="text" name="professor_video" value="<?= $professor_video; ?>"/>
                </label>

                <label class="label">
                    <span class="legend">Cargo:</span>
                    <select name="professor_cargo" required title="Cargo">
                        <option value="" >Informe o cargo:</option>
                        <option value="Professor(a)" <?php if (isset($FormData['professor_cargo']) && $FormData['professor_cargo'] == 'Professor(a)') echo 'selected'; ?>>Professor(a)</option>
                        <option value="Professor(a) Assistente" <?php if (isset($FormData['professor_cargo']) && $FormData['professor_cargo'] == 'Professor(a) Assistente') echo 'selected'; ?>>Professor(a) assistente</option>
                        <option value="Estagiário(a)" <?php if (isset($FormData['professor_cargo']) && $FormData['professor_cargo'] == 'Estagiário(a)') echo 'selected'; ?>>Estagiário(a)</option>
                    </select>
                </label>

                <label class="label">
                    <span class="legend">Dia Início:</span>
                    <input type="text" class="formTime" name="professor_date_inicio" value="<?= $professor_date_inicio ? date('d/m/Y H:i', strtotime($professor_date_inicio)) : date('d/m/Y H:i'); ?>" required/>
                </label>

                <label class="label">
                    <span class="legend">Dia Término:</span>
                    <input type="text" class="formTime" name="professor_date_fim" value="<?= $professor_date_fim ? date('d/m/Y H:i', strtotime($professor_date_fim)) : null; ?>" />
                </label>

                <?php if (APP_LINK_POSTS): ?>
                    <label class="label">
                        <span class="legend">Link Alternativo (Opcional):</span>
                        <input type="text" name="professor_name" value="<?= $professor_name; ?>" placeholder="Link do Artigo:"/>
                    </label>
                <?php endif; ?>

                <label class="label">
                    <span class="legend">Sobre o Professor:</span>
                    <textarea class="work_mce" rows="10" name="professor_content"><?= $professor_content; ?></textarea>
                </label>
            </div>
        </div>

        <div class="box box30">

            <div class="post_create_cover">
                <div class="upload_progress none">0%</div>
                <?php
                $ProfessorCover = (!empty($professor_cover) && file_exists("../uploads/{$professor_cover}") && !is_dir("../uploads/{$professor_cover}") ? "uploads/{$professor_cover}" : 'admin/_img/no_image.jpg');
                ?>
                <img class="professor_cover post_cover" alt="Capa" title="Capa" src="../tim.php?src=<?= $ProfessorCover; ?>&w=<?= IMAGE_W / 2; ?>&h=<?= IMAGE_H; ?>" default="../tim.php?src=<?= $ProfessorCover; ?>&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"/>
            </div>

            <div class="post_create_categories">
                <p class='post_create_ses font_blue'>Selecione as Atividades para o Professor</p>

                <?php
                $Read->FullRead("SELECT cat_id , cat_title FROM " . DB_ATIVIDADES_CATS . " WHERE cat_parent IS NOT NULL");
                if (!$Read->getResult()):
                    echo "<br><br>";
                    echo Erro('<span class="al_center icon-price-tags">Não existe categorias cadastradas!</span>', E_USER_WARNING);
                else:
                    $Read->FullRead("SELECT atv_id, atv_title FROM " . DB_ATIVIDADES);
                    if ($Read->getResult()):
//                            echo "<p class='post_create_ses'>{$Categories['cat_title']}</p>";
                        foreach ($Read->getResult() as $SubCategories):
                            echo "<p class='post_create_cat'><label class='label_check'><input type='checkbox' name='professor_atividade[]' value='{$SubCategories['atv_id']}'";
                            if (in_array($SubCategories['atv_id'], explode(',', $professor_atividade))):
                                echo " checked";
                            endif;
                            echo "> {$SubCategories['atv_title']}</label></p>";
                        endforeach;
                    endif;
                endif;
                ?>
            </div>




            <div class="panel_header default">
                <h2>Publicar:</h2>
            </div>


            <div class="wc_actions" style="text-align: center">
                <label class="label_check label_publish <?= ($professor_status == 1 ? 'active' : ''); ?>"><input style="margin-top: -1px;" type="checkbox" value="1" name="professor_status" <?= ($professor_status == 1 ? 'checked' : ''); ?>> Publicar Agora!</label>
                <button name="public" value="1" class="btn btn_green icon-share">ATUALIZAR</button>
                <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
            </div>
            <div class="clear"></div>

            <?php
            $URLSHARE = "/artigo/{$professor_name}";
            require '_tpl/Share.wc.php';
            ?>
        </div>
    </form>
</div>
