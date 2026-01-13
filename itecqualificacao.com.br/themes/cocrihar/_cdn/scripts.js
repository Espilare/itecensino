$(function () {
    var WcAjax = $("link[rel='base']").attr('href') + "/_cdn/widgets/contact/contact.ajax.php";
    //mobile menu
    $('.main_header_content_menu_mobile_trigger span').on('click', function () {
        $('.main_header_content_menu_mobile').fadeIn(400, function () {
            $('.main_header_content_menu_mobile_close').on('click', function () {
                $('.main_header_content_menu_mobile').fadeOut();
            })
        });
    });

    // página de contato
    $(".j_contact_form").on('submit', function (e) {
        e.preventDefault();
        WcForm = $(this);
        var ContactData = "action=wc_send_contact&" + WcForm.serialize();
        WcForm.find('.j_send_contact').fadeOut(function () {
            WcForm.find('.preloader').fadeIn();
        });
        console.log(ContactData);
        $.post(WcAjax, ContactData, function (data) {
            if (data.wc_contact_error) {
                $('.error').html(data.wc_contact_error).fadeIn();
                WcForm.find('.preloader').fadeOut(function () {

                    WcForm.find('.j_send_contact').fadeIn();
                });
            } else if (data.wc_send_mail) {
                console.log(data.wc_send_mail)
                $('.error').fadeOut();
                $('.jwc_contact_sended_name').text(data.wc_send_mail);
                $('.j_contact_form').fadeOut(400, function () {
                    $('.jwc_contact_sended').fadeIn(400);
                });
            }
        }, 'json');
        return false;
    });
});