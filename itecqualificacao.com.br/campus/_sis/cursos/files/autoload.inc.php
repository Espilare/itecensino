


<link href="_assets/css/pages/support-center/license.css" rel="stylesheet"/>
<link href="_sis/simulados/files/styles/main.min.css?c=<?= time() ?>" rel="stylesheet"/>
<link href="_sis/cursos/files/styles/main.min.css?c=<?= time() ?>" rel="stylesheet"/>

<?php
if (isset($getViewInput) && strstr($getViewInput, 'cursos/aula')):
    echo '<link href="_assets/css/pages/todo/todo.css" rel="stylesheet" type="text/css"/>';
endif;

$SendToEnd = ''
. '<script src="_sis/simulados/files/scripts/main.min.js"></script>'
. '<script src="_sis/cursos/files/scripts/main.min.js"></script>';
