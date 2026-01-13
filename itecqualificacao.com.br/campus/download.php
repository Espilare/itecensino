<?php
use setasign\Fpdi\Fpdi;

ob_start();
session_start();

require '../_app/Config.inc.php';

$mProof = filter_input(INPUT_GET, 'mp', FILTER_DEFAULT); // Arquivo vinculado a Provas EAD
$mSimulated = filter_input(INPUT_GET, 'ms', FILTER_VALIDATE_INT); // Arquivo vinculado a Simulados
$mEAD = filter_input(INPUT_GET, 'ma', FILTER_VALIDATE_INT); // Arquivo de apoio do Campus EAD

$MsgAccess = "Desculpe, acesso restrito a alunos do curso!";
$NotAccess = "<div style='position: absolute; left: 0; top: 0; width: 100%; height: 100%; display: flex; text-align: center; background: #BE2B12; color: #fff;'><div style='margin: auto; text-transform: uppercase; font-weight: bold; text-shadow: 0 1px #000;'><p style='font-size: 5em; margin: 0;'>&#9888;</p>{$MsgAccess}</div></div>";

if (!file_exists("../uploads/courses/material/.htaccess")):
    $FileAccess = fopen("../uploads/courses/material/.htaccess", "w");
    fwrite($FileAccess, "RewriteEngine On\r\nRewriteRule ^(.*)$ ../../../\r\nOptions All -Indexes");
    fclose($FileAccess);
endif;

if ((empty($mProof) && empty($mSimulated) && empty($mEAD)) || empty($_SESSION['userLogin'])):
    echo "<meta charset='utf-8'/><title>" . SITE_NAME . " Downloads!</title>";
    echo $NotAccess;
    exit;
else:
    $Read = new Read;

    if (!empty($mProof)): 
        require_once('./_js/pdfwatermarker/fpdf/fpdf.php');
        require_once('./_js/pdfwatermarker/fpdi/src/autoload.php');
        $pdf = new Fpdi();

        $Data = explode('-', $mProof);
        $mClass = (int) $Data[0];
        $mProof = (int) $Data[1];

        //VALID ENROLLMENT
        $Read->FullRead("SELECT "
            . "e.*, p.pr_id, p.pr_pdf "
            . "FROM " . DB_EAD_ENROLLMENTS . " e "
            . "INNER JOIN " . DB_SIMUL_PROOFS . " p ON p.pr_id = :pr "
            . "WHERE e.course_id = :course AND e.user_id = :user", "course={$mClass}&user={$_SESSION['userLogin']['user_id']}&pr={$mProof}"
        );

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
                $Read->LinkResult(DB_EAD_ENROLLMENTS, "enrollment_id", $enrollment_bonus, 'enrollment_end');
                if (!empty($Read->getResult()) && !empty($Read->getResult()[0]['enrollment_end']) && time() >= strtotime($Read->getResult()[0]['enrollment_end'])):
                    echo "<meta charset='utf-8'/><title>" . SITE_NAME . " Downloads!</title>";
                    $MsgAccess = "Oops, download bloqueado! Sua matrícula no bônus deve estar em dia para fazer download de materiais!";
                    $NotAccess = "<div style='position: absolute; left: 0; top: 0; width: 100%; height: 100%; display: flex; text-align: center; background: #BE2B12; color: #fff;'><div style='margin: auto; text-transform: uppercase; font-weight: bold; text-shadow: 0 1px #000;'><p style='font-size: 5em; margin: 0;'>&#9888;</p>{$MsgAccess}</div></div>";
                    echo $NotAccess;
                    exit;
                endif;
            elseif (!empty($enrollment_end) && time() >= strtotime($enrollment_end)):
                echo "<meta charset='utf-8'/><title>" . SITE_NAME . " Downloads!</title>";
                $MsgAccess = "Oops, acesso expirado! Desculpe, mas seu acesso à prova <b>{$course_title}</b> expirou dia " . date("d/m/y \a\s H\hi", strtotime($enrollment_end)) . ".!";
                $NotAccess = "<div style='position: absolute; left: 0; top: 0; width: 100%; height: 100%; display: flex; text-align: center; background: #BE2B12; color: #fff;'><div style='margin: auto; text-transform: uppercase; font-weight: bold; text-shadow: 0 1px #000;'><p style='font-size: 5em; margin: 0;'>&#9888;</p>{$MsgAccess}</div></div>";
                echo $NotAccess;
                exit;
            endif;

            $DownloadFile = "../uploads/{$pr_pdf}";
            if (file_exists($DownloadFile) && !is_dir($DownloadFile)):
                $pageCount = $pdf->setSourceFile($DownloadFile);
                for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++):
                    $templateId = $pdf->importPage($pageNo);
                
                    $pdf->AddPage();
                    $pdf->useTemplate($templateId, ['adjustPageSize' => true]);
                
                    $pdf->SetFont('Arial');
                    $pdf->SetFontSize('9');
                    $pdf->SetTextColor(255, 0, 0);
                    $pdf->SetXY(85, 3);
                    $pdf->Write(7, "ALUNO(A): {$_SESSION['userLogin']['user_document']}");
                endfor;
                
                // Output the new PDF
                $pdf->Output();  
            else:
                echo "<meta charset='utf-8'/><title>" . SITE_NAME . " Downloads!</title>";
                $MsgAccess = "Desculpe, você tentou baixar um arquivo que não existe!";
                $NotAccess = "<div style='position: absolute !important; left: 0; top: 0; width: 100%; height: 100%; display: flex; text-align: center; background: #000; color: #fff;'><div style='margin: auto; text-transform: uppercase; font-weight: bold; text-shadow: 0 1px #000;'><p style='font-size: 5em; margin: 0;'>&#9888;</p>{$MsgAccess}</div></div>";
                echo $NotAccess;
            endif;
        endif;

    elseif (!empty($mSimulated)): 
        require_once('./_js/pdfwatermarker/fpdf/fpdf.php');
        require_once('./_js/pdfwatermarker/fpdi/src/autoload.php');
        $pdf = new Fpdi();

        //VALID ENROLLMENT
        $Read->ExeRead(DB_SIMUL_ENROLLMENTS, "WHERE course_id = :course AND user_id = :user", "course={$mSimulated}&user={$_SESSION['userLogin']['user_id']}");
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

            $Read->ExeRead(DB_SIMUL, "WHERE course_id = :course", "course={$mSimulated}");
            extract($Read->getResult()[0]); 

            $DownloadFile = "../uploads/{$course_pdf}";
            if (file_exists($DownloadFile) && !is_dir($DownloadFile)):
                $pageCount = $pdf->setSourceFile($DownloadFile);
                for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++):
                    $templateId = $pdf->importPage($pageNo);
                
                    $pdf->AddPage();
                    $pdf->useTemplate($templateId, ['adjustPageSize' => true]);
                
                    $pdf->SetFont('Arial');
                    $pdf->SetFontSize('9');
                    $pdf->SetTextColor(255, 0, 0);
                    $pdf->SetXY(85, 3);
                    $pdf->Write(7, "ALUNO(A): {$_SESSION['userLogin']['user_document']}");
                endfor;
                
                // Output the new PDF
                $pdf->Output();  
            else:
                echo "<meta charset='utf-8'/><title>" . SITE_NAME . " Downloads!</title>";
                $MsgAccess = "Desculpe, você tentou baixar um arquivo que não existe!";
                $NotAccess = "<div style='position: absolute !important; left: 0; top: 0; width: 100%; height: 100%; display: flex; text-align: center; background: #000; color: #fff;'><div style='margin: auto; text-transform: uppercase; font-weight: bold; text-shadow: 0 1px #000;'><p style='font-size: 5em; margin: 0;'>&#9888;</p>{$MsgAccess}</div></div>";
                echo $NotAccess;
            endif;
        endif;

    elseif (!empty($mEAD)):
        $Read->FullRead("SELECT "
            . "c.class_id, "
            . "c.class_material, "
            . "e.user_id ,"
            . "e.course_id "
            . "FROM " . DB_EAD_CLASSES . " c "
            . "INNER JOIN " . DB_EAD_ENROLLMENTS . " e ON c.course_id = e.course_id "
            . "INNER JOIN " . DB_EAD_STUDENT_CLASSES . " sc ON c.class_id = sc.class_id "
            . "WHERE e.user_id = :user AND c.class_id = :class AND sc.user_id = :user", "user={$_SESSION['userLogin']['user_id']}&class={$mEAD}"
        );

        if (!$Read->getResult()):
            echo "<meta charset='utf-8'/><title>" . SITE_NAME . " Downloads!</title>";
            $MsgAccess = "Oops, arquivo não existe ou ainda não está liberado!";
            $NotAccess = "<div style='position: absolute; left: 0; top: 0; width: 100%; height: 100%; display: flex; text-align: center; background: #BE2B12; color: #fff;'><div style='margin: auto; text-transform: uppercase; font-weight: bold; text-shadow: 0 1px #000;'><p style='font-size: 5em; margin: 0;'>&#9888;</p>{$MsgAccess}</div></div>";
            echo $NotAccess;
            exit;
        else:
            extract($Read->getResult()[0]);
            $DownloadFile = "../uploads/{$class_material}";

            $CreateStudentDownload = [
                "user_id" => $user_id,
                "user_ip" => $_SERVER['REMOTE_ADDR'],
                "course_id" => $course_id,
                "class_id" => $class_id,
                "download_file" => BASE . "/uploads/{$class_material}",
                "download_filename" => substr(strrchr($class_material, "/"), 1),
                "download_date" => date("Y-m-d H:i:s")
            ];

            $Create = new Create;
            $Create->ExeCreate(DB_EAD_STUDENT_DOWNLOADS, $CreateStudentDownload);

            if (file_exists($DownloadFile) && !is_dir($DownloadFile)):
                header('Content-type: octet/stream');
                header('Content-disposition: attachment; filename="' . basename($DownloadFile) . '";');
                header('Content-Length: ' . filesize($DownloadFile));
                readfile($DownloadFile);
                exit;
            else:
                echo "<meta charset='utf-8'/><title>" . SITE_NAME . " Downloads!</title>";
                $MsgAccess = "Desculpe, você tentou baixar um arquivo que não existe!";
                $NotAccess = "<div style='position: absolute; left: 0; top: 0; width: 100%; height: 100%; display: flex; text-align: center; background: #000; color: #fff;'><div style='margin: auto; text-transform: uppercase; font-weight: bold; text-shadow: 0 1px #000;'><p style='font-size: 5em; margin: 0;'>&#9888;</p>{$MsgAccess}</div></div>";
                echo $NotAccess;
            endif;
        endif;
    endif;

    
endif;

ob_end_flush();
