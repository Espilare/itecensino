<?php
if (empty($Read)): $Read = new Read; endif;
if (empty($Create)): $Create = new Create; endif;
if (empty($Update)): $Update = new Update; endif;
if (empty($Ranking)): $Ranking = new Rank; endif;
$user_id = $_SESSION['userLogin']['user_id'];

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

//VALIDATE CHARGEBACK
$Read->ExeRead(DB_EAD_ORDERS, "WHERE user_id = :user AND order_status = :status", "user={$user_id}&status=chargeback");
if ($Read->getResult()):
    header("Location: dashboard.php?wc=cursos/home");
    exit;
endif;

// GET COURSE NAME BY URL
$ProofID = filter_input(INPUT_GET, 'p', FILTER_DEFAULT);
if (!$ProofID):
    $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} houve um erro", "Não foi possível identificar o simulado que você tentou acessar"];
    header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/home");
    exit;
else:
    $Read->FullRead("SELECT "
        . "p.*, "
        . "c.student_class_id, en.course_id AS course "
        . "FROM " . DB_SIMUL_CLASSES . " c "
        . "INNER JOIN " . DB_SIMUL_PROOFS . " p ON p.pr_id = p.pr_id "
        . "INNER JOIN " . DB_EAD_ENROLLMENTS . " en ON en.enrollment_id = c.enrollment_id "
        . "WHERE student_class_id = :proof GROUP BY student_class_id", "proof={$ProofID}"
    );

    if ($Read->getResult()):
        $Class = $Read->getResult()[0]['student_class_id'];
        $course_id = $Read->getResult()[0]['course'];
        $pr_name = $Read->getResult()[0]['pr_name'];
        $pr_title = $Read->getResult()[0]['pr_title'];
        $pr_attempts = $Read->getResult()[0]['pr_attempts'];
        $pr_timer_type = $Read->getResult()[0]['pr_timer_type'];
        $pr_timer = $Read->getResult()[0]['pr_timer'];
        $pr_timer_datein = $Read->getResult()[0]['pr_timer_datein'];
        $pr_timer_dateout = $Read->getResult()[0]['pr_timer_dateout'];
        $pr_id = $Read->getResult()[0]['pr_id'];
    else:
        $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} houve um erro", "Não foi possível identificar o simulado que você tentou acessar"];
        header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/home");
        exit;
    endif;
endif;

//VALID ENROLLMENT
$Read->ExeRead(DB_EAD_ENROLLMENTS, "WHERE course_id = :course AND user_id = :user", "course={$course_id}&user={$user_id}");
if (!$Read->getResult()):
    $_SESSION['trigger_controll'] = ["danger", "Acesso negado!", "Você tentou acessar uma prova de um curso {$course_title} mas não é aluno dele"];
    header("Location: dashboard.php?wc=cursos/home");
    exit;
else:
    extract($Read->getResult()[0]);
    $_SESSION['student_enrollment_id'] = ($_SESSION['userLogin']['user_level'] < 6 ? $enrollment_id : null);

    //ENROLLMENT EXPIRED
    if (!empty($enrollment_bonus)):
        $Read->LinkResult(DB_EAD_ENROLLMENTS, "enrollment_id", $enrollment_bonus, 'enrollment_end');
        if (!empty($Read->getResult()) && !empty($Read->getResult()[0]['enrollment_end']) && time() >= strtotime($Read->getResult()[0]['enrollment_end'])):
            $_SESSION['trigger_controll'] = ["danger", "Oppsss, bônus bloqueado", "Oops {$user_name}, para acessar a prova de um bônus o curso que liberou o mesmo não pode estar expirado"];
            header("Location: dashboard.php?wc=cursos/home");
            exit;
        endif;
    elseif (!empty($enrollment_end) && time() >= strtotime($enrollment_end)):
        $_SESSION['trigger_controll'] = ["danger", "Oppsss, acesso bloqueado", "Oops {$user_name}, sua assinatura ao curso {$course_title} expirou dia " . date("d/m/y \a\s H\hi", strtotime($enrollment_end)) . ". Por isso você não pode acessar provas"];
        header("Location: dashboard.php?wc=cursos/home");
        exit;
    endif;
endif;

$Read->FullRead("SELECT "
    . "c.*, p.*, "
    . "cs.course_title, cs.course_name, cs.course_cover, md.module_title, md.module_release, md.module_release_date "
    . "FROM " . DB_SIMUL_CLASSES . " c "
    . "INNER JOIN " . DB_SIMUL_PROOFS . " p ON p.pr_id = c.pr_id "
    . "LEFT JOIN " . DB_EAD_MODULES . " md ON md.module_id = p.module_id "
    . "LEFT JOIN " . DB_EAD_COURSES . " cs ON cs.course_id = p.course_id "
    . "WHERE c.student_class_id = :cs", "cs={$Class}"
);
extract($Read->getResult()[0]);

require '_sis/cursos/files/autoload.inc.php';
?>


<div class="kt-subheader kt-grid__item" id="kt_subheader">
    <div class="kt-container kt-container--fluid ">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                <a href="dashboard.php?wc=cursos/home">Meus Cursos</a>
            </h3>
            <span class="kt-subheader__separator kt-subheader__separator--v d-none d-sm-inline-block"></span>
            <div class="kt-subheader__group" id="kt_subheader_search">
                <span class="kt-subheader__desc" id="kt_subheader_total">
                    <a href="dashboard.php?wc=cursos/provas&c=<?= $course_name ?>"><?= $course_title ?></a>
                </span>
            </div>
            <span class="kt-subheader__separator kt-subheader__separator--v d-none d-sm-inline-block"></span>
            <div class="kt-subheader__group" id="kt_subheader_search">
                <span class="kt-subheader__desc" id="kt_subheader_total">
                    Correção de Prova #<?= (str_pad($student_class_id, 4, 0, STR_PAD_LEFT)) ?>
                </span>
            </div>
        </div>
        <div class='d-flex align-items-center'>
            <a href="dashboard.php?wc=cursos/provas&c=<?= $course_name ?>" class="btn btn-primary"><i
                        class="flaticon2-left-arrow"></i> <b>Voltar às Provas</b></a>
        </div>
    </div>
</div>

<div class="kt-container kt-container--fluid  kt-grid__item kt-grid__item--fluid pg-detalhes">
    <?php
    // CONTROLE DE ACESSO
    if ($pr_timer_type == 1):
        $Horas = floor($pr_timer / 60);
        $Minutos = $pr_timer % 60;
        $ProofTime = ($Horas != 1 ? ($Horas > 1 ? '<b>' . $Horas . "</b> horas e" : '') : '<b>' . $Horas . "</b> hora e") . ' <b>' . $Minutos . ($Minutos != 1 ? '</b> minutos' : '</b> minuto');

        $MaxPlayDate = date("Y-m-d H:i:s", strtotime("+ $Horas hours $Minutos minutes", strtotime($student_class_play)));
        $ReleaseUnlock = strtotime($MaxPlayDate);
        $ModuleUnlocked = ($ReleaseUnlock <= time() ? true : ($student_class_check ? true : false));
        $ModuleUnlockDate = date("d/m/Y \à\s H\hi", strtotime($MaxPlayDate));
    else:
        $dateIn = strtotime($pr_timer_datein);
        $dateOut = strtotime($pr_timer_dateout);
        $dateNow = strtotime(date('Y-m-d H:i:s'));
        $ProofTime = date('d/m/Y \à\s H:i \h', strtotime($pr_timer_dateout));
        $ModuleUnlocked = true;
    endif;

    if (!empty($student_class_play)):
        if (!$ModuleUnlocked && $_SESSION['userLogin']['user_level'] < 6):
            header("Location: " . BASE . "/dashboard.php?wc=cursos/provas&c={$course_name}");
            exit;
        elseif ($pr_timer_type != 1):
            //VERIFICA SE A CORREÇÃO JÁ ESTÁ DISPONÍVEL PARA PROVAS COM DATA LIMITE
            if ($dateNow < $dateOut):
                $ModuleUnlocked = false;
                $_SESSION['trigger_controll'] = ["danger", "Oppsss, acesso bloqueado", "Oops {$user_name}, você tentou acessar uma correção que ainda não está disponível."];
                header("Location: dashboard.php?wc=cursos/provas&c={$course_name}");
                exit;
            endif;
        endif;
        if ($ModuleUnlocked): ?>


            <div class="kt-portlet__body">
                <div class="row">
                    <div class="col-md-8">
                        <h3 class="kt-font-dark"><i class="flaticon-medal"></i> Correção de Prova</h3>
                        <p>Abaixo você acompanha seu desempenho! As questões abaixo possuem observação sobre a resposta
                            correta e você pode analisar suas escolhas</p>
                        <div class="kt-portlet pl-4 pt-4 pr-4 pb-2">
                            <p>
                                <span class="kt-badge kt-badge--success kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold">verde </span>
                                &bull; <span class="kt-font-dark">Cor verde significa que você acertou a questão</span>
                            </p>
                            <p>
                                <span class="kt-badge kt-badge--danger kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold">vermelho </span>
                                &bull; <span
                                        class="kt-font-dark">Cor vermelha significa que você marcou a opção errada</span>
                            </p>
                            <p>
                                <span class="kt-badge  kt-badge--warning kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold">amarelo </span>
                                &bull; <span class="kt-font-dark">Cor amarela são questões que você não respondeu</span>
                            </p>
                            <span><small>Legenda de cores para visualização da correção</small></span>
                        </div>
                        <div class='questions finalize mt-5'>
                            <?php
                            $Count = 1;

                            $Read->ExeRead(DB_SIMUL_QUEST, "WHERE pr_id = :id AND ques_title IS NOT NULL AND ques_desc IS NOT NULL ORDER BY ques_id ASC", "id={$pr_id}");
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

                                        if ($Visible):
                                            // BUSCA O QUE O USUARIO SELECIONOU NO SIMULADO
                                            $Read->ExeRead(DB_SIMUL_PROOF, "WHERE student_class_id = :cl AND proof_question = :ques", "cl={$student_class_id}&ques={$Quest['ques_id']}");
                                            $UserOption = $Read->getResult() ? $Read->getResult()[0] : null;

                                            // VERIFICA SE ACERTOU A QUESTÃO
                                            $C = 1;
                                            $Correct = false;
                                            $Options = range('A', 'Z');
                                            if (!empty($UserOption)):
                                                foreach ($ThisOptions as $GetCorrect):
                                                    $Option = $Options[($C - 1)];
                                                    if ($GetCorrect['opt_correct_answer'] && $UserOption['proof_option'] == $GetCorrect['opt_id']):
                                                        $Correct = true;
                                                    endif;

                                                    if ($GetCorrect['opt_correct_answer'] == 1):
                                                        $CorrAnswer = $GetCorrect;
                                                        $CorrAnswer['option'] = $Option;
                                                    endif;
                                                    $C++;
                                                endforeach;
                                            else:
                                                foreach ($ThisOptions as $GetCorrect):
                                                    $Option = $Options[($C - 1)];
                                                    if ($GetCorrect['opt_correct_answer'] == 1):
                                                        $CorrAnswer = $GetCorrect;
                                                        $CorrAnswer['option'] = $Option;
                                                    endif;
                                                    $C++;
                                                endforeach;
                                            endif; ?>

                                            <div class="proof mb-4 mt-4 <?= (empty($UserOption) ? "yellow" : ($Correct ? 'green' : 'red')) ?>"
                                                 id="q-<?= $ques_id ?>">
                                                <div class="proof-number pr-4"><b><?= $Count ?></b> Questão
                                                    #<?= str_pad($ques_id, 4, '0', STR_PAD_LEFT) ?></div>
                                                <div class="proof-question <?= $Correct ? 'winner' : 'lose' ?> p-4">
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
                                                                echo "<li><a rel='shadowbox[img{$Thumb['id']}]' href='" . BASE . "/uploads/{$Thumb['image']}'>"
                                                                    . "<img src='" . BASE . "/tim.php?src=uploads/{$Thumb['image']}&w=300&h=160'>"
                                                                    . "<span>{$Thumb['description']}</span>"
                                                                    . "</a></li>";
                                                            endif;
                                                        endforeach;
                                                        echo "</ul>";
                                                    endif; ?>

                                                    <ul class="options p-0">
                                                        <?php
                                                        $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$ques_id}");
                                                        if (!$Read->getResult()):
                                                            echo Erro("Adicione as opções à essa questão!", E_USER_NOTICE);
                                                        else:
                                                            $C = 1;
                                                            $Options = range('A', 'Z');
                                                            foreach ($Read->getResult() as $Opt):
                                                                $Option = $Options[($C - 1)];

                                                                $Read->ExeRead(DB_SIMUL_PROOF, "WHERE student_class_id = :cl AND proof_question = :ques AND proof_option = :opt", "cl={$student_class_id}&ques={$ques_id}&opt={$Opt['opt_id']}");
                                                                $Checked = $Read->getResult() ? true : false;

                                                                echo ''
                                                                    . "<li class='row mb-4 d-flex align-items-center " . ($Checked ? 'checked' : '') . "'>"
                                                                    . "<div class='col-auto'>"
                                                                    . "<label class='checkme' style='pointer-events:none'>{$Option}</label>"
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

                                                    <?php
                                                    if ($Correct):
                                                        echo ''
                                                            . "<div class='result winner p-4'>"
                                                            . "<h2><i class='flaticon2-laptop'></i> PARABÉNS VOCÊ ACERTOU</h2>"
                                                            . $ques_obs
                                                            . "</div>";
                                                    elseif (empty($UserOption)):
                                                        echo ''
                                                            . "<div class='result noresponse p-4'>"
                                                            . "<h2>VOCÊ NÃO RESPONDEU</h2>{$ques_obs}"
                                                            . "<span>A resposta correta seria</span>"
                                                            . "<div class='options'>"
                                                            . "<div class='row mb-0 d-flex align-items-center'>"
                                                            . "<div class='col-auto'>"
                                                            . "<label class='checkme'>{$CorrAnswer['option']}</label>"
                                                            . "</div>"
                                                            . "<div class='col pl-0'>"
                                                            . "<div class='question'>{$CorrAnswer['opt_content']}</div>"
                                                            . "</div>"
                                                            . "</div>"
                                                            . "</div>"
                                                            . "</div>";
                                                    else:
                                                        echo ''
                                                            . "<div class='result lose p-4'>"
                                                            . "<h2>VOCÊ ERROU</h2>{$ques_obs}"
                                                            . "<span>Resposta certa</span>"
                                                            . "<div class='options'>"
                                                            . "<div class='row mb-0 d-flex align-items-center'>"
                                                            . "<div class='col-auto'>"
                                                            . "<label class='checkme'>{$CorrAnswer['option']}</label>"
                                                            . "</div>"
                                                            . "<div class='col pl-0'>"
                                                            . "<div class='question'>{$CorrAnswer['opt_content']}</div>"
                                                            . "</div>"
                                                            . "</div>"
                                                            . "</div>"
                                                            . "</div>";
                                                    endif; ?>

                                                    <?= (($pr_type != 2) ? "<div class='question--weight'>" . (quesWeight($Quest['ques_weight'])) . "</div>" : '') ?>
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
                                        //     . (($pr_type != 2) ? "<div class='question--weight'>" .(quesWeight($Quest['ques_weight'])). "</div>" : '')
                                        // . "</div>";
                                        $Count++;
                                    endif;
                                endforeach;
                            endif; ?>

                        </div>
                    </div>
                    <div class="col-md-4 proof-sidebar">
                        <?php
                        // GET COVER
                        $course_cover = (file_exists("../uploads/{$course_cover}") && !is_dir("../uploads/{$course_cover}") ? "uploads/{$course_cover}" : 'admin/_img/no_image.jpg');

                        // GET NOTE
                        $Note = $Ranking->getNote($student_class_id, $_SESSION['userLogin']['user_id'], 'proof'); ?>

                        <img src='<?= BASE . "/{$course_cover}" ?>' class="w-100"/>
                        <div class="kt-portlet kt-iconbox kt-iconbox--primary side-note <?= empty($pr_minimum_average) ? 'kt-bg-primary' : (($Note >= $pr_minimum_average) ? 'kt-bg-success' : 'kt-bg-danger') ?>">
                            <div class="kt-portlet__body text-center pb-0">
                                <p>SUA NOTA</p>
                                <div class="note">
                                    <?php
                                    if (isset($Note)):
                                        echo "<span>{$Note}</span>";
                                    else:
                                        echo '<span>--</span>';
                                    endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="kt-portlet kt-iconbox kt-iconbox--primary side-time">
                            <div class="kt-portlet__body text-center">
                                <?php if ($student_class_check): ?>
                                    <p class="title">Seu tempo total de realização</p>
                                    <p>
                                        <?php
                                        $dataFuturo = date("Y-m-d H:i:s", strtotime($student_class_stop));
                                        $dataAtual = date("Y-m-d H:i:s", strtotime($student_class_play));

                                        $date_time = new DateTime($dataAtual);
                                        $diff = $date_time->diff(new DateTime($dataFuturo));
                                        echo $diff->format('%H : %I : %S') ?>
                                    </p>
                                    <p class="title"><?= $pr_timer_type == 1 ? 'Tempo máximo disponibilizado' : 'Data limite' ?></p>
                                    <p><?= $ProofTime ?></p>
                                    <p class="title">Início da prova</p>
                                    <p><?= date("d/m/Y \à\s H\h i\m s\s", strtotime($student_class_play)) ?></p>
                                    <p class="title">Término da Prova</p>
                                    <p><?= date("d/m/Y \à\s H\h i\m s\s", strtotime($student_class_stop)) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif;
    endif; ?>
</div>
