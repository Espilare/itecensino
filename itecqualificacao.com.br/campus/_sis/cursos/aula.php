<?php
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

$ClassName = filter_input(INPUT_GET, 'a', FILTER_DEFAULT);
$ClassId = filter_input(INPUT_GET, 'i', FILTER_DEFAULT);
$Read->FullRead("SELECT course_id FROM " . DB_EAD_CLASSES . " WHERE class_id = :id", "id={$ClassId}");
$CourseId = $Read->getResult()[0]['course_id'];

if ($CourseId):
    $Read->FullRead("SELECT course_name, course_title FROM " . DB_EAD_COURSES . " WHERE course_id = :course", "course={$CourseId}");
    if ($Read->getResult()):
        $course_name = $Read->getResult()[0]['course_name'];
        $course_title = $Read->getResult()[0]['course_title'];
        $course_id = $CourseId;
    else:
        $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} houve um erro", "Não foi possível identificar o curso que você tentou acessar {$ClassId}"];
        header("Location: dashboard.php?wc=cursos/home");
        exit;
    endif;
endif;

if (!$ClassName):
    $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} erro ao acessar", "Não foi possível identificar a aula que você tentou acessar"];
    header("Location: dashboard.php?wc=cursos/grade&c={$course_name}");
    exit;
else:
    $Read->ExeRead(DB_EAD_CLASSES, "WHERE class_name = :id AND course_id = :course", "id={$ClassName}&course={$course_id}");
    if (!$Read->getResult()):
        $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} erro ao acessar", "Não foi possível identificar a aula que você tentou acessar"];
        header("Location: dashboard.php?wc=cursos/grade&c={$course_name}");
        exit;
    else:
        extract($Read->getResult()[0]);

        $Read->ExeRead(DB_EAD_COURSES, "WHERE course_id = :course", "course={$course_id}");
        extract($Read->getResult()[0]);

        //STUDENT CONTROL NAVIGATION RENEW
        $_SESSION['wc_student_course'] = $course_id;
    endif;
endif;

//VALID ENROLLMENT
$Read->ExeRead(DB_EAD_ENROLLMENTS, "WHERE course_id = :course AND user_id = :user", "course={$course_id}&user={$user_id}");
if (!$Read->getResult()):
    $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} acesso negado", "Você tentou acessar o curso {$course_name}, mas não é aluno dele"];
    header("Location: dashboard.php?wc=cursos/home");
    exit;
else: extract($Read->getResult()[0]);
    $_SESSION['wc_student_enrollment_id'] = ($_SESSION['userLogin']['user_level'] < 6 ? $enrollment_id : null);

    //ENROLLMENT EXPIRED
    if (!empty($enrollment_bonus)):
        $Read->LinkResult(DB_EAD_ENROLLMENTS, "enrollment_id", $enrollment_bonus, 'enrollment_end');
        if (!empty($Read->getResult()) && !empty($Read->getResult()[0]['enrollment_end']) && time() >= strtotime($Read->getResult()[0]['enrollment_end'])):
            $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} bônus bloqueado", "Desculpe {$user_name}, mas para acessar um bônus a assinatura ou curso que liberou o mesmo não pode estar expirado"];
            header("Location: dashboard.php?wc=cursos/home");
            exit;
        endif;
    elseif (!empty($enrollment_end) && time() >= strtotime($enrollment_end)):
        $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} acesso expirado", "Desculpe {$user_name}, mas sua assinatura ao curso {$course_title} expirou dia " . date("d/m/y \a\s H\hi", strtotime($enrollment_end)) . "."];
        header("Location: dashboard.php?wc=cursos/home");
        exit;
    endif;

    //UPDATE ENROLLMENT ACCESS
    $UpdateEnrollmentAcess = ['enrollment_access' => date("Y-m-d H:i:s")];
    $Update->ExeUpdate(DB_EAD_ENROLLMENTS, $UpdateEnrollmentAcess, "WHERE enrollment_id = :enrol", "enrol={$enrollment_id}");
endif;

//VALID MODULE
$Read->ExeRead(DB_EAD_MODULES, "WHERE course_id = :cs AND module_id = :mod", "cs={$course_id}&mod={$module_id}");
if (!$Read->getResult()):
    $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} erro ao acessar", "Desculpe {$user_name}, mas não foi possível identificar o módulo da aula {$class_title}."];
    header("Location: dashboard.php?wc=cursos/grade&c={$course_name}");
    exit;
else:
    extract($Read->getResult()[0]);

    //REQUEST MODULE SEARCH
    $Read->FullRead(
        "SELECT "
        . "COUNT(c.class_id) as class_pending, "
        . "m.module_title "
        . "FROM " . DB_EAD_CLASSES . " c "
        . "INNER JOIN " . DB_EAD_MODULES . " m ON m.module_id = c.module_id "
        . "WHERE m.course_id = :cs "
        . "AND m.module_order < :mo "
        . "AND m.module_required = 1 "
        . "AND c.class_id NOT IN(SELECT class_id FROM " . DB_EAD_STUDENT_CLASSES . " s WHERE s.course_id = :cs AND s.user_id = :us AND s.student_class_check IS NOT NULL) "
        . "GROUP BY m.module_title "
        . "ORDER BY m.module_order ASC, c.class_order ASC "
        . "LIMIT 1", "cs={$course_id}&mo={$module_order}&us={$user_id}"
    );

    //REQUEST MODULE VALIDATION
    $ClassesPendent = ($Read->getResult() ? $Read->getResult()[0]['class_pending'] : 0);
    if ($ClassesPendent > 0):
        if ($_SESSION['userLogin']['user_level'] <= 5):
            $_SESSION['trigger_controll'] = ["danger", "Módulo {$Read->getResult()[0]['module_title']} obrigatório", "Existem <b>{$Read->getResult()[0]['class_pending']} aulas pendente(s)</b> {$user_name}. Marque todas como concluídas para continuar o curso!"];
            header("Location: dashboard.php?wc=cursos/grade&c={$course_name}");
            exit;
        endif;
    endif;

    //VALID FOR MODULE TIME TO ACCESS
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
        $_SESSION['trigger_controll'] = ["danger", "Módulo {$module_title} bloqueado", "{$user_name}, acesse este módulo a partir do dia " . date("d/m/y \a\s H\hi", strtotime($module_release_date . "+{$module_release}days")) . "."];
        header("Location: dashboard.php?wc=cursos/grade&c={$course_name}");
        exit;
    endif;

    // PROVA :: VERIFICA SE FEZ A PROVA DO MODULO ANTERIOR
    if (SIMULATED_PROOFS_EAD_BLOCK):
        $Read->FullRead("SELECT m.module_id, m.module_title FROM " . DB_EAD_MODULES . " m WHERE m.course_id = :cs AND m.module_order < :ord", "cs={$course_id}&ord={$module_order}");
        if ($Read->getResult()):
            $PrevModule = $Read->getResult()[0];

            $Read->FullRead("SELECT 
                p.pr_id, p.pr_minimum_average
                FROM " . DB_SIMUL_PROOFS . " p 
                INNER JOIN " . DB_SIMUL_CLASSES . " cl ON cl.pr_id = p.pr_id 
                WHERE p.course_id = :cs AND p.module_id = :mod", "cs={$course_id}&mod={$PrevModule['module_id']}");

            if (!$Read->getResult()):
                $Read->FullRead("SELECT pr_id FROM " . DB_SIMUL_PROOFS . " WHERE course_id = :cs AND module_id = :mod", "cs={$course_id}&mod={$PrevModule['module_id']}");
                if ($Read->getResult()):
                    $_SESSION['trigger_controll'] = ["danger", "MÓDULO INDISPONÍVEL", "{$user_name}, antes de acessar as aulas deste módulo você deve obrigatoriamente fazer a prova do módulo anterior e tirar a média mínima!"];
                    header("Location: dashboard.php?wc=cursos/grade&c={$course_name}");
                    exit;
                endif;
            else:
                if (empty($Ranking)):
                    $Ranking = new Rank();
                endif;
                $BestNote = $Ranking->getBestNote($Read->getResult()[0]['pr_id'], $_SESSION['userLogin']['user_id'], 'proof');

                if ($BestNote < (int)$Read->getResult()[0]['pr_minimum_average']):
                    $_SESSION['trigger_controll'] = ["danger", "MÓDULO BLOQUEADO", "{$user_name}, infelizmente não será possível acessar este e os próximos módulos, pois na prova do módulo anterior <b>{$PrevModule['module_title']}</b> sua nota foi de <b>{$BestNote} pontos</b>, ficando abaixo da média de {$Read->getResult()[0]['simulated_minimum_average']} pontos da prova!<br/><br/> Para progredir e emitir o certificado você deve obter ao menos as médias mínimas impostas nas provas! Solicite mais detalhes à nossa equipe de suporte caso precise de mais tentativas ou re-fazer a prova anterior"];
                    header("Location: dashboard.php?wc=cursos/grade&c={$course_name}");
                    exit;
                endif;
            endif;
        endif;
    endif;
endif;

//VALID TASK AND COUNT CHECK
$DateThis = date('Y-m-d H:i:s');
$Read->ExeRead(DB_EAD_STUDENT_CLASSES, "WHERE user_id = :user AND course_id = :course AND class_id = :class", "user={$user_id}&course={$course_id}&class={$class_id}");
if ($Read->getResult()):
    extract($Read->getResult()[0]);

    if (empty($_SESSION['wc_student_class']) || $_SESSION['wc_student_class'] != $student_class_id):
        $UpdateStudenClass = ['student_class_play' => $DateThis, 'student_class_views' => $student_class_views + 1];
        $Update->ExeUpdate(DB_EAD_STUDENT_CLASSES, $UpdateStudenClass, "WHERE student_class_id = :class_id", "class_id={$student_class_id}");
        $student_class_views = $student_class_views + 1;
    endif;
else:
    $CreateStudentClass = ['user_id' => $user_id, 'enrollment_id' => $enrollment_id, 'course_id' => $course_id, 'class_id' => $class_id, 'student_class_play' => $DateThis, 'student_class_views' => 1];
    $Create = new Create;
    $Create->ExeCreate(DB_EAD_STUDENT_CLASSES, $CreateStudentClass);

    $Read->ExeRead(DB_EAD_STUDENT_CLASSES, "WHERE student_class_id = :class_id", "class_id={$Create->getResult()}");
    extract($Read->getResult()[0]);
endif;

//STUDENT CONTROL NAVIGATION
$_SESSION['wc_student_class'] = $student_class_id;
$_SESSION['wc_student_task'] = time();

//TASK VARS :: CLASS PREV
$ClassPreview = "<a href='dashboard.php?wc=cursos/grade&c={$course_name}' class='btn btn-lg d-block btn-outline-light text-left btn-bold'><i class='flaticon2-back'></i> Voltar ao Índice do Curso</a>";
$Read->FullRead("SELECT class_title, class_name, class_id FROM " . DB_EAD_CLASSES . " WHERE course_id = :course AND module_id = :module AND class_order < :order ORDER BY class_order DESC LIMIT 1", "course={$course_id}&module={$module_id}&order={$class_order}");
if ($Read->getResult()):
    $ClassPreview = "<a href='dashboard.php?wc=cursos/aula&a={$Read->getResult()[0]['class_name']}&i={$Read->getResult()[0]['class_id']}' class='btn btn-lg d-block btn-outline-light text-left btn-bold'><i class='flaticon2-back'></i> {$Read->getResult()[0]['class_title']}</a>";
else:
    $Read->FullRead("SELECT class_title, class_name, class_id FROM " . DB_EAD_CLASSES . " WHERE course_id = :course AND module_id = (SELECT module_id FROM " . DB_EAD_MODULES . " WHERE course_id = :course AND module_order < :order ORDER BY module_order DESC LIMIT 1) ORDER BY class_order DESC LIMIT 1", "course={$course_id}&order={$module_order}");
    if ($Read->getResult()):
        $ClassPreview = "<a href='dashboard.php?wc=cursos/aula&a={$Read->getResult()[0]['class_name']}&i={$Read->getResult()[0]['class_id']}' class='btn btn-lg d-block btn-outline-light text-left btn-bold'><i class='flaticon2-back'></i> {$Read->getResult()[0]['class_title']}</a>";
    endif;
endif;

//TASK VARS :: CLASS NEXT
$ClassNext = "<a href='dashboard.php?wc=cursos/grade&c={$course_name}' class='btn btn-lg d-block btn-outline-light text-right btn-bold'>Voltar ao Índice do Curso <i class='flaticon2-next pl-3 pr-0'></i></a>";
$Read->FullRead("SELECT class_title, class_name, class_id FROM " . DB_EAD_CLASSES . " WHERE course_id = :course AND module_id = :module AND class_order > :order ORDER BY class_order ASC LIMIT 1", "course={$course_id}&module={$module_id}&order={$class_order}");
if ($Read->getResult()):
    $ClassNext = "<a href='dashboard.php?wc=cursos/aula&a={$Read->getResult()[0]['class_name']}&i={$Read->getResult()[0]['class_id']}' class='btn btn-lg d-block btn-outline-light text-right btn-bold'>{$Read->getResult()[0]['class_title']} <i class='flaticon2-next pl-3 pr-0'></i></a>";
else:
    $Read->FullRead("SELECT class_title, class_name, class_id FROM " . DB_EAD_CLASSES . " WHERE course_id = :course AND module_id = (SELECT module_id FROM " . DB_EAD_MODULES . " WHERE course_id = :course AND module_order > :order ORDER BY module_order ASC LIMIT 1) ORDER BY class_order ASC LIMIT 1", "course={$course_id}&order={$module_order}");
    if ($Read->getResult()):
        $ClassNext = "<a href='dashboard.php?wc=cursos/aula&a={$Read->getResult()[0]['class_name']}&i={$Read->getResult()[0]['class_id']}' class='btn btn-lg d-block btn-outline-light text-right btn-bold'>{$Read->getResult()[0]['class_title']} <i class='flaticon2-next pl-3 pr-0'></i></a>";
    endif;
endif;

//SUPPORT
$Read->FullRead("SELECT support_status FROM " . DB_EAD_SUPPORT . " WHERE user_id = :user AND class_id = :class", "user={$user_id}&class={$class_id}");
$TaskSupport = (!$Read->getResult() ? 'Não Abriu' : ($Read->getResult()[0]['support_status'] == 1 ? '<b class="kt-font-danger">Em aberto</b>' : ($Read->getResult()[0]['support_status'] == 2 ? '<b class="kt-font-yellow">Respondido</b>' : '<b class="kt-font-success">Concluído</b>')));

// MATERIAL
if (!empty($class_material) && file_exists("../uploads/{$class_material}") && !is_dir("../uploads/{$class_material}")):
    $Material = "uploads/{$class_material}";
else:
    $Material = false;
endif;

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
                    <a href="dashboard.php?wc=cursos/grade&c=<?= $course_name ?>">
                        <?= $course_title ?>
                    </a>
                </span>
            </div>
            <span class="kt-subheader__separator kt-subheader__separator--v d-none d-sm-inline-block"></span>
            <div class="kt-subheader__group" id="kt_subheader_search">
                <span class="kt-subheader__desc" id="kt_subheader_total">
                    <?= $class_title ?>
                </span>
            </div>
        </div>
        <div class='d-flex align-items-center'>
            <a href="dashboard.php?wc=cursos/grade&c=<?= $course_name ?>" class="btn btn-primary"><i
                        class="flaticon2-left-arrow"></i> <b>Voltar ao Curso</b></a>
        </div>
    </div>
</div>

<div class="pg-aula">
    <div class="top-video kt-container kt-container--fluid kt-grid__item kt-grid__item--fluid">
        <div class="row d-flex align-items-center pt-5 pl-5 pr-5">
            <div class="col">
                <h3 class="kt-font-bolder"><?= $class_title; ?></h3>
            </div>
            <div class="col-auto details">
                <p class="d-inline-block mr-4">
                    <span class="d-block">Suporte</span>
                    <?= $TaskSupport; ?>
                </p>
                <p class="d-inline-block mr-4">
                    <span class="d-block">Tempo da Aula</span>
                    <?= $class_time; ?> min.
                </p>
                <p class="d-inline-block">
                    <span class="d-block">Visualizações</span>
                    <?= str_pad($student_class_views, 4, 0, 0); ?>
                </p>
            </div>
        </div>
        <?php
        if (isset($class_video)): ?>
            <div class="pl-5 pt-4 pr-5 mb-3">
                <div class="embed-responsive embed-responsive-16by9">
                    <?php if (is_numeric($class_video)): ?>
                        <iframe src="https://player.vimeo.com/video/<?= $class_video; ?>?title=0&amp;byline=0&amp;portrait=0"
                                width="640" height="360" frameborder="0" webkitallowfullscreen mozallowfullscreen
                                allowfullscreen></iframe>
                    <?php else: ?>
                        <iframe width="640" height="360"
                                src="https://www.youtube.com/embed/<?= $class_video; ?>?showinfo=0&amp;rel=0"
                                frameborder="0" allowfullscreen></iframe>
                    <?php endif; ?>
                </div>
            </div>
        <?php
        endif;
        ?>
        
        <div class="pl-5 pt-3 pr-5 pb-5">
            <div class="row buttons">
                <div class="col"><?= $ClassPreview ?></div>
                <div class="col"><?= $ClassNext ?></div>
                <div class="col-auto">
                    <div class="j_timeclass">
                        <a href="dashboard.php?wc=cursos/grade&c=<?= $course_name ?>" data-toggle="tooltip"
                           title="Retornar ao índice do curso"
                           class="btn btn-lg btn-outline-light btn-bold btn-icon mr-2"><i
                                    class="flaticon2-indent-dots"></i></a>
                        <?php
                        if (empty($student_class_check)):
                            if ($student_class_free || !EAD_STUDENT_CLASS_PERCENT):
                                echo '<a href="#0" class="btn btn-lg btn-outline-success btn-bold j_btn-task"><i class="flaticon2-checkmark"></i> Concluir Aula</a>';
                            else:
                                echo '<a href="#0" class="btn btn-lg btn-outline-success btn-bold j_btn-task disabled"><i class="flaticon2-hourglass"></i> Aula Pendente</a>';
                            endif;
                        else:
                            echo '<a href="#0" class="btn btn-lg btn-success btn-bold j_btn-task" data-toggle="tooltip" title="Aula concluída"><i class="flaticon2-checkmark"></i> ' . date("d/m/Y H\hi", strtotime($student_class_check)) . '</a>';
                        endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="aula-details kt-container kt-container--fluid kt-grid__item kt-grid__item--fluid pt-2">
        <div class="pl-5 pr-5 mt-5 mb-5">
            <div class="accordion accordion-toggle-arrow" id="accordionExample1">
                <div class="row d-flex align-items-center">
                    <div class="col-12 text-right" style="z-index:10">
                        <?php if (!empty($class_desc)): ?>
                            <button class="btn btn-outline-primary btn-bold  <?= !empty($Material) ? 'collapsed' : '' ?>"
                                    data-toggle="collapse" data-target="#collapseOne1">Detalhes
                            </button>
                        <?php endif; ?>
                        <button class="btn btn-outline-primary btn-bold <?= empty($Material) && empty($class_desc) ? '' : 'collapsed' ?>"
                                data-toggle="collapse" data-target="#collapseTwo1">Suporte da Aula
                        </button>
                        <button class="btn btn-outline-primary btn-bold <?= !empty($Material) ? '' : 'collapsed' ?>"
                                data-toggle="collapse" data-target="#collapseThree1">Arquivo e Downloads
                        </button>
                    </div>

                    <div class="col-12 kt-negative-spacing--3">
                        <?php if (!empty($class_desc)): ?>
                            <div id="collapseOne1" class="collapse <?= !empty($Material) ? '' : 'show' ?>"
                                 data-parent="#accordionExample1">
                                <h4 class="kt-font-bolder kt-font-dark mb-5">Detalhes da Aula</h4>
                                <div style="font-size:115%">
                                    <?= $class_desc ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div id="collapseTwo1"
                             class="collapse <?= empty($Material) && empty($class_desc) ? 'show' : '' ?>"
                             data-parent="#accordionExample1">
                            <h4 class="kt-font-bolder kt-font-dark mb-5">Fórum de suporte desta Aula</h4>

                            <?php
                            if (!$class_support):
                                echo Erro("<b class='text-center w-100 d-block'>Fórum fechado para a aula {$class_title}</b>", E_USER_NOTICE);
                            else:
                                // LISTA DE MENSAGENS ENVIADAS
                                echo '<div class="j_support">';
                                $Read->ExeRead(DB_EAD_SUPPORT, "WHERE class_id = :class AND (support_published = 1 OR user_id = {$_SESSION['userLogin']['user_id']} OR {$_SESSION['userLogin']['user_level']} > 5) ORDER BY support_status ASC, support_reply DESC, support_open DESC", "class={$class_id}");
                                if (!$Read->getResult()):
                                    echo Erro("Olá {$_SESSION['userLogin']['user_name']}, ainda não existem dúvidas ou respostas para <b class='ml-2'>{$class_title}</b>", E_USER_NOTICE);
                                else:
                                    foreach ($Read->getResult() as $Ticket):
                                        $Read->LinkResult(DB_USERS, "user_id", $Ticket['user_id']);
                                        $StudentSupport = $Read->getResult()[0];

                                        $StudentSupport['user_name'] = ($StudentSupport['user_name'] ? $StudentSupport['user_name'] : 'Novo');
                                        $StudentSupport['user_lastname'] = ($StudentSupport['user_lastname'] ? $StudentSupport['user_lastname'] : 'Aluno');

                                        $StudentUserThumb = "../uploads/{$StudentSupport['user_thumb']}";
                                        $StudentSupport['user_thumb'] = (file_exists($StudentUserThumb) && !is_dir($StudentUserThumb) ? "uploads/{$StudentSupport['user_thumb']}" : false);

                                        $TicketStatus = ($Ticket['support_status'] == 1 ? '<span class="kt-badge kt-badge--bolder kt-badge kt-badge--inline kt-badge--unified-danger">EM ABERTO</span>' : ($Ticket['support_status'] == 2 ? '<span class="kt-badge kt-badge--bolder kt-badge kt-badge--inline kt-badge--unified-primary">RESPONDIDO</span>' : ($Ticket['support_status'] == 3 ? '<span class="kt-badge kt-badge--bolder kt-badge kt-badge--inline kt-badge--unified-success">CONCLUÍDO</span>' : ''))); ?>

                                        <div class="kt-portlet kt-portlet--support mb-0 mt-5"
                                             id="<?= $Ticket['support_id']; ?>">
                                            <div class="kt-portlet__body">
                                                <div class="kt-widget kt-widget--user-profile-3">
                                                    <div class="kt-widget__top">
                                                        <?php
                                                        if ($StudentSupport['user_thumb']):
                                                            echo "<div class='kt-widget__media'><img src='../tim.php?src={$StudentSupport['user_thumb']}&w=280&h=280'></div>";
                                                        else:
                                                            $Letters = array();
                                                            $Letters[0] = substr($StudentSupport['user_name'], 0, 1);
                                                            $Letters[1] = substr($StudentSupport['user_lastname'], 0, 1);
                                                            echo "<div class='kt-widget__pic kt-widget__pic--primary kt-font-primary kt-font-bolder kt-font-light'>" . implode('', $Letters) . "</div>";
                                                        endif; ?>
                                                        <div class="kt-widget__content">
                                                            <div class="kt-widget__head">
                                                                <div class="kt-widget__user">
                                                                        <span class="kt-widget__username mr-3">
                                                                            <b class="kt-font-boldest"><?= "{$StudentSupport['user_name']} {$StudentSupport['user_lastname']}" ?></b>
                                                                            <span class="kt-font-md ml-2">perguntou dia <?= date("d/m/Y H\hi", strtotime($Ticket['support_open'])); ?></span>
                                                                        </span>
                                                                    <?= $TicketStatus; ?>
                                                                </div>
                                                            </div>
                                                            <div class="kt-widget__info mt-4">
                                                                <div class="kt-widget__desc kt-font-lg"><?= $Ticket['support_content']; ?></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <?php
                                        echo ($Ticket['user_id'] == $_SESSION['userLogin']['user_id']) ? "<div class='j_support-response' id='{$Ticket['support_id']}'>" : null;

                                        // RESPOSTAS AO TIKCET
                                        $StudentReply = null;
                                        $Read->ExeRead(DB_EAD_SUPPORT_REPLY, "WHERE support_id = :support ORDER BY response_open ASC", "support={$Ticket['support_id']}");
                                        if ($Read->getResult()):
                                            foreach ($Read->getResult() as $Reply):
                                                $Read->LinkResult(DB_USERS, "user_id", $Reply['user_id']);
                                                $StudentReply = $Read->getResult()[0];

                                                $StudentReply['user_name'] = ($StudentReply['user_name'] ? $StudentReply['user_name'] : 'Novo');
                                                $StudentReply['user_lastname'] = ($StudentReply['user_lastname'] ? $StudentReply['user_lastname'] : 'Aluno');

                                                $StudentReplyThumb = "../uploads/{$StudentReply['user_thumb']}";
                                                $StudentReply['user_thumb'] = (file_exists($StudentReplyThumb) && !is_dir($StudentReplyThumb) ? "uploads/{$StudentReply['user_thumb']}" : false);
                                                ?>

                                                <div class="kt-portlet kt-portlet--support mb-0 ml-5 response <?= ($StudentReply['user_level'] > 5 ? 'admin' : ''); ?>">
                                                    <div class="kt-portlet__body">
                                                        <div class="kt-widget kt-widget--user-profile-3">
                                                            <div class="kt-widget__top">
                                                                <?php
                                                                if ($StudentReply['user_thumb']):
                                                                    echo "<div class='kt-widget__media'><img src='../tim.php?src={$StudentReply['user_thumb']}&w=280&h=280'></div>";
                                                                else:
                                                                    $Letters = array();
                                                                    $Letters[0] = substr($StudentReply['user_name'], 0, 1);
                                                                    $Letters[1] = substr($StudentReply['user_lastname'], 0, 1);
                                                                    echo "<div class='kt-widget__pic kt-widget__pic--primary kt-font-primary kt-font-bolder kt-font-light'>" . implode('', $Letters) . "</div>";
                                                                endif; ?>
                                                                <div class="kt-widget__content">
                                                                    <div class="kt-widget__head">
                                                                        <div class="kt-widget__user">
                                                                                <span class="kt-widget__username mr-3">
                                                                                    <b class="kt-font-boldest"><?= "{$StudentReply['user_name']} {$StudentReply['user_lastname']}" ?></b>
                                                                                    <span class="kt-font-md ml-2">respondeu em <?= date("d/m/Y H\hi", strtotime($Reply['response_open'])); ?></span>
                                                                                </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="kt-widget__info mt-4">
                                                                        <div class="kt-widget__desc kt-font-lg"><?= $Reply['response_content']; ?></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php
                                            endforeach;
                                        endif;
                                        echo ($Ticket['user_id'] == $_SESSION['userLogin']['user_id']) ? "</div>" : null;

                                        echo '<div class="support-footer text-right ' . (!empty($StudentReply) ? 'ml-5' : '') . '">';
                                        //SUPPORT :: REVIEW PRESENTATION
                                        $ReviewPositive = '<span class="fas fa-star kt-font-success"></span>';
                                        $ReviewNegative = '<span class="fas fa-star kt-font-danger" style="opacity:.8"></span>';
                                        $ReviewTicket = ($Ticket['support_review'] ? str_repeat($ReviewPositive, $Ticket['support_review']) . str_repeat($ReviewNegative, 5 - $Ticket['support_review']) : '');
                                        echo "<span class='review j_review_target mr-3'>{$ReviewTicket}</span>";

                                        //SUPPORT :: NEW OR UPDATE REVIEW
                                        if ($Ticket['user_id'] == $_SESSION['userLogin']['user_id'] && !empty($StudentReply)):
                                            echo "<span class='btn btn-primary mr-3 j_ajaxModal' callback='rr_Campus' callback_action='supportRatingModal' callback_id='{$Ticket['support_id']}'><i class='fas fa-heart'></i> AVALIAR SUPORTE</span>";
                                        endif;

                                        //SUPPORT :: RESPONSE ADD
                                        if (EAD_TASK_SUPPORT_STUDENT_RESPONSE || $_SESSION['userLogin']['user_id'] == $Ticket['user_id'] || $_SESSION['userLogin']['user_level'] > 5):
                                            echo "<a href='#0' class='btn btn-success j_ajaxModal' callback='rr_Campus' callback_action='supportResponseModal' callback_id='{$Ticket['support_id']}'><i class='fas fa-comment-dots'></i> <b>ADICIONAR UMA RESPOSTA</b></a>";
                                        endif;
                                        echo '</div>';
                                    endforeach;
                                endif;
                                echo '</div>'; ?>

                                <!-- FORM PARA ENVIO DE SUPORTE -->
                                <div class="support-form mt-5">
                                    <?php
                                    //QTDE SUPPORT WITHOUT REVIEW
                                    $Read->ExeRead(DB_EAD_SUPPORT, "WHERE user_id = :user AND support_review IS NULL AND support_status = 1 AND class_id IN (SELECT class_id FROM " . DB_EAD_CLASSES . " WHERE course_id = :course)", "user={$_SESSION['userLogin']['user_id']}&course={$course_id}");
                                    if (EAD_TASK_SUPPORT_PENDING_REVIEW > 0 && $Read->getRowCount() >= EAD_TASK_SUPPORT_PENDING_REVIEW): ?>
                                        <article class="wc_ead_student_task_ticket_closed">
                                            <div class="box box_bar al_center wc_ead_student_task_ticket_closed_icon">
                                                <span class="icon-heart icon-notext font_red"></span>
                                            </div>
                                            <div class="box box_side">
                                                <h3>Avalie nosso suporte <?= $user_name; ?></h3>
                                                <p>Faz sentido para você ter o melhor suporte em seu curso? <b>Nesse
                                                        momento você
                                                        tem <?= $Read->getRowCount() . ($Read->getRowCount() == 1 ? ' ticket' : ' tickets') ?>
                                                        em aberto,</b> e para ter o melhor suporte precisamos de sua
                                                    ajuda. Você só precisa avaliar nossas respostas para voltar a abrir
                                                    novos tickets.</p>
                                                <p class="icon-info" style="margin-bottom: 25px;">Volte ao íncice do seu
                                                    curso, encontre aulas com tickets marcados como RESPONDIDOS, avalie
                                                    nosso suporte e pronto...</p>
                                                <a title="Acessar Íncide do Curso <?= $course_title; ?>"
                                                   href="<?= BASE; ?>/campus/dashboard.php?wc=cursos/grade&c=<?= $course_name; ?>"
                                                   class="btn btn_green btn_medium icon-arrow-left"><i
                                                            class="flaticon2-indent-dots"></i> ACESSAR ÍNDICE DO
                                                    CURSO</a>
                                            </div>
                                        </article>
                                    <?php
                                    else: ?>
                                        <form name="support" action="" method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="callback" value="rr_Campus"/>
                                            <input type="hidden" name="callback_action" value="supportNew"/>
                                            <p><b>Envie aqui a sua dúvida</b>:</p>
                                            <textarea class="form-control work_mce_basic" name="ticket_content"
                                                      rows="7"></textarea>
                                            <div class="mt-3 text-right">
                                                <button class="btn btn-lg btn-primary"><i
                                                            class="fas fa-comment-dots"></i> ENVIAR MINHA DÚVIDA
                                                </button>
                                            </div>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div id="collapseThree1" class="collapse <?= !empty($Material) ? 'show' : '' ?>"
                             data-parent="#accordionExample1">
                            <h4 class="kt-font-bolder kt-font-dark mb-5">Arquivo e Downloads</h4>
                            <?php
                            if (!empty($Material)):
                                echo ''
                                    . '<div class="row">'

                                    // FOREACH CASO SEJA MAIS DE UM ARQUIVO
                                    . "<div class='col-xl-2 col-md-3 col-sm-6'>"
                                    . "<a href='" . BASE . "/campus/download.php?ma={$class_id}' target='_blank' class='kt-portlet'>"
                                    . "<div class='kt-portlet__body'>"
                                    . "<div class='kt-widget__files'>"
                                    . "<div class='kt-widget__media'>"
                                    . "<img class='kt-widget__img kt-hidden-' src='" . BASE . "/campus/_assets/media/files/zip.svg'>"
                                    . "</div>"
                                    . "<span class='kt-widget__desc pt-3'>Material de Apoio.zip</span>"
                                    . "</div>"
                                    . "</div>"
                                    . "</a>"
                                    . "</div>"
                                    . '</div>';
                            else:
                                echo Erro("Nenhum material anexado à essa aula", E_USER_NOTICE);
                            endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
