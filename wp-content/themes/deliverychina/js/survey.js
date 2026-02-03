jQuery(document).ready(function($) {
    console.log(my_ajax_obj.ajax_url);

$('.s-survey__block-input').on('click',function (){
    $('.s-survey__blocks .s-survey__block').find('input').prop('checked', false);
    $(this).find('input').prop('checked', true);
    $('.s-survey__block-input').removeClass('s-survey__block-selected');

    $(this).addClass('s-survey__block-selected');
    //показываем бренды
    $('.s-survey__brand').addClass('s-survey__brand_hide');
    $(this).siblings().find('.s-survey__brand').removeClass('s-survey__brand_hide');

    $('.s-survey__brand').removeClass('s-survey__brand_selected');
    $('.s-survey__brand input').prop('checked', false);

    $('.s-survey-send').addClass('s-survey-send_hide');

    let ssurveyblocksform=$('#s-survey__blocks-form').serialize();
    console.log(ssurveyblocksform);

})
$('.s-survey__brand').on('click',function (){
    $(this).addClass('s-survey__brand_selected');
    $(this).find('input').prop('checked', true);
    $('.s-survey-send').addClass('s-survey-send_hide');

    $(this).parent().find('.s-survey-send').removeClass('s-survey-send_hide');

    let ssurveyblocksform=$('#s-survey__blocks-form').serialize();
    console.log(ssurveyblocksform);
})

$('.s-survey-send ').on('click',function (){
    let ssurveyblocksform=$('#s-survey__blocks-form').serialize();
    let data={
        'action': 'my_survey_action',
        'survey':ssurveyblocksform,
    }
    $('.s-servey-phone-form').removeClass('s-servey-phone-form_hide');
    $('#s-survey__blocks-form').addClass('s-survey__blocks-form_hide');
    $('.s-servey-phone-form-thx').removeClass('s-servey-phone-form-thx_hide');

    console.log(ssurveyblocksform);

    $.post(my_ajax_obj.ajax_url, data, function(response) {
        if (response.success) {
            console.log('Server response: ' + response.data);
            $('#s-survey__blocks-form').addClass('s-survey__blocks-form_hide');
            // $('#regForm').addClass('hide_quiz');
            // $('.success-messages').removeClass('hide_quiz');


        } else {
            console.log('Error: ' + response.data);
        }
    });
})


$('.s-servey-phone-form__send').on('click',function (){
    let dataNumber=$('#s-servey-phone-formid').serialize();
    // console.log(dataNumber);
    let data={
        'action': 'my_phone_action',
        'survey':dataNumber,
    }


    $('.s-servey-phone-form').addClass('s-servey-phone-form_hide');
    // $('.s-servey-phone-form-thx').removeClass('s-servey-phone-form-thx_hide');
    $('.s-servey-phone-form-thx').text('Ожидайте, мы с вами свяжемся');

    $.post(my_ajax_obj.ajax_url, data, function(response) {
        if (response.success) {
            console.log('Server response: ' + response.data);
            // $('#s-survey__blocks-form').addClass('s-survey__blocks-form_hide');
            // $('#regForm').addClass('hide_quiz');
            // $('.success-messages').removeClass('hide_quiz');


        } else {
            console.log('Error: ' + response.data);
        }
    });



})

});
