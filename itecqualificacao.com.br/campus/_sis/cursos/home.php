<div class="kt-subheader kt-grid__item" id="kt_subheader">
    <div class="kt-container kt-container--fluid ">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Meus Cursos
            </h3>
            <span class="kt-subheader__separator kt-subheader__separator--v d-none d-sm-inline-block"></span>
            <div class="kt-subheader__group" id="kt_subheader_search">
                <span class="kt-subheader__desc" id="kt_subheader_total">
                    <?= SITE_NAME ?>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="kt-container kt-container--fluid  kt-grid__item kt-grid__item--fluid pg-home">
    <div class="row">
        <?php
        $getPage = filter_input(INPUT_GET, 'pg', FILTER_VALIDATE_INT);
        $Page = ($getPage ? $getPage : 1);
        $Paginator = new Pager("dashboard.php?wc=cursos/home&pg=", '<<', '>>', 5);
        $Paginator->ExePager($Page, 9);

        $Read->FullRead("SELECT "
            . "e.*, "
            . "c.* "
            . "FROM " . DB_EAD_ENROLLMENTS . " e "
            . "INNER JOIN " . DB_EAD_COURSES . " c ON c.course_id = e.course_id "
            . "WHERE e.user_id = :user "
            . "ORDER BY e.enrollment_access DESC, c.course_order ASC LIMIT :limit OFFSET :offset", "user={$_SESSION['userLogin']['user_id']}&limit={$Paginator->getLimit()}&offset={$Paginator->getOffset()}"
        );
        if (!$Read->getResult()):
            echo '<div class="col-12">';
            echo Erro("Você ainda não tem cursos ativos em seu campus {$_SESSION['userLogin']['user_name']}!", E_USER_NOTICE);
            echo '</div>';
        else:
            foreach ($Read->getResult() as $CS):
                extract($CS);

                $Read->FullRead("SELECT segment_title FROM " . DB_EAD_COURSES_SEGMENTS . " WHERE segment_id = :cs", "cs={$course_segment}");
                $Segment = ($Read->getResult()) ? $Read->getResult()[0]['segment_title'] : SITE_NAME; 

                $Read->FullRead("SELECT COUNT(class_id) AS ClassCount, SUM(class_time) AS ClassTime FROM " . DB_EAD_CLASSES . " WHERE course_id = :cs", "cs={$course_id}");
                $ClassCount = $Read->getResult()[0]['ClassCount'];

                $Read->FullRead("SELECT COUNT(student_class_id) as ClassStudentCount FROM " . DB_EAD_STUDENT_CLASSES . " WHERE user_id = :user AND course_id = :course AND student_class_check IS NOT NULL", "user={$user_id}&course={$course_id}");
                $ClassStudenCount = $Read->getResult()[0]['ClassStudentCount'];

                $CourseCompletedPercent = ($ClassStudenCount && $ClassCount ? round(($ClassStudenCount * 100) / $ClassCount) : 0);
                $course_cover = (file_exists("../uploads/{$course_cover}") && !is_dir("../uploads/{$course_cover}") ? "uploads/{$course_cover}" : 'admin/_img/no_image.jpg');

                $CourseBonusOpen = null;
                if ($enrollment_bonus):
                    $Read->FullRead("SELECT course_title FROM " . DB_EAD_COURSES . " WHERE course_id = (SELECT course_id FROM " . DB_EAD_ENROLLMENTS . " WHERE enrollment_id = :enrollbonus)", "enrollbonus={$enrollment_bonus}");
                    $CourseBonusOpen = "<p class='kt-font-success text-center kt-font-bold m-0 mt-3'><i class='flaticon2-gift-1 mr-2'></i> Bônus do curso {$Read->getResult()[0]['course_title']}</p>";
                endif; ?>
                
                <div class="col-md-4">
                    <div class="kt-portlet kt-portlet--height-fluid">
                        <div class="kt-portlet__body kt-portlet__body--fit">
                            <div class="kt-widget kt-widget--project-1">
                                <div class="kt-portlet mb-2">
                                    <div class="kt-portlet__head kt-portlet__head--noborder  kt-ribbon kt-ribbon--danger kt-ribbon--shadow kt-ribbon--left kt-ribbon--round">
                                        <?php
                                        if (!empty($enrollment_end)):
                                            $EndDayNow = new DateTime();
                                            $EndDayRow = new DateTime($enrollment_end);
                                            $EndDayDif = $EndDayNow->diff($EndDayRow);

                                            if ($EndDayDif->days < 90 || $EndDayDif->invert):
                                                if ($course_vendor_renew && ($EndDayDif->days < 90 || $EndDayDif->invert)):
                                                    echo ''
                                                    . '<div class="kt-ribbon__target" style="top: 12px; right: -4px;">'
                                                        . "<a target='_blank' href='{$course_vendor_renew}&sck={$course_name}_re' class='kt-font-light kt-font-bold' title='Renove seu acesso a esse curso por mais {$course_vendor_access} meses'>Renovar Acesso</a>"
                                                    . '</div>';
                                                endif;
                                            endif;
                                        endif; ?>
                                        <div class="kt-portlet__head-label">
                                            <div class="row d-block text-center d-flex justify-content-center mt-4">
                                                <div class="col-md-10">
                                                    <img src="../tim.php?src=<?= $course_cover ?>&w=450&h=300" class="w-100">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="kt-widget__head pb-3 pt-0">
                                    <div class="kt-widget__label w-100 d-block">
                                        <div class="kt-widget__info kt-margin-t-5 text-center pl-0">
                                            <a href="dashboard.php?wc=cursos/grade&c=<?= $course_name ?>" class="kt-widget__title mb-0"><?= $course_title ?></a>
                                            <span class="kt-widget__desc">
                                                <i class="flaticon2-tag mr-2 kt-font-brand"></i> <?= $Segment ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="kt-widget__body">
                                    <div class="kt-widget__stats">
                                        <div class="kt-widget__item flex-fill pl-0">
                                            <span class="kt-widget__subtitel">Seu progresso</span>
                                            <div class="kt-iconbox__content">
                                                <div class="d-flex align-items-center pt-2">
                                                    <div class="progress progress-xs mt-2 mb-2 w-100">
                                                        <div class="progress-bar bg-brand" role="progressbar" style="width: <?= $CourseCompletedPercent ?>%;" aria-valuenow="<?= $CourseCompletedPercent ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                    <span class="ml-3 font-weight-bolder"><?= $CourseCompletedPercent ?>%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="kt-widget__stats text-center justify-content-between">
                                        <div class="kt-widget__item">
                                            <span class="kt-widget__date">
                                                Minha da Matrícula
                                            </span>
                                            <div class="kt-widget__label">
                                                <?php
                                                if ($enrollment_end && empty($enrollment_bonus)):
                                                    if (!$EndDayDif->invert):
                                                        echo "<span class='btn btn-label-primary btn-sm btn-bold' data-toggle='tooltip' title='Sua matrícula vence dia " . date("d/m/Y \à\s H\hi", strtotime($enrollment_end)) . "'>{$EndDayDif->days} dias restantes</span>";
                                                    else:
                                                        echo "<span class='btn btn-label-danger btn-sm btn-bold' data-toggle='tooltip' title='Acesso expirado a {$EndDayDif->days} dias!'>Expirada</span>";
                                                    endif;                        
                                                elseif (!empty($enrollment_bonus)):
                                                    echo "<span class='btn btn-label-primary btn-sm btn-bold' data-toggle='tooltip'>Bônus de matrícula</span>";
                                                elseif (empty($enrollment_end)):
                                                    echo "<span class='btn btn-label-primary btn-sm btn-bold' data-toggle='tooltip'>Acesso Vitalício</span>";
                                                endif; ?>
                                            </div>
                                        </div>
                                        <div class="kt-widget__item">
                                            <span class="kt-widget__date">
                                                Último Acesso
                                            </span>
                                            <div class="kt-widget__label">
                                                <span class="btn btn-label-danger btn-sm btn-bold">
                                                    <?= $enrollment_access ? date("d.m.Y H\hi", strtotime($enrollment_access)) : "NUNCA"; ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="kt-widget__text mt-3">
                                        <?= $course_headline ?>
                                    </span>
                                    <?= $CourseBonusOpen ?>
                                </div>
                                <div class="kt-widget__footer">
                                    <div class="kt-widget__wrapper">
                                        <div class="kt-widget__section w-100 text-center d-block">
                                            <a href="dashboard.php?wc=cursos/provas&c=<?= $course_name ?>" class="btn btn-success btn-upper btn-bold">Acessar Provas</a>
                                            <a href="dashboard.php?wc=cursos/grade&c=<?= $course_name ?>" class="btn btn-primary btn-upper btn-bold">Acessar Curso</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php
            endforeach;

            $Paginator->ExePaginator(DB_EAD_ENROLLMENTS, "WHERE user_id = :id", "id={$_SESSION['userLogin']['user_id']}");
            $Pagination = str_replace(
                ['<ul class="paginator">', '<li><span class="active">'], ['<ul class="kt-pagination__links mt-5 mb-4 w-100">', '<li class="kt-pagination__link--active"><span>'], $Paginator->getPaginator()
            );
            echo "<div class='col-12'><div class='kt-pagination kt-pagination--info'>{$Pagination}</div></div>";
        endif; ?>
    </div>
</div>
                                