$(function(){

    $('html').on('change', '.timeType', function(){
        var Value = $(this).val();
    
        if (Value == 1) {
            $('.j_typeDate').fadeOut('fast', function(){
                $('.j_typeTime').fadeIn();
            });
        } else {
            $('.j_typeTime').fadeOut('fast', function(){
                $('.j_typeDate').fadeIn();
            });
        }
    });

});