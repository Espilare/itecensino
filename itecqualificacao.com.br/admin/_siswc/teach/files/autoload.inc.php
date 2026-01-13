<?php
// OBTEM WC CUSTOMIZADO
if (!(file_exists("_tpl/elements/_dist/custom.min.js") && !is_dir("_tpl/elements/_dist/custom.min.js")) && !(file_exists("_tpl/elements/_dist/custom.css") && !is_dir("_tpl/elements/_dist/custom.css"))):
    echo ''
    . '<header class="dashboard_header" style="background:transparent">'
        . "<div class='trigger trigger_error icon-warning'><b>Atenção {$_SESSION['userLogin']['user_name']}!</b> As pastas com o estilo e scripts customizados não estão na pasta /_tpl. Sem esses arquivos algumas funções e configurações deste módulo não funcionarão corretamente! Verifique antes de continuar!"
    . '</header>';
else: ?>
    
    <link  href="_tpl/elements/_dist/custom.css" rel="stylesheet"/>
    <script src="_tpl/elements/_dist/custom.min.js"></script>

    <link  href="_siswc/teach/files/styles/main.min.css" rel="stylesheet"/>
    <!-- <script src="_siswc/teach/files/scripts/main.min.js"></script> -->
<?php endif;
