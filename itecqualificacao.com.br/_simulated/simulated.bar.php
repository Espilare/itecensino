<?php

if (!empty($URL[0]) && !empty($URL[1]) && $URL[0] == 'conta' && $URL[1] == 'sair'):
    unset($_SESSION['userLogin']);
endif;

if (!empty($_SESSION['userLogin'])):
    $AccSaudation = (!SIMULATED_TAG ? "Olá {$_SESSION['userLogin']['user_name']}!" : SIMULATED_TAG);
    echo "<a title='Minha Conta' href='" . BASE . "/campus/home'>{$AccSaudation}</a>";
else:
    echo "<a title='Minha Conta' href='" . BASE . "/campus'>Logar-se</a>";
endif;
