jQuery(document).ready(function($) {
    console.log(my_ajax_obj.ajax_url);
    // function sendServ(asd){
    //     var data = {
    //         'action': 'my_ajax_action',
    //         'some_data': asd
    //     };
    //     $.post(my_ajax_obj.ajax_url, data, function(response) {
    //         if (response.success) {
    //             alert('Server response: ' + response.data);
    //         } else {
    //             alert('Error: ' + response.data);
    //         }
    //     });
    // }
    // $('.testing').on('click',function (){
    //     console.log($('#selecttrec').val()) ;
    // })
    $('body').on('click', '.end', function() {
        let dataForSend=[];
        let formFild=document.querySelectorAll('#regForm .tab');
        let traknumberdelivery=$('#selecttrec').val();
        var myForm = $("#regForm").serialize();
        console.log($('#nextBtn').text())
       if($('#nextBtn').text() =='Отправить'){
        var data = {
            'action': 'my_ajax_action',
            'delivery':traknumberdelivery,
            // 'some_data': JSON.stringify(dataForSend)
            'some_data': JSON.stringify(myForm)


        };

        $.post(my_ajax_obj.ajax_url, data, function(response) {
            if (response.success) {
                console.log('Server response: ' + response.data);
                $('#regForm').addClass('hide_quiz');
                $('.success-messages').removeClass('hide_quiz');


            } else {
                console.log('Error: ' + response.data);
            }
        });
       }
    });
});


var currentTab = 0;
var currentTabSend = 0;

var dataForSendClear;
showTab(currentTab);

function showTab(n) {
    var x = document.getElementsByClassName("tab");
    x[n].style.display = "block";
    if (n == 0) {
        document.getElementById("prevBtn").style.display = "none";
    } else {
        document.getElementById("prevBtn").style.display = "inline";
    }
    if (n == (x.length - 1)) {
        document.getElementById("nextBtn").innerHTML = "Отправить";

        // document.getElementById("nextBtn").classList.add("end");

    } else {
        document.getElementById("nextBtn").innerHTML = "Далее";
    }


        fixStepIndicator(n)
}

function nextPrev(n) {
    var x = document.getElementsByClassName("tab");
    if (currentTabSend  == x.length -1 ) {
        // document.getElementById("nextBtn").innerHTML = "Отправить";
        console.log('good')
        document.getElementById("nextBtn").classList.add("end");

    } else {
        console.log('nogood')

        // document.getElementById("nextBtn").innerHTML = "Далее";
    }


    if (n == 1 && !validateForm()) return false;
    x[currentTab].style.display = "none";
    currentTab = currentTab + n;
    currentTabSend = currentTabSend + n;

    if (currentTab >= x.length) {
        currentTab = currentTab - 1;
        return false;

    }

        showTab(currentTab);
}

function validateForm() {
    var x, y, i, valid = true;
    x = document.getElementsByClassName("tab");
    y = x[currentTab].getElementsByTagName("input");
    // for (i = 0; i < y.length; i++) {
    //     if (y[i].value == "") {
    //         y[i].className += " invalid";
    //         valid = false;
    //     }
    // }
    if (valid) {
        document.getElementsByClassName("step")[currentTab].className += " finish";
    }
    return valid;
}

function fixStepIndicator(n) {
    var i, x = document.getElementsByClassName("step");
    for (i = 0; i < x.length; i++) {
        x[i].className = x[i].className.replace(" active", "");
    }
    x[n].className += " active";
}