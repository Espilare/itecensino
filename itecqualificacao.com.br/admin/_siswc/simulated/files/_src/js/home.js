$(function(){

    $('html').on('change', 'select.j_filter-step1', function (e) {
        var Segment = $(this).val();
        var Target = $('.j_filter-step2');

        $.post('_ajax/rr_Simulated.ajax.php', {callback: 'rr_Simulated', callback_action: 'filterChange', segment: Segment}, function (data) {
            if (data.content) {
                Target.html(data.content);
                plugginICheck();
            }
            if (data.trigger) {
            	Trigger(data.trigger);
            }
        }, 'json');
        return false;
    });


});
