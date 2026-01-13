<?php
if (!$Read):
    $Read = new Read;
endif;

$Read->ExeRead(DB_ATIVIDADES, "WHERE atv_name = :nm", "nm={$URL[2]}");
if (!$Read->getResult()):
    require REQUIRE_PATH . '/404.php';
    return;
else:
    extract($Read->getResult()[0]);
    $Update = new Update;
    $UpdateView = ['atv_views' => $atv_views + 1, 'atv_lastview' => date('Y-m-d H:i:s')];
    $Update->ExeUpdate(DB_ATIVIDADES, $UpdateView, "WHERE atv_id = :id", "id={$atv_id}");
endif;
?>


    <!-- Breadcrumbs Start -->
    <div class="rs-breadcrumbs bg7 breadcrumbs-overlay"
         style="background: url('<?= BASE; ?>/tim.php?src=uploads/<?= $atv_cover; ?>&w=1920&h=440');">
        <div class="breadcrumbs-inner">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h1 class="page-title">VEJA OS PREÇOS PARA O CURSO:<BR> <?= $atv_title; ?></h1>
                        <ul>
                            <li>
                                <a class="active" href="<?= BASE; ?>">Home</a>
                            </li>
                            <li>Nossos Preços</li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumbs End -->
<?php
if (empty($_SESSION['userLogin'])):
    ?>
    <div class="login-price">
        <p>Olá, para ter acesso ao orçamento do curso é necessário que você faça login, ou se você ainda não se
            cadastrou em nosso site, faça seu cadastro gratuitamente e tenha acesso a todo os nossos preços e promoções.
            cadastre-se!
        </p>
        <span class="primary-btn"><?php require '_cdn/widgets/account/account.bar.php'; ?></span>
        <!--        <button type="button" style="margin-top:0px;" class="fill-btn">-->
        <?php //require '_cdn/widgets/account/account.bar.php';
        ?><!--</button>-->
    </div>
<?php
endif
?>

<?php
//    /USUÁRIO
if (!empty($_SESSION['userLogin'])):

    $UserName = "{$_SESSION['userLogin']['user_name']}";
    $UserId = "{$_SESSION['userLogin']['user_id']}";
    $Read->ExeRead(DB_ORCAMENTO, "WHERE atv_id = :at AND user_id =:us", "at={$atv_id}&us={$UserId}");

    if (!$Read->getResult()):
        $Create = new Create;
        $Orcamento = [
            'user_id' => $UserId,
            'atv_id' => $atv_id,
            'orc_status' => 1,
            'orc_date' => date('Y-m-d H:i:s'),
            'orc_update' => date('Y-m-d H:i:s'),
            'orc_views' => 1];
        $Create->ExeCreate(DB_ORCAMENTO, $Orcamento);
        $OrcId = $Create->getResult();
    else:
        extract($Read->getResult()[0]);
        $Update = new Update;
        $OrcId = $orc_id;
        $OrcUpdate = [
            'orc_views' => $orc_views + 1,
            'orc_update' => date('Y-m-d H:i:s')];
        $Update->ExeUpdate(DB_ORCAMENTO, $OrcUpdate, "WHERE orc_id = :id", "id={$orc_id}");
    endif;
    ?>

    <!-- Pricing Plan Start -->
    <div id="rs-pricing" class="rs-pricing pt-100 pb-70">
        <div class="container">
            <div class="sec-title mb-50">
                <h2>Nosso Preço</h2>
                <p>Veja as Condições especiais que preparamos para você</p>
            </div>
            <div class="row">
                <?php
                if (!empty($atv_offer_price) && (strtotime($atv_offer_start) >= date('Y-m-d H:i:s')) && (strtotime($atv_offer_end) >= date('Y-m-d H:i:s'))): ?>

                    <div class="col-md-6">
                        <div class="pricing-plan">
                            <div class="pricing-head">
                                <div class="name">
                                    Contrato Mensal
                                </div>
                                <div class="price">
                                    <sup> R$ </sup>
                                    <span class="value"> <?= $atv_price ?></span>
                                    <span class="duration"> / mês</span>
                                </div>
                            </div>
                            <div class="pricing-body">
                                <ul>
                                    <li>Turmas Niveladas</li>
                                    <li>Professores Qualificados</li>
                                    <li>Material didático de alto padrão</li>
                                    <li>Salas Climatizadas</li>
                                </ul>
                            </div>
                            <div class="pricing-footer">
                                <a class="pricing-btn" href="#"></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="pricing-plan featured">
                            <div class="pricing-head">
                                <div class="name">
                                    Contrato Mensal no Preço Promocional
                                </div>
                                <div class="price">
                                    <sup> R$ </sup>
                                    <span class="value"><?= $atv_offer_price; ?></span>
                                    <span class="duration"> / mês</span>
                                </div>
                            </div>
                            <div class="pricing-body">
                                <ul>
                                    <li>Turmas Niveladas</li>
                                    <li>Professores Qualificados</li>
                                    <li>Material didático de alto padrão</li>
                                    <li>Salas Climatizadas</li>
                                </ul>
                            </div>
                            <div class="pricing-footer">
                                <a class="pricing-btn" href="#"></a>
                            </div>
                        </div>
                    </div>
                <?php
                else:?>
                    <div class="col-md-12">
                        <div class="pricing-plan">
                            <div class="pricing-head">
                                <div class="name">
                                    Contrato Mensal
                                </div>
                                <div class="price">
                                    <sup> R$ </sup>
                                    <span class="value"> <?= $atv_price ?></span>
                                    <span class="duration"> / mês</span>
                                </div>
                            </div>
                            <div class="pricing-body">
                                <ul>
                                    <li>Turmas Niveladas</li>
                                    <li>Professores Qualificados</li>
                                    <li>Material didático de alto padrão</li>
                                    <li>Salas Climatizadas</li>
                                </ul>
                            </div>
                            <div class="pricing-footer">
                                <a class="pricing-btn" href="#"></a>
                            </div>
                        </div>
                    </div>
                <?php
                endif;
                ?>
            </div>
        </div>
    </div>
    <!-- Pricing Plan End -->


    <!--AGENDAR AULA EXPERIMENTAL-->
    <div class="container pr">
        <div class="secHead wow fadeInLeft animated" data-wow-delay="0.5s">
            <div class="skewpink"></div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="titleText sec-title mb-50 ">
                        <h6 class="titleTop">Pronto para começar <?= $UserName; ?> ?</h6>
                        <h2 class="sectionTitle">Agende uma <span>Aula Experimental</span></h2>
                    </div>
                </div>
            </div>
        </div>
        <article class="box box100">
            <div class="hr_box">
                <div class="hr_box_modal hr_hora_create">
                    <span class="hr_box_modal_close fa fa-check-circle"></span>
                    <p class="hr_box_modal_title">Cadastrar Aula Experimental:</p>
                    <div class="hr_box_modal_content">
                        <div class="jhr_return"></div>
                        <form class="hr_form" name="hora_add" action="" method="POST">
                            <input type="hidden" name="callback" value="Aula"/>
                            <input type="hidden" name="callback_action" value="acao_create"/>
                            <input type="hidden" name="orc_id" value="<?= $OrcId; ?>"/>
                            <input type="hidden" name="acao_atv" value="<?= $atv_id; ?>"/>
                            <input type="hidden" name="acao_author" value="<?= $UserId; ?>"/>
                            <input type="hidden" name="acao_tipo" value="1"/>

                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label>Informe Melhor dia e horário para sua aula*</label>
                                        <input type="text" class="formtime" name="acao_date"
                                               value="<?= date('d/m/Y H:i'); ?>" required/>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label>Observação*</label>
                                        <input name="acao_desc" id="acao_desc" class="formtime" type="text">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="al_center hr_actions">
                                    <button class="primary-btn" style="width: 100%;margin-left: 100%;">CADASTRAR AULA!
                                    </button>
                                    <img class="hr_load none" style="display: none; margin-left: 10px;"
                                         src="<?= BASE; ?>/admin/_img/load.gif"/>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>

                <div class="hr_box_modal hr_hora_edit">
                    <span class="hr_box_modal_close  fa fa-check-circle"></span>
                    <p class="hr_box_modal_title">Editar Agenda da Aula Experimental</p>
                    <div class="hr_box_modal_content">
                        <div class="jhr_return"></div>
                        <form class="hr_form jhr_form" name="hora_add" action="" method="POST">
                            <input type="hidden" name="callback" value="Aula"/>
                            <input type="hidden" name="callback_action" value="acao_update"/>

                            <input type="hidden" name="orc_id" value="<?= $orc_id; ?>"/>
                            <input type="hidden" name="acao_author" value="<?= $UserId; ?>"/>
                            <input type="hidden" name="acao_tipo" value="1"/>
                            <input type="hidden" name="acao_atv" value="<?= $atv_id; ?>"/>
                            <input type="hidden" name="acao_id" value="<?= $acao_id; ?>"/>

                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label>Informe Melhor dia e horário para sua aula*</label>
                                        <input type="text" class="formtime" name="acao_date"
                                               value="<?= date('d/m/Y H:i'); ?>" required/>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label>Observação*</label>
                                        <input name="acao_desc" id="acao_desc" class="formtime" type="text">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="al_center hr_actions"
                                ">
                                <button class="primary-btn" style="width: 100%;margin-left: 100%;">ATUALIZAR AULA!
                                </button>
                                <img class="hr_load none" style="display: none; margin-left: 10px;"
                                     src="<?= BASE; ?>/admin/_img/load.gif"/>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
    </div>


    <div class="hr_content box box100">

        <h1 class="m_top ">Agendar Aula Experimental para <?= $atv_title; ?>: | <a> <span
                        class="primary-btn hr_create">Agendar agora!</span></a></h1>
        <?php
        $Read->FullRead("SELECT acao_id,acao_desc,acao_date,acao_author FROM " . DB_ORCAMENTO_ACAO . "   WHERE orc_id = :id AND acao_tipo = 1 AND acao_date >= NOW()  ORDER BY acao_date DESC", "id={$OrcId}");

        echo "<div class='jhr_content'></div>";
        foreach ($Read->getResult() as $A):
            extract($A);
            $AcaoId = $A['acao_id'];
            $Read->ExeRead(DB_USERS, "WHERE user_id = :puser", "puser={$A['acao_author']}");
            if ($Read->getResult()):
                $User = $Read->getResult()[0];
            endif;
            $Read->ExeRead(DB_ATIVIDADES, "WHERE atv_id = :atv", "atv={$atv_id}");
            if ($Read->getResult()):
                $Atividade = $Read->getResult()[0];
            endif;

            echo "<div class='hr_single_hora' id='{$AcaoId}'>"
                . "<p class='row title'>" . date('d/m/Y H\hi', strtotime($A['acao_date'])) . "</p>"
//                    . "<p class='row title'> {$Atividade['atv_title']} </p>"
                . "<p class='row'>{$A['acao_desc']}</p>"
                . "<p class='row'>{$User['user_name']}</p>"
                . "<p class='row al_right'>"
                . "<span class='btn btn_blue fa fa-edit hr_edit wc_tooltip' id='{$AcaoId}' data-c='Aula' data-ca='acao_get' style='font-size: 1.5em;'><span class='wc_tooltip_balloon'>Editar Dados de {$A['acao_date']}!</span></span>"
                . "<span rel='hr_single_hora' class='j_delete_action btn btn_red wc_tooltip fa fa-trash' id='{$AcaoId}' style='font-size: 1.5em;'><span class='wc_tooltip_balloon'>Excluir Dados de {$A['acao_date']}!</span></span>"
                . "<span rel='hr_single_hora' callback='Aula' callback_action='acao_delete' class='j_delete_action_confirm btn btn_yellow icon-warning' style='display: none;font-size: 1.2em;' id='{$AcaoId}'>Deletar Agenda?</span>"
                . "</p>"
                . "</div>";
        endforeach;
        ?>
    </div>

    </article>
    </div>


<?php
endif;
?>