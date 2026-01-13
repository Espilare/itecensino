<?php
$AdminLevel = LEVEL_SIMULATED;
if (!APP_SIMULATED || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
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

$OrderId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($OrderId):
    $Read->ExeRead(DB_SIMUL_ORDERS, "WHERE order_id = :id", "id={$OrderId}");
    if ($Read->getResult()):
        $FormData = array_map('htmlspecialchars', $Read->getResult()[0]);
        extract($FormData);
    else:
        $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, você tentou editar um pedido que não existe ou que foi removido recentemente!";
        header('Location: dashboard.php?wc=simulated/orders_home');
        exit;
    endif;
else:
    $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, ocorreu um erro inesperado!";
    header('Location: dashboard.php?wc=simulated/orders_home');
    exit;
endif; ?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-new-tab">Gerenciar Pedido</h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=simulated/orders_home">Pedidos</a>
            <span class="crumb">/</span>
            Pedido
        </p>
    </div>

    <div class="dashboard_header_search" style="font-size: 0.875em; margin-top: 16px;" id="<?= $OrderId; ?>">
        <span <?= ($order_status > 2 ? '' : 'style="display: none"'); ?> class='j_order_cancel icon-warning btn btn_yellow' id='<?= $OrderId; ?>'>Cancelar Pedido!</span>
        <span <?= ($order_status == 2 ? '' : 'style="display: none"'); ?> rel='dashboard_header_search' class='j_delete_action icon-warning btn btn_red' id='<?= $OrderId; ?>'>Deletar Pedido!</span>
        <span rel='dashboard_header_search' callback='Orders' callback_action='delete' class='j_delete_action_confirm icon-warning btn btn_yellow' style='display: none' id='<?= $OrderId; ?>'>EXCLUIR AGORA!</span>
    </div>
</header>

<div class="dashboard_content">
    <form name="post_create" action="" method="post" enctype="multipart/form-data" style='margin-bottom:100px'>
        <input type="hidden" name="callback" value="rr_Simulated"/>
        <input type="hidden" name="callback_action" value="orderManager"/>
        <input type="hidden" name="order_id" value="<?= $OrderId; ?>"/>

        <div class="box box30">
            <div class="panel_header default">
                <h2>Dados do Cliente:</h2>
            </div>

            <?php
            $Read->ExeRead(DB_USERS, "WHERE user_id = :puser", "puser={$user_id}");
            if ($Read->getResult()):
                $OrderClient = $Read->getResult()[0];
                $OrderClientPhone = preg_replace("/[^0-9]/", "", $OrderClient['user_telephone']);

                $Read->FullRead("SELECT order_id FROM " . DB_SIMUL_ORDERS . " WHERE user_id = :id", "id={$user_id}");
                $OrderCount = $Read->getRowCount();
            endif; ?>

            <div class="panel">
                <p class="single_order_userdata icon-user"><?= "{$OrderClient['user_name']} {$OrderClient['user_lastname']}"; ?><a title="Ver Cliente" href="dashboard.php?wc=simulated/students_gerent&id=<?= $OrderClient['user_id']; ?>" class="icon-notext icon-arrow-right"></a></p>
                <p class="single_order_userdata icon-calendar">Cliente Desde <?= date('d/m/Y', strtotime($OrderClient['user_registration'])); ?></p>
                <p class="single_order_userdata icon-cart">Possui <?= str_pad($OrderCount, 2, 0, STR_PAD_LEFT); ?> pedido(s) no site</p>
                <p class="single_order_userdata icon-mail4"><?= substr($OrderClient['user_email'], 0, 29); ?> <a title="Enviar E-mail" href="mailto:<?= $OrderClient['user_email']; ?>" class="icon-notext icon-mail"></a></p>
                <?= !empty($OrderClientPhone) ? "<p class='single_order_userdata icon-phone'>{$OrderClient['user_telephone']} <a title='Ligar para Cliente' href='callto:{$OrderClientPhone}' class='icon-notext icon-phone-hang-up'></a></p>" : '' ?>
                
                <br>
                <div class="clear"></div>
            </div>
        </div>

        <article class="box box70">
            <div class="panel">
                <div class="label_50">
                    <label class="label">
                        <span class="legend">Pedido:</span>
                        <p style="font-size: 1.3em;" class="input icon-cart"><?= str_pad($order_id, 7, 0, STR_PAD_LEFT); ?></p>
                    </label>

                    <label class="label">
                        <span class="legend">Status:</span>
                        <p style="font-size: 1.3em;" class="input icon-history j_statustext"><?= getSimulOrderStatus($order_status); ?></p>
                    </label>
                    
                    <label class="label">
                        <span class="legend">Data:</span>
                        <p style="font-size: 1.3em;" class="input icon-calendar"><?= date('d/m/Y H\hi', strtotime($order_purchase_date)); ?></p>
                    </label>

                    <label class="label">
                        <span class="legend">Valor:</span>
                        <p style="font-size: 1.3em;" class="input icon-coin-dollar">R$ <?= number_format($order_price, '2', ',', '.'); ?></p>
                    </label>
                </div>

                <div class="clear"></div>
                <p class="section icon-clipboard" style="margin:35px 0 15px;">Simulado(s) no pedido</p>
                <div class="single_order_items">
                    <?php
                    $Read->ExeRead(DB_SIMUL_ORDERS_ITEMS, "WHERE order_id = :order", "order={$order_id}");
                    if (!$Read->getResult()):
                        echo Erro("<span class='icon-info'>Não foram adicionados simulados no pedido atual!</span>", E_USER_NOTICE);
                    else:
                        $i = 0;
                        $ItemsPrice = 0;
                        $ItemsAmount = 0;
                        $OrderDiscount = 0;

                        foreach ($Read->getResult() as $Item):
                            echo "<div class='single_order_items_item simulated'>";
                            echo "<p><b>" . str_pad($Item['id'], 5, 0, STR_PAD_LEFT) . "</b> - <a target='_blank' href='dashboard.php?wc=simulated/create&id={$Item['simulated_id']}' title='Ver Simulado'>{$Item['item_name']}</a></p>";
                            echo "<p>&nbsp;</p>";
                            echo "<p>R$ " . number_format($Item['item_price'], '2', ',', '.') . "</b></p>";
                            echo "</div>";

                            $ItemsPrice += $Item['item_price'];
                            $i++;
                        endforeach;

                        if ($order_off):
                            $CuppDiscount = $ItemsPrice * ($order_off / 100);
                            echo "<div class='single_order_items_item'>";
                            echo "<p>Cupom de Desconto: </p>";
                            echo "<p>{$order_off}%</p>";
                            echo "<p>- R$ " . number_format($CuppDiscount, '2', ',', '.') . "</p>";
                            echo "</div>";
                        endif;

                        echo "<div class='single_order_items_item total'>";
                        echo "<p>{$i} Simulado(s) no pedido</p>";
                        echo "<p>&nbsp;</p>";
                        echo "<p>R$ " . number_format($order_price, '2', ',', '.') . "</p>";
                        echo "</div>";

                    endif; ?>
                </div>

                <div class="clear"></div>
                <p class="section icon-cog" style="margin:35px 0 15px;">Gerenciar Pedido</p>

                <div class="label_50">
                    <label class="label">
                        <span class="legend">Método de Pagamento:</span>
                        <select name="order_payment_type" required>
                            <option selected="selected" value="<?= $order_payment_type; ?>">&checkmark; <?= getSimulOrderPayment($order_payment_type); ?></option>
                            <?php
                            $PayMethod = getSimulOrderPayment();
                            foreach ($PayMethod as $PayMethodId => $PayMethod):
                                echo "<option value='{$PayMethodId}'>&raquo; {$PayMethod}</option>";
                            endforeach; ?>
                        </select>
                    </label>

                    <label class="label">
                        <span class="legend">Status do Pedido:</span>
                        <select name="order_status" required>
                            <option selected="selected" value="<?= $order_status; ?>">&checkmark; <?= getSimulOrderStatus($order_status); ?></option>
                            <option value="6">&raquo; Processando</option>
                            <option value="1">&raquo; Concluído</option>
                        </select>
                    </label>
                </div>

                <label class="label_check"><input style="margin-top: -1px;" type="checkbox" value="1" name="post_mail" checked> Enviar e-mails de aviso ao aluno</label>
                <img class="form_load none fl_right" style="margin-left: 10px; margin-top: 2px;" alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
                <button name="public" value="1" class="btn btn_green fl_right icon-share" style="margin-left: 5px;">Atualizar Pedido</button>

                <div class="clear"></div>
            </div>
        </article>
    </form>
</div>