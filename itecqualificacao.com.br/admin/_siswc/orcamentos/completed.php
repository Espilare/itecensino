<?php
$AdminLevel = LEVEL_WC_ATIVIDADES_ORCAMENTO;
if (!APP_ORCAMENTO || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
    die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>ACESSO NEGADO:</b> Você não esta logado<br>ou não tem permissão para acessar essa página!</div>');
endif;

// AUTO INSTANCE OBJECT READ
if (empty($Read)):
    $Read = new Read;
endif;

$Search = filter_input_array(INPUT_POST);
if ($Search && $Search['s']):
    $s = intval($Search['s']);
    $Read->FullRead("SELECT orc_id FROM " . DB_ORCAMENTO . " WHERE orc_id = :order", "order={$s}");
    if ($Read->getResult()):
        header("Location: dashboard.php?wc=orcamentos/orcamento&id={$s}");
    else:
        $_SESSION['trigger_controll'] = "Desculpe {$Admin['user_name']}, mas não existe o orçamento {$Search['s']}!";
        header('Location: dashboard.php?wc=orders/home');
    endif;
endif;
?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-price-tag">Orcamentos Concluídos</h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php">Dashboard</a>
            <span class="crumb">/</span>
            Orcamentos Concluídos
        </p>
    </div>

    <div class="dashboard_header_search">
        <form name="searchOrders" action="" method="post" enctype="multipart/form-data" class="ajax_off">
            <input type="search" name="s" placeholder="Pesquisar Orçamento:" required/>
            <button class="btn btn_green icon icon-search icon-notext"></button>
        </form>
    </div>
</header>

<div class="dashboard_content">

    <div class="box box100">
        <div class="panel_header default">
            <h2 class="icon-price-tag">Orcamentos Concluídos</h2>
        </div>

        <div class="panel">
            <?php
            $getPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
            $Page = ($getPage ? $getPage : 1);
            $Pager = new Pager("dashboard.php?wc=orders/home&page=", "<<", ">>", 5);
            $Pager->ExePager($Page, 15);
            $Read->ExeRead(DB_ORCAMENTO, "WHERE orc_status > 2 AND orc_status < 5 ORDER BY orc_status DESC, orc_date DESC LIMIT :limit OFFSET :offset", "limit={$Pager->getLimit()}&offset={$Pager->getOffset()}");
            if (!$Read->getResult()):
                $Pager->ReturnPage();
                echo Erro("<span class='al_center icon-notification'>Olá {$Admin['user_name']}. Assim que um cliente iniciar um novo orçamento você poderá acompanhar aqui!</span>", E_USER_NOTICE);
            else:
                foreach ($Read->getResult() as $Orc):
                    $Read->FullRead("SELECT user_name, user_lastname FROM " . DB_USERS . " WHERE user_id = :user", "user={$Orc['user_id']}");
                    $Client = ($Read->getResult() ? "{$Read->getResult()[0]['user_name']} {$Read->getResult()[0]['user_lastname']}" : 'N/A');
                    $Read->FullRead("SELECT atv_title FROM " . DB_ATIVIDADES . " WHERE atv_id = :atv", "atv={$Orc['atv_id']}");
                    $Atividade = ($Read->getResult() ? "{$Read->getResult()[0]['atv_title']}" : 'N/A');
                    echo "<article class='single_order'>
                        <p class='coll coll_r icon-price-tag'><b><a class='order' href='dashboard.php?wc=orcamentos/orcamento&id={$Orc['orc_id']}' title='Ver Orçamento'>" . str_pad($Orc['orc_id'], 7, 0, STR_PAD_LEFT) . "</a></b></p>
                        <p class='coll'>{$Client}</p>                        
                        <p class='coll'>" . date('d/m/Y H\hi', strtotime($Orc['orc_date'])) . "</p>
                        <p class='coll'>{$Atividade}</p> 
                        <p class='coll'> &checkmark;" .  getOrcStatus($Orc['orc_status']) ." </p> 
                        <p class='coll coll_r'><b><a href='dashboard.php?wc=orcamentos/orcamento&id={$Orc['orc_id']}' title='Ver orçamento' class='see'>Ver</a></b></p>
                </article>";
                endforeach;
            endif;

            $Pager->ExePaginator(DB_ORCAMENTO, "WHERE orc_status > 2 AND orc_status < 5");
            echo $Pager->getPaginator();
            ?>
            <div class="clear"></div>
        </div>
    </div>
</div>
