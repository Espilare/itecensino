<?php
if (empty($Read)): $Read = new Read; endif;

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
$Read->ExeRead(DB_SIMUL_ORDERS, "WHERE user_id = :user AND order_status = :status", "user={$user_id}&status=chargeback");
if ($Read->getResult()):
    header("Location: " .BASE. "/campus/dashboard.php?wc=home");
    exit;
endif;

//GET COURSE
$CourseName = filter_input(INPUT_GET, 's', FILTER_DEFAULT);
if (!$CourseName):
    $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} houve um erro", "Não foi possível identificar o simulado que você tentou acessar"];
    header("Location: " .BASE. "/campus/dashboard.php?wc=simulados/home");
    exit;
else:
    $Read->ExeRead(DB_SIMUL, "WHERE course_name = :name", "name={$CourseName}");
    if (!$Read->getResult()):
        $_SESSION['trigger_controll'] = ["warning", "Oppps {$user_name} houve um erro", "Não foi possível identificar o simulado que você tentou acessar"];
        header("Location: " .BASE. "/campus/dashboard.php?wc=simulados/home");
        exit;
    else:
        extract($Read->getResult()[0]);

        //STUDENT CONTROL NAVIGATION
        unset($_SESSION['student_proof']);
        $_SESSION['student_course'] = $course_id;

        $Read->LinkResult(DB_USERS, "user_id", $course_author, "user_name, user_lastname");
        $CourseTutor = $Read->getResult()[0];

        $Read->LinkResult(DB_SIMUL_SEGMENTS, "segment_id", $course_segment);
        if ($Read->getResult()):
            $SimulSegment = $Read->getResult()[0];
        endif;

        // TIME AND QUESTIONS
        $Read->FullRead("SELECT COUNT(ques_id) AS OptionsCount FROM " . DB_SIMUL_QUEST . " WHERE simulated_id = :id", "id={$course_id}");
        $OptionsCount = $Read->getResult()[0]['OptionsCount'];

        if ($course_timer_type == 1):
            $CourseTime['title'] = 'Duração do Simulado'; 
            $Horas = floor($course_timer / 60);
            $Minutos = $course_timer % 60;
            $CourseTime['time'] = $Horas . "h " . $Minutos . 'm'; 
            $CourseTime['description'] = 'fazer o simulado em no máximo ' . $Horas . ($Horas == 1 ? ' hora ' : ' horas ') . " e " . $Minutos . ' minutos'; 
            $dateStatus = true;
        else:
            // DISPONIBILIDADE
            $dateIn = strtotime($course_timer_datein);
            $dateOut = strtotime($course_timer_dateout);
            $dateNow = strtotime(date('Y-m-d H:i:s'));
            $dateStatus = true;

            if ($dateNow < $dateIn):
                $dateStatus = false;
                $dateDescr = "Disponível a partir de " . date('d.m.Y \à\s H:i', strtotime($course_timer_datein)) . ' até ' . date('d.m.Y \à\s H:i', strtotime($course_timer_dateout));
                $dateAlert = 'Seu simulado estará disponível a partir de ' . date('d/m/Y \à\s H:i', strtotime($course_timer_datein)) . ". E o acesso irá finalizar em " . date('d/m/Y \à\s H:i', strtotime($course_timer_dateout));
            elseif ($dateNow < $dateOut):
                $dateDescr = "Disponível até " . date('d.m.Y \à\s H:i', strtotime($course_timer_dateout));
            else:
                $dateStatus = false;
                $dateDescr = "Acesso expirado em " . date('d.m.Y \à\s H:i', strtotime($course_timer_dateout));
                $dateAlert = 'Desculpe mas a disponibilidade deste simulado encerrou dia ' . date('d/m/Y \à\s H:i', strtotime($course_timer_dateout));
            endif;

            $CourseTime['title'] = 'Disponibilidade do Simulado'; 
            $CourseTime['time'] = "<p class='p-2 kt-badge kt-font-lg mt-2 kt-badge--" .($dateStatus ? 'success' : 'danger'). " kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold' data-toggle='tooltip' title='{$dateDescr}'>" .($dateStatus ? 'Disponível' : 'Indisponível'). "</p>";
            $CourseTime['description'] = 'fazer o simulado entre ' . date('d/m/Y \à\s H:i', strtotime($course_timer_datein)) . " e " . date('d/m/Y \à\s H:i', strtotime($course_timer_dateout)); 
        endif;
    endif;
endif;

//VALID ENROLLMENT
$Read->ExeRead(DB_SIMUL_ENROLLMENTS, "WHERE course_id = :course AND user_id = :user", "course={$course_id}&user={$user_id}");
if (!$Read->getResult()):
    $_SESSION['trigger_controll'] = ["warning", "Acesso negado {$user_name}", "Você tentou acessar o simulado <b>{$course_title}</b> mas não está matriculado(a) nele!"];
    header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/home");
    exit;
else:
    extract($Read->getResult()[0]);

    //ENROLLMENT EXPIRED
    if (!empty($enrollment_bonus)):
        $Read->LinkResult(DB_SIMUL_ENROLLMENTS, "enrollment_id", $enrollment_bonus, 'enrollment_end');
        if (!empty($Read->getResult()) && !empty($Read->getResult()[0]['enrollment_end']) && time() >= strtotime($Read->getResult()[0]['enrollment_end'])):
            $_SESSION['trigger_controll'] = ["warning", "Oppsss, bônus bloqueado", "Desculpe, mas para continuar com este simulado bônus o acesso ao simulado que liberou o mesmo não pode estar expirado"];
            header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/home");
            exit;
        endif;
    elseif (!empty($enrollment_end) && time() >= strtotime($enrollment_end)):
        $_SESSION['trigger_controll'] = ["danger", "Oppsss, acesso expirado!", "Desculpe {$user_name}, mas seu acesso ao simulado <b>{$course_title}</b> expirou dia " . date("d/m/y \a\s H\hi", strtotime($enrollment_end)) . "."];
        header("Location: " . BASE . "/campus/dashboard.php?wc=simulados/home");
        exit;
    endif;

    //UPDATE ENROLLMENT ACCESS
    $UpdateEnrollmentAcess = ['enrollment_access' => date("Y-m-d H:i:s")];
    $Update->ExeUpdate(DB_SIMUL_ENROLLMENTS, $UpdateEnrollmentAcess, "WHERE enrollment_id = :enrol", "enrol={$enrollment_id}");
endif;

//COURSE VARS
$course_cover = (file_exists("uploads/{$course_cover}") && !is_dir("uploads/{$course_cover}") ? "uploads/{$course_cover}" : 'admin/_img/no_image.jpg');
if (!empty($course_pdf) && file_exists('../uploads/' . $course_pdf) && !is_dir('../uploads/' . $course_pdf)):
    $Material = true;
endif;
require '_sis/simulados/files/autoload.inc.php';

?>
<div class="kt-subheader kt-grid__item mb-0" id="kt_subheader">
    <div class="kt-container kt-container--fluid ">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                <a href="dashboard.php?wc=simulados/home">Meus Simulados</a>
            </h3>
            <span class="kt-subheader__separator kt-subheader__separator--v d-none d-sm-inline-block"></span>
            <div class="kt-subheader__group" id="kt_subheader_search">
                <span class="kt-subheader__desc" id="kt_subheader_total">
                    <?= $course_title ?>
                </span>
            </div>
        </div>
        <div class='d-flex align-items-center'>
            <a href="dashboard.php?wc=simulados/home" class="btn btn-primary"><i class="flaticon2-left-arrow"></i> <b>Voltar aos Simulados</b></a>
        </div>
    </div>
</div>

<div class="kt-content kt-content--fit-top  kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor pg-detalhes">
    <div class="kt-sc-license" style="background-image: url('./_assets/media/bg/bg-1.jpg')">
        <div class="kt-container ">
            <div class="kt-sc__top">
                <h3 class="kt-sc__title">
                    <?= $course_title ?>
                </h3>
                <div class="kt-sc__nav">
                    <span class="kt-font-bold kt-font-light"><?= SITE_NAME ?></span>
                </div>
            </div>
        </div>
    </div><div class="kt-negative-spacing--7"></div>

    <div class="kt-grid__item">
        <div class="kt-container position-relative" style="z-index:1">
            <div class="row">
                <div class="col-lg-4">
                    <div class="kt-portlet kt-iconbox kt-iconbox--primary kt-iconbox--animate-slow">
                        <div class="kt-portlet__body">
                            <div class="kt-iconbox__body">
                                <div class="kt-iconbox__icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="kt-svg-icon">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24" />
                                            <path d="M8,3 L8,3.5 C8,4.32842712 8.67157288,5 9.5,5 L14.5,5 C15.3284271,5 16,4.32842712 16,3.5 L16,3 L18,3 C19.1045695,3 20,3.8954305 20,5 L20,21 C20,22.1045695 19.1045695,23 18,23 L6,23 C4.8954305,23 4,22.1045695 4,21 L4,5 C4,3.8954305 4.8954305,3 6,3 L8,3 Z" fill="#000000" opacity="0.3" />
                                            <path d="M10.875,15.75 C10.6354167,15.75 10.3958333,15.6541667 10.2041667,15.4625 L8.2875,13.5458333 C7.90416667,13.1625 7.90416667,12.5875 8.2875,12.2041667 C8.67083333,11.8208333 9.29375,11.8208333 9.62916667,12.2041667 L10.875,13.45 L14.0375,10.2875 C14.4208333,9.90416667 14.9958333,9.90416667 15.3791667,10.2875 C15.7625,10.6708333 15.7625,11.2458333 15.3791667,11.6291667 L11.5458333,15.4625 C11.3541667,15.6541667 11.1145833,15.75 10.875,15.75 Z" fill="#000000" />
                                            <path d="M11,2 C11,1.44771525 11.4477153,1 12,1 C12.5522847,1 13,1.44771525 13,2 L14.5,2 C14.7761424,2 15,2.22385763 15,2.5 L15,3.5 C15,3.77614237 14.7761424,4 14.5,4 L9.5,4 C9.22385763,4 9,3.77614237 9,3.5 L9,2.5 C9,2.22385763 9.22385763,2 9.5,2 L11,2 Z" fill="#000000" />
                                        </g>
                                    </svg> 
                                </div>
                                <div class="kt-iconbox__desc">
                                    <h3 class="kt-iconbox__title">
                                        <?= $OptionsCount ?> Questões
                                    </h3>
                                    <div class="kt-iconbox__content">
                                        <?= $OptionsCount ?> questões para você testar o seu aprendizado durante a preparação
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
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M12,22 C7.02943725,22 3,17.9705627 3,13 C3,8.02943725 7.02943725,4 12,4 C16.9705627,4 21,8.02943725 21,13 C21,17.9705627 16.9705627,22 12,22 Z" fill="#000000" opacity="0.3"/>
                                            <path d="M11.9630156,7.5 L12.0475062,7.5 C12.3043819,7.5 12.5194647,7.69464724 12.5450248,7.95024814 L13,12.5 L16.2480695,14.3560397 C16.403857,14.4450611 16.5,14.6107328 16.5,14.7901613 L16.5,15 C16.5,15.2109164 16.3290185,15.3818979 16.1181021,15.3818979 C16.0841582,15.3818979 16.0503659,15.3773725 16.0176181,15.3684413 L11.3986612,14.1087258 C11.1672824,14.0456225 11.0132986,13.8271186 11.0316926,13.5879956 L11.4644883,7.96165175 C11.4845267,7.70115317 11.7017474,7.5 11.9630156,7.5 Z" fill="#000000"/>
                                        </g>
                                    </svg>
                                </div>
                                <div class="kt-iconbox__desc">
                                    <h3 class="kt-iconbox__title">
                                        <span class="kt-font-sm d-block"><?= $CourseTime['title'] ?></span>
                                        <?= $CourseTime['time'] ?>
                                    </h3>
                                    <div class="kt-iconbox__content">
                                        Assim como em concursos, este simulado possui um tempo pré-determinado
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
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M10.5,5 L19.5,5 C20.3284271,5 21,5.67157288 21,6.5 C21,7.32842712 20.3284271,8 19.5,8 L10.5,8 C9.67157288,8 9,7.32842712 9,6.5 C9,5.67157288 9.67157288,5 10.5,5 Z M10.5,10 L19.5,10 C20.3284271,10 21,10.6715729 21,11.5 C21,12.3284271 20.3284271,13 19.5,13 L10.5,13 C9.67157288,13 9,12.3284271 9,11.5 C9,10.6715729 9.67157288,10 10.5,10 Z M10.5,15 L19.5,15 C20.3284271,15 21,15.6715729 21,16.5 C21,17.3284271 20.3284271,18 19.5,18 L10.5,18 C9.67157288,18 9,17.3284271 9,16.5 C9,15.6715729 9.67157288,15 10.5,15 Z" fill="#000000"/>
                                            <path d="M5.5,8 C4.67157288,8 4,7.32842712 4,6.5 C4,5.67157288 4.67157288,5 5.5,5 C6.32842712,5 7,5.67157288 7,6.5 C7,7.32842712 6.32842712,8 5.5,8 Z M5.5,13 C4.67157288,13 4,12.3284271 4,11.5 C4,10.6715729 4.67157288,10 5.5,10 C6.32842712,10 7,10.6715729 7,11.5 C7,12.3284271 6.32842712,13 5.5,13 Z M5.5,18 C4.67157288,18 4,17.3284271 4,16.5 C4,15.6715729 4.67157288,15 5.5,15 C6.32842712,15 7,15.6715729 7,16.5 C7,17.3284271 6.32842712,18 5.5,18 Z" fill="#000000" opacity="0.3"/>
                                        </g>
                                    </svg>
                                </div>
                                <div class="kt-iconbox__desc">
                                    <h3 class="kt-iconbox__title">
                                        <span class="kt-font-sm d-block">Quantidade de Tentativas</span>
                                        <?php
                                        if (!empty($course_attempts) && $course_attempts >= 1):
                                            $Attemps['title'] = $course_attempts . ($course_attempts == 1 ? ' Tentativa': ' Tentativas');
                                            $Attemps['descr'] = "Você tem o total de {$Attemps['title']} para testar seus conhecimentos";
                                        else:
                                            $Attemps['title'] = 'Ilimitado';
                                            $Attemps['descr'] = 'Você pode testar seus conhecimentos quantas vezes achar necessário';
                                        endif;
                                        echo $Attemps['title']; ?>
                                    </h3>
                                    <div class="kt-iconbox__content">
                                        <?= $Attemps['descr'] ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="kt-grid__item mt-5">
        <div class="kt-container">
            <div class="row">
                <div class="col-md-5">
                    <h3 class="kt-font-dark"><i class="flaticon-network mr-3"></i> Ranking</h3>
                    <div class="kt-grid__item kt-app__toggle kt-app__aside kt-app__aside--lg kt-app__aside--fit mt-4" id="kt_chat_aside">
                        <!--begin::Portlet-->
                        <div class="kt-portlet kt-portlet--last">
                            <div class="kt-portlet__body">
                                <div class="kt-widget kt-widget--users">
                                    <div class="kt-scroll kt-scroll--pull">
                                        <div class="kt-widget__items">
                                            <?php
                                            // RANKING
                                            $Ranking = new Rank();
                                            $setRanking = null;
                                            $Rank = $Ranking->getRanking($course_id);
                                            if (!empty($Rank)):
                                                $i = 1;
                                                $setAllRanking = count($Rank);
                                                foreach ($Rank as $ProofRank):
                                                    extract($ProofRank);
                                                    if ($proof_media >= 1):
                                                        // GET USER THUMB
                                                        $UserThumb = BASE. "/tim.php?src=admin/_img/no_image.jpg";
                                                        if (file_exists('../uploads/' . $user_thumb) && !is_dir('../uploads/' . $user_thumb)):
                                                            $UserThumb = BASE . '/tim.php?src=uploads/' . $user_thumb;
                                                        endif;

                                                        $setRanking[] = [
                                                            'rk_id' => $i,
                                                            'rk_thumb' => "{$UserThumb}&w=80&h=80",
                                                            'rk_note' => $proof_media,
                                                            'rk_name' => $user
                                                        ];
                                                        $i++;
                                                    endif;
                                                endforeach; 
                                            endif;
                                            
                                            if (empty($setRanking)):
                                                echo Erro("Este simulado ainda não teve nenhuma tentativa para criar um Ranking com melhores colocados. Seja o primeiro", E_USER_NOTICE);
                                                echo '<p class="mt-4 text-center">No ranking são exibidas apenas notas acima de zero.</p>';
                                            else:
                                                $C = 1;
                                                foreach ($setRanking as $Data):
                                                    echo ''
                                                    . "<div class='kt-widget__item'>"
                                                        . "<span class='kt-media kt-media--circle'>"
                                                            . "<img src='{$Data['rk_thumb']}'>"
                                                        . "</span>"
                                                        . "<div class='kt-widget__info'>"
                                                            . "<div class='kt-widget__section'>"
                                                                . "<span class='kt-widget__username' style='pointer-events:none'>{$Data['rk_name']}</span>"
                                                            . "</div>"
                                                            . "<span class='kt-widget__desc'>Nota &nbsp;&nbsp;&bull;&nbsp;&nbsp; {$Data['rk_note']} </span>"
                                                        . "</div>"
                                                        . "<div class='kt-widget__action'>"
                                                            . "<span class='kt-badge kt-badge--success kt-font-bold mt-3'>{$C}</span>"
                                                        . "</div>"
                                                    . "</div>";
                                                    $C++;
                                                endforeach;
                                            endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-md-7">
                    <?php
                    // GET CLASS 
                    $Read->FullRead("SELECT cl.* FROM " . DB_SIMUL_CLASSES . " cl WHERE simulated_id = :cs AND user_id = :us AND student_class_play IS NOT NULL ORDER BY student_class_play ASC", "cs={$course_id}&us={$_SESSION['userLogin']['user_id']}");
                    $AllAttemps = $Read->getRowCount();
                    if ($Read->getResult()):

                        // JA FEZ AO MENOS UM SIMULADO ?>
                        <h3 class="kt-font-dark"><i class="flaticon-line-graph mr-3"></i> Meu Rendimento </h3>
                        <div class="kt-grid__item  mt-4">
                            <div class="kt-portlet">
                                <div class="kt-portlet__body">
                                    
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Tempo Restante</th>
                                                <th scope="col"><span class="text-center d-block">Nota</span></th>
                                                <th scope="col"><span class="text-center d-block">Status</span></th>
                                                <th scope="col">&nbsp;</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            foreach ($Read->getResult() as $Simul):
                                                extract($Simul);

                                                // CONTROLE DE ACESSO
                                                if ($course_timer_type == 1):
                                                    $MaxPlayDate = date("Y-m-d H:i:s", strtotime("+ $Horas hours $Minutos minutes", strtotime($student_class_play)));
                                                    $ReleaseUnlock = strtotime($MaxPlayDate);
                                                    $ModuleUnlocked = ($ReleaseUnlock <= time() ? true : ($student_class_check ? true : false));
                                                    $ModuleUnlockDate = date("d/m/Y \à\s H\hi", strtotime($MaxPlayDate));
                                                    
                                                    $Timeleft = !empty($student_class_play) ? date("Y-m-d H:i:s", strtotime("+{$course_timer} minutes", strtotime($student_class_play))) : date("Y-m-d H:i:s", strtotime("+{$course_timer} minutes"));
                                                else:
                                                    $dateIn = strtotime($course_timer_datein);
                                                    $dateOut = strtotime($course_timer_dateout);
                                                    $dateNow = strtotime(date('Y-m-d H:i:s'));
                                                    $SimulTime = date('d/m/Y \à\s H:i \h', strtotime($course_timer_dateout));
                                                    $ModuleUnlocked = true;

                                                    if ($dateNow < $dateOut && $student_class_check != 1):
                                                        $ModuleUnlocked = false;
                                                        $Timeleft = date("Y-m-d H:i:s", strtotime($course_timer_dateout));
                                                    else:
                                                        $Timeleft = !empty($student_class_play) ? date("Y-m-d H:i:s", strtotime("+{$course_timer} minutes", strtotime($student_class_play))) : date("Y-m-d H:i:s", strtotime("+{$course_timer} minutes"));
                                                    endif;
                                                endif;

                                                if (!$ModuleUnlocked && $_SESSION['userLogin']['user_level'] < 6):
                                                    // A SIMULAÇÃO AINDA ESTÁ EM ABERTO
                                                    echo ''
                                                    . '<tr>'
                                                        . "<th scope='row'>#" .(str_pad($student_class_id, 4, 0, STR_PAD_LEFT)). "</th>"
                                                        . "<td style='width:190px' class='j_count' data-timeleft='{$Timeleft}'>00:00</td>"
                                                        . '<td class="text-center">--</td>'
                                                        . '<td class="text-center">'
                                                            . '<span class="kt-badge kt-badge--danger kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold">Em Aberto</span>'
                                                        . '</td>'
                                                        . '<td class="text-right">'
                                                            . "<a href='dashboard.php?wc=simulados/prova&s={$course_name}' class='btn btn-success btn-sm btn-bold'>RETOMAR</a>"
                                                        . '</td>'
                                                    . '</tr>';
                                                else:
                                                    // JÁ FOI FINALIZADO OU EXPIROU O TEMPO
                                                    if (empty($Ranking)):
                                                        $Ranking = new Rank();
                                                    endif;
                                                    $Note = $Ranking->getNote($student_class_id, $_SESSION['userLogin']['user_id']);
                                                    $Note = (isset($Note)) ? "<b class='kt-badge kt-badge--" .(empty($course_minimum_average) ? 'brand' : ($Note >= $course_minimum_average ? 'success' : 'danger')). " kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold'>{$Note}</b>" : "<span class='kt-badge kt-badge--danger kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold' data-toggle='tooltip' title='Sua nota não foi computada! Clique em \"Ver Correção\" para mais detalhes'>--</span>";
                                                    
                                                    // OBTEM TEMPO EM QUE FEZ A PROVA
                                                    $Time = !empty($student_class_time_left) ? $student_class_time_left : '00:00:00';
                                                    $Time = explode(':', $Time);
                                                    $Time = "{$Time[0]} h. {$Time[1]} min. {$Time[2]} seg."; 
                                                        
                                                    echo ''
                                                    . '<tr>'
                                                        . "<th scope='row'>#" .(str_pad($student_class_id, 4, 0, STR_PAD_LEFT)). "</th>"
                                                        . "<td style='width:190px'>{$Time}</td>"
                                                        . "<td class='text-center'>{$Note}</td>"
                                                        . '<td class="text-center">'
                                                            . '<span class="kt-badge kt-badge--inline kt-badge--brand kt-badge--pill kt-badge--rounded kt-font-bold">Finalizada</span>'
                                                        . '</td>'
                                                        . '<td class="text-right">'
                                                            . "<a href='dashboard.php?wc=simulados/correcao&s={$student_class_id}' class='btn btn-primary btn-sm btn-bold'>VER CORREÇÃO</a>"
                                                        . '</td>'
                                                    . '</tr>';
                                                endif;
                                            endforeach; ?>
                                        </tbody>
                                    </table>
                                    <p>
                                        Você poderá acessar o seu ambiente online e revisar o seu material durante o período ativo de sua inscrição. Em caso de imprevistos durante a realização do simulado, contate-nos pelo e-mail: <?= SITE_ADDR_EMAIL ?>
                                    </p>
                                </div>
                            </div>
                            <div class="text-right mt-4 mb-5">
                                <?php
                                if (!empty($course_attempts) && $course_attempts >= 1 && ($AllAttemps >= $course_attempts)): ?>
                                    <div class="row d-flex align-items-center">
                                        <div class="col text-left">
                                            <div class="alert alert-danger mb-0" role="alert">Máximo de tentativas atingido</div>
                                        </div>
                                        <div class="col-auto">
                                            <a href="#0" class="btn btn-success btn-bold btn-lg disabled"><i class='flaticon2-file'></i> TENTAR NOVAMENTE</a>
                                        </div>
                                    </div>
                                <?php elseif (!$ModuleUnlocked): 
                                    // AINDA EM ABERTO ?>
                                    <div class="row d-flex align-items-center">
                                        <div class="col text-left">
                                            <div class="alert alert-danger mb-0" role="alert">Você precisa finalizar o simulado em aberto</div>
                                        </div>
                                        <div class="col-auto">
                                            <a href="#0" class="btn btn-success btn-bold btn-lg disabled"><i class='flaticon2-file'></i> TENTAR NOVAMENTE</a>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="row d-flex align-items-center">
                                        <div class="col text-left">
                                            <a class='btn btn-primary btn-bold' href='<?= BASE ?>/campus/download.php?ms=<?= $course_id ?>' target='_blank'><i class='flaticon2-download-2'></i> DOWNLOAD DO MATERIAL DE APOIO</a>
                                        </div>
                                        <div class="col-auto">
                                            <a href="<?= BASE ?>/campus/dashboard.php?wc=simulados/prova&s=<?= $course_name ?>&init=true" class="btn btn-success btn-bold btn-lg"><i class='flaticon2-file'></i> TENTAR NOVAMENTE</a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php else: 
                    
                        // NÃO FEZ AINDA NENHUM SIMULADO  ?>
                        <div class="alert alert-success mb-5 p-5 d-block" role="alert">
                            <h4 class="alert-heading mb-4">Antes de Iniciar o Simulado</h4>
                            <p>Ao iniciar você deverá <?= $CourseTime['description'] ?>!</p>
                            <ul>
                                <li>Evite realizar o simulado sem estar preparado(a)</li>
                                <li>Faça o simulado em local sem ruidos ou interrupções</li>
                                <li>Leia as perguntas frequentes no fim dessa página caso tenha dúvidas</li>
                            </ul>
                            <?= (isset($Material)) ? "<p>Você poderá fazer download do material de apoio disponibilizado pela nossa equipe clicando no botão abaixo! Analise o material e estude o conteúdo, e assim que estiver preparado(a) inicie com seu simulado.</p>" : ''; ?>
                        </div>

                        <div class="row d-flex align-items-center j_cta">
                            <?= (isset($Material)) ? "<div class='col-12 mb-5 text-center'><a class='btn btn-primary btn-bold' href='" .BASE. "/download.php?f={$course_id}' target='_blank'><i class='flaticon2-download-2'></i> DOWNLOAD DO MATERIAL DE APOIO</a></div>" : ''; ?>
                            
                            <?php if (!$dateStatus): ?>
                                <div class="row d-flex align-items-center">
                                    <div class="col text-left">
                                        <div class="alert alert-danger mb-0 d-block" role="alert"><b class="d-block mb-3">Simulado Indisponível</b> <?= $dateAlert ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <a href="#0" class="btn btn-success btn-bold btn-lg disabled"><i class='flaticon2-file'></i> INICIAR SIMULADO</a>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="col">
                                    <label for="start" class="kt-checkbox kt-checkbox--solid kt-font-dark kt-font-lg m-0">
                                        <input id='start' type="checkbox" name='start-simul'>
                                        Tenho ciência das informações acima e quero iniciar com o simulado!
                                        <span class="mt-1"></span>
                                    </label>
                                </div>
                                <div class="col-auto">
                                    <a href="javascript:void(0)" class="btn btn-success btn-bold btn-lg" id='start-simulated' data-simul='<?= $course_name ?>'><i class='flaticon2-file'></i> INICIAR SIMULADO</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php
                    endif; ?>
                </div>

                <div class="col-12 mt-5">
                    <h3 class="kt-font-dark"><i class="flaticon-line-graph mr-3"></i> Detalhes do Simulado</h3>
                    <div class="kt-grid__item mt-4">
                        <div class="kt-portlet">
                            <div class="kt-portlet__body simul-description">
                                <div class="text-dark"><?= $course_desc ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="kt-grid__item mt-4">
        <div class="kt-container ">
            <h3 class="kt-font-dark"><i class="flaticon-info mr-3"></i>  Perguntas Frequentes</h3>
            <div class="kt-portlet mt-3">
                <div class="kt-infobox">
                    <div class="kt-infobox__body">
                        
                        <div class="accordion accordion-light  accordion-svg-icon" id="faq">
                            <div class="card">
                                <div class="card-header" id="faqHeading1">
                                    <div class="card-title" data-toggle="collapse" data-target="#faq1" aria-expanded="true" aria-controls="faq1">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24" />
                                                <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero" />
                                                <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999) " />
                                            </g>
                                        </svg> Como funciona ?
                                    </div>
                                </div>
                                <div id="faq1" class="collapse show" aria-labelledby="faqHeading1" data-parent="#faq">
                                    <div class="card-body">
                                        <p>
                                            Para um único simulado você pode ter uma ou mais tentativas para testar seus conhecimentos.
                                        </p>
                                        <p>
                                            Assim que confirmar o início de um simulado, sua entrada é registrada e você possui um tempo 
                                            para realizar a prova! Dependendo da prova, você pode fazê-la em alguns minutos, horas ou até mesmo 
                                            em um período pré-definido pelos nossos administradores.
                                        </p>
                                        <p>
                                            De acordo com o simulado você pode ter mais de uma tentativa para obter uma nota. Ou seja, ao finalizar
                                            a prova seu resultado já é computado na hora, e você é alocado no Ranking Geral da prova de acordo com seu 
                                            resultado
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header" id="faqHeading2">
                                    <div class="card-title collapsed" data-toggle="collapse" data-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24" />
                                                <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero" />
                                                <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999) " />
                                            </g>
                                        </svg> Como é calculada a minha nota ?
                                    </div>
                                </div>
                                <div id="faq2" class="collapse" aria-labelledby="faqHeading2" data-parent="#faq">
                                    <div class="card-body">
                                        <p>
                                            Cada prova possui um tipo de cálculo da nota final! O método de cálculo da nota dependerá de como a Banca Realizadora 
                                            do simulado disponibilizado faz o cálculo.
                                        </p>
                                        <p>
                                            Dentre os tipos de cálculos temos 'Cálculo de média ponderada com peso' e 'Cálculo de média com opção em branco'. 
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header" id="faqHeading3">
                                    <div class="card-title collapsed" data-toggle="collapse" data-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24" />
                                                <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero" />
                                                <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999) " />
                                            </g>
                                        </svg> Se iniciar meu simulado e acontecer algum imprevisto ?
                                    </div>
                                </div>
                                <div id="faq3" class="collapse" aria-labelledby="faqHeading3" data-parent="#faq">
                                    <div class="card-body">
                                        <p>
                                            Temos ciência de que podem acontecer imprevistos após iniciar o simulado. Caso isso aconteça, você
                                            pode entrar em contato com nosso suporte pelo email <?= SITE_ADDR_EMAIL ?> e solicitar que a nossa 
                                            equipe remova a tentativa mal-sucedida!
                                        </p>
                                        <p>
                                            No email, você precisa informar o ID da tentativa e informar qual o motivo que impossibilitou a 
                                            finalização da sua prova!
                                        </p>
                                        <p>
                                            Com isso você pode manter um histórico sempre limpo, somente com tentativas reais e com uma progressão
                                            real da sua evolução
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
