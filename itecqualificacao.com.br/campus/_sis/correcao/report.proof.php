<?php
// FILTER
$WHERE[0] = '';
$WHERE[1] = '';
if (!empty($_SESSION['report_proofs'])):
    $WHERE[0] = " AND student_class_play BETWEEN :in AND :out";
    $WHERE[1] = "&in={$_SESSION['report_proofs'][0]}&out={$_SESSION['report_proofs'][1]}";
endif;

$Read = new Read();
$Proof = filter_input(INPUT_GET, 'p', FILTER_VALIDATE_INT);
if (!isset($Proof)):
    die('Ação não identificada');
else:
    $Read->FullRead("SELECT "
        . "cl.*, u.user_name, u.user_lastname, u.user_id, u.user_email "
        . "FROM " . DB_SIMUL_CLASSES . " cl "
        . "INNER JOIN " . DB_USERS . " u ON u.user_id = cl.user_id "
        . "WHERE pr_id = :cs AND student_class_play IS NOT NULL AND student_class_check = 1 {$WHERE[0]} ORDER BY student_class_play ASC", "cs={$Proof}{$WHERE[1]}"
    );
    if ($Read->getResult()):
        $Container = '';
        $Attemps = array();
        $Count = 1;
        foreach ($Read->getResult() as $Report):
            extract($Report);
            $Attemps[$user_id] = !empty($Attemps[$user_id]) ? ($Attemps[$user_id] + 1) : 1;

            // GET NOTE
            if (empty($Ranking)): $Ranking = new Rank(); endif;
            $Note = $Ranking->getNote($student_class_id, $user_id, 'proof');
            $Note = (isset($Note)) ? "<b class='kt-badge kt-badge--" .(empty($course_minimum_average) ? 'brand' : ($Note >= $course_minimum_average ? 'success' : 'danger')). " kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold'>{$Note}</b>" : "<span class='kt-badge kt-badge--danger kt-badge--inline kt-badge--pill kt-badge--rounded kt-font-bold' data-toggle='tooltip' title='Sua nota não foi computada! Clique em \"Ver Correção\" para mais detalhes'>--</span>";

            $Container .= ''
            . "<tr>"
                . "<td>#" .(str_pad($Count, 4, '0', STR_PAD_LEFT)). "</td>"
                . "<td>" .(date('d/m/Y \à\s H:i', strtotime($student_class_play))). "</td>"
                . "<td>{$user_name} {$user_lastname}</td>"
                . "<td>{$user_email}</td>"
                . "<td style='text-align:center'>{$Note}</td>"
            . "</tr>";
            $Count++;
        endforeach; 
    endif;
endif;

// PDF GENERATE
$pdf = new PDF('', '', '', '', 43);
$Header = ''
. '<div style="padding:10px 5px;border-bottom: 2px dashed #e6e6e6;background:linear-gradient(-90deg,#f3f3f3 15%,#fcfcfc 55%,#ffffff 80%);">'
    . '<div style="text-align:center;font-size:14px;font-family:Arial;font-weight:300;">'
        . '<p style="margin-bottom:5px; padding-top:5px;">' . SITE_ADDR_NAME . '<br/>' . SITE_ADDR_SITE . ' - ' . SITE_ADDR_EMAIL . '</p>'
    . '</div>'
. '</div>';

// Configurando Footer
$Footer = ''
. "<div style='text-align:left;float:left;width:75%;display:inline-block;font-family:Arial;font-weight:300;font-style:normal;'>"
. "<p><b>Página: {PAGENO} / {nb}</b> &nbsp; Qualquer rasura invalidará este relatório</p>"
. "<small>Relatório gerado eletronicamente por " . SITE_NAME . "!</small>"
. '</div>';

$html = "<div class='relatorio_gen'>
	<header>
		<div class='information'>
			<p><b>Relatório de realização de provas</b></p>
			<p>Gerado em: " . date('d/m/Y \à\s H:i\h') . "</p>
		</div>
	</header>
	<div class='relatorio_gen-content'>
        <table>"
            . "<tr class='header'>"
                . "<td>&nbsp;</td>"
                . "<td>Data</td>"
                . "<td>Nome</td>"
                . "<td>Email</td>"
                . "<td>Nota</td>"
            . "</tr>"
            . $Container
        . "</table>
        <table class='resume'>
			<tr><td class='header'>Período Consultado</td><td>" .(!empty($_SESSION['report_proofs'][0]) ? (date('d/m/Y', strtotime($_SESSION['report_proofs'][0])) .' a '. date('d/m/Y', strtotime($_SESSION['report_proofs'][1]))) : 'desde o início'). "</td></tr>
			<tr><td class='header'>Total de Registros</td><td><b>" .(count($Attemps) . (count($Attemps) == 1 ? ' Registro':' Registros')). "</b></td></tr>
		</table>
	</div>
</div>

<style type='text/css'>
    h2, p {margin:0;padding:0;}
    .relatorio_gen{font-family: 'Arial';}
    .relatorio_gen header{display: block;border-bottom: 1px dashed #ccc;padding-bottom: 1.5em;margin-bottom:25px;}
    .relatorio_gen h2{font-size: 12pt;}
    .relatorio_gen p{font-size: 10pt;}
    .relatorio_gen small{font-size: 8pt;}
    .relatorio_gen .information{text-align:center;}

    /* ######### TABELAS ############ */
    table { width:100%; border-collapse:collapse;}
    table, tr:not(.header), td{ margin:0;padding:0;border:none;}
    table td{ position:relative; font-family: 'Arial';font-size:10pt;border: 1px solid #dedede;color: #313131;padding: 0 10px;height: 30px;white-space:nowrap;}
    table .header{ color:#fff; background: rgba(121, 130, 153, 0.95);border-color: #6b758d;box-shadow: 2px 0 0 rgba(0, 0, 0, 0.1);font-weight:bold;}
    table .header td{ font-weight:bold;letter-spacing:.5px;font-size: 9pt;text-transform: uppercase;color:#e6e6e6 !important;border: 1px solid #e6e7f1;padding: 0 10px;height: 35px;}
    /* TABELA GERAL */
    .table-full {overflow-y: hidden;padding-bottom: 20px;}

    /* CORES DE STATUS */
    .st span{
        position: relative;
        margin: 0 7px 0 0;
        width: 12px;
        height: 12px;
        display: inline-block;
        border-radius: 50%;
    }
    .st span{
        background: #ccc;
    }
    .st .st-blue{
        background: blue;
    }
    .st .st-red{
        background: red;
    }
    .st .st-black{
        background: black;
    }

    /* TABELA DO RESUMO */
    .resume {margin-top: 30px;margin-left: 40%; max-width: 60%;}
    .resume .header{width: 40%;text-align: right;}
</style>";

// CRIAÇÃO DO PDF
$pdf->setHeader($Header, 1);
$pdf->setFooter($Footer, 2);
$pdf->addPage();

$pdf->geraPDF($html, 'Relatório de Provas');
$pdf->criaPDF('I');
