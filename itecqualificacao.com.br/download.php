<?php
use setasign\Fpdi\Fpdi;

require_once('./_cdn/pdfwatermarker/fpdf/fpdf.php');
require_once('./_cdn/pdfwatermarker/fpdi/src/autoload.php');

ob_start();
session_start();
require './_app/Config.inc.php';

$pdf = new Fpdi();

$MaterialKey = filter_input(INPUT_GET, 'f', FILTER_VALIDATE_INT);
$MsgAccess = "Desculpe, material com acesso restrito!";
$NotAccess = "<div style='position: absolute; left: 0; top: 0; width: 100%; height: 100%; display: flex; text-align: center; background: #BE2B12; color: #fff;'><div style='margin: auto; text-transform: uppercase; font-weight: bold; text-shadow: 0 1px #000;'><p style='font-size: 5em; margin: 0;'>&#9888;</p>{$MsgAccess}</div></div>";

if (!file_exists("./uploads/materials/.htaccess")):
    $FileAccess = fopen("./uploads/materials/.htaccess", "w");
    fwrite($FileAccess, "RewriteEngine On\r\nRewriteRule ^(.*)$ ../../../\r\nOptions All -Indexes");
    fclose($FileAccess);
endif;

if (empty($MaterialKey) || empty($_SESSION['userLogin'])):
    echo "<meta charset='utf-8'/><title>" . SITE_NAME . " Downloads!</title>";
    echo $NotAccess;
    exit;
else:
    
    //VALID ENROLLMENT
    $Read->FullRead("SELECT "
        . "e.*, s.* "
        . "FROM " . DB_SIMUL . " s "
        . "INNER JOIN " . DB_EAD_ENROLLMENTS . " e ON e.course_id = s.course_id "
        . "WHERE s.simulated_id = :simul AND e.user_id = :user", "simul={$MaterialKey}&user={$_SESSION['userLogin']['user_id']}"
    );
    // var_dump($Read->getResult());
    // return;
    if (!$Read->getResult()):
        echo "<meta charset='utf-8'/><title>" . SITE_NAME . " Downloads!</title>";
        $MsgAccess = "Oops, arquivo não existe ou ainda não está liberado!";
        $NotAccess = "<div style='position: absolute; left: 0; top: 0; width: 100%; height: 100%; display: flex; text-align: center; background: #BE2B12; color: #fff;'><div style='margin: auto; text-transform: uppercase; font-weight: bold; text-shadow: 0 1px #000;'><p style='font-size: 5em; margin: 0;'>&#9888;</p>{$MsgAccess}</div></div>";
        echo $NotAccess;
        exit;
    else:
        extract($Read->getResult()[0]);

        //ENROLLMENT EXPIRED
        if (!empty($enrollment_bonus)):
            $Read->LinkResult(DB_SIMUL_ENROLLMENTS, "enrollment_id", $enrollment_bonus, 'enrollment_end');
            if (!empty($Read->getResult()) && !empty($Read->getResult()[0]['enrollment_end']) && time() >= strtotime($Read->getResult()[0]['enrollment_end'])):
                echo "<meta charset='utf-8'/><title>" . SITE_NAME . " Downloads!</title>";
                $MsgAccess = "Oops, download bloqueado! Sua matrícula no bônus deve estar em dia para fazer download de materiais!";
                $NotAccess = "<div style='position: absolute; left: 0; top: 0; width: 100%; height: 100%; display: flex; text-align: center; background: #BE2B12; color: #fff;'><div style='margin: auto; text-transform: uppercase; font-weight: bold; text-shadow: 0 1px #000;'><p style='font-size: 5em; margin: 0;'>&#9888;</p>{$MsgAccess}</div></div>";
                echo $NotAccess;
                exit;
            endif;
        elseif (!empty($enrollment_end) && time() >= strtotime($enrollment_end)):
            echo "<meta charset='utf-8'/><title>" . SITE_NAME . " Downloads!</title>";
            $MsgAccess = "Oops, acesso expirado! Desculpe, mas seu acesso ao simulado <b>{$course_title}</b> expirou dia " . date("d/m/y \a\s H\hi", strtotime($enrollment_end)) . ".!";
            $NotAccess = "<div style='position: absolute; left: 0; top: 0; width: 100%; height: 100%; display: flex; text-align: center; background: #BE2B12; color: #fff;'><div style='margin: auto; text-transform: uppercase; font-weight: bold; text-shadow: 0 1px #000;'><p style='font-size: 5em; margin: 0;'>&#9888;</p>{$MsgAccess}</div></div>";
            echo $NotAccess;
            exit;
        endif;

        $DownloadFile = "./uploads/{$simulated_pdf}";
        if (file_exists($DownloadFile) && !is_dir($DownloadFile)):
            $pageCount = $pdf->setSourceFile($DownloadFile);
            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++):
                $templateId = $pdf->importPage($pageNo);
            
                $pdf->AddPage();
                $pdf->useTemplate($templateId, ['adjustPageSize' => true]);
            
                $pdf->SetFont('Arial');
                $pdf->SetFontSize('9');
                $pdf->SetTextColor(255, 0, 0);
                $pdf->SetXY(2, 2);
                $pdf->Write(7, "MATERIAL DISPONIBILIZADO PARA - CPF: {$_SESSION['userLogin']['user_document']}");
            endfor;
            
            // Output the new PDF
            // echo "<meta charset='utf-8'/><title>" . SITE_NAME . " Downloads!</title>";
            $pdf->Output();  
        else:
            echo "<meta charset='utf-8'/><title>" . SITE_NAME . " Downloads!</title>";
            $MsgAccess = "Desculpe, você tentou baixar um arquivo que não existe!";
            $NotAccess = "<div style='position: absolute; left: 0; top: 0; width: 100%; height: 100%; display: flex; text-align: center; background: #000; color: #fff;'><div style='margin: auto; text-transform: uppercase; font-weight: bold; text-shadow: 0 1px #000;'><p style='font-size: 5em; margin: 0;'>&#9888;</p>{$MsgAccess}</div></div>";
            echo $NotAccess;
        endif;
    endif;
endif;

ob_end_flush();