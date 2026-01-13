<?php
$ProofId = $URL[2];
$ProofId = base64_decode($ProofId);

//GET FEEBACK ALERTS
if (!empty($_SESSION['wc_ead_alert'])):
    echo "<div class='wc_ead_alert' style='display: flex;'>
        <div class='wc_ead_alert_box {$_SESSION['wc_ead_alert'][0]}'>
            <div class='wc_ead_alert_icon icon-switch icon-notext'></div><div class='wc_ead_alert_text'>
                <p class='wc_ead_alert_title'>{$_SESSION['wc_ead_alert'][1]}</p>
                <p class='wc_ead_alert_content'>{$_SESSION['wc_ead_alert'][2]}</p>
            </div><div class='wc_ead_alert_close'><span class='icon-cross icon-notext'></span></div>
        </div>
    </div>";
    unset($_SESSION['wc_ead_alert']);
endif;

//GET STUDENT
if (!empty($_SESSION['userLogin'])):
    $Read->ExeRead(DB_USERS, "WHERE user_id = :user", "user={$_SESSION['userLogin']['user_id']}");
    if (!$Read->getResult()):
        header("Location: ".BASE."/campus#proofs");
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
    header("Location: ".BASE."/campus#proofs");
    exit;
endif;

//VALIDA ACESSO AO CURSO DA PROVA
if (!$ProofId):
    $_SESSION['wc_ead_alert'] = ["yellow", "Oppps {$user_name}, erro ao acessar:", "Não foi possível identificar a prova que você deseja acessar"];
    header("Location: ".BASE."/campus#proofs");
    exit;
else:
    $Read->ExeRead(DB_SIMUL, "WHERE simulated_id = :id", "id={$ProofId}");
    if (!$Read->getResult()):
        $_SESSION['wc_ead_alert'] = ["yellow", "Oppps {$user_name}, erro ao acessar:", "Não foi possível identificar a prova que você deseja acessar"];
        header("Location: ".BASE."/campus#proofs");
        exit;
    else:
        extract($Read->getResult()[0]);
        
        //VALID ENROLLMENT
        $Read->ExeRead(DB_EAD_ENROLLMENTS, "WHERE course_id = :course AND user_id = :user", "course={$course_id}&user={$user_id}");
        if (!$Read->getResult()):
            $_SESSION['wc_ead_alert'] = ['yellow', "Oppsss {$user_name}, acesso negado:", "Você tentou acessar uma prova de um curso que você não está matriculado(a)!"];
            header("Location: ".BASE."/campus#proofs");
            exit;
        else:
            extract($Read->getResult()[0]);

            //ENROLLMENT EXPIRED
            if (!empty($enrollment_bonus)):
                $Read->LinkResult(DB_EAD_ENROLLMENTS, "enrollment_id", $enrollment_bonus, 'enrollment_end');
                if (!empty($Read->getResult()) && !empty($Read->getResult()[0]['enrollment_end']) && time() >= strtotime($Read->getResult()[0]['enrollment_end'])):
                    $_SESSION['wc_ead_alert'] = ['red', "Oppsss, bônus bloqueado:", "Desculpe {$user_name}, mas para acessar uma prova de um bônus o seu acesso ao curso não pode estar expirada(o)."];
                    header("Location: ".BASE."/campus#proofs");
                    exit;
                endif;
            elseif (!empty($enrollment_end) && time() >= strtotime($enrollment_end)):
                $_SESSION['wc_ead_alert'] = ['red', "Oppsss, acesso expirado:", "Desculpe {$user_name}, mas sua matrícula no curso dessa prova expirou dia " . date("d/m/y \a\s H\hi", strtotime($enrollment_end)) . "."];
                header("Location: ".BASE."/campus#proofs");
                exit;
            endif;
        endif;   
        
        // TIME AND QUESTIONS
        $Read->FullRead("SELECT COUNT(ques_id) AS OptionsCount FROM " . DB_SIMUL_QUEST . " WHERE simulated_id = :id", "id={$simulated_id}");
        $OptionsCount = $Read->getResult()[0]['OptionsCount'];
        $Horas = floor($simulated_timer / 60);
        $Minutos = $simulated_timer % 60;
        $ProofTime = $Horas . " hora" . ($Horas != 1 ? 's':'') . ' e ' . $Minutos . ($Minutos != 1 ? ' minutos':'minuto');
    endif;
endif;


// VERIFICA SE É PROVA DE MÓDULO OU GERAL
if (!$module_id):
    $Read->ExeRead(DB_EAD_COURSES, "WHERE course_id = :id", "id={$course_id}");
    $proof_name = "Prova Geral - {$Read->getResult()[0]['course_title']}";
else:
    $Read->ExeRead(DB_EAD_MODULES, "WHERE module_id = :id", "id={$module_id}");
    $proof_name = "Prova de Módulo - {$Read->getResult()[0]['module_title']}";
endif;

// OBTEM CAPA
$Read->ExeRead(DB_EAD_COURSES, "WHERE course_id = :id", "id={$course_id}");
$course_cover = (file_exists("uploads/{$Read->getResult()[0]['course_cover']}") && !is_dir("uploads/{$Read->getResult()[0]['course_cover']}") ? "uploads/{$Read->getResult()[0]['course_cover']}" : 'admin/_img/no_image.jpg');


//VALID MODULE
if (!empty($module_id)):
    $Read->ExeRead(DB_EAD_MODULES, "WHERE course_id = :cs AND module_id = :mod", "cs={$course_id}&mod={$module_id}");
    if (!$Read->getResult()):
        $_SESSION['wc_ead_alert'] = ['yellow', "Oppsss, erro ao acessar:", "Desculpe {$user_name}, mas não foi possível identificar o módulo da prova!"];
        header("Location: ".BASE."/campus#proofs");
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
        if ($ClassesPendent > 0 && SIMULATED_BLOCK_PROOFS):
            if ($_SESSION['userLogin']['user_level'] < 6 && SIMULATED_BLOCK_PROOFS):
                $_SESSION['wc_ead_alert'] = ['red', "PROVA BLOQUEADA!", ($ClassesPendent == 1 ? "Existe <b>{$ClassesPendent} aula pendente":"Existem <b>{$ClassesPendent} aulas pendentes"). "</b> no módulo <b>{$Read->getResult()[0]['module_title']}</b> {$user_name}! Para poder realizar essa prova você precisa antes concluir as aulas, e fazer a prova do módulo que está em aberto!"];
                header("Location: ".BASE."/campus#proofs");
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

        if (!$ModuleUnlocked && $_SESSION['userLogin']['user_level'] < 6 && SIMULATED_BLOCK):
            $_SESSION['wc_ead_alert'] = ['red', "PROVA NÃO DISPONÍVEL!", "{$user_name}, antes de fazer a prova do módulo <b>{$module_title}</b> é preciso assistir e concluir todas as aulas! Acesse o módulo a partir do dia " . date("d/m/y \à\s H\hi", strtotime($module_release_date . "+{$module_release}days")) . ", assista todas as aulas e depois volte aqui para fazer a prova!"];
            header("Location: ".BASE."/campus#proofs");
            exit;
        endif;

        // BLOQUEIO CASO PROVA ANTERIOR NAO TENHA SIDO FEITA OU NAO ATINGIU MEDIA
        if (!empty($module_id)):
            $Read->FullRead("SELECT m.module_id, m.module_title FROM " . DB_EAD_MODULES . " m WHERE m.course_id = :cs AND m.module_order < :ord", "cs={$course_id}&ord={$module_order}");
            if (!$Read->getResult()):
                // SIGNIFICA QUE NAO TEM MODULOS ANTERIORES
            else:
                $PrevModule = $Read->getResult()[0];
                $Read->FullRead("SELECT "
                    . "s.simulated_id, s.simulated_minimum_average "
                    . "FROM " . DB_SIMUL . " s "
                    . "INNER JOIN " . DB_SIMUL_CLASSES . " cl ON cl.simulated_id = s.simulated_id "
                    . "WHERE s.course_id = :cs AND s.module_id = :mod", "cs={$course_id}&mod={$PrevModule['module_id']}"
                );
                if (!$Read->getResult()):
                    if (SIMULATED_BLOCK_PROOFS):
                        $_SESSION['wc_ead_alert'] = ['red', "PROVA NÃO DISPONÍVEL", "{$user_name}, antes de fazer esta prova você deve obrigatoriamente fazer a prova do módulo anterior e tirar a média mínima!"];
                        header("Location: ".BASE."/campus#proofs");
                        exit;
                    endif;
                else:
                    if (empty($Ranking)):
                        $Ranking = new Rank();
                    endif;
                    $BestNote = $Ranking->getBestNote($Read->getResult()[0]['simulated_id'], $_SESSION['userLogin']['user_id']);
                    
                    if (SIMULATED_BLOCK && ($BestNote < (int) $Read->getResult()[0]['simulated_minimum_average'])):
                        $_SESSION['wc_ead_alert'] = ['red', "PROVA BLOQUEADA", "{$user_name}, infelizmente não será possível realizar esta prova pois, na prova do módulo anterior <b>{$PrevModule['module_title']}</b> sua nota foi de <b>{$BestNote} pontos</b>, ficando abaixo da média de {$Read->getResult()[0]['simulated_minimum_average']} pontos da prova!<br/><br/> Para progredir e emitir o certificado você deve obter ao menos as médias mínimas impostas nas provas! Solicite mais detalhes à nossa equipe caso precise de mais tentativas ou re-fazer a prova anterior!"];
                        header("Location: ".BASE."/campus#proofs");
                        exit;
                    endif;
                endif;
            endif;
        endif;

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
        if ($ClassesPendent > 0):
            if ($_SESSION['userLogin']['user_level'] <= 5 && SIMULATED_BLOCK_PROOFS):
                $_SESSION['wc_ead_alert'] = ['red', "PROVA BLOQUEADA!", ($ClassesPendent == 1 ? "Existe <b>{$ClassesPendent} aula pendente":"Existem <b>{$ClassesPendent} aulas pendentes"). "</b> neste módulo {$user_name}! Para poder realizar essa prova você precisa antes concluir as aulas em aberto!"];
                header("Location: ".BASE."/campus#proofs");
                exit;
            endif;
        endif;
    endif;
else:
    // PROVA GERAL
    $Read->FullRead("SELECT m.module_id, m.module_title FROM " . DB_EAD_MODULES . " m WHERE m.course_id = :cs", "cs={$course_id}");
    foreach ($Read->getResult() as $Mod):

        $Read->FullRead("SELECT "
            . "s.simulated_id, s.simulated_minimum_average "
            . "FROM " . DB_SIMUL . " s "
            . "INNER JOIN " . DB_SIMUL_CLASSES . " cl ON cl.simulated_id = s.simulated_id "
            . "WHERE s.course_id = :cs AND s.module_id = :mod", "cs={$course_id}&mod={$Mod['module_id']}"
        );
        if (!$Read->getResult()):
            $Read->FullRead("SELECT simulated_id FROM " . DB_SIMUL . " WHERE course_id = :cs AND module_id = :mod", "cs={$course_id}&mod={$Mod['module_id']}");
            if ($Read->getResult()):
                $_SESSION['wc_ead_alert'] = ['red', "PROVA NÃO DISPONÍVEL", "{$user_name}, essa é uma prova geral que envolve o assunto de todos os módulos do curso! Isso significa que antes de fazer esta prova você deve obrigatoriamente fazer todas as provas deste curso e tirar a média mínima!"];
                header("Location: ".BASE."/campus#proofs");
                exit;
            endif;
        else:
            if (empty($Ranking)):
                $Ranking = new Rank();
            endif;
            $BestNote = $Ranking->getBestNote($Read->getResult()[0]['simulated_id'], $_SESSION['userLogin']['user_id']);

            if ($BestNote):
                if (SIMULATED_BLOCK && ($BestNote < (int) $Read->getResult()[0]['simulated_minimum_average'])):
                    $_SESSION['wc_ead_alert'] = ['red', "PROVA BLOQUEADA", "{$user_name}, infelizmente não será possível realizar a prova geral do curso pois, na prova do módulo <b>{$Mod['module_title']}</b> sua nota foi de <b>{$BestNote} pontos</b>, ficando abaixo da média de {$Read->getResult()[0]['simulated_minimum_average']} pontos exigidos!<br/><br/> Para progredir e emitir o certificado você deve obter ao menos as médias mínimas impostas nas provas! Solicite mais detalhes à nossa equipe caso precise de mais tentativas ou re-fazer a prova anterior!"];
                    header("Location: ".BASE."/campus#proofs");
                    exit;
                endif;
            endif;
        endif;
    endforeach;
endif;


if ($_SESSION['userLogin']['user_level'] >= 6):
    echo '<div class="uk-text-center">';
    echo Erro("Faça login com uma conta de usuário para fazer uma prova", E_USER_ERROR);
    echo '</div>';
elseif ($_SESSION['userLogin']['user_level'] < 6): ?>

    <div class='top-breadcumb wc_ead_content'>
        <a href="<?= BASE; ?>/campus#proofs">Dashboard</a>
        <span class='icon-arrow-right2'>Detalhes da <?= $proof_name ?></span>
    </div>

    <article class="wc_ead_course_course jwc_ead_restrict">
        <div class="wc_ead_content">
            <header class="wc_ead_course_course_header">
                <img src="<?= BASE; ?>/tim.php?src=<?= $course_cover; ?>&w<?= IMAGE_W / 3; ?>&h=<?= IMAGE_H / 3; ?>" title="<?= $proof_name ?>"/>
                <h1><?= $proof_name ?></h1>
            </header>
            <div class="box box3">
                <p class="icon icon-stopwatch icon-notext"></p>
                <p class="title">Tempo Máximo de prova</p>
                <p><?= $ProofTime ?></p>
            </div><div class="box box3">
                <p class="icon icon-stack icon-notext"></p>
                <p class="title">Média Mínima</p>
                <p><?= $simulated_minimum_average ?> pontos</p>
            </div><div class="box box3">
                <p class="icon icon-paste icon-notext"></p>
                <p class="title">Número de Questões</p>
                <p>Total de <?= $OptionsCount; ?> questões</p>
            </div>
        </div>
    </article>

    <div class='simul'>
        <div class="wc_ead_content ">
            <div class="simul_intro al_center ds_block m_top">
                <?php 
                // GET CLASS 
                $Read->FullRead("SELECT cl.* FROM " . DB_SIMUL_CLASSES . " cl WHERE simulated_id = :cs AND user_id = :us AND student_class_play IS NOT NULL ORDER BY student_class_play ASC", "cs={$simulated_id}&us={$user_id}");
                if ($Read->getResult()): 

                    // JA FEZ AO MENOS UM SIMULADO ?>
                    <div class='simul_intro-text'> 
                        <h1><b>SEU RENDIMENTO</b></h1>
                        <div class='container-fluid simul_intro-table'>
                            <div class='table-row header'> 
                                <div class='wrapper text-4'>
                                    <div class='wrapper text-2'> 
                                        <div class='text'>Código</div>
                                        <div class='text'>Tempo de Prova</div>
                                    </div>
                                    <div class='wrapper text-2'> 
                                        <div class='text'>Nota</div>
                                        <div class='text'>&nbsp;</div>
                                    </div>
                                </div>
                            </div>
                            <!-- LISTA DE SIMULADOS -->
                            <?php
                            $AllProofs = $Read->getRowCount();
                            foreach ($Read->getResult() as $Simul):
                                extract($Simul);

                                $MaxPlayDate = date("Y-m-d H:i:s", strtotime("+ $Horas hours $Minutos minutes", strtotime($student_class_play)));
                                $ReleaseUnlock = strtotime($MaxPlayDate);
                                $ModuleUnlocked = ($ReleaseUnlock <= time() ? true : ($student_class_check ? true : false));
                                $ModuleUnlockDate = date("d/m/Y \à\s H\hi", strtotime($MaxPlayDate));

                                if (!$ModuleUnlocked && $_SESSION['userLogin']['user_level'] < 6):
                                    // A SIMULAÇÃO AINDA ESTÁ EM ABERTO
                                    echo "<div class='table-row danger'>"
                                        . "<div class='wrapper text-4'>"
                                            . "<div class='wrapper text-2'> "
                                                . "<div class='text'>#" .(str_pad($student_class_id, 4, 0, STR_PAD_LEFT)). "</div>"
                                                . "<div class='text'>00:00</div>"
                                            . "</div>"
                                            . "<div class='wrapper text-2'> "
                                                . "<div class='text'>00</div>"
                                                . "<div class='text'><a href='" .BASE. "/campus/prova/" .(base64_encode($ProofId)). "&init=true' class='btn btn_red'><b>Retomar</b></a></div>"
                                            . "</div>"
                                        . "</div>"
                                    . "</div>";
                                else:
                                    // JÁ FOI FINALIZADO OU EXPIROU O TEMPO
                                    if (empty($Ranking)):
                                        $Ranking = new Rank();
                                    endif;
                                    $Note = $Ranking->getNote($student_class_id, $_SESSION['userLogin']['user_id']);
                                    $Note = (isset($Note)) ? "<b>{$Note}</b>" : "<b class='wc_tooltip'><span class='wc_tooltip_balloon'>Sua nota não foi computada! Clique em \"Ver Correção\" para mais detalhes</span>--</b>";
                                    
                                    // OBTEM TEMPO EM QUE FEZ A PROVA
                                    $Time = (!empty($student_class_check)) ? $student_class_time_left : '00:00';
                                        
                                    echo "<div class='table-row'>"
                                        . "<div class='wrapper text-4'>"
                                            . "<div class='wrapper text-2'> "
                                                . "<div class='text'>#" .(str_pad($student_class_id, 4, 0, STR_PAD_LEFT)). "</div>"
                                                . "<div class='text'>{$Time}</div>"
                                            . "</div>"

                                            . "<div class='wrapper text-2'> "
                                                . "<div class='text'>{$Note}</div>"
                                                . "<div class='text'><a href='" .BASE. "/campus/correcao/" .(base64_encode($student_class_id)). "' class='btn btn_blue'><b>Ver Correção</b></a></div>"
                                            . "</div>"
                                        . "</div>"
                                    . "</div>";
                                endif;
                            endforeach;
                                
                            if (SIMULATED_BLOCK):
                                if ($AllProofs >= $simulated_attempts):
                                    $AllProofsEcho = "Suas tentativas expiraram";
                                else:
                                    $AllProofs = $simulated_attempts - $AllProofs;
                                    $AllProofsEcho = "Você tem mais {$AllProofs} " . ($AllProofs == 1 ? 'tentativa':'tentativas') . " para obter a média mínima";
                                endif;
                                echo '<p>'
                                    . ($AllProofsEcho)                                  
                                    . '<br/><br/><small>Caso durante alguma das tentativas acima algo não tenha saído como planejado, como a conexão com internet ou queda de energia, você pode solicitar à nossa equipe que remova a tentativa da sua lista! Basta enviar um email para: <i>' .SITE_ADDR_EMAIL. '&nbsp;</i> informando o código da tentativa.</small>'
                                . '</p>';
                            endif;
                            
                            if (!empty($simulated_pdf) && file_exists('./uploads/' . $simulated_pdf) && !is_dir('./uploads/' . $simulated_pdf)):
                                echo "<div style='text-align:center;margin-bottom:20px'><a class='btn btn_red icon-download' href='" .BASE. "/download.php?f={$simulated_id}' target='_blank'>DOWNLOAD DO MATERIAL DE APOIO</a></div>";
                            endif; ?>
                        </div>
                    </div>
                    
                    <div class='simul_intro-counter wc_ead_course_course'>
                        <div class='simul_intro-cta'> 
                            <?php
                            if (!$ModuleUnlocked): // AINDA EM ABERTO
                                echo "<div class='info-danger'>"
                                    . "<p class='icon-warning'>Finalize antes a prova em aberto para tentar novamente</p>"
                                    . "<a href='#0'>TENTAR NOVAMENTE</a>"
                                . "</div>";
                            else:
                                echo "<a href='" .BASE. "/campus/prova/" .(base64_encode($ProofId)). "&init=true'>TENTAR NOVAMENTE</a>";
                            endif; ?>
                        </div>
                    </div>
                    
                <?php else: 
                
                    // NÃO FEZ AINDA NENHUM SIMULADO  ?>
                    <div class='simul_intro-text'> 
                        <h1><b>ANTES DE INICIAR</b></h1>
                        <p>Ao iniciar a prova você tem o máximo de <?= $ProofTime ?> para a realização em cada tentativa! Caso algum imprevisto aconteça fique tranquil<?= $_SESSION['userLogin']['user_genre'] == 1 ? 'o':'a' ?>, você poderá refazer a prova ou solicitar a remoção da sua tentativa junto à nossa equipe!</p><br/>
                        <p>Você pode fazer download do material de apoio, estudá-lo e assim que estiver preparado(a) poderá iniciar com o simulado:</p>
                        <?php 
                        if (!empty($simulated_pdf) && file_exists('./uploads/' . $simulated_pdf) && !is_dir('./uploads/' . $simulated_pdf)):
                            echo "<a class='btn btn_download icon-download' href='" .BASE. "/download.php?f={$simulated_id}' target='_blank'>DOWNLOAD DO MATERIAL DE APOIO</a>";
                        endif; ?>
                        <p><small>Inicie sua prova somente quando já estiver preparado(a)</small></p>
                    </div>
                    <div class='simul_intro-cta j_cta' style='width:578px;margin:2em auto'>
                        <p>
                            <input id='start' type="checkbox" name='start-simul'>
                            <label for="start"></label>
                            Tenho ciência das informações acima e quero iniciar com a prova!
                        </p>
                        <a href="javascript:void(0)" id='start-simulated' data-simul='<?= base64_encode($ProofId) ?>'>INICIAR PROVA</a>
                    </div>
                <?php endif ?>
            </div>
        </div>
    </div>

    <script>
        $(function(){
            if ($('.j_count').length) {
                var finalDate = '<?= !empty($student_class_play) ? date("Y-m-d H:i:s", strtotime("+{$simulated_timer} minutes", strtotime($student_class_play))) : date("Y-m-d H:i:s", strtotime("+{$simulated_timer} minutes")) ?>';
                $('.j_count').countdown(finalDate, {elapse: true}).on('update.countdown', function(event) {
                    if (!event.elapsed) {                    
                        $('.j_count').html("<p>" + event.strftime('%H <small>h.</small> %M <small>min.</small> %S <small>seg.</small>') +" </p>");
                        if (!$('.box-timer').hasClass('warning') && event.strftime('%H') == '00' && event.strftime('%M') <= '05') {
                            $('.box-timer').addClass('warning');
                        }
                    }
                }).countdown('start');
            }
        });
    </script>
<?php endif; ?>
