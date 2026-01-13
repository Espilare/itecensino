
<?php
$AtvId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$Read->ExeRead(DB_ATIVIDADES, "WHERE atv_id = :id", "id={$AtvId}");
if (!$Read->getResult()):
    echo Erro("<span class='al_center icon-info ds_block'>Desculpe, a atividade precisa ser cadastrada primeiro!</span>", E_USER_NOTICE);
else:
    extract($Read->getResult()[0]);
    $AtvHeader = (!empty($atv_header) && file_exists("../uploads/{$atv_header}") && !is_dir("../uploads/{$atv_header}") ? "uploads/{$atv_header}" : 'admin/_img/no_image.jpg');
endif;
?>
<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-new-tab"><?= $atv_title ? $atv_title : 'Nova Atividade'; ?></h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=atividades/home">Atividades</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=atividades/create&id=<?= $AtvId; ?>">Gerenciar Atividade</a>
            <span class="crumb">/</span>
            Horários
        </p>
    </div>
    <div class="dashboard_header_search">
        <?php
        $AtvHeader = (!empty($atv_header) && file_exists("../uploads/{$atv_header}") && !is_dir("../uploads/{$atv_header}") ? "uploads/{$atv_header}" : 'admin/_img/no_image.jpg');
        ?>
        <a title="Horários da Atividade" href="dashboard.php?wc=atividades/create&id=<?= $AtvId; ?>&imageheader=<?= $AtvHeader; ?>" class="btn btn_green icon-power">Gerenciar a Atividade</a>
    </div>

</header>

<div class="hr_box">
    <div class="hr_box_modal hr_hora_create">
        <span class="icon-cross icon-notext hr_box_modal_close"></span>
        <p class="hr_box_modal_title">Cadastrar Horário:</p>
        <div class="hr_box_modal_content">
            <div class="jhr_return"></div>
            <form class="hr_form" name="hora_add" action="" method="POST">
                <input type="hidden" name="callback" value="Atividades"/>
                <input type="hidden" name="callback_action" value="hora_create"/>
                <input type="hidden" name="atv_id" value="<?= $AtvId; ?>"/>

                <div class="box100">
                    <label class="label">
                        <span class="legend">Dia da Atividade:</span> 
                        <input style="font-size: 1.4em;" type="text" name="hora_dias" placeholder="Dias da Atividade" required/>
                    </label>
                    <label class="label">
                        <span class="legend">Horário Início:</span>
                        <input type="time" name="hora_inicio" placeholder="19:00" required/>
                    </label>
                    <label class="label">
                        <span class="legend">Horário Término:</span>
                        <input type="time" name="hora_fim" placeholder="20:00" required/>
                    </label>


                    <div class="al_center hr_actions">
                        <button class="btn btn_green btn_medium icon-checkmark">CADASTRAR HORÁRIO!</button>
                        <img class="form_load none" style="display: none;" src="_img/load.gif" alt="Cadastrando horário!" title="Cadastrando horário!"/>
                        <!--<img class="hr_load none" style="margin-left: 10px;" alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>-->
                        <img class="hr_load none" style="display: none;" src="_img/load.gif" alt="Cadastrando Horário!" title="Cadastrando Horário!"/>

                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="hr_box_modal hr_hora_edit">
        <span class="icon-cross icon-notext hr_box_modal_close"></span>
        <p class="hr_box_modal_title">Editar Horário</p>
        <div class="hr_box_modal_content">
            <div class="jhr_return"></div>
            <form class="hr_form jhr_form" name="hora_add" action="" method="POST">
                <input type="hidden" name="callback" value="Atividades"/>
                <input type="hidden" name="callback_action" value="hora_update"/>

                <input type="hidden" name="hora_id" value=""/>
                <input type="hidden" name="addr_id" value=""/>
                <input type="hidden" name="atv_id" value="<?= $AtvId; ?>"/>

                <div class="box100>
                     <label class="label box100">
                     <span class="legend">Dia da Atividade:</span> 
                    <input style="font-size: 1.4em;" type="text" name="hora_dias" placeholder="Dias da Atividade" required/>
                    </label>
                    <label class="label">
                        <span class="legend">Horário Início:</span>
                        <input type="time" name="hora_inicio" placeholder="19:00" required/>
                    </label>
                    <label class="label">
                        <span class="legend">Horário Término:</span>
                        <input type="time" name="hora_fim" placeholder="20:00" required/>
                    </label>

                    <div class="al_center hr_actions">
                        <button class="btn btn_blue btn_medium icon-checkmark">ATUALIZAR HORÁRIO!</button>
                        <img class="hr_load none" style="display: none;" src="_img/load.gif" alt="Alterando Horário!" title="Alterando Horário!"/>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="hr_content box box100">
    <img class="atv_header" alt="Cabeçalho da atividade" title="Cabeçalho da atividade" src="../tim.php?src=<?= $AtvHeader; ?>&w=<?= HEADER_W; ?>&h=<?= HEADER_H; ?>" default="../tim.php?src=<?= $AtvHeader; ?>&w=<?= HEADER_W; ?>&h=<?= HEADER_H; ?>">

    <h1 class=" m_top icon-alarm">Horários da Atividade: | <span class="btn btn_blue icon-user-plus hr_create">Novo Horário!</span></h1>
    <?php
    $Read->FullRead("SELECT h.hora_id,h.hora_dias,h.hora_inicio,h.hora_fim FROM " . DB_ATIVIDADES_HORARIO . " h  WHERE atv_id = :id ", "id={$AtvId}");

    echo "<div class='jhr_content'></div>";
    foreach ($Read->getResult() as $H):
        extract($H);

        echo "<div class='hr_single_hora' id='{$hora_id}'>"
        . "<p class='row title'>{$hora_dias}</p>"
        . "<p class='row'>{$hora_inicio}</p>"
        . "<p class='row'>{$hora_fim}</p>"
        . "<p class='row al_right'>"
        . "<span class='btn btn_blue icon-pencil2 icon-notext hr_edit wc_tooltip' id='{$hora_id}' data-c='Atividades' data-ca='hora_get'><span class='wc_tooltip_balloon'>Editar Dados de {$hora_dias}!</span></span>"
        . "<span rel='hr_single_hora' class='j_delete_action btn btn_red wc_tooltip icon-cancel-circle icon-notext' id='{$hora_id}'><span class='wc_tooltip_balloon'>Excluir Dados de {$hora_dias}!</span></span>"
        . "<span rel='hr_single_hora' callback='Atividades' callback_action='hora_delete' class='j_delete_action_confirm btn btn_yellow icon-warning' style='display: none;' id='{$hora_id}'>Deletar Horário?</span>"
        . "</p>"
        . "</div>";
    endforeach;
    ?>
</div>
<!--<div class="clear"></div>-->
 <!--<script src="atividades/js/scripts_horario.js"></script>-->

