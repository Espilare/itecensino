<?php
$AdminLevel = LEVEL_WC_REVIEWS;
if (!APP_REVIEW || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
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

$RevId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($RevId):
    $Read->ExeRead(DB_REVIEWS, "WHERE rev_id = :id", "id={$RevId}");
    if ($Read->getResult()):
        $FormData = array_map('htmlspecialchars', $Read->getResult()[0]);
        extract($FormData);
    else:
        $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, você tentou editar um anúncio que não existe ou que foi removido recentemente!";
        header('Location: dashboard.php?wc=reviews/home');
    endif;
else:
    $Data = ['rev_status' => 0];
    $Create->ExeCreate(DB_REVIEWS, $Data);
    header('Location: dashboard.php?wc=reviews/create&id=' . $Create->getResult());
    exit;
endif;
?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-pencil"><?= $rev_author ? 'Review de ' . $rev_author : 'Novo Anúncio'; ?></h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=reviews/home">Avaliações</a>
            <span class="crumb">/</span>
            Gerenciar Avaliações
        </p>
    </div>

    <div class="dashboard_header_search">
        <a title="Ver Avaliações!" href="dashboard.php?wc=reviews/home" class="btn btn_blue icon-eye">Ver
            Avaliações!</a>
        <a title="Nova Avaliação!" href="dashboard.php?wc=reviews/create" class="btn btn_green icon-plus">Adicionar
            Avaliações!</a>
    </div>
</header>

<div class="dashboard_content">

    <form class="auto_save" name="reviews_create" action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="callback" value="Reviews"/>
        <input type="hidden" name="callback_action" value="manager"/>
        <input type="hidden" name="rev_id" value="<?= $RevId; ?>"/>

        <div class="box box70">

            <div class="panel_header default">
                <h2 class="icon-file-text">Dados Sobre a Avaliação</h2>
            </div>
            <div class="panel">

                <label class="label">
                    <span class="legend">Nome do autor:</span>
                    <input style="font-size: 1.5em;" type="text" name="rev_author" value="<?= $rev_author; ?>"
                           required/>
                </label>
                
                <label class="label">
                    <span class="legend">Observação sobre o autor:</span>
                    <input style="font-size: 1.5em;" type="text" name="rev_author_obs" value="<?= $rev_author_obs; ?>"
                           required/>
                </label>

                <label class="label">
                    <span class="legend">Foto do autor: (JPG <?= AVATAR_W; ?>x<?= AVATAR_H; ?>px)</span>
                    <input type="file" class="wc_loadimage" name="rev_author_picture"/>
                </label>

                <label class="label">
                    <span class="legend">Conteúdo da Avaliação:</span>
                    <textarea style="font-size: 1.2em;" name="rev_content" rows="3"
                              required><?= $rev_content; ?></textarea>
                </label>

                <div class="clear"></div>
            </div>

        </div>

        <div class="box box30">
            <div class="post_create_cover">
                <div class="upload_progress none">0%</div>
                <?php
                $RevAuthorPicture = (!empty($rev_author_picture) && file_exists("../uploads/{$rev_author_picture}") && !is_dir("../uploads/{$rev_author_picture}") ? "uploads/{$rev_author_picture}" : 'admin/_img/no_image.jpg');
                ?>
                <img class="post_thumb rev_author_picture" alt="Capa" title="Capa"
                     src="../tim.php?src=<?= $RevAuthorPicture; ?>&w=<?= AVATAR_W; ?>&h=<?= AVATAR_H; ?>"
                     default="../tim.php?src=<?= $rev_author_picture; ?>&w=<?= IMAGE_W; ?>&h=<?= IMAGE_H; ?>"/>
            </div>
            <div class="panel_header default">
                <h2>Publicar:</h2>


                <div class="wc_actions" style="text-align: center">
                    <label class="label_check label_publish <?= ($rev_status == 1 ? 'active' : ''); ?>"><input
                            style="margin-top: -1px;" type="checkbox" value="1"
                            name="rev_status" <?= ($rev_status == 1 ? 'checked' : ''); ?>> Publicar Agora!</label>
                    <button name="public" value="1" class="btn btn_green icon-share" style="margin-left: 5px;">
                        Atualizar!
                    </button>
                    <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!"
                         title="Enviando Requisição!" src="_img/load.gif"/>
                </div>
            </div>
    </form>
</div>