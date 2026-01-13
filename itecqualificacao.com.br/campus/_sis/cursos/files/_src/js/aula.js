$(function(){

    // MARCAR AULA COMO CONCLUIDA
    if ($('.j_timeclass').length) {
        var markTask = setInterval(function () {
            $.post('_ajax/rr_Provas.ajax.php', {callback: 'rr_Provas', callback_action: 'proofTaskCheck'}, function (data) {
                if (data.aprove) {
                    toggleStatus(1);
                }
                if (data.check) {
                    toggleStatus(2, data.check);
                }
                if (data.stop) {
                    if (!data.check && !data.aprove) {
                        var autocheck = data.autocheck ? true : false;
                        if (autocheck) {
                            var now = new Date();
                            var dataHora = zeroFill(now.getUTCDate()) + '/' + zeroFill((now.getMonth() + 1)) + '/' + now.getFullYear() + ' ' + zeroFill(now.getHours()) + 'h' + zeroFill(now.getMinutes());
                            toggleStatus(2, "<i class='flaticon2-checkmark'></i> " + dataHora);
                        } else {
                            toggleStatus(1);
                        }
                    }
                    clearTimeout(markTask);
                }
            }, 'json');
        }, 10000);
    }

    $('html').on('click', '.j_btn-task', function(e){
        e.preventDefault();
        e.stopPropagation();

        $.post('_ajax/rr_Provas.ajax.php', {callback: 'rr_Provas', callback_action: 'proofTaskToggle'}, function (data) {
            if (data.uncheck) {
                toggleStatus(0);
            }
            if (data.check) {
                toggleStatus(2, data.check);
            }
            if (data.trigger) {
                Trigger(data.trigger);
            }
        }, 'json');
    });

    function toggleStatus(Status, Html) {
        var Container = $('.j_timeclass');
        var Button = Container.find('.j_btn-task')
        var Html = Html ? Html : null;

        if (Status == 1) { // 1 = ativo para checar
            Button.removeClass('disabled').html('<i class="flaticon2-checkmark"></i> Concluir Aula');
        } else if (Status == 2) { // 2 - concluido
            Button.removeClass('disabled btn-outline-success').addClass('btn-success').html(Html);
        } else { // 0 - nao concluido
            Button.removeClass('disabled btn-success').addClass('btn-outline-success').html('<i class="flaticon2-checkmark"></i> Concluir Aula');
        }
        Button.attr('title', '');
        Button.attr('data-original-title', '');
    }

    // TABS ~ BOTOES ABAIXO DO VIDEO
    $('button[data-toggle="collapse"]').on('click',function(e){
        if (!$(this).hasClass('collapsed')){
            e.stopPropagation();
        }
    });
});

function zeroFill(n) {
    return ('0' + n).slice(-2);
}