<?php
if (empty($Read)): $Read = new Read; endif;
$user_id = $_SESSION['userLogin']['user_id'];

//GET STUDENT
if (!empty($_SESSION['userLogin'])):
    $Read->ExeRead(DB_USERS, "WHERE user_id = :user", "user={$user_id}");
    if (!$Read->getResult()):
        unset($_SESSION['userLogin']);
        header("Location: dashboard.php?wc=cursos/home");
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
    header("Location: dashboard.php?wc=cursos/home");
    exit;
endif;

//VALIDATE CHARGEBACK
$Read->ExeRead(DB_EAD_ORDERS, "WHERE user_id = :user AND order_status = :status", "user={$user_id}&status=chargeback");
if ($Read->getResult()):
    header("Location: dashboard.php?wc=cursos/home");
    exit;
endif;

//VERIFY PROOFS
$CourseName = filter_input(INPUT_GET, 'c', FILTER_DEFAULT);
if (!SIMULATED_ENABLE_PROOFS):
    $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} houve um erro", "A página que tentou acessar não está acessível no momento!"];
    header("Location: dashboard.php?wc=cursos/grade&c={$CourseName}");
    exit;
endif;

if (!$CourseName):
    $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} houve um erro", "Não foi possível identificar o curso que você tentou acessar"];
    header("Location: dashboard.php?wc=cursos/home");
    exit;
else:
    $Read->ExeRead(DB_EAD_COURSES, "WHERE course_name = :name", "name={$CourseName}");
    if (!$Read->getResult()):
        $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} houve um erro", "Não foi possível identificar o curso que você tentou acessar"];
        header("Location: dashboard.php?wc=cursos/home");
        exit;
    else:
        extract($Read->getResult()[0]);

        //STUDENT CONTROL NAVIGATION
        $_SESSION['wc_student_course'] = $course_id;

        $TaskRedirect = (!empty($URL[3]) ? $URL[3] : null);
        if ($TaskRedirect):
            header("Location: " . BASE . "/campus/tarefa/{$TaskRedirect}#play");
        endif;

        $Read->LinkResult(DB_USERS, "user_id", $course_author, "user_name, user_lastname, user_thumb");
        $CourseTutor = $Read->getResult()[0];

        $Read->LinkResult(DB_EAD_COURSES_SEGMENTS, "segment_id", $course_segment);
        if ($Read->getResult()):
            $CourseSegment = $Read->getResult()[0];
        endif;

        $Read->FullRead("SELECT COUNT(class_id) AS ClassCount, SUM(class_time) AS ClassTime FROM " . DB_EAD_CLASSES . " WHERE module_id IN(SELECT module_id FROM " . DB_EAD_MODULES . " WHERE course_id = :cs)", "cs={$course_id}");
        $ClassCount = $Read->getResult()[0]['ClassCount'];
        $ClassTime = floor($Read->getResult()[0]['ClassTime'] / 60) . ":" . str_pad($Read->getResult()[0]['ClassTime'] % 60, 2, 0, 0);
    endif;
endif;

//VALID ENROLLMENT
$Read->ExeRead(DB_EAD_ENROLLMENTS, "WHERE course_id = :course AND user_id = :user", "course={$course_id}&user={$user_id}");
if (!$Read->getResult()):
    $_SESSION['trigger_controll'] = ["warning", "Acesso negado!", "Você tentou acessar o curso {$course_title}, mas não é aluno dele"];
    header("Location: dashboard.php?wc=cursos/home");
    exit;
else:
    extract($Read->getResult()[0]);

    //ENROLLMENT EXPIRED
    if (!empty($enrollment_bonus)):
        $Read->LinkResult(DB_EAD_ENROLLMENTS, "enrollment_id", $enrollment_bonus, 'enrollment_end');
        if (!empty($Read->getResult()) && !empty($Read->getResult()[0]['enrollment_end']) && time() >= strtotime($Read->getResult()[0]['enrollment_end'])):
            $_SESSION['trigger_controll'] = ["error", "Oppsss, bônus bloqueado:", "Desculpe {$user_name}, mas para acessar um bônus o curso que liberou o mesmo não pode estar expirado"];
            header("Location: dashboard.php?wc=cursos/home");
            exit;
        endif;
    elseif (!empty($enrollment_end) && time() >= strtotime($enrollment_end)):
        $_SESSION['trigger_controll'] = ["error", "Oppsss, acesso bloqueado:", "Desculpe {$user_name}, mas sua assinatura ao curso {$course_title} expirou dia " . date("d/m/y \a\s H\hi", strtotime($enrollment_end)) . "."];
        header("Location: dashboard.php?wc=cursos/home");
        exit;
    endif;

    //UPDATE ENROLLMENT ACCESS
    $UpdateEnrollmentAcess = ['enrollment_access' => date("Y-m-d H:i:s")];
    $Update->ExeUpdate(DB_EAD_ENROLLMENTS, $UpdateEnrollmentAcess, "WHERE enrollment_id = :enrol", "enrol={$enrollment_id}");

    //STUDENT CLASS COUNT
    $Read->FullRead("SELECT COUNT(student_class_id) as ClassStudentCount FROM " . DB_EAD_STUDENT_CLASSES . " WHERE user_id = :user AND course_id = :course AND student_class_check IS NOT NULL", "user={$user_id}&course={$course_id}");
    $ClassStudenCount = $Read->getResult()[0]['ClassStudentCount'];
endif;

//COURSE VARS
$course_cover = (file_exists("../uploads/{$course_cover}") && !is_dir("../uploads/{$course_cover}") ? "uploads/{$course_cover}" : 'admin/_img/no_image.jpg');

//MORE VARS
$CourseCompletedPercent = ($ClassStudenCount && $ClassCount ? round(($ClassStudenCount * 100) / $ClassCount) : "0");

//GET PENDING CLASS
$Table1 = DB_EAD_MODULES;
$Table2 = DB_EAD_CLASSES;
$Read->FullRead("SELECT {$Table2}.class_id, {$Table2}.class_name, {$Table2}.class_title FROM {$Table1}, {$Table2} WHERE {$Table1}.course_id = :course AND {$Table1}.module_id = {$Table2}.module_id AND {$Table2}.class_id NOT IN(SELECT class_id FROM " . DB_EAD_STUDENT_CLASSES . " WHERE user_id = :user AND course_id = :course AND student_class_check IS NOT NULL) ORDER BY {$Table1}.module_order ASC, {$Table2}.class_order ASC LIMIT 1", "user={$user_id}&course={$course_id}");
$ClassPending = ($Read->getResult() ? $Read->getResult()[0] : null);

require '_sis/cursos/files/autoload.inc.php';
?>
<div class="kt-subheader kt-grid__item mb-0" id="kt_subheader">
    <div class="kt-container kt-container--fluid ">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                <a href="dashboard.php?wc=cursos/home">Meus Cursos</a>
            </h3>
            <span class="kt-subheader__separator kt-subheader__separator--v d-none d-sm-inline-block"></span>
            <div class="kt-subheader__group" id="kt_subheader_search">
                <span class="kt-subheader__desc" id="kt_subheader_total">
                    <?= $course_title ?>
                </span>
            </div>
        </div>
        <div class='d-flex align-items-center'>
            <a href="dashboard.php?wc=cursos/home" class="btn btn-primary"><i class="flaticon2-left-arrow"></i> <b>Voltar
                    aos Cursos</b></a>
        </div>
    </div>
</div>

<div class="kt-content kt-content--fit-top  kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor pg-detalhes">
    <div class="kt-sc-license" style="background-image: url('./_assets/media/bg/bg-1.jpg')">
        <div class="kt-container">
            <div class="kt-sc__top w-100 d-block pt-5">
                <div class="text-center">
                    <div class="row justify-content-center">
                        <div class="col-12 mt-4">
                            <h3 class="kt-font-light kt-font-bold">
                                <span class="d-block mb-3"><small>Provas</small></span>
                                <?= $course_title ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="kt-negative-spacing--10"></div>

    <div class="kt-grid__item pg-grade">
        <div class="kt-container position-relative" style="z-index:1">
            <div class="row">
                <div class="col-lg-4">
                    <div class="kt-portlet kt-iconbox kt-iconbox--primary kt-iconbox--animate-slow">
                        <div class="kt-portlet__body">
                            <div class="kt-iconbox__body">
                                <div class="kt-iconbox__icon">
                                    <img src="<?= BASE; ?>/tim.php?src=uploads/<?= $CourseTutor['user_thumb']; ?>&w=50&h=50"
                                         class="kt-radius-100">
                                </div>
                                <div class="kt-iconbox__desc">
                                    <h3 class="kt-iconbox__title">
                                        Tutor do Curso
                                    </h3>
                                    <div class="kt-iconbox__content">
                                        <?= $CourseTutor['user_name'] . ' ' . $CourseTutor['user_lastname'] ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="kt-portlet kt-iconbox kt-iconbox--primary kt-iconbox--animate-slow">
                        <div class="kt-portlet__body">
                            <div class="kt-iconbox__body">
                                <div class="kt-iconbox__icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                         width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M10.9630156,7.5 L11.0475062,7.5 C11.3043819,7.5 11.5194647,7.69464724 11.5450248,7.95024814 L12,12.5 L15.2480695,14.3560397 C15.403857,14.4450611 15.5,14.6107328 15.5,14.7901613 L15.5,15 C15.5,15.2109164 15.3290185,15.3818979 15.1181021,15.3818979 C15.0841582,15.3818979 15.0503659,15.3773725 15.0176181,15.3684413 L10.3986612,14.1087258 C10.1672824,14.0456225 10.0132986,13.8271186 10.0316926,13.5879956 L10.4644883,7.96165175 C10.4845267,7.70115317 10.7017474,7.5 10.9630156,7.5 Z"
                                                  fill="#000000"/>
                                            <path d="M7.38979581,2.8349582 C8.65216735,2.29743306 10.0413491,2 11.5,2 C17.2989899,2 22,6.70101013 22,12.5 C22,18.2989899 17.2989899,23 11.5,23 C5.70101013,23 1,18.2989899 1,12.5 C1,11.5151324 1.13559454,10.5619345 1.38913364,9.65805651 L3.31481075,10.1982117 C3.10672013,10.940064 3,11.7119264 3,12.5 C3,17.1944204 6.80557963,21 11.5,21 C16.1944204,21 20,17.1944204 20,12.5 C20,7.80557963 16.1944204,4 11.5,4 C10.54876,4 9.62236069,4.15592757 8.74872191,4.45446326 L9.93948308,5.87355717 C10.0088058,5.95617272 10.0495583,6.05898805 10.05566,6.16666224 C10.0712834,6.4423623 9.86044965,6.67852665 9.5847496,6.69415008 L4.71777931,6.96995273 C4.66931162,6.97269931 4.62070229,6.96837279 4.57348157,6.95710938 C4.30487471,6.89303938 4.13906482,6.62335149 4.20313482,6.35474463 L5.33163823,1.62361064 C5.35654118,1.51920756 5.41437908,1.4255891 5.49660017,1.35659741 C5.7081375,1.17909652 6.0235153,1.2066885 6.2010162,1.41822583 L7.38979581,2.8349582 Z"
                                                  fill="#000000" opacity="0.3"/>
                                        </g>
                                    </svg>
                                </div>
                                <div class="kt-iconbox__desc">
                                    <h3 class="kt-iconbox__title">
                                        Duração do Curso
                                    </h3>
                                    <div class="kt-iconbox__content">
                                        <?= $ClassTime; ?>h em <?= $ClassCount ?> aulas
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="kt-portlet kt-iconbox kt-iconbox--primary kt-iconbox--animate">
                        <div class="kt-portlet__body">
                            <div class="kt-iconbox__body">
                                <div class="kt-iconbox__icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                         width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M10.5,5 L19.5,5 C20.3284271,5 21,5.67157288 21,6.5 C21,7.32842712 20.3284271,8 19.5,8 L10.5,8 C9.67157288,8 9,7.32842712 9,6.5 C9,5.67157288 9.67157288,5 10.5,5 Z M10.5,10 L19.5,10 C20.3284271,10 21,10.6715729 21,11.5 C21,12.3284271 20.3284271,13 19.5,13 L10.5,13 C9.67157288,13 9,12.3284271 9,11.5 C9,10.6715729 9.67157288,10 10.5,10 Z M10.5,15 L19.5,15 C20.3284271,15 21,15.6715729 21,16.5 C21,17.3284271 20.3284271,18 19.5,18 L10.5,18 C9.67157288,18 9,17.3284271 9,16.5 C9,15.6715729 9.67157288,15 10.5,15 Z"
                                                  fill="#000000"/>
                                            <path d="M5.5,8 C4.67157288,8 4,7.32842712 4,6.5 C4,5.67157288 4.67157288,5 5.5,5 C6.32842712,5 7,5.67157288 7,6.5 C7,7.32842712 6.32842712,8 5.5,8 Z M5.5,13 C4.67157288,13 4,12.3284271 4,11.5 C4,10.6715729 4.67157288,10 5.5,10 C6.32842712,10 7,10.6715729 7,11.5 C7,12.3284271 6.32842712,13 5.5,13 Z M5.5,18 C4.67157288,18 4,17.3284271 4,16.5 C4,15.6715729 4.67157288,15 5.5,15 C6.32842712,15 7,15.6715729 7,16.5 C7,17.3284271 6.32842712,18 5.5,18 Z"
                                                  fill="#000000" opacity="0.3"/>
                                        </g>
                                    </svg>
                                </div>
                                <div class="kt-iconbox__desc">
                                    <a href="dashboard.php?wc=cursos/grade&c=<?= $CourseName ?>"
                                       class='btn btn-primary btn-lg'>Grade do Curso</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="kt-container pg-grade">
        <?php
        $Read->ExeRead(DB_EAD_MODULES, "WHERE course_id = :course ORDER BY module_order ASC", "course={$course_id}");
        $Modules = $Read->getResult();

        if (!$Modules):
            echo "<div class='trigger trigger_info trigger_none al_center icon-info m_top'>Ainda não existem módulos cadastrados para o curso {$course_title}!</div>";
        else:
            foreach ($Modules as $MOD):
                extract($MOD);

                $Read->FullRead("(SELECT "
                    . "class_id "
                    . "FROM ws_ead_classes class "
                    . "WHERE class.module_id IN (SELECT modu.module_id FROM ws_ead_modules modu WHERE modu.course_id = {$course_id} AND modu.module_order < {$module_order} AND modu.module_required = 1) "
                    . "AND class.class_id NOT IN (SELECT stclass.class_id FROM ws_ead_student_classes stclass WHERE stclass.student_class_check IS NOT NULL AND stclass.user_id = {$user_id} AND stclass.course_id = {$course_id} AND stclass.class_id IN (SELECT classmod.class_id FROM ws_ead_classes classmod WHERE classmod.module_id IN (SELECT modreq.module_id FROM ws_ead_modules modreq WHERE modreq.course_id = {$course_id} AND modreq.module_order < {$module_order} AND modreq.module_required = 1))))"
                );

                $ClassesPendent = $Read->getRowCount();
                if (empty($module_release_date)):
                    $ReleaseUnlock = strtotime($enrollment_start . "+{$module_release}days");
                    $ModuleUnlocked = (($ReleaseUnlock <= time() && $ClassesPendent == 0) ? true : false);
                    $ModuleRelease = ($ReleaseUnlock <= time() ? '<span class="kt-badge kt-badge--success kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold"><i class="flaticon2-accept mr-2"></i> ' . date('d/m/Y \a\s H\hi', $ReleaseUnlock) . '</span>' : '<span class="kt-badge kt-badge--warning kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold" data-toggle="tooltip" title="Este módulo desbloqueia em ' . date('d/m/Y \a\s H\hi', $ReleaseUnlock) . '"><i class="flaticon2-lock mr-2"></i> ' . date('d/m/Y \a\s H\hi', $ReleaseUnlock) . '</span>');
                else:
                    $ReleaseUnlock = $module_release_date;
                    $ModuleUnlocked = ((strtotime($ReleaseUnlock) <= time() && $ClassesPendent == 0) ? true : false);
                    $ModuleRelease = (strtotime($ReleaseUnlock) <= time() ? '<span class="kt-badge kt-badge--success kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold"><i class="flaticon2-accept mr-2"></i> ' . date('d/m/Y \a\s H\hi', strtotime($ReleaseUnlock)) . '</span>' : '<span class="kt-badge kt-badge--warning kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold" data-toggle="tooltip" title="Este módulo desbloqueia em ' . date('d/m/Y \a\s H\hi', strtotime($ReleaseUnlock)) . '"><i class="flaticon2-lock mr-2"></i> ' . date('d/m/Y \a\s H\hi', strtotime($ReleaseUnlock)) . '</span>');
                endif;

                $barRequired = "";
                if ($module_required == 1):
                    $Read->ExeRead(DB_EAD_STUDENT_CLASSES, "WHERE user_id = :user AND course_id = :course AND student_class_check IS NOT NULL AND class_id IN (SELECT class_id FROM " . DB_EAD_CLASSES . " WHERE module_id = :module)", "user={$user_id}&course={$course_id}&module={$module_id}");
                    $ClassesChecked = $Read->getRowCount();

                    $Read->ExeRead(DB_EAD_CLASSES, "WHERE module_id = :module AND course_id = :course", "module={$module_id}&course={$course_id}");
                    $ClassesModule = $Read->getRowCount();

                    if ($ClassesChecked < $ClassesModule):
                        $barRequired = "<span class='ml-2 kt-badge kt-badge--danger kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold' title='É necessário completar este módulo para acessar os próximos' data-toggle='tooltip'><i class='flaticon2-lock mr-2'></i> Módulo obrigatório</span>";
                    endif;
                endif;

                // VERIFICA SE JA FEZ A PROVA
                $proofNote = '';
                $proofExists = false;
                $Read->FullRead("SELECT course_id FROM " . DB_SIMUL_PROOFS . " WHERE course_id = :cs AND module_id = :mod AND pr_status = 1", "cs={$course_id}&mod={$module_id}");
                if ($Read->getResult()):
                    $proofExists = true;
                    $Read->FullRead("SELECT p.pr_id, p.pr_minimum_average FROM " . DB_SIMUL_PROOFS . " p INNER JOIN " . DB_SIMUL_CLASSES . " cl ON cl.pr_id = p.pr_id WHERE p.course_id = :cs AND p.module_id = :mod AND p.pr_status = 1", "cs={$course_id}&mod={$module_id}");
                    if ($Read->getResult()):
                        $Ranking = new Rank();
                        $BestNote = $Ranking->getBestNote($Read->getResult()[0]['pr_id'], $_SESSION['userLogin']['user_id'], 'proof');
                        if (!empty($BestNote) && $BestNote >= 1):
                            $BestNoteColor = ($BestNote < $Read->getResult()[0]['pr_minimum_average'] ? 'danger' : 'success');
                            $BestNoteTrigger = ($BestNote < $Read->getResult()[0]['pr_minimum_average'] ? 'Abaixo da média' : 'Parabéns! Você atingiu a média');
                            $proofNote = " <span class=' kt-badge kt-badge--{$BestNoteColor} kt-badge--outline kt-badge--inline kt-badge--pill kt-badge--rounded' data-toggle='tooltip' title='{$BestNoteTrigger}'><i class='flaticon2-cup mr-2'></i> <b>NOTA {$BestNote}</b></span>";
                        endif;
                    else:
                        $proofNote = " <span class=' kt-badge kt-badge--warning kt-badge--outline kt-badge--inline kt-badge--pill kt-badge--rounded' data-toggle='tooltip' title='A prova deste módulo ainda não foi feita'><i class='flaticon2-indent-dots mr-2'></i> <b>PROVA EM ABERTO</b></span>";
                    endif;
                else:
                    $proofNote = " <span class=' kt-badge kt-badge--success kt-badge--outline kt-badge--inline kt-badge--pill kt-badge--rounded' data-toggle='tooltip' title='Este módulo não possui prova vinculada'><i class='flaticon2-checkmark mr-2'></i> <b>NÃO POSSUI PROVA</b></span>";
                endif; ?>

                <div class="kt-grid__item  mt-4">
                    <div class="kt-portlet">
                        <div class="kt-portlet__body">
                            <h3 class="kt-font-bolder"><?= $module_title; ?></h3>
                            <div class="row d-flex align-items-end">
                                <div class="col-md col-12">
                                    <p><?= $module_desc ?></p>
                                </div>
                                <div class="col-auto pb-3">
                                    <?= $ModuleRelease . $barRequired . $proofNote ?>
                                </div>
                            </div>
                            <div>
                                <hr class="mt-0">
                            </div>
                            <div class="row d-flex align-items-end">
                                <?php
                                if (!$proofExists):
                                    echo '<div class="pt-4 w-100">';
                                    echo Erro("<b class='text-center d-block w-100'>Tudo certo ... Este módulo não possui prova</b>");
                                    echo '</div>';
                                else: ?>
                                    <div class="col">
                                        <?php
                                        $Read->FullRead("SELECT p.*, cl.* FROM " . DB_SIMUL_PROOFS . " p INNER JOIN " . DB_SIMUL_CLASSES . " cl ON cl.pr_id = p.pr_id WHERE p.module_id = :mod AND cl.user_id = :user", "mod={$module_id}&user={$user_id}");
                                        $Classes = $Read->getResult();
                                        $AllAttemps = $Read->getRowCount();

                                        if (!$Read->getResult() && $proofExists):
                                            // NAO FEZ NENHUMA VEZ A PROVA
                                            $Read->FullRead("SELECT * FROM " . DB_SIMUL_PROOFS . " WHERE module_id = :mod AND pr_status = 1", "mod={$module_id}");
                                            $ProofData = $Read->getResult()[0];

                                            if (file_exists('../uploads/' . $ProofData['pr_pdf']) && !is_dir('../uploads/' . $ProofData['pr_pdf'])):
                                                $Material = true;
                                            else:
                                                $Material = false;
                                            endif;

                                            // CONTROLE DE ACESSO
                                            if ($ProofData['pr_timer_type'] == 1):
                                                $Horas = floor($ProofData['pr_timer'] / 60);
                                                $Minutos = $ProofData['pr_timer'] % 60;
                                                $ProofTime = ($Horas != 1 ? ($Horas > 1 ? '<b>' . $Horas . "</b> horas e" : '') : '<b>' . $Horas . "</b> hora e") . ' <b>' . $Minutos . ($Minutos != 1 ? '</b> minutos' : '</b> minuto');

                                                $MaxPlayDate = date("Y-m-d H:i:s", strtotime("+ $Horas hours $Minutos minutes"));
                                                $ReleaseUnlock = strtotime($MaxPlayDate);
                                                $ModuleUnlocked = ($ReleaseUnlock <= time() ? true : false);
                                                $ModuleUnlockDate = date("d/m/Y \à\s H\hi", strtotime($MaxPlayDate));
                                                $Message = '<span class="kt-font-dark">Sua prova estará disponível por <b>' . ($Horas == 1 ? "{$Horas} Hora" : "{$Horas} Horas") . '</b> e <b>' . ($Minutos == 1 ? "{$Minutos} Minuto" : "{$Minutos} Minutos") . '</b></span>';
                                            else:
                                                $dateIn = strtotime($ProofData['pr_timer_datein']);
                                                $dateOut = strtotime($ProofData['pr_timer_dateout']);
                                                $dateNow = strtotime(date('Y-m-d H:i:s'));
                                                $ProofTime = date('d/m/Y \à\s H:i \h', strtotime($ProofData['pr_timer_dateout']));
                                                $ModuleUnlocked = true;

                                                if ($dateNow < $dateIn):
                                                    $Message = '<span class="kt-font-dark">Sua prova estará disponível a partir de <b>' . date('d/m/Y \à\s H:i', strtotime($ProofData['pr_timer_datein'])) . "</b>. E o acesso irá finalizar em <b>" . date('d/m/Y \à\s H:i', strtotime($ProofData['pr_timer_dateout'])) . '</b></span>';
                                                elseif ($dateNow < $dateOut):
                                                    $ModuleUnlocked = false;
                                                    $Message = '<span class="kt-font-dark">Sua prova estará disponível até <b>' . date('d/m/Y \à\s H:i', strtotime($ProofData['pr_timer_dateout'])) . '</b></span>';
                                                    $dateDescr = "Disponível até " . date('d.m.Y \à\s H:i', strtotime($ProofData['pr_timer_dateout']));
                                                else:
                                                    $Message = '<span class="kt-font-danger kt-font-bold">Desculpe mas a disponibilidade desta prova encerrou dia ' . date('d/m/Y \à\s H:i', strtotime($ProofData['pr_timer_dateout'])) . '</span>';
                                                endif;
                                            endif;
                                            echo ''
                                                . "<div class='pt-3 text-center'> <p class='d-block'>{$Message}</p>"
                                                . (!empty($ProofData['pr_attempts']) ? "<span class='kt-font-dark kt-font-bold mb-3 d-block'>Você tem {$ProofData['pr_attempts']} " . ($ProofData['pr_attempts'] == 1 ? 'tentativa' : 'tentativas') . "</span>" : "<span class='mb-3 d-block kt-font-dark kt-font-bold'>Prova sem bloqueio de tentativas</span>")
                                                . ($Material ? "<a class='btn btn-primary btn-bold btn-lg mr-3' href='" . BASE . "/campus/download.php?mp={$course_id}-{$ProofData['pr_id']}' target='_blank'><i class='flaticon2-download-2'></i> DOWNLOAD DO MATERIAL DE APOIO</a>" : "")
                                                . ($ModuleUnlocked ? "<a href='#0' class='btn btn-success btn-bold btn-lg disabled'><i class='flaticon2-file'></i> INICIAR PROVA</a>" : "<a href='#0' class='btn btn-success btn-bold btn-lg j_swal_action' callback='rr_Provas' callback_action='proofPlay' id='{$ProofData['pr_id']}' data-confirm-text='Iniciar Prova' data-confirm-message='Ao confirmar, você será redirecionado(a) para a prova e sua tentativa já será compudata em nosso sistema!<br/><br/>Inicie a prova após ter estudado o conteúdo do módulo e o material de apoio! Está preparado(a)?'><i class='flaticon2-file'></i> INICIAR PROVA</a>")
                                                . "<p class='mt-3'>Você ainda não fez a prova deste módulo. Inicie quando estiver preparado(a)</p>"
                                                . '</div>';

                                        elseif ($Classes):
                                            if (!empty($Classes[0]['pr_pdf']) && file_exists('../uploads/' . $Classes[0]['pr_pdf']) && !is_dir('../uploads/' . $Classes[0]['pr_pdf'])):
                                                $Material = true;
                                            endif; ?>
                                            <table class="table mb-0">
                                                <thead>
                                                <tr>
                                                    <th scope="col">Prova</th>
                                                    <th scope="col">Tempo Restante</th>
                                                    <th scope="col"><span class="text-center d-block">Nota</span></th>
                                                    <th scope="col"><span class="text-center d-block">Status</span></th>
                                                    <th scope="col">&nbsp;</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                foreach ($Classes as $Proof):
                                                    extract($Proof);

                                                    // CONTROLE DE ACESSO
                                                    if ($pr_timer_type == 1):
                                                        $Horas = floor($pr_timer / 60);
                                                        $Minutos = $pr_timer % 60;

                                                        $MaxPlayDate = date("Y-m-d H:i:s", strtotime("+ $Horas hours $Minutos minutes", strtotime($student_class_play)));
                                                        $ReleaseUnlock = strtotime($MaxPlayDate);
                                                        $ModuleUnlocked = ($ReleaseUnlock <= time() ? true : ($student_class_check ? true : false));
                                                        $ModuleUnlockDate = date("d/m/Y \à\s H\hi", strtotime($MaxPlayDate));

                                                        $Timeleft = !empty($student_class_play) ? date("Y-m-d H:i:s", strtotime("+{$pr_timer} minutes", strtotime($student_class_play))) : date("Y-m-d H:i:s", strtotime("+{$pr_timer} minutes"));
                                                    else:
                                                        $dateIn = strtotime($pr_timer_datein);
                                                        $dateOut = strtotime($pr_timer_dateout);
                                                        $dateNow = strtotime(date('Y-m-d H:i:s'));
                                                        $SimulTime = date('d/m/Y \à\s H:i \h', strtotime($pr_timer_dateout));
                                                        $ModuleUnlocked = true;

                                                        if ($dateNow < $dateOut && $student_class_check != 1):
                                                            $ModuleUnlocked = false;
                                                            $Timeleft = date("Y-m-d H:i:s", strtotime($pr_timer_dateout));
                                                        else:
                                                            $Timeleft = !empty($student_class_play) ? date("Y-m-d H:i:s", strtotime("+{$pr_timer} minutes", strtotime($student_class_play))) : date("Y-m-d H:i:s", strtotime("+{$course_timer} minutes"));
                                                        endif;
                                                    endif;

                                                    if (!$ModuleUnlocked && $_SESSION['userLogin']['user_level'] < 6):
                                                        // A SIMULAÇÃO AINDA ESTÁ EM ABERTO
                                                        echo ''
                                                            . '<tr>'
                                                            . "<th scope='row'>#" . (str_pad($student_class_id, 4, 0, STR_PAD_LEFT)) . "</th>"
                                                            . "<td style='width:190px' class='j_count' data-timeleft='{$Timeleft}'>00:00</td>"
                                                            . '<td class="text-center">--</td>'
                                                            . '<td class="text-center">'
                                                            . '<span class="kt-badge kt-badge--danger kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold">Em Aberto</span>'
                                                            . '</td>'
                                                            . '<td class="text-right">'
                                                            . "<a href='dashboard.php?wc=cursos/prova&p={$pr_id}&c={$course_name}' class='btn btn-success btn-sm btn-bold'>RETOMAR PROVA</a>"
                                                            . '</td>'
                                                            . '</tr>';
                                                    else:
                                                        // JÁ FOI FINALIZADO OU EXPIROU O TEMPO
                                                        if (empty($Ranking)):
                                                            $Ranking = new Rank();
                                                        endif;
                                                        if ($pr_timer_type == 1) {
                                                            $Note = $Ranking->getNote($student_class_id, $_SESSION['userLogin']['user_id'], 'proof');
                                                        }else{
//                                                            $Note = ($dateNow > $dateOut) ? $Ranking->getNote($student_class_id, $_SESSION['userLogin']['user_id'], 'proof') : null;
                                                            $Note = $Ranking->getNote($student_class_id, $_SESSION['userLogin']['user_id'], 'proof');
                                                        }
                                                        $Note = (isset($Note)) ? "<b class='kt-badge kt-badge--" . (empty($pr_minimum_average) ? 'brand' : ($Note >= $pr_minimum_average ? 'success' : 'danger')) . " kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold'>{$Note}</b>" : "<span class='kt-badge kt-badge--danger kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold' data-toggle='tooltip' title='Sua nota ainda não está disponível'>--</span>";

                                                        // OBTEM TEMPO EM QUE FEZ A PROVA
                                                        $Time = !empty($student_class_time_left) ? $student_class_time_left : '00:00:00';
                                                        $Time = explode(':', $Time);
                                                        $Time = "{$Time[0]} h. {$Time[1]} min. {$Time[2]} seg.";

                                                        if ($pr_timer_type == 1) {
                                                            //LIBERA CORREÇÃO DE PROVAS COM TEMPO LIMITE
                                                            $btnReview = "<a href='dashboard.php?wc=cursos/correcao&p={$student_class_id}' class='btn btn-primary btn-sm btn-bold'>VER CORREÇÃO</a>";
                                                        } else {
                                                            //LIBERA CORREÇÃO DE PROVAS COM DATA LIMITE
                                                            $btnReview = (($dateNow < $dateOut) ? "<span class='icon flaticon-warning btn btn-secondary btn-sm btn-bold'> Correção disponível em {$SimulTime} </span>" : "<a href='dashboard.php?wc=cursos/correcao&p={$student_class_id}' class='btn btn-primary btn-sm btn-bold'>VER CORREÇÃO</a>");
                                                        }

                                                        echo ''
                                                            . '<tr>'
                                                            . "<th scope='row'>#" . (str_pad($student_class_id, 4, 0, STR_PAD_LEFT)) . "</th>"
                                                            . "<td style='width:190px'>{$Time}</td>"
                                                            . "<td class='text-center'>{$Note}</td>"
                                                            . '<td class="text-center">'
                                                            . '<span class="kt-badge kt-badge--inline kt-badge--brand kt-badge--pill kt-badge--rounded kt-font-bold">Finalizada</span>'
                                                            . '</td>'
                                                            . '<td class="text-right">'
                                                            . $btnReview
                                                            . '</td>'
                                                            . '</tr>';
                                                    endif;
                                                endforeach; ?>
                                                </tbody>
                                            </table>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-auto py-2">
                                        <?php
                                        if (!empty($pr_attempts) && $pr_attempts >= 1 && ($AllAttemps >= $pr_attempts)):
                                            // MAXIMO DE TENTATIVAS ATINGIDO
                                            ?>
                                            <div data-toggle="tooltip" title="Máximo de tentativas atingido">
                                                <a href="#0" class="btn btn-success btn-bold btn-lg disabled"><i
                                                            class='flaticon2-file'></i> TENTAR NOVAMENTE</a>
                                            </div>
                                        <?php elseif ($pr_timer_type == 1 && $dateNow > $dateOut):
                                            // DATA EXPIRADA?>
                                            <div data-toggle="tooltip" title="O período para a realização da prova foi encerrado">
                                                <a href="#0" class="btn btn-success btn-bold btn-lg disabled"><i
                                                            class='flaticon2-file'></i> TENTAR NOVAMENTE</a>
                                            </div>
                                        <?php elseif ($Classes && !$ModuleUnlocked):
                                            // AINDA EM ABERTO ?>
                                            <div data-toggle="tooltip" title="Você precisa finalizar a prova em aberto">
                                                <a href="#0" class="btn btn-success btn-bold btn-lg disabled"><i
                                                            class='flaticon2-file'></i> TENTAR NOVAMENTE</a>
                                            </div>
                                        <?php elseif ($Classes):
                                            // TENTAR MAIS UMA VEZ 
                                            $MyAttemps = $pr_attempts - $AllAttemps;
                                            echo(!empty($pr_attempts) ? "<span class='mb-3 d-block kt-font-bold'> <i class='flaticon2-information'></i> Você tem mais {$MyAttemps} " . ($MyAttemps == 1 ? 'tentativa' : 'tentativas') . "</span>" : "<span class='mb-3 d-block kt-font-bold'> <i class='flaticon2-information'></i> Prova sem bloqueio de tentativas</span>");
                                            echo(isset($Material) ? "<a class='btn btn-primary btn-bold mb-2 d-block' href='" . BASE . "/campus/download.php?mp={$course_id}-{$pr_id}' target='_blank'><i class='flaticon2-download-2'></i> DOWNLOAD DO MATERIAL DE APOIO</a>" : "");
                                            echo "<a href='#0' class='btn btn-success btn-bold btn-lg j_swal_action' callback='rr_Provas' callback_action='proofPlay' id='{$pr_id}' data-confirm-text='Iniciar Prova' data-confirm-message='Ao confirmar, você será redirecionado(a) para a prova e sua tentativa já será compudata em nosso sistema!<br/><br/>Inicie a prova após ter estudado o conteúdo do módulo e o material de apoio! Está preparado(a)?'><i class='flaticon2-file'></i> TENTAR NOVAMENTE</a>";
                                        endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            endforeach;
        endif; ?>

        <p>
            Você poderá acessar o seu ambiente online e revisar o material durante o período ativo da sua matrícula.
            Em caso de imprevistos durante a realização das provas, contate-nos pelo e-mail: <?= SITE_ADDR_EMAIL; ?>
        </p>
    </div>
</div>