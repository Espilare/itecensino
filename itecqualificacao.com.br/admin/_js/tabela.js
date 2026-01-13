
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

        $.post("_ajax/" + callback + ".ajax.php", {return_id: return_id, callback_action: callback_action, callback: callback}, function (data) {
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
            url: "_ajax/" + Action + ".ajax.php",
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