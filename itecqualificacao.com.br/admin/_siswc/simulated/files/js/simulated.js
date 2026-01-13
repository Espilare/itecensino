/*  ____
 * /  _  \
 * |_| | |  ___(_) ___ _   _
 *     / / / __| |/ _ | \ | |
 *    / /  \__ \ | (_==  \| |
 *   / /   |___/_|\___|_|\__|
 *  / /___  
 * |______| JS APP SIMULADOS
 * ------------------------------
 * - By Rodolfo Richard - 2sign Web
 * - contato@2sign.com.br 
 * - www.2sign.com.br
 * ----------------------------
 */

$(function(){
    //############## [home] :: ADVANCED RE-ORDER
    $("html, body").on('click', '.j_drag-segm', function (e) {
        var Type = $(this).attr('drag-type');
        $(this).toggleClass('btn_yellow');

        if ($(this).hasClass('btn_yellow') && Type == 'segment') {
	        $('.j_segm-drag').addClass('drag-active').sortable({
		        revert: true,
		        helper: false,
		        cursor: "move",
		        grid: [ 20, 2 ],
		        disabled: false,
		        placeholder: "ui-sortable",
		        over: function( event, ui ) {
		            var Height = $(ui.item).height();
		            $(event.target).find('.ui-sortable').css({'height': (Height + 10) + 'px'}).addClass('drag-active');
		        },
		        out: function( event, ui ) {
		            $('.ui-sortable').css('height', 'auto');
		        },
		        stop: function( event, ui ) {
		            // Submete ao soltar
		            dropOrder('.j_segm-drag', 'rr_Simulated', 'reorderSegments' );
		        }
		    }).disableSelection();

        } else if ($(this).hasClass('btn_yellow') && Type == 'simulated') {
		    $(".j_simul-drag").addClass('drag-active').sortable({
		        revert: true,
		        helper: false,
		        cursor: "move",
		        grid: [ 20, 2 ],
		        disabled: false,
		        placeholder: "ui-sortable",
		        over: function( event, ui ) {
		            var Height = $(ui.item).height();
		            $(event.target).find('.ui-sortable').css({'height': (Height + 20) + 'px'}).addClass('drag-active');
		        },
		        out: function( event, ui ) {
		            $('.ui-sortable').css('height', 'auto');
		        },
		        stop: function( event, ui ) {
		            // Submete ao soltar
		            dropOrder('.segment_single#' + $(this).closest('.segment_single').attr('id') + ' .panel', 'rr_Simulated', 'reorderSimulateds' );
		        }
		    }).disableSelection();

        } else {
        	$('.j_segm-drag').removeClass('drag-active').sortable({disabled: true});
        	$('.j_simul-drag').removeClass('drag-active').sortable({disabled: true});
        }
        e.preventDefault();
        e.stopPropagation();
	});

    //##### SET ORDER ELEMENTS
    function dropOrder(Elements, CallBack, CallbackAction) {
        Reorder = new Array();
        window.setTimeout(function () {
            $.each($(Elements + ' > .drag'), function (i, el) {
                Reorder.push([el.id, i + 1]);
            });
            // Send new order
            $.post('_ajax/' + CallBack + '.ajax.php', {callback: CallBack, callback_action: CallbackAction, data: Reorder}, function(data) {
                if (data.trigger) {
                    Trigger(data.trigger);
                }
            }, 'json');
        }, 500);
    }

    //############## [home] :: SEND COVER
    $('html').on('change', 'form[name="simulated_cover"]', function (e) {
        e.preventDefault();
        e.stopPropagation();

        var form = $(this);
        var callback = form.find('input[name="callback"]').val();
        var callback_action = form.find('input[name="callback_action"]').val();

        form.ajaxSubmit({
            url: '_ajax/' + callback + '.ajax.php',
            data: {callback_action: callback_action},
            dataType: 'json',
            uploadProgress: function (evento, posicao, total, completo) {
                var porcento = completo + '%';
                $('.workcontrol_upload_progrees').text(porcento);

                if (completo <= '80') {
                    $('.workcontrol_upload').fadeIn().css('display', 'flex');
                }
                if (completo >= '99') {
                    $('.workcontrol_upload').fadeOut('slow', function () {
                        $('.workcontrol_upload_progrees').text('0%');
                    });
                }
            },
            success: function (data) {
            	if (data.trigger) {
            		Trigger(data.trigger);
            	}
            }
        });
    });

    //############## [create] :: Envia formulario via change
    $('html, body').on('change', 'form[name="simulated_files"]', function(){
    	$(this).submit();
    	return false;
    });

    //############## [create] :: Marca opção como correta
    $('html, body').on('click', '.markSure', function(){
        var CallBack = 'rr_Simulated',
            Button = $(this),
            Option = Button.closest('.single-option').attr('id');

        $.post('_ajax/' + CallBack + '.ajax.php', {callback: CallBack, callback_action: 'optionMarkSure', option: Option}, function (data) {
            if (data.success) {
                Button.closest('.question-options').find('.correct label').removeClass('checked');
                Button.addClass('checked');
            } 
            if (data.trigger) {
            	Trigger(data.trigger);
            }
        }, 'json');
        return false;
    });

    //############## [student] :: Obtem notas
    $('.j_reload_notes').click(function () {
        var UserId = $(this).attr('id');
        $.post('_ajax/rr_Simulated.ajax.php', {callback: 'rr_Simulated', callback_action: 'list_notes_all', user_id: UserId}, function (data) {
            //CONTENT UPDATE
            //DATA CONTENT IN j_content
            if (data.content) {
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
    });

    // [create] :: Carregamento dinamico de módulos do curso
    $('html, body').on('change', 'select[name="course_id"]', function(){
        var Course = $(this).val();
        $.post('_ajax/rr_Simulated.ajax.php', {callback: 'rr_Simulated', callback_action: 'getEADModules', id: Course}, function (data) {
            if (data.content) {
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

    // [create] :: Editar descricao de imagem
    $('html, body').on('change', '.j_editDescription', function(e){
        var text = $(this).val();
        var action = $(this).attr('callback_action');
        var id = $(this).closest('li').attr('id');

        $.post('_ajax/rr_Simulated.ajax.php', {callback: 'rr_Simulated', callback_action: action, description: text, id: id}, function (data) {
            if (data.trigger) {
                Trigger(data.trigger);
            }
        }, 'json');

        e.preventDefault();
        e.stopPropagation();
    });

    // [create] :: Minimizar questão
    $('html, body').on('click', '.j_minimize', function(){
        $(this).closest('.quest').toggleClass('minimize');
        $(this).toggleClass('icon-minus').toggleClass('icon-plus');
        return false;
    });

    // [create] :: MODAL SHADOWBOX 
    if ($('a[rel*="shadowbox"]').length) {
        BASE = $("link[rel='base']").attr("href").replace('admin/', '');
        $("head").append('<link rel="stylesheet" href="' + BASE + '/_cdn/shadowbox/shadowbox.css">');
        $.getScript(BASE + '/_cdn/shadowbox/shadowbox.js', function () {
            Shadowbox.init();
        });
    }
});
