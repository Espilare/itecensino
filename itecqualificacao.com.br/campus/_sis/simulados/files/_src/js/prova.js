$(function(){

    BASE = $("link[rel='base']").attr("href");

    if ($('.j_fullCount').length) {
        var finalDate = $('.j_fullCount').attr('data-timeleft');

        $('.j_fullCount').countdown(finalDate).on('update.countdown', function(event) {
            $('.j_fullCount').html("<p>" + event.strftime('%H <small>h.</small> %M <small>min.</small> %S <small>seg.</small>') +" </p>");
            if (!$('.box-timer').hasClass('warning') && event.strftime('%H') == '00' && event.strftime('%M') <= '05') {
                $('.box-timer').addClass('warning');
            }

            if (event.strftime('%S') == '59') {
                $.post(BASE + "_ajax/rr_Simulated.ajax.php", {callback: 'rr_Simulated', callback_action: 'simulatedFixTimer', tm: event.strftime('%H:%M:%S')}, function (data) {
                    if (data.redirect) {
                        window.location.href = data.redirect; 
                    }
                }, 'json');
            }
        }).on('finish.countdown', function(event) {
            finalizeSim('00');
        }).countdown('start');

        function finalizeSim(NoCount) {
            $('.j_questions').css('opacity', '.3');
            if (NoCount) {
                timeLeft = '00:00:00';
            } else {
                $('.j_fullCount').countdown(finalDate).on('update.countdown', function(event) {
                    timeLeft = event.strftime('%H:%M:%S');
                    $(this).countdown('stop');
                });
            }
            setTimeout(function () {
                $.post(BASE + "_ajax/rr_Simulated.ajax.php", {callback: 'rr_Simulated', callback_action: 'simulatedEnd', time: timeLeft}, function (data) {
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    }
                }, 'json');
            }, 2000);
        }
    }

    // RESPONDER PERGUNTAS
    $('html').on('click', '.checkme', function(){
        var Check = $(this);
        var Form = Check.closest('.proof').find('form');
        var Response = Check.closest('div').find('input').val();

        Form.ajaxSubmit({
            url: '_ajax/rr_Simulated.ajax.php',
            data: {callback_action: 'simulatedCheck', response: Response},
            dataType: 'json',
            beforeSubmit: function () {
                Check.closest('.proof').find('li').removeClass('checked');
            },
            success: function (data) {
                if (data.success) {
                    Check.closest('li').addClass('checked');
                }
                if (data.trigger) {
                    Trigger(data.trigger);
                }
            }
        });
        return false;
    });


});