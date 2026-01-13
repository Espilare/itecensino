<?php
$ProofId = $URL[2];
$ProofId = base64_decode($ProofId);
$StartProff = filter_input(INPUT_GET, 'init', FILTER_VALIDATE_BOOLEAN);

//GET STUDENT
if (!empty($_SESSION['userLogin'])):
    $Read->ExeRead(DB_USERS, "WHERE user_id = :user", "user={$_SESSION['userLogin']['user_id']}");
    if (!$Read->getResult()):
        header("Location: " . BASE . "/campus");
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

// GET PROOF DATA
if (empty($ProofId)):
    $_SESSION['wc_ead_alert'] = ["yellow", "Oppps {$user_name}, erro ao acessar correção!", "Não foi possível identificar a prova que você tentou ver a correção :/"];
    header("Location: " .BASE. "/campus#proofs");
    exit;
else:
    $Read->FullRead("SELECT "
        . "c.simulated_id, c.course_id, c.module_id, "
        . "p.student_class_id "
        . "FROM " . DB_SIMUL_CLASSES . " p "
        . "INNER JOIN " . DB_SIMUL . " c ON c.simulated_id = p.simulated_id "
        . "WHERE student_class_id = :proof", "proof={$ProofId}"
    );
    if ($Read->getResult()):
        $simulated_id = $Read->getResult()[0]['simulated_id'];
        $module_id = !empty($Read->getResult()[0]['module_id']) ? $Read->getResult()[0]['module_id'] : null;
        $course_id = $Read->getResult()[0]['course_id'];
    else: 
        $_SESSION['wc_ead_alert'] = ["yellow", "Oppps {$user_name}, erro ao acessar:", "Não foi possível identificar a prova que você tentou acessar :/"];
        header("Location: " .BASE. "/campus#proofs");
        exit;
    endif;
endif;


//VERIFICA SE ESTA MATRICULADO NO CURSO
$Read->ExeRead(DB_EAD_ENROLLMENTS, "WHERE course_id = :course AND user_id = :user", "course={$course_id}&user={$Student['user_id']}");
if (!$Read->getResult()):
    $_SESSION['wc_ead_alert'] = ['yellow', "Oppsss {$user_name}, acesso negado:", "Você tentou acessar uma prova de um curso no qual você não está matriculado!"];
    header("Location: " .BASE. "/campus#proofs");
    exit;
else:
    extract($Read->getResult()[0]);

    //ENROLLMENT EXPIRED
    if (!empty($enrollment_bonus)):
        $Read->LinkResult(DB_EAD_ENROLLMENTS, "enrollment_id", $enrollment_bonus, 'enrollment_end');
        if (!empty($Read->getResult()) && !empty($Read->getResult()[0]['enrollment_end']) && time() >= strtotime($Read->getResult()[0]['enrollment_end'])):
            $_SESSION['wc_ead_alert'] = ['red', "Oppsss, bônus bloqueado:", "Desculpe {$user_name}, mas a prova que você tentou acessar faz parte de um curso-bônus no qual seu acesso está expirado!"];
            header("Location: " .BASE. "/campus#proofs");
            exit;
        endif;
    elseif (!empty($enrollment_end) && time() >= strtotime($enrollment_end)):
        $_SESSION['wc_ead_alert'] = ['red', "Oppsss, acesso expirado:", "Desculpe {$user_name}, mas não vai ser possível realizar a prova, pois seu acesso ao curso expirou dia " . date("d/m/y \à\s H\hi", strtotime($enrollment_end)) . "."];
        header("Location: " .BASE. "/campus#proofs");
        exit;
    endif;
endif;


// SIMULATED VARS
$Read->FullRead("SELECT student_class_id FROM " . DB_SIMUL_CLASSES . " WHERE simulated_id = :cs AND user_id = :us", "cs={$simulated_id}&us={$user_id}");
if ($Read->getResult()):
    $Class = $Read->getResult()[0]['student_class_id'];
else:
    $_SESSION['wc_ead_alert'] = ['yellow', "Oppsss, erro ao encontrar correção", "Desculpe {$user_name}, mas não encontramos a prova que você deseja ver a correção! Entre em contato com nossa equipe de suporte!"];
    header("Location: " .BASE. "/campus#proofs");
    exit;
endif;

// VERIFICA SE É PROVA DE MÓDULO OU GERAL
if (!$module_id):
    $Read->ExeRead(DB_EAD_COURSES, "WHERE course_id = :id", "id={$course_id}");
    $proof_name = "<b>PROVA GERAL</b> {$Read->getResult()[0]['course_title']}";
else:
    $Read->ExeRead(DB_EAD_MODULES, "WHERE module_id = :id", "id={$module_id}");
    $proof_name = "<b>MÓDULO</b> {$Read->getResult()[0]['module_title']}";
endif;

$Read->FullRead("SELECT "
    . "c.*, s.* "
    . "FROM " . DB_SIMUL_CLASSES . " c "
    . "INNER JOIN " . DB_SIMUL . " s ON s.simulated_id = c.simulated_id "
    . "WHERE c.student_class_id = :cs", "cs={$ProofId}"
); extract($Read->getResult()[0]); 


// GET TIME 
$Horas = floor($simulated_timer / 60);
$Minutos = $simulated_timer % 60;
$SimulTime = ($Horas != 1 ? ($Horas > 1 ? '<b>' . $Horas . "</b> horas e" : ''): '<b>' . $Horas . "</b> hora e") . ' <b>' . $Minutos . ($Minutos != 1 ? '</b> minutos':'</b> minuto');


// OBTEM CAPA
$Read->ExeRead(DB_EAD_COURSES, "WHERE course_id = :id", "id={$course_id}");
$course_cover = (file_exists("uploads/{$Read->getResult()[0]['course_cover']}") && !is_dir("uploads/{$Read->getResult()[0]['course_cover']}") ? "uploads/{$Read->getResult()[0]['course_cover']}" : 'admin/_img/no_image.jpg');

?>

<div class='top-breadcumb wc_ead_content'>
    <a href="<?= BASE; ?>/campus#proofs">Dashboard</a>
    <a href='<?= BASE; ?>/campus/detalhes/<?= base64_encode($simulated_id) ?>' class='icon-arrow-right2'>Detalhes da <?= $proof_name ?></a>
    <span class='icon-arrow-right2'>Correção</span>
</div>


<article class="wc_ead_course_task jwc_ead_restrict" id="play">
    <div class="wc_ead_content">
        <header>
            <h1><?= str_replace('</b>', '</b> <span>', $proof_name) . '</span>' ?></h1>
        </header>
    </div>
</article>

<?php
// GET CLASS 
if (!empty($student_class_play)): 
        
    $MaxPlayDate = date("Y-m-d H:i:s", strtotime("+ $Horas hours $Minutos minutes", strtotime($student_class_play)));
    $ReleaseUnlock = strtotime($MaxPlayDate);
    $ModuleUnlocked = ($ReleaseUnlock <= time() ? true : ($student_class_check ? true : false));
    $ModuleUnlockDate = date("d/m/Y \à\s H\hi", strtotime($MaxPlayDate));

    if (!$ModuleUnlocked && $_SESSION['userLogin']['user_level'] < 6): 
        header("Location: " . BASE . "/campus/simulado/{$course_name}");
    elseif ($ModuleUnlocked): ?>
        <article class="wc_ead_course_task_content">
            <div class="wc_ead_content">
                <div class="box box_side wc_ead_course_task_content_content">
                    <div class="htmlchars" style="padding:0 5px;font-size:1em;">
                        <?= $simulated_desc; ?>
                    </div><hr/><br/>
                    <div class="htmlchars" style="padding:0 5px;font-size:1em;">
                        <!-- <?= Erro("<span class='icon-checkmark'></span>Tempo de simulado finalizado!") ?> -->
                        <p>Segue abaixo a correção e seu desempenho neste simulado:</p>
                        <div class='box-legend'>
                            <p class='legend legend-success'><span></span>Cor verde significa que você acertou</p>
                            <p class='legend legend-error'><span></span>Cor vermelha significa que você marcou a questão errada</p>
                            <p class='legend legend-infor'><span></span>Cor azul é a questão que deveria ser marcada como correta</p>
                        </div>
                    </div>

                    <div class='box-questions finalize'>
                        <?php
                        $C=1;
                        $Read->ExeRead(DB_SIMUL_QUEST, "WHERE simulated_id = :id AND ques_title IS NOT NULL AND ques_desc IS NOT NULL ORDER BY ques_id ASC", "id={$simulated_id}");
                        if ($Read->getResult()):
                            foreach ($Read->getResult() as $Quest):
                                $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$Quest['ques_id']}");
                                if ($Read->getResult()):
                                    $ThisOption = $Read->getResult();
                                    
                                    // BUSCA O QUE O USUARIO SELECIONOU NO SIMULADO
                                    $Read->ExeRead(DB_SIMUL_PROOF, "WHERE student_class_id = :cl AND proof_question = :ques", "cl={$student_class_id}&ques={$Quest['ques_id']}");
                                    $UserOption = $Read->getResult() ? $Read->getResult()[0] : null;

                                    // VERIFICA SE ACERTOU A QUESTÃO
                                    $Correct = false;
                                    if (!empty($UserOption)):
                                        foreach ($ThisOption as $GetCorrect):
                                            if ($GetCorrect['opt_correct_answer'] && $UserOption['proof_option'] == $GetCorrect['opt_id']):
                                                $Correct = true;
                                            endif;
                                        endforeach;
                                    endif;

                                    echo ''
                                    . "<div class='question " .(empty($UserOption) ? "grey" : ($Correct ? 'green' : 'red')). "'>"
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
                                            foreach ($ThisOption as $Option):
                                                // STATUS DA QUESTÃO
                                                $Checked = '';
                                                if ($Correct && $UserOption['proof_option'] == $Option['opt_id']):
                                                    $Checked = 'green';
                                                elseif ($UserOption['proof_option'] == $Option['opt_id']):
                                                    $Checked = 'red';
                                                elseif (!$Correct && $Option['opt_correct_answer']):
                                                    $Checked = 'blue';
                                                endif;
                                                // var_dump($Correct , $UserOption['proof_option'] , $Option['opt_id'], $Option['opt_correct_answer']);

                                                echo ''
                                                . "<li class='option {$Checked}'>"
                                                    . "<label class='option-label '></label>{$Option['opt_content']}";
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
                                        echo "</ul>";
                                        if (!empty($Quest['ques_obs'])):
                                            echo "<div class='question--explanation'>"
                                                . "<p class='exp-title'>OBSERVAÇÃO SOBRE A RESPOSTA CORRETA</p>"
                                                . "<div class='exp-description'>{$Quest['ques_obs']}</div>"
                                            . "</div>";
                                        endif;
                                        echo (($simulated_type != 2) ? "<div class='question--weight'>" .(quesWeight($Quest['ques_weight'])). "</div>" : '')
                                    . "</div>"; $C++;
                                endif; 
                            endforeach;
                        endif; ?>
                    </div>
                </div><aside class="box box_bar ">
                    <div class='wc_ead_course_task_content_sidebar'> 
                        <img src='<?= BASE . "/{$course_cover}" ?>' class='course_cover'/>
                            
                        <div class='wc_ead_course_course'>
                            <?php
                            $Ranking = new Rank();
                            $Note = $Ranking->getNote($student_class_id, $_SESSION['userLogin']['user_id']); 
                            if (isset($Note)): ?>
                                <div class='box box100'>
                                    <p class="icon icon-trophy icon-notext"></p>
                                    <p class="title">Sua nota</p>
                                    <p class='note'><?= $Note ?></p>
                                </div>
                            <?php endif; ?>
                            <div class='box box100 m_top'>
                                <?php if ($student_class_check): ?>
                                    <p class="title">Seu tempo total de realização</p>
                                    <p>
                                        <?php 
                                        $dataFuturo = date("Y-m-d H:i:s", strtotime($student_class_stop));
                                        $dataAtual = date("Y-m-d H:i:s", strtotime($student_class_play));

                                        $date_time  = new DateTime($dataAtual);
                                        $diff       = $date_time->diff( new DateTime($dataFuturo));
                                        echo '<b>'. $diff->format('%H:%I:%s') . '</b>'; ?>
                                    </p>
                                    <p class="title">Tempo máximo disponibilizado</p>
                                    <p><?= $SimulTime ?></p>
                                    <p class="title">Início da prova</p>
                                    <p><?= date("d/m/Y \à\s H\h i\m s\s", strtotime($student_class_play)) ?></p>
                                    <p class="title">Término da Prova</p>
                                    <p><?= date("d/m/Y \à\s H\h i\m s\s", strtotime($student_class_stop)) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </article>
    <?php endif;
endif;

?>





