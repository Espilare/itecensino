$(function(){


    // FILTRO NO TOPO DA PAGE
    $('html').on('select2:select', 'select.j_filter-step1', function (e) {
        var Segment = $(this).val();
        var Target = $('.j_filter-step2');

        $.post('_ajax/rr_Provas.ajax.php', {callback: 'rr_Provas', callback_action: 'filterChange', segment: Segment}, function (data) {
            if (data.content) {
                Target.html(data.content);
            }
            if (data.trigger) {
            	Trigger(data.trigger);
            }
        }, 'json');
        return false;
    });

    // RESPONDER PERGUNTAS
    $('html').on('click', '.j_response', function(){
        $(this).closest('.proof').find('form').submit();
    });

    $('html').on('click', '.checkme', function(){
        $(this).closest('.proof').find('li').removeClass('checked');
        $(this).closest('li').addClass('checked');
    });
    
    
    
    
});

function setResponse(Question, Result) {
    $('.proof#q-' + Question).find('.j_result').addClass(Result);
}