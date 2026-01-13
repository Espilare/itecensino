<?php
$AdminLevel = LEVEL_WC_ATIVIDADES_ORCAMENTO;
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

$OrcId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($OrcId):
    $Read->ExeRead(DB_ORCAMENTO, "WHERE orc_id = :id", "id={$OrcId}");
    if ($Read->getResult()):
        $FormData = array_map('htmlspecialchars', $Read->getResult()[0]);
        extract($FormData);
//        $Traking = ($orc_shipcode < 40000 ? ECOMMERCE_SHIPMENT_COMPANY_LINK : 'http://websro.correios.com.br/sro_bin/txect01$.QueryList?P_LINGUA=001&P_TIPO=001&P_COD_UNI=');
    else:
        $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, você tentou editar um pedido que não existe ou que foi removido recentemente!";
        header('Location: dashboard.php?wc=orders/home');
    endif;

endif;
?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-new-tab">Gerenciar Orçamento</h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=orcamentos/home">Orçamentos</a>
            <span class="crumb">/</span>
            Orçamento
        </p>
    </div>

    <div class="dashboard_header_search" style="font-size: 0.875em; margin-top: 16px;" id="<?= $OrcId; ?>">
        <span <?= ($orc_status < 5 ? '' : 'style="display: none"'); ?> class='j_orc_cancel icon-warning btn btn_yellow'
                                                                       id='<?= $OrcId; ?>'>Cancelar Orçamento !</span>
        <span <?= ($orc_status == 5 ? '' : 'style="display: none"'); ?> rel='dashboard_header_search'
                                                                        class='j_delete_action icon-warning btn btn_red'
                                                                        id='<?= $OrcId; ?>'>Deletar Orçamento!</span>
        <span rel='dashboard_header_search' callback='Orcamentos' callback_action='delete'
              class='j_delete_action_confirm icon-warning btn btn_yellow' style='display: none' id='<?= $OrcId; ?>'>EXCLUIR AGORA!</span>
    </div>
</header>

<div class="dashboard_content">
    <div class="box box30">

        <form name="post_create" action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="callback" value="Orcamentos"/>
            <input type="hidden" name="callback_action" value="manager"/>
            <input type="hidden" name="orc_id" value="<?= $OrcId; ?>"/>

            <label class="label">
                <span class="legend">Orçamento:</span>
                <p style="font-size: 1.3em;" class="input icon-cart"><?= str_pad($orc_id, 7, 0, STR_PAD_LEFT); ?></p>
            </label>

            <label class="label">
                <span class="legend">Status do Pedido:</span>
                <select name="orc_status" required>
                    <option selected="selected" value="<?= $orc_status; ?>">
                        &checkmark; <?= getOrcStatus($orc_status); ?></option>
                    <option value="1">&raquo; Novo Orçamento</option>
                    <option value="2">&raquo; Em atendimento</option>
                    <option value="3">&raquo; Orçamento ganho</option>
                    <option value="4">&raquo; Orçamento perdido</option>
                    <option value="5">&raquo; Cancelado</option>
                </select>
            </label>

            <div class="label">
                <label class="label">
                    <span class="legend">Data:</span>
                    <p style="font-size: 1.3em;"
                       class="input icon-calendar"><?= date('d/m/Y H\hi', strtotime($orc_date)); ?></p>
                </label>
            </div>

            <div class="panel_header default">
                <h2>Dados do Cliente:</h2>
            </div>

            <?php
            $Read->ExeRead(DB_USERS, "WHERE user_id = :puser", "puser={$user_id}");
            if ($Read->getResult()):
                $OrcClient = $Read->getResult()[0];
                $OrcClientPhone = preg_replace("/[^0-9]/", "", $OrcClient['user_cell']);

                $Read->FullRead("SELECT orc_id FROM " . DB_ORCAMENTO . " WHERE user_id = :id", "id={$user_id}");
                $OrcCount = $Read->getRowCount();
            endif;
            ?>

            <div class="panel">
                <p class="single_order_userdata icon-user"><?= "{$OrcClient['user_name']} {$OrcClient['user_lastname']}"; ?>
                    <a title="Ver Cliente" href="dashboard.php?wc=users/create&id=<?= $OrcClient['user_id']; ?>"
                       class="icon-notext icon-arrow-right"></a></p>
                <p class="single_order_userdata icon-calendar">Cliente
                    Desde <?= date('d/m/Y', strtotime($OrcClient['user_registration'])); ?></p>
                <p class="single_order_userdata icon-cart">Possui <?= str_pad($OrcCount, 2, 0, STR_PAD_LEFT); ?>
                    orçamentos(s) no site</p>
                <p class="single_order_userdata icon-mail4"><?= substr($OrcClient['user_email'], 0, 29); ?> <a
                            title="Enviar E-mail" href="mailto:<?= $OrcClient['user_email']; ?>"
                            class="icon-notext icon-mail"></a></p>
                <p class="single_order_userdata icon-phone"><?= $OrcClient['user_cell']; ?> <a
                            title="Ligar para Cliente" href="callto:<?= $OrcClientPhone; ?>"
                            class="icon-notext icon-phone-hang-up"></a></p>
                <?php
                //                $Read->ExeRead(DB_USERS_ADDR, "WHERE addr_id = :order_addr", "order_addr={$user_id}");
                //                if (!$Read->getResult()):
                //                    echo Erro("<span class='icon-warning'>OPPSSS:</span> Não foi possível ler o endereço de envio para esse pedido!", E_USER_ERROR);
                //                else:
                //                    extract($Read->getResult()[0]);
                //                    $addr_complement = ($addr_complement ? " ({$addr_complement})" : null);
                //                    echo "<blockquote>"
                //                    . "<b style='font-size: 1.2em; font-weight: 400;'>Endereço do cliente:</b><br>"
                //                    . "Fone: {$OrcClient['user_cell']}<br>"
                //                    . "{$addr_street}, {$addr_number}{$addr_complement}<br>"
                //                    . "B. {$addr_district}, {$addr_city}/{$addr_state}<br>"
                //                    . "Cep: {$addr_zipcode}"
                //                    . "</blockquote>";
                //                endif;
                ?>

                <h2 class="icon-power m_botton">Atividade:</h2>

                <blockquote>
                    <?php
                    $Read->ExeRead(DB_ATIVIDADES, "WHERE atv_id = :atv", "atv={$atv_id}");
                    if ($Read->getResult()):
                        $Atv = $Read->getResult()[0];
                        echo "<b>{$Atv['atv_title']}</b><br>";
                        echo "{$Atv['atv_subtitle']}<br>";
                        echo "Plano Mensal:  R$ {$Atv['atv_price']}<br>";
//                    echo "Plano Trimestral: R$ {$Atv['atv_price3']}<br>";
//                    echo "Plano Semestral: R$ {$Atv['atv_price6']}<br>";
//                    echo "Plano Anual: R$ {$Atv['atv_price12']}<br>";
                        echo "Promoção: R$ {$Atv['atv_offer_price']}<br>";
//                    echo "Desc. Promoção:{$Atv['atv_offer_desc']}<br>";
                    endif;
                    ?>
                </blockquote>
                <br>
                <img class="form_load none fl_right" style="margin-left: 10px; margin-top: 2px;"
                     alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
                <button name="public" value="1" class="btn btn_green fl_right icon-share" style="margin-left: 5px;">
                    Atualizar Orçamento!
                </button>
                <div class="clear"></div>
            </div>
        </form>

    </div>

    <article class="box box70">
        <div class="hr_box">
            <div class="hr_box_modal hr_hora_create">
                <span class="icon-cross icon-notext hr_box_modal_close"></span>
                <p class="hr_box_modal_title">Cadastrar Ação:</p>
                <div class="hr_box_modal_content">
                    <div class="jhr_return"><p>mensagem</p></div>
                    <form class="hr_form" name="hora_add" action="" method="POST">
                        <input type="hidden" name="callback" value="Orcamentos"/>
                        <input type="hidden" name="callback_action" value="acao_create"/>
                        <input type="hidden" name="orc_id" value="<?= $OrcId; ?>"/>

                        <div class="box100">
                            <label class="label">
                                <span class="legend">Dia da Ação:</span>
                                <input type="text" class="jwc_datepicker" data-timepicker="true" readonly="readonly"
                                       name="acao_date" value="<?= date('d/m/Y H:i'); ?>" required/>
                            </label>
                            <label class="label">
                                <span class="legend">Descrição da Ação:</span>
                                <input style="font-size: 1.2em;" name="acao_desc"
                                       placeholder="Descreva a ação realizada" required/>
                            </label>

                            <label class="label">
                                <span class="legend">AUTOR:</span>
                                <select name="acao_author" required>
                                    <option value="<?= $Admin['user_id']; ?>"><?= $Admin['user_name']; ?> <?= $Admin['user_lastname']; ?></option>
                                    <?php
                                    $Read->FullRead("SELECT user_id, user_name, user_lastname FROM " . DB_USERS . " WHERE user_level >= :lv AND user_id != :uid", "lv=6&uid={$Admin['user_id']}");
                                    if ($Read->getResult()):
                                        foreach ($Read->getResult() as $PostAuthors):
                                            echo "<option";
                                            if ($PostAuthors['user_id'] == $acao_author):
                                                echo " selected='selected'";
                                            endif;
                                            echo " value='{$PostAuthors['user_id']}'>{$PostAuthors['user_name']} {$PostAuthors['user_lastname']}</option>";
                                        endforeach;
                                    endif;
                                    ?>
                                </select>
                            </label>

                            <div class="al_center hr_actions">
                                <button class="btn btn_green btn_medium icon-checkmark">CADASTRAR AÇÃO!</button>
                                <!--<img class="form_load none" style="display: none;" src="_img/load.gif" alt="Cadastrando ação!" title="Cadastrando ação!"/>-->
                                <img class="hr_load none" style="display: none; margin-left: 10px;"
                                     alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="hr_box_modal hr_hora_edit">
                <span class="icon-cross icon-notext hr_box_modal_close"></span>
                <p class="hr_box_modal_title">Editar Ação</p>
                <div class="hr_box_modal_content">
                    <div class="jhr_return"></div>
                    <form class="hr_form jhr_form" name="hora_add" action="" method="POST">
                        <input type="hidden" name="callback" value="Orcamentos"/>
                        <input type="hidden" name="callback_action" value="acao_update"/>

                        <input type="hidden" name="acao_id" value="<?= $AcaoId; ?>"/>
                        <input type="hidden" name="orc_id" value="<?= $OrcId; ?>"/>

                        <div class="box100">
                            <label class="label">
                                <span class="legend">Dia da Ação:</span>
                                <input type="text" class="jwc_datepicker formDate" data-timepicker="true"
                                       readonly="readonly" name="acao_date" value="<?= strTotime('acao_date'); ?>"
                                       required/>
                            </label>
                            <label class="label">
                                <span class="legend">Descrição da Ação:</span>
                                <input style="font-size: 1.2em;" name="acao_desc" required/>
                            </label>

                            <label class="label">
                                <span class="legend">AUTOR:</span>
                                <select name="acao_author" required>
                                    <option value="<?= $Admin['user_id']; ?>"><?= $Admin['user_name']; ?> <?= $Admin['user_lastname']; ?></option>
                                    <?php
                                    $Read->FullRead("SELECT user_id, user_name, user_lastname FROM " . DB_USERS . " WHERE user_level >= :lv AND user_id != :uid", "lv=6&uid={$Admin['user_id']}");
                                    if ($Read->getResult()):
                                        foreach ($Read->getResult() as $PostAuthors):
                                            echo "<option";
                                            if ($PostAuthors['user_id'] == $acao_author):
                                                echo " selected='selected'";
                                            endif;
                                            echo " value='{$PostAuthors['user_id']}'>{$PostAuthors['user_name']} {$PostAuthors['user_lastname']}</option>";
                                        endforeach;
                                    endif;
                                    ?>
                                </select>
                            </label>

                            <div class="al_center hr_actions">
                                <button class="btn btn_blue btn_medium icon-checkmark">ATUALIZAR AÇÃO!</button>
                                <img class="hr_load none" style="display: none;" src="_img/load.gif"
                                     alt="Alterando Horário!" title="Alterando Horário!"/>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="hr_content box box100">

            <h1 class=" m_top icon-pencil2">Ações realizadas neste orçamento: | <span
                        class="btn btn_blue icon-user-plus hr_create">Nova Ação!</span></h1>
            <?php
            $Read->FullRead("SELECT acao_id,acao_desc,acao_date,acao_author FROM " . DB_ORCAMENTO_ACAO . "   WHERE orc_id = :id  ORDER BY acao_date DESC", "id={$OrcId}");

            echo "<div class='jhr_content'></div>";
            foreach ($Read->getResult() as $A):
                extract($A);
                $Read->ExeRead(DB_USERS, "WHERE user_id = :puser", "puser={$A['acao_author']}");
                if ($Read->getResult()):
                    $User = $Read->getResult()[0];
                endif;
                $AcaoId = $A['acao_id'];

                echo "<div class='hr_single_hora' id='{$AcaoId}'>"
                    . "<p class='row title'>" . date('d/m/Y H\hi', strtotime($A['acao_date'])) . "</p>"
                    . "<p class='row'>{$A['acao_desc']}</p>"
                    . "<p class='row'>{$User['user_name']}</p>"
                    . "<p class='row al_right'>"
                    . "<span class='btn btn_blue icon-pencil2 icon-notext hr_edit wc_tooltip' id='{$AcaoId}' data-c='Orcamentos' data-ca='acao_get'><span class='wc_tooltip_balloon'>Editar Dados de {$A['acao_date']}!</span></span>"
                    . "<span rel='hr_single_hora' class='j_delete_action btn btn_red wc_tooltip icon-cancel-circle icon-notext' id='{$AcaoId}'><span class='wc_tooltip_balloon'>Excluir Dados de {$A['acao_date']}!</span></span>"
                    . "<span rel='hr_single_hora' callback='Orcamentos' callback_action='acao_delete' class='j_delete_action_confirm btn btn_yellow icon-warning' style='display: none;' id='{$AcaoId}'>Deletar Ação?</span>"
                    . "</p>"
                    . "</div>";
            endforeach;
            ?>
        </div>

    </article>
</div>
