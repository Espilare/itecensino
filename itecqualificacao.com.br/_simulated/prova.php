<?php
$ProofId = $URL[2];
$ProofId = base64_decode($ProofId);
$StartProff = filter_input(INPUT_GET, 'init', FILTER_VALIDATE_BOOLEAN);

$Create = new Create();

//GET STUDENT
if (!empty($_SESSION['userLogin'])):
    $Read->ExeRead(DB_USERS, "WHERE user_id = :user", "user={$_SESSION['userLogin']['user_id']}");
    if (!$Read->getResult()):
        header("Location: " .BASE. "/campus");
        exit;
    else:
        $Student = $Read->getResult()[0];
        extract($Student);
        $UpdateStudentAcess = ['user_lastaccess' => date('Y-m-d H:i:s'), 'user_login' => time()];

        if (empty($Update)):
            $Update = new Update;
        endif;
        $Update->ExeUpdate(DB_USERS, $UpdateStudentAcess, "WHERE user_id = :user", "user={$user_id}");
    endif;
else:
    header("Location: " . BASE . "/campus");
    exit;
endif;

//VALIDATE CHARGEBACK
$Read->ExeRead(DB_EAD_ORDERS, "WHERE user_id = :user AND order_status = :status", "user={$user_id}&status=chargeback");
if ($Read->getResult()):
    header("Location: " .BASE. "/campus");
    exit;
endif;

//VALIDA ACESSO AO CURSO DA PROVA
if (!$ProofId):
    $_SESSION['wc_ead_alert'] = ["yellow", "Oppps {$user_name}, erro ao acessar:", "Não foi possível identificar a prova que você deseja acessar"];
    header("Location: " .BASE. "/campus#proofs");
    exit;
else:
    $Read->ExeRead(DB_SIMUL, "WHERE simulated_id = :id", "id={$ProofId}");
    if (!$Read->getResult()):
        $_SESSION['wc_ead_alert'] = ["yellow", "Oppps {$user_name}, erro ao acessar:", "Não foi possível identificar a prova que você deseja acessar"];
        header("Location: " .BASE. "/campus#proofs");
        exit;
    else:
        extract($Read->getResult()[0]);
        
        //VALID ENROLLMENT
        $Read->ExeRead(DB_EAD_ENROLLMENTS, "WHERE course_id = :course AND user_id = :user", "course={$course_id}&user={$user_id}");
        if (!$Read->getResult()):
            $_SESSION['wc_ead_alert'] = ['yellow', "Oppsss {$user_name}, acesso negado:", "Você tentou acessar uma prova de um curso que você não está matriculado(a)!"];
            header("Location: " .BASE. "/campus#proofs");
            exit;
        else:
            extract($Read->getResult()[0]);

            //ENROLLMENT EXPIRED
            if (!empty($enrollment_bonus)):
                $Read->LinkResult(DB_EAD_ENROLLMENTS, "enrollment_id", $enrollment_bonus, 'enrollment_end');
                if (!empty($Read->getResult()) && !empty($Read->getResult()[0]['enrollment_end']) && time() >= strtotime($Read->getResult()[0]['enrollment_end'])):
                    $_SESSION['wc_ead_alert'] = ['red', "Oppsss, bônus bloqueado:", "Desculpe {$user_name}, mas para acessar uma prova de um bônus o seu acesso ao curso não pode estar expirada(o)."];
                    header("Location: " .BASE. "/campus#proofs");
                    exit;
                endif;
            elseif (!empty($enrollment_end) && time() >= strtotime($enrollment_end)):
                $_SESSION['wc_ead_alert'] = ['red', "Oppsss, acesso expirado:", "Desculpe {$user_name}, mas sua matrícula no curso dessa prova expirou dia " . date("d/m/y \a\s H\hi", strtotime($enrollment_end)) . "."];
                header("Location: " .BASE. "/campus#proofs");
                exit;
            endif;
        endif;        
    endif;
endif;


// VERIFICA SE É PROVA DE MÓDULO OU GERAL
if (!$module_id):
    $Read->ExeRead(DB_EAD_COURSES, "WHERE course_id = :id", "id={$course_id}");
    $proof_name = "<b>PROVA GERAL</b> {$Read->getResult()[0]['course_title']}";
else:
    $Read->ExeRead(DB_EAD_MODULES, "WHERE module_id = :id", "id={$module_id}");
    $proof_name = "<b>MÓDULO</b> {$Read->getResult()[0]['module_title']}";
endif;


//VALID MODULE
if (!empty($module_id)):
    $Read->ExeRead(DB_EAD_MODULES, "WHERE course_id = :cs AND module_id = :mod", "cs={$course_id}&mod={$module_id}");
    if (!$Read->getResult()):
        $_SESSION['wc_ead_alert'] = ['yellow', "Oppsss, erro ao acessar:", "Desculpe {$user_name}, mas não foi possível identificar o módulo da prova!"];
        header("Location: " .BASE. "/campus#proofs");
        exit;
    else: extract($Read->getResult()[0]);

        // BLOQUEIOS MÓDULO ANTERIOR
        $Read->FullRead(
            "SELECT "
            . "COUNT(c.class_id) as class_pending, "
            . "m.module_title "
            . "FROM " . DB_EAD_CLASSES . " c "
            . "INNER JOIN " . DB_EAD_MODULES . " m ON m.module_id = c.module_id "
            . "WHERE m.course_id = :cs "
            . "AND m.module_order < :mo "
            // . "AND m.module_required = 1 "
            . "AND c.class_id NOT IN(SELECT class_id FROM " . DB_EAD_STUDENT_CLASSES . " s WHERE s.course_id = :cs AND s.user_id = :us AND s.student_class_check IS NOT NULL) "
            . "GROUP BY m.module_title "
            . "ORDER BY m.module_order ASC, c.class_order ASC "
            . "LIMIT 1", "cs={$course_id}&mo={$module_order}&us={$user_id}"
        );

        $ClassesPendent = ($Read->getResult() ? $Read->getResult()[0]['class_pending'] : 0);
        if ($ClassesPendent > 0 && SIMULATED_BLOCK_PROOFS):
            if ($_SESSION['userLogin']['user_level'] <= 5):
                $_SESSION['wc_ead_alert'] = ['red', "PROVA BLOQUEADA!", ($ClassesPendent == 1 ? "Existe <b>{$ClassesPendent} aula pendente":"Existem <b>{$ClassesPendent} aulas pendentes"). "</b> no módulo <b>{$Read->getResult()[0]['module_title']}</b> {$user_name}! Para poder realizar essa prova você precisa antes concluir as aulas, e fazer a prova do módulo que está em aberto!"];
                header("Location: " .BASE. "/campus#proofs");
                exit;
            endif;
        endif;

        // BLOQUEIO MODULO NÃO LIBERADO PARA ESTUDOS
        if (!empty($module_release_date)):
            $ReleaseUnlock = strtotime($module_release_date);
            $ModuleUnlocked = (($ReleaseUnlock <= time() && $ClassesPendent == 0) ? true : false);
            $ModuleUnlockDate = date("d/m/Y \a\s H\hi", strtotime($module_release_date));
        else:
            $ReleaseUnlock = strtotime($enrollment_start . "+{$module_release}days");
            $ModuleUnlocked = (($ReleaseUnlock <= time() && $ClassesPendent == 0) ? true : false);
            $ModuleUnlockDate = date("d/m/Y \a\s H\hi", strtotime($enrollment_start . "+{$module_release}days"));
        endif;

        if (SIMULATED_BLOCK_PROOFS && !$ModuleUnlocked && $_SESSION['userLogin']['user_level'] < 6):
            $_SESSION['wc_ead_alert'] = ['red', "PROVA NÃO DISPONÍVEL!", "{$user_name}, antes de fazer a prova do módulo <b>{$module_title}</b> é preciso assistir e concluir todas as aulas! Acesse o módulo a partir do dia " . date("d/m/y \à\s H\hi", strtotime($module_release_date . "+{$module_release}days")) . ", assista todas as aulas e depois volte aqui para fazer a prova!"];
            header("Location: " .BASE. "/campus#proofs");
            exit;
        endif;

        // BLOQUEIO CASO PROVA ANTERIOR NAO TENHA SIDO FEITA OU NAO ATINGIU MEDIA
        if (!empty($module_id)):
            $Read->FullRead("SELECT m.module_id, m.module_title FROM " . DB_EAD_MODULES . " m WHERE m.course_id = :cs AND m.module_order < :ord", "cs={$course_id}&ord={$module_order}");
            if (!$Read->getResult()):
                // SIGNIFICA QUE NAO TEM MODULOS ANTERIORES
            else:
                $PrevModule = $Read->getResult()[0];
                $Read->FullRead("SELECT "
                    . "s.simulated_id, s.simulated_minimum_average "
                    . "FROM " . DB_SIMUL . " s "
                    . "INNER JOIN " . DB_SIMUL_CLASSES . " cl ON cl.simulated_id = s.simulated_id "
                    . "WHERE s.course_id = :cs AND s.module_id = :mod", "cs={$course_id}&mod={$PrevModule['module_id']}"
                );
                if (!$Read->getResult()):
                    if (SIMULATED_BLOCK_PROOFS):
                        $_SESSION['wc_ead_alert'] = ['red', "PROVA NÃO DISPONÍVEL", "{$user_name}, antes de fazer esta prova você deve obrigatoriamente fazer a prova do módulo anterior e tirar a média mínima!"];
                        header("Location: " .BASE. "/campus#proofs");
                        exit;
                    endif;
                else:
                    if (empty($Ranking)):
                        $Ranking = new Rank();
                    endif;
                    $BestNote = $Ranking->getBestNote($Read->getResult()[0]['simulated_id'], $_SESSION['userLogin']['user_id']);
                    
                    if (SIMULATED_BLOCK && ($BestNote < (int) $Read->getResult()[0]['simulated_minimum_average'])):
                        $_SESSION['wc_ead_alert'] = ['red', "PROVA BLOQUEADA", "{$user_name}, infelizmente não será possível realizar esta prova pois, na prova do módulo anterior <b>{$PrevModule['module_title']}</b> sua nota foi de <b>{$BestNote} pontos</b>, ficando abaixo da média de {$Read->getResult()[0]['simulated_minimum_average']} pontos exigidos!<br/><br/> Para progredir e emitir o certificado você deve obter ao menos as médias mínimas impostas nas provas! Solicite mais detalhes à nossa equipe caso precise de mais tentativas ou re-fazer a prova anterior!"];
                        header("Location: " .BASE. "/campus#proofs");
                        exit;
                    endif;
                endif;
            endif;
        endif;

        // BLOQUEIOS MODULO ATUAL
        $Read->FullRead(
            "SELECT "
            . "COUNT(c.class_id) as class_pending, "
            . "m.module_title "
            . "FROM " . DB_EAD_CLASSES . " c "
            . "INNER JOIN " . DB_EAD_MODULES . " m ON m.module_id = c.module_id "
            . "WHERE m.course_id = :cs "
            . "AND m.module_order = :mo "
            // . "AND m.module_required = 1 "
            . "AND c.class_id NOT IN(SELECT class_id FROM " . DB_EAD_STUDENT_CLASSES . " s WHERE s.course_id = :cs AND s.user_id = :us AND s.student_class_check IS NOT NULL) "
            . "GROUP BY m.module_title "
            . "ORDER BY m.module_order ASC, c.class_order ASC "
            . "LIMIT 1", "cs={$course_id}&mo={$module_order}&us={$user_id}"
        );

        $ClassesPendent = ($Read->getResult() ? $Read->getResult()[0]['class_pending'] : 0);
        if ($ClassesPendent > 0):
            if ($_SESSION['userLogin']['user_level'] <= 5 && SIMULATED_BLOCK_PROOFS):
                $_SESSION['wc_ead_alert'] = ['red', "PROVA BLOQUEADA!", ($ClassesPendent == 1 ? "Existe <b>{$ClassesPendent} aula pendente":"Existem <b>{$ClassesPendent} aulas pendentes"). "</b> neste módulo {$user_name}! Para poder realizar essa prova você precisa antes concluir as aulas em aberto!"];
                header("Location: " .BASE. "/campus#proofs");
                exit;
            endif;
        endif;
    endif;
else:
    // PROVA GERAL
    $Read->FullRead("SELECT m.module_id, m.module_title FROM " . DB_EAD_MODULES . " m WHERE m.course_id = :cs", "cs={$course_id}");
    foreach ($Read->getResult() as $Mod):

        $Read->FullRead("SELECT "
            . "s.simulated_id, s.simulated_minimum_average "
            . "FROM " . DB_SIMUL . " s "
            . "INNER JOIN " . DB_SIMUL_CLASSES . " cl ON cl.simulated_id = s.simulated_id "
            . "WHERE s.course_id = :cs AND s.module_id = :mod", "cs={$course_id}&mod={$Mod['module_id']}"
        );
        if (!$Read->getResult()):
            $Read->FullRead("SELECT simulated_id FROM " . DB_SIMUL . " WHERE course_id = :cs AND module_id = :mod", "cs={$course_id}&mod={$Mod['module_id']}");
            if ($Read->getResult()):
                $_SESSION['wc_ead_alert'] = ['red', "PROVA NÃO DISPONÍVEL", "{$user_name}, essa é uma prova geral que envolve o assunto de todos os módulos do curso! Isso significa que antes de fazer esta prova você deve obrigatoriamente fazer todas as provas deste curso e tirar a média mínima!"];
                header("Location: " .BASE. "/campus#proofs");
                exit;
            endif;
        else:
            if (empty($Ranking)):
                $Ranking = new Rank();
            endif;
            $BestNote = $Ranking->getBestNote($Read->getResult()[0]['simulated_id'], $_SESSION['userLogin']['user_id']);

            if ($BestNote):
                if (SIMULATED_BLOCK && ($BestNote < (int) $Read->getResult()[0]['simulated_minimum_average'])):
                    $_SESSION['wc_ead_alert'] = ['red', "PROVA BLOQUEADA", "{$user_name}, infelizmente não será possível realizar a prova geral do curso pois, na prova do módulo <b>{$Mod['module_title']}</b> sua nota foi de <b>{$BestNote} pontos</b>, ficando abaixo da média de {$Read->getResult()[0]['simulated_minimum_average']} pontos exigidos!<br/><br/> Para progredir e emitir o certificado você deve obter ao menos as médias mínimas impostas nas provas! Solicite mais detalhes à nossa equipe caso precise de mais tentativas ou re-fazer a prova anterior!"];
                    header("Location: " .BASE. "/campus#proofs");
                    exit;
                endif;
            endif;
        endif;
    endforeach;
endif;

// SIMULATED VARS
$Read->FullRead("SELECT student_class_id FROM " . DB_SIMUL_CLASSES . " WHERE simulated_id = :cs AND user_id = :us AND student_class_check IS NULL", "cs={$simulated_id}&us={$user_id}");
if ($Read->getResult()):
    $Class = $Read->getResult()[0]['student_class_id'];
else:
    if ($StartProff):
        $Attempts = 0;
        $Read->FullRead("SELECT student_class_id FROM " . DB_SIMUL_CLASSES . " WHERE simulated_id = :cs AND user_id = :us AND student_class_check IS NOT NULL", "cs={$simulated_id}&us={$user_id}");
        if ($Read->getResult()):
            $Attempts = $Read->getRowCount();
        endif;

        // BLOQUEIO :: VERIFICA SE PODE FAZER MAIS DE UMA VEZ A PROVA
        if (($simulated_attempts >= 1) && $Attempts >= $simulated_attempts):
            $_SESSION['wc_ead_alert'] = ['red', "PROVA BLOQUEADA", "Esta prova possui <b>{$simulated_attempts} " . ($simulated_attempts == 1 ? "tentativa":"tentativas"). "</b> para obter a média mínima e você já utilizou " . ($simulated_attempts == 1 ? "sua tentativa":"suas tentativas"). "! Entre em contato com nosso suporte caso tenha dúvidas"];
            header("Location: " .BASE. "/campus/detalhes/" . base64_encode($ProofId));
            exit;
        else:
            $ClassData = [
                'user_id' => $user_id,
                'simulated_id' => $simulated_id,
                'enrollment_id' => $enrollment_id,
                'student_class_play' => date("Y-m-d H:i:s"),
                'student_class_views' => 1
            ];
            $Create->ExeCreate(DB_SIMUL_CLASSES, $ClassData);
            $Class = $Create->getResult();
        endif;
    else:
        header("Location: " .BASE. "/campus/correcao/" . (base64_encode($ProofId)));
        die();
    endif;
endif;


$Read->FullRead("SELECT "
    . "c.*, s.* "
    . "FROM " . DB_SIMUL_CLASSES . " c "
    . "INNER JOIN " . DB_SIMUL . " s ON s.simulated_id = c.simulated_id "
    . "WHERE c.student_class_id = :cs", "cs={$Class}"
); extract($Read->getResult()[0]);

if (empty($_SESSION['student_class']) || $_SESSION['student_class'] != $Class):
    $UpdateStudenClass = ['student_class_views' => $student_class_views + 1];
    $Update->ExeUpdate(DB_SIMUL_CLASSES, $UpdateStudenClass, "WHERE student_class_id = :class_id", "class_id={$Class}");
    $student_class_views = $student_class_views + 1;
endif;

$_SESSION['student_class'] = $Class;
$_SESSION['student_task'] = time();
if ($StartProff):
    header("Location: " .BASE. "/campus/prova/" . (base64_encode($ProofId)));
endif; 

// GET TIME 
$Horas = floor($simulated_timer / 60);
$Minutos = $simulated_timer % 60;
$SimulTime = ($Horas != 1 ? ($Horas > 1 ? '<b>' . $Horas . "</b> horas e" : ''): '<b>' . $Horas . "</b> hora e") . ' <b>' . $Minutos . ($Minutos != 1 ? '</b> minutos':'</b> minuto');


// GET CLASS 
if (!empty($student_class_play)): 
    $MaxPlayDate = date("Y-m-d H:i:s", strtotime("+ $Horas hours $Minutos minutes", strtotime($student_class_play)));
    $ReleaseUnlock = strtotime($MaxPlayDate);
    $ModuleUnlocked = ($ReleaseUnlock <= time() ? true : ($student_class_check ? true : false));
    $ModuleUnlockDate = date("d/m/Y \à\s H\hi", strtotime($MaxPlayDate));

    if ($_SESSION['userLogin']['user_level'] >= 6):
        echo '<div class="uk-text-center">';
        echo Erro("Faça login com uma conta de usuário para fazer uma prova", E_USER_ERROR);
        echo '</div>';
    elseif (!$ModuleUnlocked && $_SESSION['userLogin']['user_level'] < 6): ?>

        <div class='top-breadcumb wc_ead_content'>
            <a href="<?= BASE; ?>/campus#proofs">Dashboard</a>
            <a href='<?= BASE; ?>/campus/detalhes/<?= base64_encode($ProofId) ?>' class='icon-arrow-right2'>Detalhes da <?= $proof_name ?></a>
            <span class='icon-arrow-right2'>Prova</span>
        </div>

        <article class="wc_ead_course_task jwc_ead_restrict" id="play">
            <div class="wc_ead_content">
                <header>
                    <h1><?= str_replace('</b>', '</b> <span>', $proof_name) . '</span>' ?></h1>
                </header>
            </div>
        </article>
        <article class="wc_ead_course_task_content">
            <div class="wc_ead_content">
                <div class="box box_side wc_ead_course_task_content_content">
                    <div class="htmlchars" style="padding:0 5px;font-size:1em;">
                        <?= $simulated_desc; ?>
                        <p><i><b>TIPO DE PROVA:</b> <?= proofMatrix($simulated_type) . " - " . ($simulated_type == 1 ? "questões em branco (não respondidas) serão consideradas erradas na contagem da média" : "questões em branco (não respondidas) serão desconsideradas na contagem da média") ?></i></p>
                    </div>

                    <form class='box-questions j_questions'>
                        <?php
                        $C=1;
                        $Read->ExeRead(DB_SIMUL_QUEST, "WHERE simulated_id = :id AND ques_title IS NOT NULL AND ques_desc IS NOT NULL ORDER BY ques_id ASC", "id={$simulated_id}");
                        if ($Read->getResult()):
                            foreach ($Read->getResult() as $Quest):
                                $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$Quest['ques_id']}");
                                if ($Read->getResult()):
                                    $ThisOptions = $Read->getResult();
                                    echo ''
                                    . "<div class='question' id='q{$Quest['ques_id']}'>"
                                        . "<span class='number'>{$C}</span>"
                                        . "<h1 class='question--title'>{$Quest['ques_title']}</h1>"
                                        . "<div class='question--description'>{$Quest['ques_desc']}</div>";
                                        
                                        $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE ques_id = :id", "id={$Quest['ques_id']}");
                                        if ($Read->getResult()):
                                            echo "<ul class='question--images'>";
                                            foreach ($Read->getResult() as $Thumb):
                                                $ThisImage = "./uploads/{$Thumb['image']}";
                                                if ($ThisImage && file_exists($ThisImage) && !is_dir($ThisImage)):
                                                    echo "<li><a rel='shadowbox[img{$Thumb['id']}]' href='".BASE."/uploads/{$Thumb['image']}'>"
                                                        . "<img src='" .BASE. "/tim.php?src=uploads/{$Thumb['image']}&w=300&h=160'>"
                                                        . "<span>{$Thumb['description']}</span>"
                                                    . "</a></li>";
                                                endif;
                                            endforeach;
                                            echo "</ul>";
                                        endif;
                                            
                                        echo "<ul class='question--options'>";
                                        foreach ($ThisOptions as $Option):
                                            $Read->ExeRead(DB_SIMUL_PROOF, "WHERE student_class_id = :cl AND proof_question = :ques AND proof_option = :opt", "cl={$student_class_id}&ques={$Quest['ques_id']}&opt={$Option['opt_id']}");
                                            $Checked = $Read->getResult() ? true : false;
                                            echo ''
                                            . "<li class='option'>"
                                                . "<input id='o-{$Option['opt_id']}' type='radio' name='ques_{$Quest['ques_id']}' class='j_option' value='{$Quest['ques_id']}-{$Option['opt_id']}' " .($Checked ? 'checked':''). "/>"
                                                . "<label for='o-{$Option['opt_id']}' class='option-label " .($Checked ? 'checked':''). "'></label>{$Option['opt_content']}";

                                                $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE opt_id = :id", "id={$Option['opt_id']}");
                                                if ($Read->getResult()):
                                                    echo "<ul class='option--images'>";
                                                    foreach ($Read->getResult() as $Thumb):
                                                        $ThisImage = "./uploads/{$Thumb['image']}";
                                                        if ($ThisImage && file_exists($ThisImage) && !is_dir($ThisImage)):
                                                            echo "<li><a rel='shadowbox[img{$Thumb['id']}]' href='".BASE."/uploads/{$Thumb['image']}'>"
                                                                . "<img src='" .BASE. "/tim.php?src=uploads/{$Thumb['image']}&w=300&h=160'>"
                                                                . "<span>{$Thumb['description']}</span>"
                                                            . "</a></li>";
                                                        endif;
                                                    endforeach;
                                                    echo "</ul>";
                                                endif;

                                            echo "</li>";
                                        endforeach;
                                        echo "</ul>"
                                        . (($simulated_type != 2) ? "<div class='question--weight'>" .(quesWeight($Quest['ques_weight'])). "</div>" : '')
                                    . "</div>"; $C++;
                                endif; 
                            endforeach;
                        endif; ?>
                        <div class='finalize'> 
                            <button class="j_thats_all_folks">FINALIZAR SIMULADO</button>
                        </div>
                    </form>
                </div><aside class="box box_bar wc_ead_course_task_content_sidebar">
                    <div class='wc_ead_course_course'>
                        <div class='box box100 box-timer'>
                            <p class="icon icon-stopwatch icon-notext"></p>
                            <p class="title">Tempo Restante</p>
                            <p class='j_count side_timer'></p>
                        </div>
                        <div class='box box100 m_top'>
                            <p class="title">Tempo máximo disponibilizado</p>
                            <p><?= $SimulTime ?></p>
                        </div>
                    </div>

                    <?php 
                    if (!empty($course_pdf) && file_exists('./uploads/' . $course_pdf) && !is_dir('./uploads/' . $course_pdf)):
                        echo "<div style='text-align: center; margin-top: 10px;'><a style='width: 100%; font-size: 0.8em;' class='btn btn_cta_red icon-download' href='" . BASE . "/download.php?f={$course_id}' target='_blanck' title='Baixar Material de Apoio'>Baixar Material de Apoio!</a></div>";
                    endif; ?>
                </aside>
            </div>
        </article> 
    <?php 
    elseif ($ModuleUnlocked): 
        if (!$student_class_check):
            if ($StartProff):
                $ClassData['student_class_check'] = 1;
    
                $Update->ExeUpdate(DB_SIMUL_CLASSES, $ClassData, "WHERE student_class_id = :id", "id={$Class}");
                unset($_SESSION['student_course'],  $_SESSION['student_enrollment_id'],  $_SESSION['student_class'],  $_SESSION['student_task']);
            else:
                // header("Location: {$EADbaseUI}/prev-simulado/{$SimulName}");
            endif;
        endif;
    endif;
endif; ?>


<script>
    $(function(){
        if ($('.j_count').length) {
            var finalDate = '<?= !empty($student_class_play) ? date("Y-m-d H:i:s", strtotime("+{$simulated_timer} minutes", strtotime($student_class_play))) : date("Y-m-d H:i:s", strtotime("+{$simulated_timer} minutes")) ?>';

            $('.j_count').countdown(finalDate).on('update.countdown', function(event) {
                $('.j_count').html("<p>" + event.strftime('%H <small>h.</small> %M <small>min.</small> %S <small>seg.</small>') +" </p>");
                if (!$('.box-timer').hasClass('warning') && event.strftime('%H') == '00' && event.strftime('%M') <= '05') {
                    $('.box-timer').addClass('warning');
                }

                if (event.strftime('%S') == '59') {
                    $.post(BASE + "/_simulated/wc_ead.ajax.php", {callback: 'sim_fixTimer', tm: event.strftime('%H:%M:%S')}, function (data) {
                        if (data.redirect) {
                            window.location.href = data.redirect; 
                        }
                    }, 'json');
                }
            }).on('finish.countdown', function(event) {
                finalizeSim('00');
            }).countdown('start');
            
            // END SIMULATED
            $('html, body').on('click', '.j_thats_all_folks', function(e){
                var Finalize = confirm('Revise todas as questões antes de finalizar! Pois ao finalizar o seu tempo e as questões marcadas serão contabilizadas, retornando seu resultado!\r\nDeseja realmente finalizar o simulado?');
                if (Finalize === true) {
                    $.post(BASE + "/_simulated/wc_ead.ajax.php", {callback: 'sim_end'}, function (data) {
                        if (data.success) {
                            finalizeSim(false);
                        }
                    }, 'json');
                }
                e.preventDefault();
                e.stopPropagation();
                return false;
            });

            function finalizeSim(NoCount) {
                $('.j_questions').css('opacity', '.3');
                if (NoCount) {
                    timeLeft = '00:00:00';
                } else {
                    $('.j_count').countdown(finalDate).on('update.countdown', function(event) {
                        timeLeft = event.strftime('%H:%M:%S');
                        $(this).countdown('stop');
                    });
                }
                setTimeout(function () {
                    $.post(BASE + "/_simulated/wc_ead.ajax.php", {callback: 'sim_end', time: timeLeft}, function (data) {
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        }
                    }, 'json');
                }, 2000);
            }
        }
    });
</script>
