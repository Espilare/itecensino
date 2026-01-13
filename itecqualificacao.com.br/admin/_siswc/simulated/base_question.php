<?php
$AdminLevel = LEVEL_SIMULATED;
if (!APP_SIMULATED || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
    die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>ACESSO NEGADO:</b> Você não esta logado<br>ou não tem permissão para acessar essa página!</div>');
endif;

$Read = new Read;
$Create = new Create;

$Question = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!empty($Question)):
    $Read->FullRead("SELECT "
        . "q.*, s.* "
        . "FROM " . DB_SIMUL_QUEST . " q "
        . "LEFT JOIN " . DB_SIMUL_SEGMENTS . " s ON s.segment_id = q.segment_id "
        . "WHERE q.ques_id = :id", "id={$Question}");
    if (!$Read->getResult()):
        $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, não foi possível encontrar a questão que você deseja gerenciar!";
        header('Location: dashboard.php?wc=dashboard.php?wc=simulated/base_home');
    else:
        $FormData = array_map('htmlspecialchars', $Read->getResult()[0]);
        extract($FormData);
    endif;
else:
    $NewQuestion = [ 'ques_date' => date('Y-m-d H:i:s'), 'ques_status' => 0 ];
    $Create->ExeCreate(DB_SIMUL_QUEST, $NewQuestion);
    header("Location: dashboard.php?wc=simulated/base_question&id={$Create->getResult()}");
endif;

if (!empty($segment_id)):
    $_SESSION['simulateds']['admin']['segment_id'] = $segment_id;
endif;
require './_siswc/simulated/files/autoload.inc.php'; 

// tab control
$tabComm = filter_input(INPUT_GET, 'commpg', FILTER_VALIDATE_INT);
$tabError = filter_input(INPUT_GET, 'errpg', FILTER_VALIDATE_INT);
if (!empty($tabComm)):
    $tabActive = 'comments';
elseif (!empty($tabError)):
    $tabActive = 'errors';
else:
    $tabActive = 'data';
endif; ?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-books"><?= !empty($ques_title) ? Check::Words($ques_title, 7) : 'Nova Questão' ?></h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=simulated/base_home">Base</a>
            <span class="crumb">/</span>
            Gerenciar <?= !empty($ques_title) ? Check::Words($ques_title, 4) : 'Nova Questão' ?>
        </p>
    </div>
    
    <div class="dashboard_header_search">
        <a href="dashboard.php?wc=simulated/base_home" class="btn btn_blue icon-arrow-left2 icon-notext"></a>
        <a href="javascript:void(0)"
            id='b-<?= $Question ?>'
            callback='rr_Simulated'
            callback_action="simulDeleteQuestion"
            data-confirm-text="Deletar Questão ?"
            data-confirm-message="Ao deletar esta questão todos os dados vinculados à ela também serão deletados. Tais como: imagens, comentários, arquivos, estatístitcas e demais dados!<br/><br/><b>Deseja realmente deletar?</b>"
            class='btn btn_red icon-bin j_swal_action'>Deletar Questão</a>
    </div>
</header>
<div class="dashboard_content">
    <div class="box box70" style='padding-bottom:100px;'>
            
        <article class="wc_tab_target <?= $tabActive == 'data' ? 'wc_active' : 'ds_none' ?>" id="question">
            <div class="questions">
                <ul class="questions-ul">
                    <div class="panel_header default">
                        <h2 class="icon-pencil">Dados da Questão</h2>
                    </div>

                    <form name="post_create" action="" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="callback" value="rr_Simulated"/>
                        <input type="hidden" name="callback_action" value="simulManageQuestion"/>
                        <input type="hidden" name="ques_id" value="<?= $Question; ?>"/>
                        <input type="hidden" name="noupdate" value="true"/>

                        <div class="panel">
                            <label class="label">
                                <span class="legend">Título da questão:</span>
                                <input style="font-size: 1.2em;" type="text" name="ques_title" value="<?= $ques_title; ?>" required/>
                            </label>

                            <div class="label_33">
                                <label class="label">
                                    <span class="legend">Matéria</span>
                                    <select name="segment_id">
                                        <?php
                                        $Read->ExeRead(DB_SIMUL_SEGMENTS, "WHERE segment_title IS NOT NULL ORDER BY segment_order ASC");
                                        if (!$Read->getResult()):
                                            echo '<option value="" disabled selected>Cadastre matérias para continuar</option>';
                                        else:
                                            echo '<option value="" disabled selected>Selecione a matéria</option>';
                                            foreach ($Read->getResult() as $Data):
                                                echo "<option value='{$Data['segment_id']}' " .($Data['segment_id'] == $segment_id ? 'selected':''). ">{$Data['segment_title']}</option>";
                                            endforeach;
                                        endif; ?>
                                    </select>
                                </label>
                                <label class="label">
                                    <span class="legend">ANO DE REFERÊNCIA:</span>
                                    <input type="text" name="ques_base_year" value="<?= $ques_base_year; ?>" required/>
                                </label>
                                <label class="label">
                                    <span class="legend">BANCA RESPONSÁVEL:</span>
                                    <input type="text" name="ques_base_examining_board" value="<?= $ques_base_examining_board; ?>" required/>
                                </label>
                            </div>

                            <div class="label_50">
                                <label class="label">
                                    <span class="legend">ÓRGAO RESPONSÁVEL:</span>
                                    <input type="text" name="ques_base_examining_authority" value="<?= $ques_base_examining_authority; ?>" required/>
                                </label>
                                <label class="label">
                                    <span class="legend">PROVA DE REFERÊNCIA:</span>
                                    <input type="text" name="ques_base_proof" value="<?= $ques_base_proof; ?>" required/>
                                </label>
                            </div>
                            <div class="clear"></div>

                            <label class="label">
                                <span class="legend">Assuntos</span>
                                <input type="text" class="input-tag-subjects" name="ques_subjects" value="<?= $ques_subjects; ?>"/>
                            </label>

                            <label class="label">
                                <span class="legend">Descrição para a questão</span>
                                <textarea class="work_mce" rows="50" name="ques_desc"><?= $ques_desc; ?></textarea>
                            </label>
                        </div>
                        <div class="panel_footer" style="font-size:.9em">
                            <label class="label_check label_publish <?= ($ques_status == 1 ? 'active' : ''); ?>"><input style="margin-top: -1px;" type="checkbox" value="1" name="ques_status" <?= ($ques_status == 1 ? 'checked' : ''); ?>> Ativar Questão</label>
                            <button name="public" value="1" class="btn btn_green icon-share">ATUALIZAR</button>
                            <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
                        </div>
                    </form>

                    <div class="panel_header m_top default">
                        <h2 class="icon-image">Imagens anexadas à questão</h2>
                    </div>
                    <li class="quest" id="q-<?= $ques_id ?>" style="margin:0">
                        <div class="question-thumb">
                            <div class="thumbs">
                                <?php
                                $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE question_id = :id", "id={$ques_id}");
                                if (!$Read->getResult()):
                                    echo "<ul class='thumbs-list j_questionGal' id='{$ques_id}'></ul>";
                                else:
                                    echo "<ul class='thumbs-list j_questionGal' id='{$ques_id}'>";
                                    foreach ($Read->getResult() as $Thumb):
                                        echo ''
                                        . "<li class='single_img' id='{$Thumb['id']}'>"
                                            . "<a rel='shadowbox[img{$Thumb['id']}]' href='" . BASE . "/uploads/{$Thumb['image']}'>"
                                                . "<img src='../tim.php?src=uploads/{$Thumb['image']}&w=400&h=250'>"
                                            . "</a>"
                                            . "<div class='thumb-actions'>"
                                                . "<input name='description' class='thumb-input j_editDescription' callback_action='optionThumbQuestionDescr' value='{$Thumb['description']}'>"
                                                . "<span rel='single_img' class='thumb-del icon-bin icon-notext wc_tooltip j_swal_action' callback='rr_Simulated' callback_action='simulThumbQuestionDelete' id='{$Thumb['id']}' data-confirm-text='Deletar Imagem ?'><span>Deletar imagem</span></span>"
                                            . "</div>"
                                        . "</li>";
                                    endforeach;
                                    echo "</ul>";
                                endif; ?>
                            </div>

                            <label class="label al_center">
                                <form name="form-thumb" class='auto_save' action="" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="callback" value="rr_Simulated"/>
                                    <input type="hidden" name="callback_action" value="simulThumbQuestion"/>
                                    <input type="hidden" name="ques_id" value="<?= $ques_id; ?>"/>
                                    <div class="input-file">
                                        <label for="put<?= $ques_id ?>-images" class="icon-upload">Enviar imagens para a questão</label>
                                        <input id='put<?= $ques_id ?>-images' type="file" name="image[]" multiple/>
                                    </div>
                                    <div class="clear"><div class="form_load"></div></div>
                                </form>
                            </label>
                        </div>
                    </li>

                    <div class="panel_header m_top default">
                        <span class='fl_right'>
                            <a href="javascript:void(0)" class='icon-spinner9 button_mini btn btn_yellow wc_drag_active'>Reordenar</a>
                            <a href="javascript:void(0)" class="icon-plus button_mini icon-notext btn btn_green wc_tooltip j_ajaxModal" callback='rr_Simulated' callback_action="optionNewModal" callback_id="<?= $ques_id ?>"><span>Adicionar opção</span></a>
                        </span>
                        <h2 class="icon-checkbox-checked">Opções disponíveis</h2>
                    </div>
                    <li class="quest" id="q-<?= $ques_id ?>" style="margin:0">
                        <?php
                        // VERIFICA SE ALGUMA OPÇÃO FOI MARCADA COMO CORRETA
                        $Required = true;
                        $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$ques_id}");
                        if ($Read->getResult()):
                            foreach ($Read->getResult() as $Option):
                                if ($Option['opt_correct_answer'] == 1):
                                    $Required = false;
                                endif;
                            endforeach;
                        endif; ?>

                        <div class="question-options <?= $Required ? 'required' : '' ?>">
                            <div class='j_options'>
                                <?php
                                $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$ques_id}");
                                if (!$Read->getResult()):
                                    echo Erro("Adicione as opções à essa questão!", E_USER_NOTICE);
                                else:
                                    foreach ($Read->getResult() as $Quest):
                                        extract($Quest);
                                        echo ''
                                        . "<div class='single-option wc_draganddrop' callback='rr_Simulated' callback_action='optionReorder' id='{$ques_id}-{$opt_id}'>"
                                            . "<div class='option'>"
                                                . "<p class='correct'><label class='label " .($opt_correct_answer == 1 ? 'checked':''). " wc_tooltip tooltip_large markSure'><span>Marcar como resposta correta</span></label></p>"
                                                . "<div class='description'>{$opt_content}</div>"

                                                . "<div class='option-images'>"
                                                    . "<form name='form-thumb' class='auto_save' action='' method='post' enctype='multipart/form-data'>"
                                                        . "<input type='hidden' name='callback' value='rr_Simulated'/>"
                                                        . "<input type='hidden' name='callback_action' value='optionThumbQuestion'/>"
                                                        . "<input type='hidden' name='opt_id' value='{$opt_id}'/>"
                                                        . "<div>"
                                                            . "<label for='option{$opt_id}-images' class='icon-images wc_tooltip'><span>Enviar imagens</span></label>"
                                                            . "<input id='option{$opt_id}-images' type='file' name='image[]' multiple/>"
                                                        . "</div>"
                                                        . "<div class='clear'><div class='form_load'></div></div>"
                                                    . "</form>"
                                                . "</div>"

                                                . "<p><span class='icon-pencil icon-notext wc_tooltip j_ajaxModal' callback='rr_Simulated' callback_action='optionManagerModal' callback_id='{$opt_id}'><span>Editar opção</span></span></p>"
                                                . "<p><span id='{$ques_id}-{$opt_id}' rel='single-option' class='j_swal_action icon-bin icon-notext wc_tooltip' callback='rr_Simulated' callback_action='optionDelete' data-confirm-text='Deletar opção ?'><span>Deletar opção</span></span></p>"
                                                
                                            . "</div>"
                                            // GET THUMBS
                                            . "<div class='option-gallery'>";
                                                $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE opt_id = :id", "id={$opt_id}");
                                                if (!$Read->getResult()):
                                                    echo "<ul class='thumbs-list j_optionGal' id='{$opt_id}'></ul>";
                                                else:
                                                    echo "<ul class='thumbs-list j_optionGal' id='{$opt_id}'>";
                                                    foreach ($Read->getResult() as $Thumb):
                                                        echo ''
                                                        . "<li class='single_img' id='{$Thumb['id']}'>"
                                                            . "<a rel='shadowbox[img{$Thumb['id']}]' href='" . BASE . "/uploads/{$Thumb['image']}'>"
                                                                . "<img src='../tim.php?src=uploads/{$Thumb['image']}&w=400&h=250'>"
                                                            . "</a>"
                                                            . "<div class='thumb-actions'>"
                                                                . "<input name='description' class='thumb-input j_editDescription' callback_action='simulThumbQuestionDescr' value='{$Thumb['description']}'>"
                                                                . "<span rel='single_img' class='thumb-del icon-bin icon-notext wc_tooltip j_swal_action' callback='rr_Simulated' callback_action='optionThumbQuestionDelete' id='{$Thumb['id']}' data-confirm-text='Deletar Imagem ?'><span>Deletar imagem</span></span>"
                                                            . "</div>"
                                                        . "</li>";
                                                    endforeach;
                                                    echo "</ul>";
                                                endif; 
                                            echo "</div>"
                                        . "</div>";
                                    endforeach;
                                endif; ?>
                            </div>
                            <?php if ($Required):
                                echo Erro("<b>Selecione uma opção como correta</b>: Caso nenhuma opção seja marcada como correta a questão não aparecerá para o aluno na base de questões!", E_USER_ERROR);
                            endif; ?>
                        </div>

                        <form class="auto_save" name="post_create" action="" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="callback" value="rr_Simulated"/>
                            <input type="hidden" name="callback_action" value="simulManageQuestion"/>
                            <input type="hidden" name="ques_id" value="<?= $Question; ?>"/>
                            <input type="hidden" name="noupdate" value="true"/>
                            <input type="hidden" name="nostatus" value="true"/>
                            <input type="hidden" name="nosubject" value="true"/>
                            <div class="question-obs">
                                <label>
                                    <span class='legend'>Observação sobre a resposta correta:</span>
                                    <textarea class="work_mce" rows="50" name="ques_obs"><?= $ques_obs; ?></textarea>
                                </label>                                        
                            </div>
                            <div class="m_top al_right">
                                <button name="public" value="1" class="btn btn_green icon-share">ATUALIZAR OBSERVAÇÃO</button>
                                <img class="form_load none" style="margin-left: 10px;" alt="Enviando Requisição!" title="Enviando Requisição!" src="_img/load.gif"/>
                                <div class="clear">&nbsp;</div>
                            </div>
                        </form>
                    </li>
                </ul>
            </div>
        </article>

        <article class="wc_tab_target <?= $tabActive == 'errors' ? 'wc_active' : 'ds_none' ?>" id="errors"> <!-- ds_none -->
            <div class="panel_header default">
                <h2 class="icon-bug">Notificação de Erros</h2>
            </div>
            <div class="panel panel-error">
                <?php
                $getPage = filter_input(INPUT_GET, 'errpg', FILTER_VALIDATE_INT);
                $Page = ($getPage ? $getPage : 1);
                $Paginator = new Pager("dashboard.php?wc=simulated/base_question&id={$Question}&errpg=", '<<', '>>', 5);
                $Paginator->ExePager($Page, 15);

                $Read->FullRead("SELECT q.*, "
                    . "u.user_name, u.user_lastname, u.user_thumb "
                    . "FROM " . DB_SIMUL_QUEST_ERRORS . " q "
                    . "INNER JOIN " . DB_USERS . " u ON u.user_id = q.user_id "
                    . "WHERE q.ques_id = :id ORDER BY error_status ASC, error_id DESC LIMIT :limit OFFSET :offset", "id={$Question}&limit={$Paginator->getLimit()}&offset={$Paginator->getOffset()}"
                );
                if (!$Read->getResult()):
                    echo Erro("Nenhum erro reportado até o momento!", E_USER_NOTICE);
                else:
                    foreach ($Read->getResult() as $Error):
                        extract($Error);
                        $Status = ($error_status != 1) ? "<span class='btn icon-notext icon-checkbox-checked btn_blue j_swal_action wc_tooltip' callback='rr_Simulated' callback_action='questionErrorCheck' id='{$error_id}' data-confirm-text='Erro resolvido ?' data-confirm-message='Ao confirmar o erro irá mudar seu status para resolvido'><span>Resolvido ?</span></span>" : '<span class="btn icon-notext icon-checkbox-checked btn_green wc_tooltip"><span>Marcado como resolvido</span></span>';
                        
                        $UserThumb = BASE . '/tim.php?src=admin/_img/no_avatar.jpg&w=80&h=80';
                        if (file_exists("../uploads/{$user_thumb}") && !is_dir("../uploads/{$user_thumb}")):
                            $UserThumb = BASE . "/tim.php?src=uploads/{$user_thumb}&w=80&h=80";
                        endif; ?>

                        <div class="error single_error" id="<?= $error_id ?>">
                            <div class="user">
                                <img src="<?= $UserThumb ?>">
                            </div>
                            <div class="description">
                                <h2><?= "{$user_name} {$user_lastname}" ?></h2>
                                <div class='text'>
                                    <?= $error_content ?>
                                </div>
                                <div class="buttons">
                                    <?= $Status ?>
                                    <a href="#0" class="btn btn_red wc_tooltip icon-notext icon-bin j_swal_action" rel="single_error" callback="rr_Simulated" callback_action="questionErrorDelete" id="<?= $error_id ?>" data-confirm-text="Deletar Notificação ?"><span>Deletar</span></a>
                                </div>
                            </div>
                        </div>
                    <?php
                    endforeach;

                    $Paginator->ExePaginator(DB_SIMUL_QUEST_ERRORS, "WHERE ques_id = :id", "id={$Question}");
                    echo $Paginator->getPaginator();
                endif; ?>
            </div>
        </article>
        
        <article class="wc_tab_target <?= $tabActive == 'comments' ? 'wc_active' : 'ds_none' ?>" id="comments"> <!-- ds_none -->
            <div class="panel_header default">
                <h2 class="icon-bullhorn">Comentários</h2>
            </div>
            <div class="panel panel-error">
                <?php
                $getPage = filter_input(INPUT_GET, 'commpg', FILTER_VALIDATE_INT);
                $Page = ($getPage ? $getPage : 1);
                $Paginator = new Pager("dashboard.php?wc=simulated/base_question&id={$Question}&commpg=", '<<', '>>', 5);
                $Paginator->ExePager($Page, 15);

                $Read->FullRead("SELECT m.*, "
                    . "u.user_name, u.user_lastname, u.user_thumb "
                    . "FROM " . DB_SIMUL_QUEST_MESSAGES . " m "
                    . "INNER JOIN " . DB_USERS . " u ON u.user_id = m.user_id "
                    . "WHERE m.ques_id = :id LIMIT :limit OFFSET :offset", "id={$Question}&limit={$Paginator->getLimit()}&offset={$Paginator->getOffset()}"
                );

                if (!$Read->getResult()):
                    echo Erro("Nenhum erro reportado até o momento!", E_USER_NOTICE);
                else:
                    foreach ($Read->getResult() as $Error):
                        extract($Error);
                        
                        $UserThumb = BASE . '/tim.php?src=admin/_img/no_avatar.jpg&w=80&h=80';
                        if (file_exists("../uploads/{$user_thumb}") && !is_dir("../uploads/{$user_thumb}")):
                            $UserThumb = BASE . "/tim.php?src=uploads/{$user_thumb}&w=80&h=80";
                        endif; ?>

                        <div class="error single_msg" id="<?= $msg_id ?>">
                            <div class="user">
                                <img src="<?= $UserThumb ?>">
                            </div>
                            <div class="description">
                                <h2><?= "{$user_name} {$user_lastname}" ?></h2>
                                <div class='text'>
                                    <span class="ds_block">EM <?= date('d/m/Y \à\s H\hi', strtotime($msg_date)) ?></span>
                                    <?= $msg_content ?>
                                </div>
                                <div class="buttons">
                                    <a href="#0" class="btn btn_red wc_tooltip icon-notext icon-bin j_swal_action" rel="single_msg" callback="rr_Simulated" callback_action="questionErrorDelete" id="<?= $msg_id ?>" data-confirm-text="Deletar Comentário ?"><span>Deletar</span></a>
                                </div>
                            </div>
                        </div>
                    <?php
                    endforeach;

                    $Paginator->ExePaginator(DB_SIMUL_QUEST_MESSAGES, "WHERE ques_id = :id", "id={$Question}");
                    echo $Paginator->getPaginator();
                endif; ?>
            </div>
        </article>

        <article class="wc_tab_target ds_none" id="stats">
            <div class="panel_header default">
                <h2 class="icon-trophy">Estatístitcas</h2>
            </div>
            <div class="panel">
                <?php
                $Read->FullRead("SELECT q.ques_id, "
                    . "(SELECT COUNT(r.res_id) FROM " .DB_SIMUL_QUEST_RESPONSES. " r WHERE r.ques_id = q.ques_id) AS Total, "
                    . "(SELECT COUNT(r.res_id) FROM " .DB_SIMUL_QUEST_RESPONSES. " r WHERE r.ques_id = q.ques_id AND r.res_status = 1) AS Acertos "
                    . "FROM " . DB_SIMUL_QUEST . " q "
                    . "WHERE q.ques_id = :id", "id={$Question}"
                );
                if (!$Read->getResult()):
                    $jSON['trigger'] = AjaxErro("Ooops, algo deu errado ao buscar essa questão. Tente novamente!", E_USER_ERROR);
                else:
                    $Result = $Read->getResult()[0];

                    // // Pizza com média de erros e acertos
                    // $cartPizza[] = [
                    //     "title" => "Erros",
                    //     "data" => ($Result['Total'] - $Result['Acertos']),
                    // ];

                    // $cartPizza[] = [
                    //     "title" => "Acertos",
                    //     "data" => $Result['Acertos']
                    // ];

                    // Lista de alternativas mais respondidas
                    $Read->FullRead("SELECT o.*, "
                        . "(SELECT COUNT(r.res_id) FROM " .DB_SIMUL_QUEST_RESPONSES. " r WHERE r.opt_id = o.opt_id) AS Total "
                        . "FROM " . DB_SIMUL_QUEST_OPT . " o "
                        . "WHERE o.ques_id = :id ORDER BY o.opt_order ASC", "id={$Question}"
                    );
                    if ($Read->getResult()):
                        $C=1;
                        $Letters = range('A', 'Z');
                        $cartBar = array();
                        $cartCats = array();
                        foreach ($Read->getResult() as $Data):
                            $Option = $Letters[($C - 1)];
                            $cartBar[] = [
                                "name" => $Option,
                                "color" => '#7cb5ec',
                                "y" => $Data['Total']
                            ];
                            $C++;
                        endforeach;

                        foreach ($cartBar as $Value):
                            $cartCats[] = $Value['name'];
                        endforeach;
                    endif;
                    echo '<div id="j_chart_container" class="m_top" style="height:478px;"></div>';
                endif; ?>
            </div>
        </article>
    </div>

    <div class="box box30">
        <div class="box_conf_menu no_icon" style='border-top:4px solid #e6e6e6;'>
            <a class='conf_menu wc_tab <?= $tabActive == 'data' ? 'wc_active' : '' ?>' href='#question'><span class="icon-lab">Dados da Questão</span></a>
            <a class='conf_menu wc_tab <?= $tabActive == 'errors' ? 'wc_active' : '' ?>' href='#errors'><span class="icon-bug">Notificação de Erros</span></a>
            <a class='conf_menu wc_tab <?= $tabActive == 'comments' ? 'wc_active' : '' ?>' href='#comments'><span class="icon-bullhorn">Comentários</span></a>
            <a class='conf_menu wc_tab' href='#stats'><span class="icon-trophy">Estatístitcas</span></a>
        </div>
    </div>
</div>

<script>
    <?php
    $cartCats = "'". implode("', '", $cartCats) . "'";
    $cartBar = json_encode($cartBar);
    $cartBar = str_replace(['"name"', '"color"', '"y":"', '"}'], ["name", "color", 'y: ', '}'], $cartBar);
    ?>
    
    var wc_chart = Highcharts.chart('j_chart_container', {
        chart: {
            type: 'column',
            spacingBottom: 0,
            spacingTop: 5,
            spacingLeft: 0,
            spacingRight: 20
        },
        tooltip: {
            useHTML: true,
            shadow: false,
            headerFormat: '<p class="al_center">OPÇÃO {point.key}</p><p class="al_center" style="font-size: 2em">{point.y}</p>',
            pointFormat: '',
            backgroundColor: '#000',
            borderWidth: 0,
            padding: 20,
            style: {
                padding: 20,
                color: '#fff'
            }
        },
        title: {
            text: null
        },
        subtitle: {
            text: null
        },
        yAxis: {
            title: {
                text: 'MÉDIA DE ERROS E ACERTOS'
            }
        },
        xAxis: {
            categories: [<?= $cartCats ?>]
        },
        series: [{
            data: <?= $cartBar ?>
        }]
    });
</script>