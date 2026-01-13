<?php
$AdminLevel = LEVEL_WC_EAD_SUPPORT;
if (!APP_EAD || empty($DashboardLogin) || empty($Admin) || $Admin['user_level'] < $AdminLevel):
    die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>ACESSO NEGADO:</b> Você não esta logado<br>ou não tem permissão para acessar essa página!</div>');
endif;

// AUTO INSTANCE OBJECT READ
if (empty($Read)):
    $Read = new Read;
endif;

$SupportStatus = [1 => 'Em Aberto', 2 => 'Respondido', 3 => 'Concluído'];
$SupportStatusClass = [1 => 'btn_red icon-bubble2', 2 => 'btn_blue icon-bubbles3', 3 => 'btn_green icon-bubbles'];
$SupportBarStatus = ['' => 'Todos os Tickets', 1 => 'Tickets Em Aberto', 2 => 'Tickets Respondidos', 3 => 'Tickets Concluídos'];
$SupporWhete = ($SupportEadStatus ? "WHERE support_status = {$SupportEadStatus} " : '');
?>

<header class="dashboard_header">
    <div class="dashboard_header_title">
        <h1 class="icon-bubbles3">Suporte ao Aluno</h1>
        <p class="dashboard_header_breadcrumbs">
            &raquo; <?= ADMIN_NAME; ?>
            <span class="crumb">/</span>
            <a title="<?= ADMIN_NAME; ?>" href="dashboard.php?wc=home">Dashboard</a>
            <span class="crumb">/</span>
            <?= !empty($SupportBarStatus[$SupportEadStatus]) ? $SupportBarStatus[$SupportEadStatus] : 'Todos os Tickets'; ?>
        </p>
    </div>

    <div class="dashboard_header_search">
        <a title="Recarregar Tickets!" href="dashboard.php?wc=teach/support&status=<?= $SupportEadStatus; ?>" class="btn btn_blue icon-spinner11 icon-notext"></a>
        <a title="Responder Tickets em Aberto!" href="dashboard.php?wc=teach/support_response#response" class="btn btn_green icon-play3">Play</a>
    </div>
</header>

<div class="dashboard_content">
    <section class="box box100">
        
        <div class="panel_header default">
            <h2 class="icon-bubbles3">#Responda seus tickets</h2>
        </div>
        
        <div class="panel">
            
            <?php
            $getPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
            $Page = ($getPage ? $getPage : 1);
            $Pager = new Pager("dashboard.php?wc=teach/support&status={$SupportEadStatus}&page=", "<", ">", 3);
            $Pager->ExePager($Page, 15);
            $Read->ExeRead(DB_EAD_SUPPORT, "{$SupporWhete} WHERE  ORDER BY support_reply DESC, support_open DESC LIMIT :limit OFFSET :offset", "limit={$Pager->getLimit()}&offset={$Pager->getOffset()}");
            var_dump($Read->getResult());
            if (!$Read->getResult()):
                $Pager->ReturnPage();
                echo "<div class='trigger trigger_info trigger_none icon-info al_center'>Não existem tickets " . (!empty($SupportBarStatus[$SupportEadStatus]) ? "em {$SupportBarStatus[$SupportEadStatus]}" : "em Todos os Tickets") . "!</div><div class='clear'></div>";
            else:
                foreach ($Read->getResult() as $Tickets):
                    extract($Tickets);

                    $Read->LinkResult(DB_EAD_CLASSES, "class_id", $class_id, 'class_name, class_title');
                    $class_name = $Read->getResult()[0]['class_name'];
                    $class_title = $Read->getResult()[0]['class_title'];

                    $Read->FullRead("SELECT course_title FROM " . DB_EAD_COURSES . " WHERE course_id = (SELECT course_id FROM " . DB_EAD_MODULES . " WHERE module_id = (SELECT module_id FROM " . DB_EAD_CLASSES . " WHERE class_id = :class))", "class={$class_id}");
                    $course_title = $Read->getResult()[0]['course_title'];

                    $Read->ExeRead(DB_EAD_SUPPORT_REPLY, "WHERE support_id = :support", "support={$support_id}");
                    $Reply = $Read->getResult();
                    $ReplyCount = ($Reply ? $Read->getRowCount() : '0');

                    $Read->LinkResult(DB_USERS, "user_id", "{$user_id}", 'user_id, user_name, user_lastname, user_email');
                    $user_task = $Read->getResult()[0];

                    $ReviewPositive = '<span class="icon-star-full icon-notext font_green review"></span>';
                    $ReviewNegative = '<span class="icon-star-empty icon-notext font_red review"></span>';
                    $ReviewTicket = ($support_review ? str_repeat($ReviewPositive, $support_review) . str_repeat($ReviewNegative, 5 - $support_review) : '');
                    ?>
                    <article class="ead_support_single">
                        <h1 class="row">
                            <a class="a" target="_blank" href='<?= BASE; ?>/campus/tarefa/<?= $class_name; ?>#<?= $support_id; ?>' title='Ver Fórum na Aula'>#<?= str_pad($support_id, 4, 0, 0); ?> - <?= $course_title; ?></a>
                            <span class="icon-play2"><?= $class_title; ?></span>
                        </h1><p class="row icon-user-plus">
                            Por <a class="a" target="_blank" href="dashboard.php?wc=teach/students_gerent&id=<?= $user_task['user_id']; ?>" title="<?= "{$user_task['user_name']} {$user_task['user_lastname']}"; ?>"><?= "{$user_task['user_name']} {$user_task['user_lastname']}"; ?></a>
                            <span><?= $user_task['user_email']; ?></span>
                        </p><p class="row icon-bubble2">
                            <?= $ReplyCount; ?> Resposta<?= $ReplyCount > 1 ? 's' : ''; ?> <?= ($ReviewTicket ? " - {$ReviewTicket}" : ''); ?>
                        </p><p class="row icon-hour-glass">
                            <?= date('d/m/Y H\hi', strtotime(($support_reply ? $support_reply : $support_open))); ?>
                        </p><p class="row btn_support">
                            <a title="Responder Ticket" href="dashboard.php?wc=teach/support_response&id=<?= $support_id; ?>" class="btn <?= $SupportStatusClass[$support_status]; ?>"><?= $SupportStatus[$support_status]; ?></a>
                        </p>
                    </article>
                    <?php
                endforeach;

            endif;
            ?>
        </div>
        <?php
        $Pager->ExePaginator(DB_EAD_SUPPORT, "{$SupporWhete}");
        echo $Pager->getPaginator();
        ?>
    </section>
</div>