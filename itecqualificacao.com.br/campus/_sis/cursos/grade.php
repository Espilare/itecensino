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

//GET COURSE
$CourseName = filter_input(INPUT_GET, 'c', FILTER_DEFAULT);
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
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <img src="../<?= $course_cover ?>" class="w-100">
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mt-4">
                            <h3 class="kt-font-light kt-font-bold"><?= $course_title ?></h3>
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
                    <?php if (SIMULATED_ENABLE_PROOFS): ?>
                        <div class="kt-portlet kt-iconbox kt-iconbox--primary kt-iconbox--animate">
                            <div class="kt-portlet__body">
                                <div class="kt-iconbox__body">
                                    <div class="kt-iconbox__icon">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                             viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"/>
                                                <path d="M8,3 L8,3.5 C8,4.32842712 8.67157288,5 9.5,5 L14.5,5 C15.3284271,5 16,4.32842712 16,3.5 L16,3 L18,3 C19.1045695,3 20,3.8954305 20,5 L20,21 C20,22.1045695 19.1045695,23 18,23 L6,23 C4.8954305,23 4,22.1045695 4,21 L4,5 C4,3.8954305 4.8954305,3 6,3 L8,3 Z"
                                                      fill="#000000" opacity="0.3"/>
                                                <path d="M11,2 C11,1.44771525 11.4477153,1 12,1 C12.5522847,1 13,1.44771525 13,2 L14.5,2 C14.7761424,2 15,2.22385763 15,2.5 L15,3.5 C15,3.77614237 14.7761424,4 14.5,4 L9.5,4 C9.22385763,4 9,3.77614237 9,3.5 L9,2.5 C9,2.22385763 9.22385763,2 9.5,2 L11,2 Z"
                                                      fill="#000000"/>
                                                <rect fill="#000000" opacity="0.3" x="10" y="9" width="7" height="2"
                                                      rx="1"/>
                                                <rect fill="#000000" opacity="0.3" x="7" y="9" width="2" height="2"
                                                      rx="1"/>
                                                <rect fill="#000000" opacity="0.3" x="7" y="13" width="2" height="2"
                                                      rx="1"/>
                                                <rect fill="#000000" opacity="0.3" x="10" y="13" width="7" height="2"
                                                      rx="1"/>
                                                <rect fill="#000000" opacity="0.3" x="7" y="17" width="2" height="2"
                                                      rx="1"/>
                                                <rect fill="#000000" opacity="0.3" x="10" y="17" width="7" height="2"
                                                      rx="1"/>
                                            </g>
                                        </svg>
                                    </div>
                                    <div class="kt-iconbox__desc">
                                        <a href="dashboard.php?wc=cursos/provas&c=<?= $CourseName ?>"
                                           class='btn btn-success btn-lg'>Acessar Provas</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="kt-portlet kt-iconbox kt-iconbox--primary kt-iconbox--animate">
                            <div class="kt-portlet__body">
                                <div class="kt-iconbox__body">
                                    <div class="kt-iconbox__icon">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                             viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"/>
                                                <rect fill="#000000" opacity="0.3" x="17" y="4" width="3" height="13"
                                                      rx="1.5"/>
                                                <rect fill="#000000" opacity="0.3" x="12" y="9" width="3" height="8"
                                                      rx="1.5"/>
                                                <path d="M5,19 L20,19 C20.5522847,19 21,19.4477153 21,20 C21,20.5522847 20.5522847,21 20,21 L4,21 C3.44771525,21 3,20.5522847 3,20 L3,4 C3,3.44771525 3.44771525,3 4,3 C4.55228475,3 5,3.44771525 5,4 L5,19 Z"
                                                      fill="#000000" fill-rule="nonzero"/>
                                                <rect fill="#000000" opacity="0.3" x="7" y="11" width="3" height="6"
                                                      rx="1.5"/>
                                            </g>
                                        </svg>
                                    </div>
                                    <div class="kt-iconbox__desc w-100">
                                        <h3 class="kt-iconbox__title">
                                            Seu progresso
                                        </h3>
                                        <div class="kt-iconbox__content">
                                            <div class="d-flex align-items-center pt-2">
                                                <div class="progress progress-xs mt-2 mb-2 w-100">
                                                    <div class="progress-bar bg-brand" role="progressbar"
                                                         style="width: <?= $CourseCompletedPercent ?>%;"
                                                         aria-valuenow="<?= $CourseCompletedPercent ?>"
                                                         aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <span class="ml-3 font-weight-bolder"><?= $CourseCompletedPercent ?>%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (SIMULATED_ENABLE_PROOFS): ?>
        <div class="kt-container text-center">
            <h3 class="kt-iconbox__title">Seu progresso</h3>
            <div class="kt-iconbox__content">
                <div class="d-flex align-items-center pt-2">
                    <div class="progress progress-xs mt-2 mb-2 w-100">
                        <div class="progress-bar bg-brand" role="progressbar"
                             style="width: <?= $CourseCompletedPercent ?>%;"
                             aria-valuenow="<?= $CourseCompletedPercent ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <span class="ml-3 font-weight-bolder"><?= $CourseCompletedPercent ?>%</span>
                </div>
            </div>
        </div>
    <?php endif; ?>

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
                $Read->FullRead("SELECT course_id FROM " . DB_SIMUL_PROOFS . " WHERE course_id = :cs AND module_id = :mod", "cs={$course_id}&mod={$module_id}");
                if ($Read->getResult()):
                    $Read->FullRead("SELECT p.pr_id, p.pr_minimum_average FROM " . DB_SIMUL_PROOFS . " p INNER JOIN " . DB_SIMUL_CLASSES . " cl ON cl.pr_id = p.pr_id WHERE p.course_id = :cs AND p.module_id = :mod", "cs={$course_id}&mod={$module_id}");
                    if ($Read->getResult()):
                        $Ranking = new Rank();
                        $BestNote = $Ranking->getBestNote($Read->getResult()[0]['pr_id'], $_SESSION['userLogin']['user_id'], 'proof');

                        if (!empty($BestNote) && $BestNote >= 1):
                            $BestNoteColor = ($BestNote < $Read->getResult()[0]['pr_minimum_average'] ? 'danger' : 'success');
                            $BestNoteTrigger = ($BestNote < $Read->getResult()[0]['pr_minimum_average'] ? 'Abaixo da média' : 'Parabéns! Você atingiu a média');
                            $proofNote = " <span class='kt-badge kt-badge--{$BestNoteColor} kt-badge--outline kt-badge--inline kt-badge--pill kt-badge--rounded' data-toggle='tooltip' title='{$BestNoteTrigger}'><i class='flaticon2-cup mr-2'></i> <b>NOTA {$BestNote}</b></span>";
                        endif;
                    else:
                        $proofNote = " <span class='kt-badge kt-badge--warning kt-badge--outline kt-badge--inline kt-badge--pill kt-badge--rounded' data-toggle='tooltip' title='A prova deste módulo ainda não foi feita'><i class='flaticon2-indent-dots mr-2'></i> <b>PROVA EM ABERTO</b></span>";
                    endif;
                else:
                    $proofNote = " <span class='kt-badge kt-badge--success kt-badge--outline kt-badge--inline kt-badge--pill kt-badge--rounded' data-toggle='tooltip' title='Este módulo não possui prova vinculada'><i class='flaticon2-checkmark mr-2'></i> <b>NÃO POSSUI PROVA</b></span>";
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
                                <hr class="m-0">
                            </div>
                            <table class="table-lg table-striped table-borderless table-hover grade-table">
                                <thead>
                                <tr>
                                    <th scope="col">Nome da Aula</th>
                                    <th scope="col"><span class="d-block text-center">Tempo da aula</span></th>
                                    <th scope="col"><span class="d-block text-center">Último Acesso</span></th>
                                    <th scope="col">Suporte</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $Read->ExeRead(DB_EAD_CLASSES, "WHERE module_id = :module ORDER BY class_order ASC", "module={$module_id}");
                                if (!$Read->getResult()):
                                    echo Erro("Ainda não existem aulas cadastradas para o módulo {$module_title}", E_USER_NOTICE);
                                else:
                                    foreach ($Read->getResult() as $CLASS):
                                        extract($CLASS);

                                        $Read->ExeRead(DB_EAD_STUDENT_CLASSES, "WHERE class_id = :class AND user_id = :user", "class={$class_id}&user={$user_id}");
                                        if ($Read->getResult()):
                                            extract($Read->getResult()[0]);
                                            $ClassViews = str_pad($student_class_views, 4, 0, 0);

                                            //MAKE ACESS DAYS
                                            $DayThis = new DateTime(date("Y-m-d H:i:s"));
                                            $DayPlay = new DateTime($student_class_play);
                                            $DaysDif = $DayThis->diff($DayPlay)->days;

                                            $ClassPlay = (!$student_class_play ? 'NUNCA' : ($DaysDif < 1 ? "Hoje" : ($DaysDif == 1 ? "Ontem" : str_pad($DaysDif, 2, 0, 0) . " dias")));
                                            $ClassCheck = ($student_class_check ? date("d/m/y", strtotime($student_class_check)) : null);
                                        else:
                                            $ClassViews = "0000";
                                            $ClassPlay = "Nunca";
                                            $ClassCheck = null;
                                        endif;

                                        //SUPPORT
                                        $Read->FullRead("SELECT support_status FROM " . DB_EAD_SUPPORT . " WHERE user_id = :user AND class_id = :class", "user={$user_id}&class={$class_id}");
                                        $TaskSupport = (!$Read->getResult() ? 'Não Abriu' : ($Read->getResult()[0]['support_status'] == 1 ? 'Em Aberto' : ($Read->getResult()[0]['support_status'] == 2 ? '<b>Respondida</b>' : 'Concluída'))); ?>
                                        <tr>
                                            <th scope="row">
                                                <a class="<?= $ClassCheck ? 'kt-font-success' : 'kt-font-dark' ?> row d-flex align-items-center"
                                                   data-toggle="tooltip" data-delay="500" data-placement="right"
                                                   title="<?= $ClassCheck ? 'Aula concluída' : 'Clique para acessar a aula' ?>"
                                                   href="dashboard.php?wc=cursos/aula&a=<?= $class_name; ?>&i=<?= $class_id; ?>">
                                                    <div class="col-auto">
                                                        <?php if ($ClassCheck): ?>
                                                            <span class="icon kt-bg-success kt-font-light"><i
                                                                        class="flaticon2-checkmark"></i></span>
                                                        <?php else: ?>
                                                            <span class="icon"><i
                                                                        class="flaticon2-hourglass-1"></i></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col">
                                                        <?= $class_title; ?>
                                                    </div>
                                                </a>
                                            </th>
                                            <td class="text-md-center"><?= $class_time; ?> min.</td>
                                            <td class="text-md-center"><?= $ClassPlay; ?></td>
                                            <td><?= $TaskSupport; ?></td>
                                        </tr>
                                    <?php
                                    endforeach;
                                endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php
            endforeach;
        endif;

        $Read->FullRead("SELECT course_id FROM " . DB_SIMUL_PROOFS . " WHERE course_id = :cs AND module_id IS NULL", "cs={$course_id}");
        if ($Read->getResult()):
            $Simul = $Read->getResult()[0];

            $Read->FullRead("SELECT p.pr_id, p.pr_minimum_average FROM " . DB_SIMUL_PROOFS . " p INNER JOIN " . DB_SIMUL_CLASSES . " cl ON cl.pr_id = p.pr_id WHERE p.course_id = :cs", "cs={$Simul['course_id']}");
            if ($Read->getResult()):
                echo 'emissao certificado';
                // if (empty($Ranking)):
                //     $Ranking = new Rank();
                // endif;
                // $BestNote = $Ranking->getBestNote($Read->getResult()[0]['simulated_id'], $_SESSION['userLogin']['user_id']);
                // $BestNoteColor = ($BestNote < $Read->getResult()[0]['simulated_minimum_average'] ? 'bar_red':'bar_green');
                // $BestNoteTrigger = ($BestNote < $Read->getResult()[0]['simulated_minimum_average'] ? 'Desculpe, você ficou abaixo da média!':'Parabéns! Você atingiu a média da prova geral deste curso');

                // if (!empty($BestNote) && $BestNote >= 1):
                //     echo ''
                //     . "<div class='course--total'>"
                //         . "<span class='{$BestNoteColor} required radius icon-clipboard wc_tooltip'>NOTA <b>{$BestNote}</b><span>{$BestNoteTrigger}</span></span><br/>";

                //         if ($course_certification_workload && EAD_STUDENT_CERTIFICATION):
                //             if ($BestNote > $Read->getResult()[0]['simulated_minimum_average']):
                //                 // na media
                //                 $Read->FullRead("SELECT certificate_key FROM " . DB_EAD_STUDENT_CERTIFICATES . " WHERE enrollment_id = :enrol", "enrol={$enrollment_id}");
                //                 if (!$Read->getResult()):
                //                     echo "<div class='icon-trophy bar_blue required radius jwc_ead_certification' id='{$enrollment_id}'>SOLICITAR CERTIFICADO</div>";
                //                 else:
                //                     echo "<a title='Salvar, Imprimir Certificado!' target='_blank' href='" . BASE . "/campus/campus.php?wc=cursos/imprimir&id={$Read->getResult()[0]['certificate_key']}' class='icon-printer icon-trophy bar_blue required radius '>IMPRIMIR CERTIFICADO</a>";
                //                 endif;
                //             else:
                //                 // abaixo da media    
                //                 echo "<div class='icon-trophy certification--info'>Emissão de certificado indisponível!</div>";
                //             endif;
                //         endif;
                //     echo "</div>";
                // endif;
            endif;
        endif; ?>
    </div>
</div>