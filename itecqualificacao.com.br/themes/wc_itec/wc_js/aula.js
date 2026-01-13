
/***********************************
 #### TABELA DE CADASTRO   S #######
 ***********************************/
$(function () {

    //FECHA MODAL
    $('.hr_box_modal_close').click(function () {
        $('.hr_box').fadeOut(400, function () {
            $(this).find('.hr_box_modal').fadeOut(200, function () {
                $(".trigger_ajax").remove();
            });
        });
    });

    //ABRE CADASTRO
    $('.hr_create').click(function () {
        $('.hr_box').fadeIn().css('display', 'flex').find('.hr_hora_create').fadeIn();
    });

    //ABRE EDIÇÃO DA HORA
    $(".hr_content").on("click", ".hr_edit", function () {
        var return_id = $(this).attr("id");
        var callback = $(this).attr("data-c");
        var callback_action = $(this).attr("data-ca");

        $.post("../../admin/_ajax/" + callback + ".ajax.php", {return_id: return_id, callback_action: callback_action, callback: callback}, function (data) {
            $('.hr_box').fadeIn().css('display', 'flex').find('.hr_hora_edit').fadeIn(function () {
                if (data.trigger) {
                    setTimeout(function () {
                        $('.jhr_return').html(data.trigger).fadeIn();
                    }, 500);
                }

                if (data.form) {
                    var Form = $(data.form);
                    $.each(data.result, function (key, value) {
                        Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                    });
                }
            });
        }, 'json');
    });

    //DELETA DADO
    $(".hr_content").on("click", ".hr_delete", function () {
        var hora_id = $(this).attr("id");
        var callback = $(this).attr("data-c");
        var callback_action = $(this).attr("data-ca");

        Deletar = confirm("Tem certeza que deseja deletar ?");

        if (Deletar === true) {
            $("#" + hora_id + ".hr_single_hora").fadeOut();
            $.post("_ajax/" + callback + ".ajax.php", {hora_id: hora_id, callback_action: callback_action});
        }
    });

    //AÇÃO PADRÃO DE FORMULÁRIO
    $('.hr_form').submit(function () {
        var Form = $(this);
        var Action = Form.find('input[name="callback"]').val();
        var Data = Form.serialize();

        $.ajax({
//            url:  "../../themes/wc_conversion/atividades/" + Action + ".ajax.php",
            url: "../../admin/_ajax/" + Action + ".ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: function (xhr) {
                Form.find(".hr_load").fadeIn();
                $(".jhr_return").fadeOut();
            },
            success: function (data) {
                if (data.trigger) {
                    setTimeout(function () {
                        $('.jhr_return').html(data.trigger).fadeIn();
                    }, 500);
                }

                if (data.content_add) {
                    $('.jhr_content').before(data.content_add);
                }

                if (data.content) {
                    $(data.content[0]).html(data.content[1]);
                }

                if (data.clear) {
                    Form.trigger('reset');
                }

                Form.find(".hr_load").fadeOut();
            }
        });
        return false;
    });
//    /############# GERAIS
    //DELETE CONFIRM
    $('html, body').on('click', '.j_delete_action', function (e) {
        var RelTo = $(this).attr('rel');
        $(this).fadeOut(10, function () {
            $('.' + RelTo + '[id="' + $(this).attr('id') + '"] .j_delete_action_confirm:eq(0)').fadeIn(10);
        });

        e.preventDefault();
        e.stopPropagation();
    });

    //DELETE CONFIRM ACTION
    $('html, body').on('click', '.j_delete_action_confirm', function (e) {
        var Prevent = $(this);
        var DelId = $(this).attr('id');
        console.log(DelId);
        var RelTo = $(this).attr('rel');
        var Callback = $(this).attr('callback');
        var Callback_action = $(this).attr('callback_action');
        $.post('../../admin/_ajax/' + Callback + '.ajax.php', {callback: Callback, callback_action: Callback_action, del_id: DelId}, function (data) {
            if (data.trigger) {
                Trigger(data.trigger);
                $('.' + RelTo + '[id="' + Prevent.attr('id') + '"] .j_delete_action_confirm:eq(0)').fadeOut('fast', function () {
                    $('.' + RelTo + '[id="' + Prevent.attr('id') + '"] .j_delete_action:eq(0)').fadeIn('fast');
                });
            } else {
                $('.' + RelTo + '[id="' + DelId + '"]').fadeOut('fast');
            }

            //REDIRECIONA
            if (data.redirect) {
                $('.workcontrol_upload p').html("Atualizando dados, aguarde!");
                $('.workcontrol_upload').fadeIn().css('display', 'flex');
                window.setTimeout(function () {
                    window.location.href = data.redirect;
                    if (window.location.hash) {
                        window.location.reload();
                    }
                }, 1500);
            }

            //CONTENT UPDATE
            if (data.content) {
                $('.j_content').fadeTo('300', '0.5', function () {
                    $(this).html(data.content).fadeTo('300', '1');
                });
            }

            //INPUT CLEAR
            if (data.inpuval) {
                if (data.inpuval === 'null') {
                    $('.wc_value').val("");
                } else {
                    $('.wc_value').val(data.inpuval);
                }
            }

            //DINAMIC CONTENT
            if (data.divcontent) {
                $(data.divcontent[0]).html(data.divcontent[1]);
            }
        }, 'json');

        e.preventDefault();
        e.stopPropagation();
    });

});

$(function () {

    //CANCEL ORÇAMENTO
    $('.j_orc_cancel').click(function () {
        var CancelId = "callback=Orcamentos&callback_action=cancel&orc_id=" + $(this).attr('id');
        $('.workcontrol_upload').fadeIn().css('display', 'flex');
        $.post("_ajax/Orcamentos.ajax.php", CancelId, function (data) {
            if (data.trigger) {
                Trigger(data.trigger);
            }
            if (data.success) {
                $('.j_orc_cancel').fadeOut('fast', function () {
                    $('.j_delete_action').fadeIn('fast');
                });

                $('.j_statustext').text('Cancelado');
                $('.workcontrol_upload').fadeOut('fast');
            }
        }, 'json');
    });


});


