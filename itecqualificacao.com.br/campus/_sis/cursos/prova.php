<?php
if (empty($Read)): $Read = new Read; endif;
if (empty($Create)): $Create = new Create; endif;
if (empty($Update)): $Update = new Update; endif;
if (empty($Ranking)): $Ranking = new Rank; endif;

//GET STUDENT
$user_id = $_SESSION['userLogin']['user_id'];
if (!empty($_SESSION['userLogin'])):
    $Read->ExeRead(DB_USERS, "WHERE user_id = :user", "user={$_SESSION['userLogin']['user_id']}");
    if (!$Read->getResult()):
        unset($_SESSION['userLogin']);
        header("Location: dashboard.php?wc=home");
        exit;
    else:
        $Student = $Read->getResult()[0];
        extract($Student);
        $UpdateStudentAcess = ['user_lastaccess' => date('Y-m-d H:i:s'), 'user_login' => time()];
        $Update->ExeUpdate(DB_USERS, $UpdateStudentAcess, "WHERE user_id = :user", "user={$user_id}");
    endif;
else:
    header("Location: dashboard.php?wc=home");
    exit;
endif;

//VALIDATE CHARGEBACK
$Read->ExeRead(DB_EAD_ORDERS, "WHERE user_id = :user AND order_status = :status", "user={$user_id}&status=chargeback");
if ($Read->getResult()):
    header("Location: dashboard.php?wc=cursos/home");
    exit;
endif;

// GET COURSE NAME BY SESSION
$CourseName = filter_input(INPUT_GET, 'c', FILTER_DEFAULT);
$StartProff = filter_input(INPUT_GET, 'init', FILTER_VALIDATE_BOOLEAN);
$ProffID = filter_input(INPUT_GET, 'p', FILTER_DEFAULT);

if (!empty($ProffID)):
    $Read->FullRead("SELECT cl.* FROM " . DB_SIMUL_CLASSES . " cl WHERE pr_id = :cs AND user_id = :us AND student_class_play IS NOT NULL ORDER BY student_class_play ASC", "cs={$ProffID}&us={$_SESSION['userLogin']['user_id']}");
    if (!$Read->getResult()):
        $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} houve um erro", "Não foi possível identificar a prova que você tentou acessar"];
        header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
        exit;
    else:
        unset($_SESSION['student_course']);
        $_SESSION['student_proof'] = $ProffID;
        $_SESSION['student_class'] = $Read->getResult()[0]['student_class_id'];
        header("Location: dashboard.php?wc=cursos/prova&c={$CourseName}");
        exit;
    endif;
endif;

//VERIFY PROOFS
if (!SIMULATED_ENABLE_PROOFS):
    $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} houve um erro", "A página que tentou acessar não está acessível no momento!"];
    header("Location: dashboard.php?wc=cursos/grade&c={$CourseName}");
    exit;
endif;

if (empty($CourseName)):
    $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} houve um erro", "Não foi possível identificar a prova que você tentou acessar"];
    header("Location: dashboard.php?wc=cursos/home");
    exit;
elseif (!empty($_SESSION['student_proof'])):

    // BLOQUEIO POR TENTATIVAS
    $Read->FullRead("SELECT cl.* FROM " . DB_SIMUL_CLASSES . " cl WHERE pr_id = :cs AND user_id = :us AND student_class_play IS NOT NULL ORDER BY student_class_play ASC", "cs={$_SESSION['student_proof']}&us={$_SESSION['userLogin']['user_id']}");
    $AllAttemps = $Read->getRowCount();
    if (!empty($pr_attempts) && $pr_attempts >= 1 && ($AllAttemps >= $pr_attempts)):
        $_SESSION['trigger_controll'] = ["red", "Prova bloqueada", 'Você atingiu o máximo de tentativas para esta prova'];
        header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
        exit;
    endif;

    $Read->FullRead("SELECT * FROM " . DB_SIMUL_PROOFS . " WHERE pr_id = :pr", "pr={$_SESSION['student_proof']}");
    if ($Read->getResult()):
        $course_id = $Read->getResult()[0]['course_id'];
        $module_id = $Read->getResult()[0]['module_id'];
        $pr_name = $Read->getResult()[0]['pr_name'];
        $pr_title = $Read->getResult()[0]['pr_title'];
        $pr_attempts = $Read->getResult()[0]['pr_attempts'];
        $pr_timer_type = $Read->getResult()[0]['pr_timer_type'];
        $pr_timer = $Read->getResult()[0]['pr_timer'];
        $pr_timer_datein = $Read->getResult()[0]['pr_timer_datein'];
        $pr_timer_dateout = $Read->getResult()[0]['pr_timer_dateout'];
        $pr_id = $_SESSION['student_proof'];
    else:
        unset($_SESSION['student_proof']);
        $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} houve um erro", "Não foi possível identificar a prova que você tentou acessar"];
        header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
        exit;
    endif;
else:
    $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} houve um erro", "Não foi possível identificar a prova que você tentou acessar"];
    header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
    exit;
endif;

// VALID EAD ENROLLMENT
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

// PROOF VARS
$Read->FullRead("SELECT student_class_id FROM " . DB_SIMUL_CLASSES . " WHERE pr_id = :cs AND user_id = :us AND student_class_check IS NULL", "cs={$pr_id}&us={$user_id}");
if ($Read->getResult()):
    $Class = $Read->getResult()[0]['student_class_id'];
else:
    // CONTROLE DE ACESSO À PROVA
    if ($pr_timer_type == 1):
        $Horas = floor($pr_timer / 60);
        $Minutos = $pr_timer % 60;
        $ProofTime = ($Horas != 1 ? ($Horas > 1 ? '<b>' . $Horas . "</b> horas e" : ''): '<b>' . $Horas . "</b> hora e") . ' <b>' . $Minutos . ($Minutos != 1 ? '</b> minutos':'</b> minuto');

        $MaxPlayDate = date("Y-m-d H:i:s", strtotime("+ $Horas hours $Minutos minutes"));
        $ReleaseUnlock = strtotime($MaxPlayDate);
        $ModuleUnlocked = ($ReleaseUnlock <= time() ? true : false);
    else:
        $dateIn = strtotime($pr_timer_datein);
        $dateOut = strtotime($pr_timer_dateout);
        $dateNow = strtotime(date('Y-m-d H:i:s'));
        $ProofTime = date('d/m/Y \à\s H:i \h', strtotime($pr_timer_dateout));
        $ModuleUnlocked = true;

        if ($dateNow < $dateIn):
            $_SESSION['trigger_controll'] = ["danger", "Prova bloqueada", 'Sua prova estará disponível a partir de ' . date('d/m/Y \à\s H:i', strtotime($pr_timer_datein)) . ". E o acesso irá finalizar em " . date('d/m/Y \à\s H:i', strtotime($pr_timer_dateout))];
            header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
            exit;
        elseif ($dateNow < $dateOut):
            $ModuleUnlocked = false;
            $dateDescr = "Disponível até " . date('d.m.Y \à\s H:i', strtotime($pr_timer_dateout));
        else:
            $_SESSION['trigger_controll'] = ["danger", "Prova inacessível", 'Desculpe mas a disponibilidade desta prova encerrou dia ' . date('d/m/Y \à\s H:i', strtotime($pr_timer_dateout))];
            header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
            exit;
        endif;
    endif;

    //VALID MODULE
    if (!empty($module_id)):
        $Read->ExeRead(DB_EAD_MODULES, "WHERE course_id = :cs AND module_id = :mod", "cs={$course_id}&mod={$module_id}");
        if (!$Read->getResult()):
            $_SESSION['trigger_controll'] = ['warning', "Oppsss, erro ao acessar", "Desculpe {$user_name}, mas não foi possível identificar o módulo da prova!"];
            header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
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
            if ($ClassesPendent > 0 && SIMULATED_PROOFS_EAD_BLOCK_TASKS):
                if ($_SESSION['userLogin']['user_level'] <= 5):
                    $_SESSION['trigger_controll'] = ['danger', "PROVA BLOQUEADA", ($ClassesPendent == 1 ? "Existe <b>{$ClassesPendent} aula pendente":"Existem <b>{$ClassesPendent} aulas pendentes"). "</b> no módulo <b>{$Read->getResult()[0]['module_title']}</b> {$user_name}! Para poder realizar essa prova você precisa antes concluir as aulas, e fazer a prova do módulo que está em aberto!"];
                    header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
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

            if (!$ModuleUnlocked && $_SESSION['userLogin']['user_level'] < 6):
                $_SESSION['trigger_controll'] = ['danger', "PROVA NÃO DISPONÍVEL", "{$user_name}, antes de fazer a prova do módulo <b>{$module_title}</b> é preciso assistir e concluir todas as aulas! Acesse o módulo a partir do dia " . date("d/m/y \à\s H\hi", strtotime($module_release_date . "+{$module_release}days")) . ", assista todas as aulas e depois volte aqui para fazer a prova!"];
                header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
                exit;
            endif;

            // BLOQUEIO CASO PROVA ANTERIOR NAO TENHA SIDO FEITA OU NAO ATINGIU MEDIA
//            if (!empty($module_id)):
//                $Read->FullRead("SELECT m.module_id, m.module_title FROM " . DB_EAD_MODULES . " m WHERE m.course_id = :cs AND m.module_order < :ord", "cs={$course_id}&ord={$module_order}");
//                if (!$Read->getResult()):
                    // SIGNIFICA QUE NAO TEM MODULOS ANTERIORES
//                else:
//                    $PrevModule = $Read->getResult()[0];
//                    $Read->FullRead("SELECT "
//                        . "p.pr_id, p.pr_minimum_average "
//                        . "FROM " . DB_SIMUL_PROOFS . " p "
//                        . "INNER JOIN " . DB_SIMUL_CLASSES . " cl ON cl.pr_id = p.pr_id "
//                        . "WHERE p.course_id = :cs AND p.module_id = :mod", "cs={$course_id}&mod={$PrevModule['module_id']}"
//                    );
//
//                    if (!$Read->getResult()):
//                        $_SESSION['trigger_controll'] = ['danger', "PROVA NÃO DISPONÍVEL", "{$user_name}, antes de fazer esta prova você deve obrigatoriamente fazer a prova do módulo anterior!"];
//                        header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
//                        exit;
//                    else:
//                        if (empty($Ranking)):
//                            $Ranking = new Rank();
//                        endif;
//                        $BestNote = $Ranking->getBestNote($Read->getResult()[0]['pr_id'], $_SESSION['userLogin']['user_id'], 'proof');
//
//                        if (SIMULATED_PROOFS_EAD_BLOCK && ($BestNote < (int) $Read->getResult()[0]['pr_minimum_average'])):
//                            $_SESSION['trigger_controll'] = ['red', "PROVA BLOQUEADA", "{$user_name}, infelizmente não será possível realizar esta prova pois, na prova do módulo anterior <b>{$PrevModule['module_title']}</b> sua nota foi de <b>{$BestNote} pontos</b>, ficando abaixo da média de {$Read->getResult()[0]['simulated_minimum_average']} pontos exigidos!<br/><br/> Para progredir e emitir o certificado você deve obter ao menos as médias mínimas impostas nas provas! Solicite mais detalhes à nossa equipe caso precise de mais tentativas ou re-fazer a prova anterior!"];
//                            header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
//                            exit;
//                        endif;
//                    endif;
//                endif;
//            endif;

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
            if ($ClassesPendent > 0 && SIMULATED_PROOFS_EAD_BLOCK_TASKS):
                if ($_SESSION['userLogin']['user_level'] <= 5):
                    $_SESSION['trigger_controll'] = ['red', "PROVA BLOQUEADA!", ($ClassesPendent == 1 ? "Existe <b>{$ClassesPendent} aula pendente":"Existem <b>{$ClassesPendent} aulas pendentes"). "</b> neste módulo {$user_name}! Para poder realizar essa prova você precisa antes concluir as aulas em aberto!"];
                    header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
                    exit;
                endif;
            endif;
        endif;
    else:
        // PROVA GERAL
        $Read->FullRead("SELECT m.module_id, m.module_title FROM " . DB_EAD_MODULES . " m WHERE m.course_id = :cs", "cs={$course_id}");
        foreach ($Read->getResult() as $Mod):

            $Read->FullRead("SELECT "
                . "p.pr_id, p.pr_minimum_average "
                . "FROM " . DB_SIMUL_PROOFS . " p "
                . "INNER JOIN " . DB_SIMUL_CLASSES . " cl ON cl.pr_id = p.pr_id "
                . "WHERE p.course_id = :cs AND p.module_id = :mod", "cs={$course_id}&mod={$Mod['module_id']}"
            );

            if (!$Read->getResult()):
                $Read->FullRead("SELECT pr_id FROM " . DB_SIMUL_PROOFS . " WHERE course_id = :cs AND module_id = :mod", "cs={$course_id}&mod={$Mod['module_id']}");
                if ($Read->getResult()):
                    $_SESSION['trigger_controll'] = ['red', "PROVA NÃO DISPONÍVEL", "{$user_name}, essa é uma prova geral que envolve o assunto de todos os módulos do curso! Isso significa que antes de fazer esta prova você deve obrigatoriamente fazer todas as provas deste curso e tirar a média mínima!"];
                    header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
                    exit;
                endif;
            else:
                if (empty($Ranking)):
                    $Ranking = new Rank();
                endif;
                $BestNote = $Ranking->getBestNote($Read->getResult()[0]['pr_id'], $_SESSION['userLogin']['user_id'], 'proof');

                if ($BestNote):
                    if (SIMULATED_PROOFS_EAD_BLOCK && ($BestNote < (int) $Read->getResult()[0]['pr_minimum_average'])):
                        $_SESSION['trigger_controll'] = ['red', "PROVA BLOQUEADA", "{$user_name}, infelizmente não será possível realizar a prova geral do curso pois, na prova do módulo <b>{$Mod['module_title']}</b> sua nota foi de <b>{$BestNote} pontos</b>, ficando abaixo da média de {$Read->getResult()[0]['simulated_minimum_average']} pontos exigidos!<br/><br/> Para progredir e emitir o certificado você deve obter ao menos as médias mínimas impostas nas provas! Solicite mais detalhes à nossa equipe caso precise de mais tentativas ou re-fazer a prova anterior!"];
                        header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
                        exit;
                    endif;
                endif;
            endif;
        endforeach;
    endif;

    if ($StartProff):
        $ClassData = [
            'pr_id' => $pr_id,
            'user_id' => $user_id,
            'enrollment_id' => $_SESSION['student_enrollment_id'],
            'student_class_play' => date("Y-m-d H:i:s"),
            'student_class_views' => 1
        ];
        $Create->ExeCreate(DB_SIMUL_CLASSES, $ClassData);
        $Class = $Create->getResult();
    else:
        $_SESSION['trigger_controll'] = ["danger", "Erro inesperado", "Desculpe {$user_name}, houve um erro interno em nosso sistema! Entre em contato com nosso suporte via " .  SITE_ADDR_EMAIL];
        header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
    endif;
endif;

$Read->FullRead("SELECT "
    . "c.*, p.*, "
    . "md.module_title, md.module_release, md.module_release_date "
    . "FROM " . DB_SIMUL_CLASSES . " c "
    . "INNER JOIN " . DB_SIMUL_PROOFS . " p ON p.pr_id = c.pr_id "
    . "LEFT JOIN " . DB_EAD_MODULES . " md ON md.module_id = p.module_id "
    . "WHERE c.student_class_id = :cs", "cs={$Class}"
); extract($Read->getResult()[0]);
// var_dump($Read->getResult()[0]);

//VALID FOR PROOF TIME TO ACCESS
// 'module_release_date' -> liberar somente a partir da data xx/xx/xxxx
// 'module_release' -> liberar somente depois de xx dias
if (!empty($module_release_date)):
    $ReleaseUnlock = strtotime($module_release_date);
    $ModuleUnlocked = ($ReleaseUnlock <= time() ? true : false);
    $ModuleUnlockDate = date("d/m/Y \a\s H\hi", strtotime($module_release_date));
else:
    $ReleaseUnlock = strtotime($enrollment_start . "+{$module_release}days");
    $ModuleUnlocked = ($ReleaseUnlock <= time() ? true : false);
    $ModuleUnlockDate = date("d/m/Y \a\s H\hi", strtotime($enrollment_start . "+{$module_release}days"));
endif;

if (!$ModuleUnlocked && $_SESSION['userLogin']['user_level'] < 6):
    $Message = (empty($module_release)) ? "{$user_name}, esta prova estará disponível apenas a partir do dia " . date("d/m/Y \à\s H:i", $ReleaseUnlock) . " hrs." : "{$user_name}, por padrão esta prova é liberada após {$module_release} dia(s), de acordo com o fluxo de liberação de módulos do curso! Estude o material de apoio e volte a partir do dia " . date("d/m/Y \à\s H:i", $ReleaseUnlock) . " hrs. para realizar a prova!";
    $_SESSION['trigger_controll'] = ["danger", "Prova bloqueada", $Message];
    header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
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
    header("Location: dashboard.php?wc=cursos/prova&c={$CourseName}");
    exit;
endif;
require '_sis/cursos/files/autoload.inc.php'; ?>

<div class="kt-subheader kt-grid__item" id="kt_subheader">
    <div class="kt-container kt-container--fluid ">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                <a href="dashboard.php?wc=cursos/home">Meus Cursos</a>
            </h3>
            <span class="kt-subheader__separator kt-subheader__separator--v d-none d-sm-inline-block"></span>
            <div class="kt-subheader__group" id="kt_subheader_search">
                <span class="kt-subheader__desc" id="kt_subheader_total">
                    <a href="dashboard.php?wc=cursos/provas&c=<?= $CourseName ?>"><?= $module_title ?></a>
                </span>
            </div>
            <span class="kt-subheader__separator kt-subheader__separator--v d-none d-sm-inline-block"></span>
            <div class="kt-subheader__group" id="kt_subheader_search">
                <span class="kt-subheader__desc" id="kt_subheader_total">
                    Prova #<?= (str_pad($student_class_id, 4, 0, STR_PAD_LEFT)) ?>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="kt-container kt-container--fluid  kt-grid__item kt-grid__item--fluid pg-detalhes">
    <?php

    // CONTROLE DE ACESSO
    if ($pr_timer_type == 1):
        $Horas = floor($pr_timer / 60);
        $Minutos = $pr_timer % 60;
        $ProofTime = ($Horas != 1 ? ($Horas > 1 ? '<b>' . $Horas . "</b> horas e" : ''): '<b>' . $Horas . "</b> hora e") . ' <b>' . $Minutos . ($Minutos != 1 ? '</b> minutos':'</b> minuto');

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

        if ($dateNow < $dateIn):
            $_SESSION['trigger_controll'] = ["danger", "Prova bloqueada", 'Sua prova estará disponível a partir de ' . date('d/m/Y \à\s H:i', strtotime($pr_timer_datein)) . ". E o acesso irá finalizar em " . date('d/m/Y \à\s H:i', strtotime($pr_timer_dateout))];
            header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
            exit;
        elseif ($dateNow < $dateOut):
            $ModuleUnlocked = false;
            $dateDescr = "Disponível até " . date('d.m.Y \à\s H:i', strtotime($pr_timer_dateout));
        else:
            $_SESSION['trigger_controll'] = ["danger", "Prova inacessível", 'Desculpe mas a disponibilidade desta prova encerrou dia ' . date('d/m/Y \à\s H:i', strtotime($pr_timer_dateout))];
            header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
            exit;
        endif;
    endif;

    if (!empty($student_class_play)):
        if (!$ModuleUnlocked && $_SESSION['userLogin']['user_level'] < 6): ?>
            <div class="kt-portlet__body">
                <div class="row">
                    <div class="col-md-8">
                        <h3 class="kt-font-dark">Questões da prova</h3>
                        <div class='questions j_questions'>
                            <?php
                            $Count=1;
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
                                                        <?= (($pr_type != 2) ? "<div class='question--weight'>" .(quesWeight($Quest['ques_weight'])). "</div>" : '')  ?>
                                                    </form>
                                                </div>
                                            </div>
                                        <?php
                                        $Count++;
                                        endif;
                                    endif;
                                endforeach;
                            endif; ?>
                            <div class='finalize mt-4 mb-5 text-right'>
                                <button class="btn btn-primary btn-lg btn-bold j_swal_action" callback="rr_Simulated" callback_action="simulatedEnd" data-confirm-text="Finalizar Prova" data-confirm-message="Ao confirmar essa ação, o seu tempo e as questões marcadas serão contabilizadas!<br/><br/>Lembre-se de revisar as questões!<br/><b>Confirmar Ação ?<b/>"><i class="flaticon2-check-mark"></i> FINALIZAR PROVA</button>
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
                                            <?php if ($pr_timer_type == 1): ?>
                                                <h3 class="kt-iconbox__title">
                                                    Tempo Restante
                                                </h3>
                                                <p class='j_fullCount side_timer' data-timeleft='<?= !empty($student_class_play) ? date("Y-m-d H:i:s", strtotime("+{$pr_timer} minutes", strtotime($student_class_play))) : date("Y-m-d H:i:s", strtotime("+{$pr_timer} minutes")) ?>'></p>
                                                <h3 class="kt-iconbox__title mt-4">
                                                    Tempo Máximo
                                                </h3>
                                                <div class="kt-iconbox__content">
                                                    <p><?= $ProofTime ?></p>
                                                </div>
                                            <?php else: ?>
                                                <h3 class="kt-iconbox__title">
                                                    Tempo Restante
                                                </h3>
                                                <p class='j_fullCount side_timer' data-timeleft='<?= date("Y-m-d H:i:s", strtotime($pr_timer_dateout)) ?>'></p>
                                                <h3 class="kt-iconbox__title mt-4">
                                                    Disponível até
                                                </h3>
                                                <div class="kt-iconbox__content">
                                                    <p><?= $ProofTime ?></p>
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
//                if ($StartProff):
                if ($student_class_play):
                    $ClassData['student_class_check'] = 1;
                    $ClassData['student_class_stop'] = date("Y-m-d H:i:s",strtotime("+ $Horas hours $Minutos minutes" ,strtotime($student_class_play)));

                    $Update->ExeUpdate(DB_SIMUL_CLASSES, $ClassData, "WHERE student_class_id = :id", "id={$Class}");
                    unset($_SESSION['student_proof'],  $_SESSION['student_enrollment_id'],  $_SESSION['student_class'],  $_SESSION['student_task']);
                else:
                    $_SESSION['trigger_controll'] = ["danger", "Acesso expirado", "Seu acesso a esta prova expirou!"];
                    header("Location: dashboard.php?wc=cursos/provas&c={$CourseName}");
                endif;
            endif;
        endif;
    endif; ?>
</div>
