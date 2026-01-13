<?php 

/**======================
 * APP PROVAS E SIMULADOS
 * Versão Atual: v2.0.0-beta-2020.06.16
 * https://rodrichard.com.br/provas
 *===================================
/*/

if (APP_SIMULATED):
	if ($Admin['user_level'] >= LEVEL_SIMULATED): 
        $simul_alerts = null; 

        if (SIMULATED_ENABLE_SIMULATEDS || SIMULATED_ENABLE_PROOFS || SIMULATED_ENABLE_BASE): ?>
            <li class="dashboard_nav_menu_li <?= (strstr($getViewInput, 'simulated/') && (!strstr($getViewInput, 'simulated/students'))) ? 'dashboard_nav_menu_active' : ''; ?>"><a class="icon-books" title="Ver Questões" href="#0"><?= SIMULATED_NAME ?> <?= $simul_alerts; ?></a>
                <ul class="dashboard_nav_menu_sub">
                    <?php if (SIMULATED_ENABLE_PROOFS): ?>
                        <!-- <li class="dashboard_nav_menu_sub_li <?= $getViewInput == '' ? 'dashboard_nav_menu_active' : ''; ?>"><a href="dashboard.php?wc=">&raquo; Provas EAD</a></li> -->
                    <?php 
                    endif;
                    if (SIMULATED_ENABLE_SIMULATEDS): ?>
                        <li class="dashboard_nav_menu_sub_li <?= $getViewInput == 'simulated/home' ? 'dashboard_nav_menu_active' : ''; ?>"><a href="dashboard.php?wc=simulated/home">&raquo; Simulados</a></li>
                    <?php endif; 
                    if (SIMULATED_ENABLE_BASE): ?>
                        <li class="dashboard_nav_menu_sub_li <?= $getViewInput == 'simulated/base_home' ? 'dashboard_nav_menu_active' : ''; ?>"><a href="dashboard.php?wc=simulated/base_home">&raquo; <?= SIMULATED_QUESBASE_NAME ?></a></li>
                    <?php endif; ?>
                    <li class="dashboard_nav_menu_sub_li <?= $getViewInput == 'simulated/base_categories' ? 'dashboard_nav_menu_active' : ''; ?>"><a href="dashboard.php?wc=simulated/base_categories">&raquo; Ver Matérias</a></li>
                    <li class="dashboard_nav_menu_sub_li <?= $getViewInput == 'simulated/base_subjects' ? 'dashboard_nav_menu_active' : ''; ?>"><a href="dashboard.php?wc=simulated/base_subjects">&raquo; Gerenciar Assuntos</a></li>
                </ul>
            </li>
        <?php 
        endif; 
    endif;
endif;


//TURMAS

if (APP_ATIVIDADES && $_SESSION['userLogin']['user_level'] >= LEVEL_WC_ATIVIDADES):
    $wc_atv_alerts = null;
    $Read->FullRead("SELECT count(atv_id) as total FROM " . DB_ATIVIDADES . " WHERE atv_status != 1");
    if ($Read->getResult() && $Read->getResult()[0]['total'] >= 1):
        $wc_atv_alerts .= "<span class='wc_alert bar_yellow'>{$Read->getResult()[0]['total']}</span>";
    endif;
    ?>

    <li class="dashboard_nav_menu_li <?= strstr($getViewInput, 'atividades/') ? 'dashboard_nav_menu_active' : ''; ?>"><a
                class="icon-power" title="Atividades"
                href="dashboard.php?wc=atividades/home">Atividades <?= $wc_atv_alerts; ?></a>
        <ul class="dashboard_nav_menu_sub">
            <li class="dashboard_nav_menu_sub_li <?= $getViewInput == 'atividades/home' ? 'dashboard_nav_menu_active' : ''; ?>">
                <a title="Ver Atividades" href="dashboard.php?wc=atividades/home">&raquo; Ver Atividades</a></li>
            <!--<li class="dashboard_nav_menu_sub_li <?= strstr($getViewInput, 'atividades/home&opt=outsale') ? 'dashboard_nav_menu_active' : ''; ?>"><a title="Fora de Estoque ou Inativos" href="dashboard.php?wc=atividades/home&opt=outsale">&raquo; Indisponíveis <?= $wc_atv_alerts; ?></a></li>-->
            <li class="dashboard_nav_menu_sub_li <?= strstr($getViewInput, 'atividades/categor') ? 'dashboard_nav_menu_active' : ''; ?>">
                <a title="Categorias de Atividades" href="dashboard.php?wc=atividades/categories">&raquo; Categorias</a>
            </li>
            <li class="dashboard_nav_menu_sub_li <?= strstr($getViewInput, 'atividades/bran') ? 'dashboard_nav_menu_active' : ''; ?>">
                <a title="Marcas ou Fabricantes" href="dashboard.php?wc=atividades/brands">&raquo; Fabricantes</a></li>
            <!--<li class="dashboard_nav_menu_sub_li <?= strstr($getViewInput, 'atividades/coupons') ? 'dashboard_nav_menu_active' : ''; ?>"><a title="Cupons de Desconto" href="dashboard.php?wc=atividades/coupons">&raquo; Descontos</a></li>-->
            <li class="dashboard_nav_menu_sub_li <?= $getViewInput == 'atividades/create' ? 'dashboard_nav_menu_active' : ''; ?>">
                <a title="Novo Produto" href="dashboard.php?wc=atividades/create">&raquo; Nova Atividade</a></li>
        </ul>
    </li>
<?php
endif;