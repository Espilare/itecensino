<?php
ob_start();
session_start();
require '../_app/Config.inc.php';

$Type = filter_input(INPUT_GET, 't', FILTER_DEFAULT);
if (isset($_SESSION['userLogin']) && isset($_SESSION['userLogin']['user_level']) && $_SESSION['userLogin']['user_level'] >= LEVEL_SIMULATED):
    require_once __DIR__ . '/_sis/correcao/files/_src/mpdf/PDF.class.php';

    if (isset($Type) && $Type == 'proof' && SIMULATED_ENABLE_PROOFS):
        require_once __DIR__ . '/_sis/correcao/report.proof.php';
    elseif (isset($Type) && $Type == 'simul' && SIMULATED_ENABLE_SIMULATEDS):
        require_once __DIR__ . '/_sis/correcao/report.simul.php';
    else:
        die('Ação não identificada');
    endif;
else:
    header("Location: dashboard.php?wc=home");
endif;
