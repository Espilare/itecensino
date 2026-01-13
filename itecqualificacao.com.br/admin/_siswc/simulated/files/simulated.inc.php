<link href="_siswc/simulated/files/style/simulated.css" rel="stylesheet"/>
<script src="_siswc/simulated/files/js/simulated.js"></script>
<?php
// OBTEM WC CUSTOMIZADO
if (!(file_exists("_tpl/elements/custom.js") && !is_dir("_tpl/elements/custom.js")) && !(file_exists("_tpl/elements/custom.css") && !is_dir("_tpl/elements/custom.css"))):
    echo ''
    . '<header class="dashboard_header" style="background:transparent">'
        . "<div class='trigger trigger_error icon-warning'><b>Atenção {$_SESSION['userLogin']['user_name']}!</b> As pastas com o estilo e scripts customizados não estão na pasta /_tpl. Sem esses arquivos algumas funções e configurações deste módulo não funcionarão corretamente! Verifique antes de continuar!"
    . '</header>';
else: ?>
<link href="_tpl/elements/custom.css" rel="stylesheet"/>
<script>
    $(function(){
        // OBTEM JS CUSTOMIZADO
        if ( ! $('body').hasClass('custom-wc')){
            $.getScript('_tpl/elements/custom.js');
        } // --------------------
    });
</script>
<?php endif;
