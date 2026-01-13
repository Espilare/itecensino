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

$CatId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($CatId):
    $Read->ExeRead(DB_ATIVIDADES_CATS, "WHERE cat_id = :id", "id={$CatId}");
    if ($Read->getResult()):
        $FormData = array_map('htmlspecialchars', $Read->getResult()[0]);
        extract($FormData);
    else:
        $_SESSION['trigger_controll'] = Erro("<b>OPPSS {$Admin['user_name']}</b>, você tentou editar uma categoria que não existe ou que foi removida recentemente!", E_USER_NOTICE);
        header('Location: dashboard.php?wc=atividades/categories');
    endif;
else:
    $Date = date('Y-m-d H:i:s');
    $Title = "Nova Categoria - {$Date}";
    $Name = Check::Name($Title);
    $CarCreate = ['cat_name' => $Name, 'cat_created' => $Date];
    $Create->ExeCreate(DB_ATIVIDADES_CATS, $CarCreate);
    header('Location: dashboard.php?wc=atividades/category&id=' . $Create->getResult());
endif;
?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-price-tags"><?= $cat_title ? $cat_title : 'Nova Categoria'; ?></h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=atividades/home">Atividades</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=atividades/categories">Categorias</a>
            <span class="crumb">/</span>
            Gerenciar Categoria
        </p>
    </div>

    <div class="dashboard_header_search">
        <a title="Ver Categorias!" href="dashboard.php?wc=atividades/categories" class="btn btn_blue icon-eye">Ver Categorias!</a>
        <a title="Nova Categoria" href="dashboard.php?wc=atividades/category" class="btn btn_green icon-plus">Adicionar Categoria!</a>
    </div>

</header>

<div class="dashboard_content">
    <div class="box box100">

        <div class="panel_header default">
            <h2 class="icon-price-tags">Dados da Categoria</h2>
        </div>

        <div class="panel">
            <form class="auto_save" name="category_add" action="" method="post" enctype="multipart/form-data">
                <div class="callback_return"></div>
                <input type="hidden" name="callback" value="Atividades"/>
                <input type="hidden" name="callback_action" value="cat_manager"/>
                <input type="hidden" name="cat_id" value="<?= $CatId; ?>"/>

                <!--<div class="slide_create_cover">-->
                <div class="box box100">
                    <div class="upload_progress none">0%</div>
                    <?php
                    $CatHeader = (!empty($cat_header) && file_exists("../uploads/{$cat_header}") && !is_dir("../uploads/{$cat_header}") ? "uploads/{$cat_header}" : 'admin/_img/no_image.jpg');
                    ?>
                    <img class="cat_header" alt="Capa da atividade" title="Capa da atividade" src="../tim.php?src=<?=$CatHeader; ?>&w=<?= HEADER_W;?>&h=<?= HEADER_H;?>" default="../tim.php?src=<?= $CatHeader; ?>&w=<?= HEADER_W; ?>&h=<?= HEADER_H;?>">
                </div>

                <div class="box box70">
                    <label class="label">
                        <span class="legend">Nome:</span>
                        <input style="font-size: 1.5em;" type="text" name="cat_title" value="<?= $cat_title; ?>" placeholder="Título da Categoria:" required/>
                    </label>

                    <label class="label">
                        <span class="legend">Setor:</span>
                        <select name="cat_parent" class="jwc_pdtsection_selector">
                            <option value="">Esse é um setor!</option>
                            <?php
                            $Read->FullRead("SELECT cat_id, cat_title, cat_sizes FROM " . DB_ATIVIDADES_CATS . " WHERE cat_parent IS NULL AND cat_id != :ci ORDER BY cat_title ASC", "ci={$CatId}");
                            if ($Read->getResult()):
                                foreach ($Read->getResult() as $Sector):
                                    echo "<option class='{$Sector['cat_sizes']}'";
                                    if ($Sector['cat_id'] == $cat_parent):
                                        echo " selected='selected'";
                                    endif;
                                    echo " value='{$Sector['cat_id']}'>&raquo;{$Sector['cat_title']}</option>";
                                endforeach;
                            endif;
                            ?>
                        </select>
                    </label>

                    <label class="label">
                        <span class="legend">Imagem de Cabeçalho: (JPG <?= HEADER_W; ?>x<?= HEADER_H; ?>px)</span>
                        <input type="file" class="wc_loadimage" name="cat_header"/>
                    </label>

                    <label class="label">
                        <span class="legend">Capa (JPG <?= AVATAR_W; ?>x<?= AVATAR_H; ?>px):</span>
                        <input type="file" class="wc_loadimage" name="cat_cover"/>
                    </label>
                </div>
                
                <div class="box box30">
                    <?php
                    $Image = (file_exists("../uploads/{$cat_cover}") && !is_dir("../uploads/{$cat_cover}") ? "uploads/{$cat_cover}" : 'admin/_img/no_image.jpg');
                    ?>
                    <img class="cat_cover" alt="Capa da atividade" title="Capa da atividade" src="../tim.php?src=<?= $Image; ?>&w=<?= AVATAR_W; ?>&h=<?= AVATAR_H; ?>" default="../tim.php?src=<?= $Image; ?>&w=<?= AVATAR_W; ?>&h=<?= AVATAR_H; ?>">

                    <div class="m_top">&nbsp;</div>
                    <img class="form_load fl_right none" style="margin-left: 10px; margin-top: 2px;" alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
                    <button class="btn btn_green icon-price-tags fl_right">Atualizar Categoria!</button>
                    <div class="clear"></div>
                </div>
            </form>
        </div>
    </div>
</div>