$(function(){



    // [create] :: Carregamento dinamico de módulos do curso
    $('html, body').on('change', 'select[name="course_id"]', function(){
        var Course = $(this).val();
        $.post('_ajax/rr_Simulated.ajax.php', {callback: 'rr_Simulated', callback_action: 'proofGetModules', id: Course}, function (data) {
            if (data.content) {
                $('select[name="module_id"]').val('');

                if (typeof (data.content) === 'string') {
                    $('.j_content').fadeTo('300', '0.5', function () {
                        $(this).html(data.content).fadeTo('300', '1');
                    });
                } else if (typeof (data.content) === 'object') {
                    $.each(data.content, function (key, value) {
                        $(key).fadeTo('300', '0.5', function () {
                            $(this).html(value).fadeTo('300', '1');
                        });
                    });
                }
            }
        }, 'json');
        return false;
    });


});