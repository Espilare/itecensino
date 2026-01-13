
$(function () {
    var BASE = $("link[rel='base']").attr("href");
    
    // START SIMULATED
    $('html, body').on('click', '#start-simulated', function(){
        var Simul = $(this).attr('data-simul');
        
        if (!$(this).closest('.j_cta').find('input').is(':checked')) {
            Trigger("<div class='trigger trigger_ajax trigger_error'><b>Selecione o aviso para iniciar</b><br/><br/>Leia atentamente as informações da página e clique no aviso ao lado do botão \"Iniciar Simulado\"<span class='ajax_close'></span></div>");
        } else {
            miniTrigger({type: 'success', message: '<b>Redirecionando para o simulado</b>'});
            window.setTimeout(function () {
                window.location.href = BASE + '/dashboard.php?wc=simulados/prova&s=' + Simul + '&init=true';
            }, 2000);
        }
        return false;
    });

    // COUNTDOWN 
    if ($('.j_count').length) {
        var finalDate = $('.j_count').attr('data-timeleft');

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
