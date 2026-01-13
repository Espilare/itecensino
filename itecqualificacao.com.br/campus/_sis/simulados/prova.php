<?php
if (empty($Read)): $Read = new Read; endif;
if (empty($Create)): $Create = new Create; endif;
if (empty($Update)): $Update = new Update; endif;
if (empty($Ranking)): $Ranking = new Rank; endif;

//GET STUDENT
if (!empty($_SESSION['userLogin'])):
    $Read->ExeRead(DB_USERS, "WHERE user_id = :user", "user={$_SESSION['userLogin']['user_id']}");
    if (!$Read->getResult()):
        unset($_SESSION['userLogin']);
        header("Location: " . BASE . "/campus");
        exit;
    else:
        $Student = $Read->getResult()[0];
        extract($Student);
        $UpdateStudentAcess = ['user_lastaccess' => date('Y-m-d H:i:s'), 'user_login' => time()];
        $Update->ExeUpdate(DB_USERS, $UpdateStudentAcess, "WHERE user_id = :user", "user={$user_id}");
    endif;
else:
    header("Location: " . BASE . "/campus");
    exit;
endif;

// VALIDATE CHARGEBACK
$Read->ExeRead(DB_SIMUL_ORDERS, "WHERE user_id = :user AND order_status = :status", "user={$user_id}&status=chargeback");
if ($Read->getResult()):
    header("Location: " . BASE . "/campus");
    exit;
endif;

// GET COURSE NAME BY SESSION
$SimulName = filter_input(INPUT_GET, 's', FILTER_DEFAULT);
$StartProff = filter_input(INPUT_GET, 'init', FILTER_VALIDATE_BOOLEAN);

if (empty($SimulName)):
    $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} houve um erro", "Não foi possível identificar o simulado que você tentou acessar"];
    header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/home");
    exit;
elseif (!empty($_SESSION['student_course'])):
    $Read->FullRead("SELECT course_name, course_title, course_attempts FROM " . DB_SIMUL . " WHERE course_id = :course", "course={$_SESSION['student_course']}");
    if ($Read->getResult()):
        $course_name = $Read->getResult()[0]['course_name'];
        $course_title = $Read->getResult()[0]['course_title'];
        $course_attempts = $Read->getResult()[0]['course_attempts'];
        $course_id = $_SESSION['student_course'];
    else: 
        $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} houve um erro", "Não foi possível identificar o simulado que você tentou acessar"];
        header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/home");
        exit;
    endif;
else:
    header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/detalhes&s=" . $SimulName);
    exit;
endif;

// BLOQUEIO POR TENTATIVAS
$Read->FullRead("SELECT cl.* FROM " . DB_SIMUL_CLASSES . " cl WHERE simulated_id = :cs AND user_id = :us AND student_class_play IS NOT NULL ORDER BY student_class_play ASC", "cs={$course_id}&us={$_SESSION['userLogin']['user_id']}");
$AllAttemps = $Read->getRowCount();
if (!empty($course_attempts) && $course_attempts >= 1 && ($AllAttemps >= $course_attempts)):
    $_SESSION['trigger_controll'] = ["red", "Simulado bloqueado", 'Você atingiu o máximo de tentativas para este simulado'];
    header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/detalhes&s=" . $course_name);
    exit;
endif;

//VALID ENROLLMENT
$Read->ExeRead(DB_SIMUL_ENROLLMENTS, "WHERE course_id = :course AND user_id = :user", "course={$course_id}&user={$user_id}");
if (!$Read->getResult()):
    $_SESSION['trigger_controll'] = ["warning", "Acesso negado {$user_name}", "Você tentou acessar o simulado <b>{$course_title}</b> mas não está matriculado(a) nele!"];
    header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/home");
    exit;
else: 
    extract($Read->getResult()[0]);
    $_SESSION['student_enrollment_id'] = ($_SESSION['userLogin']['user_level'] < 6 ? $enrollment_id : null);

    //ENROLLMENT EXPIRED
    if (!empty($enrollment_bonus)):
        $Read->LinkResult(DB_SIMUL_ENROLLMENTS, "enrollment_id", $enrollment_bonus, 'enrollment_end');
        if (!empty($Read->getResult()) && !empty($Read->getResult()[0]['enrollment_end']) && time() >= strtotime($Read->getResult()[0]['enrollment_end'])):
            $_SESSION['trigger_controll'] = ["warning", "Oppsss, bônus bloqueado", "Desculpe, mas para continuar com este simulado bônus o acesso ao simulado que liberou o mesmo não pode estar expirada(o)"];
            header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/home");
            exit;
        endif;
    elseif (!empty($enrollment_end) && time() >= strtotime($enrollment_end)):
        $_SESSION['trigger_controll'] = ["danger", "Oppsss, acesso expirado!", "Desculpe {$user_name}, mas seu acesso ao simulado <b>{$course_title}</b> expirou dia " . date("d/m/y \a\s H\hi", strtotime($enrollment_end)) . "."];
        header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/home");
        exit;
    endif;

    //UPDATE ENROLLMENT ACCESS
    $Views = $enrollment_views + 1;
    $UpdateEnrollmentAcess = ['enrollment_access' => date("Y-m-d H:i:s"), 'enrollment_views' => $Views];
    $Update->ExeUpdate(DB_SIMUL_ENROLLMENTS, $UpdateEnrollmentAcess, "WHERE enrollment_id = :enrol", "enrol={$enrollment_id}");
endif;

// SIMULATED VARS
$Read->FullRead("SELECT student_class_id FROM " . DB_SIMUL_CLASSES . " WHERE simulated_id = :cs AND user_id = :us AND student_class_check IS NULL", "cs={$course_id}&us={$user_id}");
if ($Read->getResult()):
    $Class = $Read->getResult()[0]['student_class_id'];
else:
    if ($StartProff):
        $ClassData = [
            'user_id' => $user_id,
            'simulated_id' => $course_id,
            'enrollment_id' => $_SESSION['student_enrollment_id'],
            'student_class_play' => date("Y-m-d H:i:s"),
            'student_class_views' => 1
        ];
        $Create->ExeCreate(DB_SIMUL_CLASSES, $ClassData);
        $Class = $Create->getResult();
    else:
        $_SESSION['trigger_controll'] = ["danger", "Erro inesperado", "Desculpe {$user_name}, houve um erro interno em nossos sistemas! Entre em contato com nosso suporte via " .  SITE_ADDR_EMAIL];
        header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/detalhes&s=" . $SimulName);
    endif;
endif;

$Read->FullRead("SELECT "
    . "c.*, s.* "
    . "FROM " . DB_SIMUL_CLASSES . " c "
    . "INNER JOIN " . DB_SIMUL . " s ON s.course_id = c.simulated_id "
    . "WHERE c.student_class_id = :cs", "cs={$Class}"
); extract($Read->getResult()[0]);
// var_dump($Read->getResult()[0]);

//VALID FOR SIMULATED TIME TO ACCESS
// 'course_release_date' -> liberar somente a partir da data xx/xx/xxxx
// 'course_release' -> liberar somente depois de xx dias
if (!empty($course_release_date)):
    $ReleaseUnlock = strtotime($course_release_date);
    $ModuleUnlocked = ($ReleaseUnlock <= time() ? true : false);
    $ModuleUnlockDate = date("d/m/Y \a\s H\hi", strtotime($course_release_date));
else:
    $ReleaseUnlock = strtotime($enrollment_start . "+{$course_release}days");
    $ModuleUnlocked = ($ReleaseUnlock <= time() ? true : false);
    $ModuleUnlockDate = date("d/m/Y \a\s H\hi", strtotime($enrollment_start . "+{$course_release}days"));
endif;

if (!$ModuleUnlocked && $_SESSION['userLogin']['user_level'] < 6):
    $Message = (empty($course_release)) ? "{$user_name}, este simulado estará disponível apenas a partir do dia " . date("d/m/Y \à\s H:i", $ReleaseUnlock) . " hrs." : "{$user_name}, por padrão este simulado é liberado apenas {$course_release} dia(s) após a compra! Estude o material de apoio e volte a partir do dia " . date("d/m/Y \à\s H:i", $ReleaseUnlock) . " hrs. para realizar o simulado!";
    $_SESSION['trigger_controll'] = ["red", "Simulado bloqueado", $Message];
    header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/detalhes&s=" . $course_name);
    exit;
endif;

if (empty($_SESSION['student_class']) || $_SESSION['student_class'] != $Class):
    $UpdateStudenClass = ['student_class_views' => $student_class_views + 1];
    $Update->ExeUpdate(DB_SIMUL_CLASSES, $UpdateStudenClass, "WHERE student_class_id = :class_id", "class_id={$Class}");
    $student_class_views = $student_class_views + 1;
endif;

$_SESSION['student_class'] = $Class;
$_SESSION['student_task'] = time();
if ($StartProff):
    header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/prova&s=" . $course_name);
endif;
require '_sis/simulados/files/autoload.inc.php';

?>


<div class="kt-subheader kt-grid__item" id="kt_subheader">
    <div class="kt-container kt-container--fluid ">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                <a href="dashboard.php?wc=simulados/home">Meus Simulados</a>
            </h3>
            <span class="kt-subheader__separator kt-subheader__separator--v d-none d-sm-inline-block"></span>
            <div class="kt-subheader__group" id="kt_subheader_search">
                <span class="kt-subheader__desc" id="kt_subheader_total">
                    <a href="dashboard.php?wc=simulados/detalhes&s=<?= $course_name ?>"><?= $course_title ?></a>
                </span>
            </div>
            <span class="kt-subheader__separator kt-subheader__separator--v d-none d-sm-inline-block"></span>
            <div class="kt-subheader__group" id="kt_subheader_search">
                <span class="kt-subheader__desc" id="kt_subheader_total">
                    Simulado #<?= (str_pad($student_class_id, 4, 0, STR_PAD_LEFT)) ?>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="kt-container kt-container--fluid  kt-grid__item kt-grid__item--fluid pg-detalhes">
    <?php
    // CONTROLE DE ACESSO
    if ($course_timer_type == 1):
        $Horas = floor($course_timer / 60);
        $Minutos = $course_timer % 60;
        $SimulTime = ($Horas != 1 ? ($Horas > 1 ? '<b>' . $Horas . "</b> horas e" : ''): '<b>' . $Horas . "</b> hora e") . ' <b>' . $Minutos . ($Minutos != 1 ? '</b> minutos':'</b> minuto');

        $MaxPlayDate = date("Y-m-d H:i:s", strtotime("+ $Horas hours $Minutos minutes", strtotime($student_class_play)));
        $ReleaseUnlock = strtotime($MaxPlayDate);
        $ModuleUnlocked = ($ReleaseUnlock <= time() ? true : ($student_class_check ? true : false));
        $ModuleUnlockDate = date("d/m/Y \à\s H\hi", strtotime($MaxPlayDate));
    else:
        $dateIn = strtotime($course_timer_datein);
        $dateOut = strtotime($course_timer_dateout);
        $dateNow = strtotime(date('Y-m-d H:i:s'));
        $SimulTime = date('d/m/Y \à\s H:i \h', strtotime($course_timer_dateout));
        $ModuleUnlocked = true;

        if ($dateNow < $dateIn):
            $_SESSION['trigger_controll'] = ["red", "Simulado bloqueado", 'Seu simulado estará disponível a partir de ' . date('d/m/Y \à\s H:i', strtotime($course_timer_datein)) . ". E o acesso irá finalizar em " . date('d/m/Y \à\s H:i', strtotime($course_timer_dateout))];
            header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/detalhes&s=" . $course_name);
            exit;
        elseif ($dateNow < $dateOut):
            $ModuleUnlocked = false;
            $dateDescr = "Disponível até " . date('d.m.Y \à\s H:i', strtotime($course_timer_dateout));
        else:
            $_SESSION['trigger_controll'] = ["red", "Simulado bloqueado", 'Desculpe mas a disponibilidade deste simulado encerrou dia ' . date('d/m/Y \à\s H:i', strtotime($course_timer_dateout))];
            header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/detalhes&s=" . $course_name);
            exit;
        endif;
    endif;

    if (!empty($student_class_play)): 
        if (!$ModuleUnlocked && $_SESSION['userLogin']['user_level'] < 6): ?>
            <div class="kt-portlet__body">
                <div class="row">
                    <div class="col-md-8">
                        <h3 class="kt-font-dark">Questões do Simulado</h3>
                        <div class='questions j_questions'>
                            <?php
                            $Count=1;
                            $Read->ExeRead(DB_SIMUL_QUEST, "WHERE simulated_id = :id AND ques_title IS NOT NULL AND ques_desc IS NOT NULL ORDER BY ques_id ASC", "id={$course_id}");
                            if ($Read->getResult()):
                                foreach ($Read->getResult() as $Quest):
                                    $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$Quest['ques_id']}");
                                    if ($Read->getResult()):
                                        extract($Quest);
                                        $ThisOptions = $Read->getResult();

                                        // VERIFICA SE ALGUMA OPÇÃO FOI MARCADA COMO CORRETA
                                        $Visible = false;
                                        $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$Quest['ques_id']}");
                                        if ($Read->getResult()):
                                            foreach ($Read->getResult() as $Option):
                                                if ($Option['opt_correct_answer'] == 1):
                                                    $Visible = true;
                                                endif;
                                            endforeach;
                                        endif; 

                                        if ($Visible): ?>
                                            <div class="proof mb-4 mt-4" id="q-<?= $ques_id ?>">
                                                <div class="proof-number pr-4"><b><?= $Count ?></b> Questão #<?= str_pad($ques_id, 4, '0', STR_PAD_LEFT) ?></div>
                                                <div class="proof-question <?= $Result ? ($Result['res_status'] == 1 ? 'winner':'lose') : '' ?> j_result p-4">
                                                    <h1 class="title"><?= $ques_title ?></h1>
                                                    <p><b>Assuntos</b>: <?= $Quest['ques_subjects'] ?></p>
                                                    <div class="description"><?= $ques_desc ?></div>

                                                    <!-- GALERIA -->
                                                    <?php
                                                    $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE question_id = :id", "id={$Quest['ques_id']}");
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
                                                    endif; ?>
                                                                            
                                                    <form action="" method="post" enctype="multipart/form-data">
                                                        <input type="hidden" name="callback" value="rr_Simulated"/>
                                                        <input type="hidden" name="question" value="<?= $ques_id ?>"/>

                                                        <ul class="options p-0">
                                                            <?php
                                                            $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$ques_id}");
                                                            if (!$Read->getResult()):
                                                                echo Erro("Adicione as opções à essa questão!", E_USER_NOTICE);
                                                            else:
                                                                $C=1;
                                                                $Options = range('A', 'Z');
                                                                foreach ($Read->getResult() as $Opt):
                                                                    $Option = $Options[($C - 1)];

                                                                    $Read->ExeRead(DB_SIMUL_PROOF, "WHERE student_class_id = :cl AND proof_question = :ques AND proof_option = :opt", "cl={$student_class_id}&ques={$ques_id}&opt={$Opt['opt_id']}");
                                                                    $Checked = $Read->getResult() ? true : false;

                                                                    echo ''
                                                                    . "<li class='row mb-4 d-flex align-items-center " .($Checked ? 'checked' : ''). "'>"
                                                                        . "<div class='col-auto'>"
                                                                            . "<input id='q{$ques_id}-{$Option}' type='radio' name='response' value='{$Opt['opt_id']}'>"
                                                                            . "<label for='q{$ques_id}-{$Option}' class='checkme'>{$Option}</label>"
                                                                        . "</div>"
                                                                        . "<div class='col'>"
                                                                            . "<div class='question'>{$Opt['opt_content']}</div>"
                                                                        . "</div>"

                                                                        // $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE opt_id = :id", "id={$Option['opt_id']}");
                                                                        // if ($Read->getResult()):
                                                                        //     echo "<ul class='option--images'>";
                                                                        //     foreach ($Read->getResult() as $Thumb):
                                                                        //         $ThisImage = "./uploads/{$Thumb['image']}";
                                                                        //         if ($ThisImage && file_exists($ThisImage) && !is_dir($ThisImage)):
                                                                        //             echo "<li><a rel='shadowbox[img{$Thumb['id']}]' href='".BASE."/uploads/{$Thumb['image']}'>"
                                                                        //                 . "<img src='" .BASE. "/tim.php?src=uploads/{$Thumb['image']}&w=300&h=160'>"
                                                                        //                 . "<span>{$Thumb['description']}</span>"
                                                                        //             . "</a></li>";
                                                                        //         endif;
                                                                        //     endforeach;
                                                                        //     echo "</ul>";
                                                                        // endif;
                                                                    . "</li>";
                                                                    $C++;
                                                                endforeach;
                                                            endif; ?>
                                                        </ul>
                                                        <?= (($course_type != 2) ? "<div class='question--weight'>" .(quesWeight($Quest['ques_weight'])). "</div>" : '')  ?>
                                                    </form>
                                                </div>
                                            </div>
                                        <?php
                                        endif;
                                        // echo ''
                                        // . "<div class='question d-none' id='q{$Quest['ques_id']}'>"
                                        //     . "<span class='number'>{$C}</span>"
                                        //     . "<h1 class='question--title'>{$Quest['ques_title']}</h1>"
                                        //     . "<div class='question--description'>"
                                        //         . "<p><b>Assuntos</b>: {$Quest['ques_subjects']}</p>"
                                        //     . "</div>"
                                        //     . "<div class='question--description'>{$Quest['ques_desc']}</div>";
                                            
                                        //     $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE question_id = :id", "id={$Quest['ques_id']}");
                                        //     if ($Read->getResult()):
                                        //         echo "<ul class='question--images'>";
                                        //         foreach ($Read->getResult() as $Thumb):
                                        //             $ThisImage = "./uploads/{$Thumb['image']}";
                                        //             if ($ThisImage && file_exists($ThisImage) && !is_dir($ThisImage)):
                                        //                 echo "<li><a rel='shadowbox[img{$Thumb['id']}]' href='".BASE."/uploads/{$Thumb['image']}'>"
                                        //                     . "<img src='" .BASE. "/tim.php?src=uploads/{$Thumb['image']}&w=300&h=160'>"
                                        //                     . "<span>{$Thumb['description']}</span>"
                                        //                 . "</a></li>";
                                        //             endif;
                                        //         endforeach;
                                        //         echo "</ul>";
                                        //     endif;
                                                
                                        //     echo "<ul class='question--options'>";
                                        //     foreach ($ThisOptions as $Option):
                                        //         $Read->ExeRead(DB_SIMUL_PROOF, "WHERE student_class_id = :cl AND proof_question = :ques AND proof_option = :opt", "cl={$student_class_id}&ques={$Quest['ques_id']}&opt={$Option['opt_id']}");
                                        //         $Checked = $Read->getResult() ? true : false;
                                        //         echo ''
                                        //         . "<li class='option'>"
                                        //             . "<input id='o-{$Option['opt_id']}' type='radio' name='ques_{$Quest['ques_id']}' class='j_option' value='{$Quest['ques_id']}-{$Option['opt_id']}' " .($Checked ? 'checked':''). "/>"
                                        //             . "<label for='o-{$Option['opt_id']}' class='option-label " .($Checked ? 'checked':''). "'></label>{$Option['opt_content']}";

                                        //             $Read->ExeRead(DB_SIMUL_QUEST_GALLERY, "WHERE opt_id = :id", "id={$Option['opt_id']}");
                                        //             if ($Read->getResult()):
                                        //                 echo "<ul class='option--images'>";
                                        //                 foreach ($Read->getResult() as $Thumb):
                                        //                     $ThisImage = "./uploads/{$Thumb['image']}";
                                        //                     if ($ThisImage && file_exists($ThisImage) && !is_dir($ThisImage)):
                                        //                         echo "<li><a rel='shadowbox[img{$Thumb['id']}]' href='".BASE."/uploads/{$Thumb['image']}'>"
                                        //                             . "<img src='" .BASE. "/tim.php?src=uploads/{$Thumb['image']}&w=300&h=160'>"
                                        //                             . "<span>{$Thumb['description']}</span>"
                                        //                         . "</a></li>";
                                        //                     endif;
                                        //                 endforeach;
                                        //                 echo "</ul>";
                                        //             endif;

                                        //         echo "</li>";
                                        //     endforeach;
                                        //     echo "</ul>"
                                        //     . (($course_type != 2) ? "<div class='question--weight'>" .(quesWeight($Quest['ques_weight'])). "</div>" : '')
                                        // . "</div>"; 
                                        $Count++;
                                    endif; 
                                endforeach;
                            endif; ?>
                            <div class='finalize mt-4 mb-5 text-right'> 
                                <button class="btn btn-primary btn-lg btn-bold j_swal_action" callback="rr_Simulated" callback_action="simulatedEnd" data-confirm-text="Finalizar Simulado" data-confirm-message="Ao confirmar essa ação, o seu tempo e as questões marcadas serão contabilizadas!<br/><br/>Lembre-se de revisar as questões!<br/><b>Confirmar Ação ?<b/>"><i class="flaticon2-check-mark"></i> FINALIZAR SIMULADO</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="kt-portlet kt-iconbox kt-iconbox--primary kt-iconbox--animate-slow box-timer">
                            <div class="kt-portlet__body pb-0">
                                <div class="kt-iconbox__body">
                                    <div class="kt-iconbox__icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"/>
                                                <path d="M12,22 C7.02943725,22 3,17.9705627 3,13 C3,8.02943725 7.02943725,4 12,4 C16.9705627,4 21,8.02943725 21,13 C21,17.9705627 16.9705627,22 12,22 Z" fill="#000000" opacity="0.3"/>
                                                <path d="M11.9630156,7.5 L12.0475062,7.5 C12.3043819,7.5 12.5194647,7.69464724 12.5450248,7.95024814 L13,12.5 L16.2480695,14.3560397 C16.403857,14.4450611 16.5,14.6107328 16.5,14.7901613 L16.5,15 C16.5,15.2109164 16.3290185,15.3818979 16.1181021,15.3818979 C16.0841582,15.3818979 16.0503659,15.3773725 16.0176181,15.3684413 L11.3986612,14.1087258 C11.1672824,14.0456225 11.0132986,13.8271186 11.0316926,13.5879956 L11.4644883,7.96165175 C11.4845267,7.70115317 11.7017474,7.5 11.9630156,7.5 Z" fill="#000000"/>
                                            </g>
                                        </svg>
                                    </div>
                                    <div class="kt-iconbox__desc">
                                        <div class="kt-iconbox__content">
                                            <?php if ($course_timer_type == 1): ?>
                                                <h3 class="kt-iconbox__title">
                                                    Tempo Restante
                                                </h3>
                                                <p class='j_fullCount side_timer' data-timeleft='<?= !empty($student_class_play) ? date("Y-m-d H:i:s", strtotime("+{$course_timer} minutes", strtotime($student_class_play))) : date("Y-m-d H:i:s", strtotime("+{$course_timer} minutes")) ?>'></p>
                                                <h3 class="kt-iconbox__title mt-4">
                                                    Tempo Máximo
                                                </h3>
                                                <div class="kt-iconbox__content">
                                                    <p><?= $SimulTime ?></p>
                                                </div>
                                            <?php else: ?>
                                                <h3 class="kt-iconbox__title">
                                                    Tempo Restante
                                                </h3>
                                                <p class='j_fullCount side_timer' data-timeleft='<?= date("Y-m-d H:i:s", strtotime($course_timer_dateout)) ?>'></p>
                                                <h3 class="kt-iconbox__title mt-4">
                                                    Disponível até
                                                </h3>
                                                <div class="kt-iconbox__content">
                                                    <p><?= $SimulTime ?></p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center">
                            <?php 
                            if (!empty($course_pdf) && file_exists('../uploads/' . $course_pdf) && !is_dir('../uploads/' . $course_pdf)):
                                echo "<a class='btn btn-primary btn-bold' href='" .BASE . "/download.php?f={$course_id}' target='_blank'><i class='flaticon2-download-2'></i> DOWNLOAD DO MATERIAL DE APOIO</a>";
                            endif; ?>
                        </div>
                    </div>
                </div>
            </div> 
        <?php 
        elseif ($ModuleUnlocked): 
            if (!$student_class_check):
                if ($StartProff):
                    $ClassData['student_class_check'] = 1;
                    $Update->ExeUpdate(DB_SIMUL_CLASSES, $ClassData, "WHERE student_class_id = :id", "id={$Class}");
                    unset($_SESSION['student_course'],  $_SESSION['student_enrollment_id'],  $_SESSION['student_class'],  $_SESSION['student_task']);
                else:
                    $_SESSION['trigger_controll'] = ["red", "Acesso expirado", "Seu acesso a este simulado expirou!"];
                    header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/detalhes&s={$SimulName}");
                endif;
            endif;
        endif;
    endif; ?>
</div>
