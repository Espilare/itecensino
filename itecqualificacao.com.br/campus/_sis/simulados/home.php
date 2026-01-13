<?php

if (empty($Read)): $Read = new Read; endif;
if (empty($Create)): $Create = new Create; endif;
if (empty($Ranking)): $Ranking = new Rank(); endif;

//GET LOGIN
if (!empty($_SESSION['userLogin'])):
    $Read->ExeRead(DB_USERS, "WHERE user_id = :user", "user={$_SESSION['userLogin']['user_id']}");
    if (!$Read->getResult()):
        unset($_SESSION['userLogin']);
        header("Location: " . BASE . "/campus/login/restrito");
        exit;
    else:
        $Student = $Read->getResult()[0];
        extract($Student);

        $UpdateStudentAcess = ['user_lastaccess' => date('Y-m-d H:i:s'), 'user_login' => time()];
        $Update = new Update;
        $Update->ExeUpdate(DB_USERS, $UpdateStudentAcess, "WHERE user_id = :user", "user={$user_id}");

        //USER VARS
        $user_thumb = (file_exists("uploads/{$user_thumb}") && !is_dir("uploads/{$user_thumb}") ? "uploads/{$user_thumb}" : 'admin/_img/no_avatar.jpg');

        $Read->LinkResult(DB_USERS_ADDR, "user_id", $user_id);
        if ($Read->getResult()):
            extract($Read->getResult()[0]);
        else:
            $NewAddr = ['user_id' => $user_id, 'addr_key' => 1, 'addr_name' => "Meu Endereço"];
            $Create = new Create;
            $Create->ExeCreate(DB_USERS_ADDR, $NewAddr);

            $Read->LinkResult(DB_USERS_ADDR, "user_id", $user_id);
            extract($Read->getResult()[0]);
        endif;
    endif;
else:
    header("Location: " . BASE . "/campus/login/restrito");
    exit;
endif;
require '_sis/simulados/files/autoload.inc.php';

?>
<div class="kt-subheader kt-grid__item" id="kt_subheader">
    <div class="kt-container kt-container--fluid ">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Meus Simulados
            </h3>
            <span class="kt-subheader__separator kt-subheader__separator--v d-none d-sm-inline-block"></span>
            <div class="kt-subheader__group" id="kt_subheader_search">
                <span class="kt-subheader__desc" id="kt_subheader_total">
                    Teste seus conhecimentos com nossos simulados
                </span>
            </div>
        </div>
        <div class='d-flex align-items-center'>
            <a href="<?= BASE ?>" target="_blank" class="btn btn-success"><i class="flaticon2-file"></i> <b>Comprar Simulados</b></a>
        </div>
    </div>
</div>

<div class="kt-container kt-container--fluid  kt-grid__item kt-grid__item--fluid pg-home">
    <?php
    // CRIA NOVOS SIMULADOS CASO POSSUA PEDIDOS DE SIMULADOS GRATIS
    $Read->FullRead("SELECT "
        . "o.order_id, s.course_id, s.course_title "
        . "FROM " . DB_SIMUL_ORDERS . " o "
        . "INNER JOIN " . DB_SIMUL_ORDERS_ITEMS . " it ON it.order_id = o.order_id "
        . "INNER JOIN " . DB_SIMUL . " s ON s.course_id = it.simulated_id "
        . "WHERE o.user_id = :us AND s.course_vendor_price < :vl GROUP BY s.course_id", "us={$_SESSION['userLogin']['user_id']}&vl=1"
    );
    if ($Read->getResult()):
        // VERIFICA SE JÁ ESTÁ MATRICULADO NOS SIMULADOS GRATIS QUE SOLICITOU ACESSO
        $Msg = ''; $i = 0;
        foreach ($Read->getResult() as $Simuls): 
            $Read->ExeRead(DB_SIMUL_ENROLLMENTS, "WHERE user_id = :id AND course_id = :sim", "id={$_SESSION['userLogin']['user_id']}&sim={$Simuls['course_id']}");
            if (!$Read->getResult()):
                $Msg .= "{$Simuls['course_title']}, "; $i++;

                // CRIA AS NOVAS MATRICULAS NOS SIMULADOS (apenas nos gratis)
                $Enrollment['user_id'] = $_SESSION['userLogin']['user_id'];
                $Enrollment['course_id'] = $Simuls['course_id'];
                $Enrollment['enrollment_order'] = $Simuls['order_id'];
                $Enrollment['enrollment_end'] = null;
                $Enrollment['enrollment_start'] = date('Y-m-d H:i:s');
    
                $Create->ExeCreate(DB_SIMUL_ENROLLMENTS, $Enrollment);
            endif;
        endforeach;
        if ($i >= 1):
            $Msg = substr($Msg, 0, -2);
            echo Erro("<b>SEJA MUITO BEM-VINDO(A)!</b> Liberamos {$i} " .($i == 1 ? 'novo simulado':'novos simulados'). " (gratuitos) pra você. São eles: <b>{$Msg}.</b> Aproveite ao máximo nossos simulados e bons estudos!", E_USER_NOTICE);
        endif;
    endif;
    
    // CRIA NOVAS MATRICULAS QUANDO LIBERA A COMPRA
    $Read->FullRead("SELECT "
        . "o.order_id, s.course_id, s.course_title "
        . "FROM " . DB_SIMUL_ORDERS . " o "
        . "INNER JOIN " . DB_SIMUL_ORDERS_ITEMS . " it ON it.order_id = o.order_id "
        . "INNER JOIN " . DB_SIMUL . " s ON s.course_id = it.simulated_id "
        . "WHERE o.user_id = :us AND o.order_status = 1 AND s.course_vendor_price >= :vl GROUP BY s.course_id", "us={$_SESSION['userLogin']['user_id']}&vl=1"
    );
    if ($Read->getResult()):
        // VERIFICA SE JÁ ESTÁ MATRICULADO NOS SIMULADOS GRATIS QUE SOLICITOU ACESSO
        $Msg = ''; $i = 0;
        foreach ($Read->getResult() as $Simuls): 
            $Read->ExeRead(DB_SIMUL_ENROLLMENTS, "WHERE user_id = :id AND course_id = :sim", "id={$_SESSION['userLogin']['user_id']}&sim={$Simuls['course_id']}");
            if (!$Read->getResult()):
                $Msg .= "{$Simuls['course_title']}, "; $i++;

                // CRIA AS NOVAS MATRICULAS NOS SIMULADOS (apenas nos gratis)
                $Enrollment['user_id'] = $_SESSION['userLogin']['user_id'];
                $Enrollment['course_id'] = $Simuls['course_id'];
                $Enrollment['enrollment_order'] = $Simuls['order_id'];
                $Enrollment['enrollment_end'] = null;
                $Enrollment['enrollment_start'] = date('Y-m-d H:i:s');
    
                $Create->ExeCreate(DB_SIMUL_ENROLLMENTS, $Enrollment);
            endif;
        endforeach;
        if ($i >= 1):
            $Msg = substr($Msg, 0, -2);
            echo Erro("<b>SEJA MUITO BEM-VINDO(A)!</b> Liberamos {$i} " .($i == 1 ? 'novo simulado':'novos simulados'). " pra você. São eles: <b>{$Msg}.</b> Aproveite ao máximo nossos simulados e bons estudos!", E_USER_NOTICE);
        endif;
    endif;
    
    // LISTA DOS SIMULADOS DO ALUNO
    $getPage = filter_input(INPUT_GET, 'pg', FILTER_VALIDATE_INT);
    $Page = ($getPage ? $getPage : 1);
    $Paginator = new Pager("dashboard.php?wc=simulados/home&pg=", '<<', '>>', 5);
    $Paginator->ExePager($Page, 8);

    $Read->FullRead("SELECT "
        . "e.*,"
        . "c.*"
        . "FROM " . DB_SIMUL_ENROLLMENTS . " e "
        . "INNER JOIN " . DB_SIMUL . " c ON c.course_id = e.course_id "
        . "WHERE e.user_id = :user "
        . "ORDER BY e.enrollment_access DESC, c.course_order ASC LIMIT :limit OFFSET :offset", "user={$user_id}&limit={$Paginator->getLimit()}&offset={$Paginator->getOffset()}"
    );

    if (!$Read->getResult()):
        echo Erro("Você não está matrículado em nenhum simulado {$user_name}!<br/><br/><small>Caso tenha adquirido um simulado recentemente, acompanhe o status em \"Meus pedidos\".<br/> Sua matrícula é liberada após a compra aprovada!", E_USER_NOTICE);
    else:
        foreach ($Read->getResult() as $CS):
            // var_dump($CS);
            extract($CS);

            $course_cover = (file_exists("../uploads/{$course_cover}") && !is_dir("../uploads/{$course_cover}") ? "../uploads/{$course_cover}" : 'admin/_img/no_image.jpg');
            $course_pdf = (file_exists("../uploads/{$course_pdf}") && !is_dir("../uploads/{$course_pdf}") ? BASE . "/download.php?f={$course_id}" : false);

            $CourseBonusOpen = null;
            if ($enrollment_bonus):
                $Read->FullRead("SELECT course_title FROM " . DB_SIMUL . " WHERE course_id = (SELECT course_id FROM " . DB_SIMUL_ENROLLMENTS . " WHERE enrollment_id = :enrollbonus)", "enrollbonus={$enrollment_bonus}");
                $CourseBonusOpen = "<p class='wc_ead_home_courses_course_bonus icon-heart icon-notext radius wc_tooltip'><span class='wc_tooltip_balloon'>Bônus do curso {$Read->getResult()[0]['course_title']}</span></p>";
            endif;
            
            // GET BEST USER NOTE
            $Rank = new Rank();
            $Note = $Rank->getBestNote($course_id, $_SESSION['userLogin']['user_id']);
            
            // GET NUMBER QUESTIONS
            $Read->FullRead("SELECT COUNT(ques_id) AS OptionsCount FROM " . DB_SIMUL_QUEST . " WHERE simulated_id = :id", "id={$course_id}");
            $OptionsCount = $Read->getResult()[0]['OptionsCount'];

            // GET TIME SIMULATED
            if ($course_timer_type == 1):
                $CourseTime['title'] = 'Duração'; 
                $Horas = floor($course_timer / 60);
                $Minutos = $course_timer % 60;
                $CourseTime['time'] = $Horas . "h " . $Minutos . 'm'; 
            else:
                $CourseTime['title'] = 'Disponível até'; 
                $CourseTime['time'] = date('d/m/Y \à\s H:i', strtotime($course_timer_dateout));
            endif;

            // RANKING
            $setRanking = null;
            $Rank = $Ranking->getRanking($course_id);
            if (!empty($Rank)):
                $i = 1;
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
                        ];
                        $i++;
                    endif;
                endforeach; 
                $setAllRanking = !empty($setRanking) ? count($setRanking) : 0; 
            endif; ?>

            <div class="kt-portlet">
                <div class="kt-portlet__body">
                    <div class="kt-widget kt-widget--user-profile-3">
                        <div class="kt-widget__top">
                            <div class="kt-widget__media">
                                <img src="<?= BASE; ?>/tim.php?src=uploads/<?= $course_cover; ?>&w=600&h=600">
                            </div>
                            <div class="kt-widget__content">
                                <div class="kt-widget__head">
                                    <a href="dashboard.php?wc=simulados/detalhes&s=<?= $course_name ?>" class="kt-widget__title"><?= $course_title; ?></a>
                                    <div class="kt-widget__action">
                                        <a href="dashboard.php?wc=simulados/detalhes&s=<?= $course_name ?>" type="button" class="btn btn-brand btn-sm btn-upper"><b>DETALHES DO SIMULADO</b></a>
                                    </div>
                                </div>
                                <div class="kt-widget__info">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="kt-widget__desc pt-3">
                                                <?= $course_headline ?>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="kt-widget__stats d-flex align-items-center flex-fill">
                                                <div class="kt-widget__item">
                                                    <span class="kt-widget__date">
                                                        Acesso ao simulado
                                                    </span>
                                                    <div class="kt-widget__label">
                                                        <?php
                                                        if ($enrollment_end && empty($enrollment_bonus)):
                                                            if (!$EndDayDif->invert):
                                                                echo "<span class='btn btn-label-brand btn-sm btn-bold' data-toggle='tooltip' title='Seu acesso vence dia " . date("d/m/Y \a\s H:i", strtotime($enrollment_end)) . "'>Mais {$EndDayDif->days} dias para estudar</span>";
                                                            else:
                                                                echo "<span class='btn btn-label-danger btn-sm'><i class='flaticon2-exclamation'></i> Acesso expirado a {$EndDayDif->days} dias</span>";
                                                            endif;
                                                        elseif (!empty($enrollment_bonus)):
                                                            echo "<span class='btn btn-label-brand btn-sm btn-bold' data-toggle='tooltip' title='Liberado em " .(date('d/m/Y \à\s H:i\h', strtotime($enrollment_start))). "'><i class='flaticon2-gift-1'></i> Simulado Bônus</span>";
                                                        else:
                                                            echo "<span class='btn btn-label-brand btn-sm btn-bold' data-toggle='tooltip' title='Seu último acesso'>" .(date('d/m/Y \à\s H:i\h', strtotime($enrollment_access))). "</span>";
                                                        endif; ?>
                                                    </div>
                                                </div>

                                                <div class="kt-widget__item flex-fill ml-5">
                                                    <span class="kt-widget__subtitel">Sua Nota</span>
                                                    <div class="kt-widget__progress d-flex  align-items-center">
                                                        <div class="progress" style="height: 5px;width: 100%;">
                                                            <div class="progress-bar kt-bg-success" role="progressbar" style="width: <?= !empty($Note) ? $Note : '00' ?>%;" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                                        </div>
                                                        <span class="kt-widget__stat">
                                                            <?= !empty($Note) ? $Note : '-' ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="kt-widget__bottom">
                            <div class="kt-widget__item">
                                <div class="kt-widget__icon">
                                    <i class="flaticon2-line-chart"></i>
                                </div>
                                <div class="kt-widget__details">
                                    <span class="kt-widget__title">Acessos</span>
                                    <span class="kt-widget__value">
                                        <?php
                                        $Read->FullRead("SELECT SUM(enrollment_views) as total FROM " . DB_SIMUL_ENROLLMENTS . " WHERE course_id = :id", "id={$course_id}");
                                        echo number_format($Read->getResult()[0]['total'], 0, '', '.') ?>
                                    </span>
                                </div>
                            </div>
                            <div class="kt-widget__item">
                                <div class="kt-widget__icon">
                                    <i class="flaticon2-chronometer"></i>
                                </div>
                                <div class="kt-widget__details">
                                    <span class="kt-widget__title"><?= $CourseTime['title'] ?></span>
                                    <span class="kt-widget__value"><?= $CourseTime['time'] ?></span>
                                </div>
                            </div>
                            <div class="kt-widget__item">
                                <div class="kt-widget__icon">
                                    <i class="flaticon2-list-1"></i>
                                </div>
                                <div class="kt-widget__details">
                                    <span class="kt-widget__title">Questões</span>
                                    <span class="kt-widget__value"><?= $OptionsCount ?></span>
                                </div>
                            </div>
                            <div class="kt-widget__item">
                                <div class="kt-widget__icon">
                                    <b>Ranking</b>
                                </div>
                                <?php
                                if (!empty($setRanking)): 
                                    echo ''
                                    . "<div class='kt-widget__details'>"
                                        . "<div class='kt-section__content kt-section__content--solid'>"
                                            . "<div class='kt-media-group'>";

                                                $RkCount = 1;
                                                foreach ($setRanking as $User):
                                                    echo ''
                                                    . "<a href='javascript:void(0)' class='kt-media kt-media--sm kt-media--circle' data-toggle='kt-tooltip' data-skin='brand' data-placement='top' title='{$User['rk_note']}'>"
                                                        . "<img src='{$User['rk_thumb']}'>"
                                                    . "</a>";
                                                    $RkCount++;
                                                    
                                                    if ($RkCount >= 8):
                                                        break;
                                                    endif;
                                                endforeach;

                                                $setAllRanking = $setAllRanking - count($setRanking);
                                                if ($setAllRanking >= 1):
                                                    echo ''
                                                    . "<a href='#0' class='kt-media kt-media--sm kt-media--circle'>"
                                                        . "<span>+ " .($setAllRanking). "</span>"
                                                    . "</a>";
                                                endif;
                                            echo "</div>"
                                        . "</div>"
                                    . "</div>";
                                else:
                                    echo '<span class="m-3 kt-font-danger kt-font-bold">Este simulado ainda <br/>não possui ranking</span>';
                                endif; ?>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            <?php
        endforeach;

        $Paginator->ExeFullPaginator("SELECT "
            . "e.enrollment_id "
            . "FROM " . DB_SIMUL_ENROLLMENTS . " e "
            . "INNER JOIN " . DB_SIMUL . " c ON c.course_id = e.course_id "
            . "WHERE e.user_id = :user "
            . "ORDER BY e.enrollment_access DESC, c.course_order ASC", "user={$_SESSION['userLogin']['user_id']}"
        );
        $Pagination = str_replace(['<ul class="paginator">', '<li><span class="active">'], ['<ul class="kt-pagination__links mt-5 mb-4 w-100">', '<li class="kt-pagination__link--active"><span>'], $Paginator->getPaginator());
        echo "<div class='kt-pagination kt-pagination--info'>{$Pagination}</div>";
    endif; ?>

</div>
