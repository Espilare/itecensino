$(function(){


    if ($('.input-tag-subjects').length) {
        plugginTagSubjects();
        
    }


});

function plugginTagSubjects() {
    $('html').on('change', 'select[name="segment_id"]', function(){
        $.get('_ajax/rr_Simulated.ajax.php', {loadSegment: $(this).val()});
    });

    $('.input-tag-subjects').tagsInput({
        'defaultText': 'Assuntos',
        'onAddTag': sendCall,
        'onRemoveTag': sendCall,
        'autocomplete_url': '_ajax/rr_Simulated.ajax.php',
    });

    function sendCall() {
        $('.input-tag-subjects').change();
    }
}