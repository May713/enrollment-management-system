
$('#evl_start_date, #evl_end_date').change(function() {
    var start_date =$('#evl_start_date').val();
    var end_date = $('#evl_end_date').val();
    var user_id = $('#evl_user_id').val();
    var form_type = $('#evl_form_type').val();
    
    var params = {
        start_date,
        end_date,
        user_id,
        form_type
    };

    evaluation(params)
});

$(".evaluation input[name='first_point']").keyup(function() {
    var evaluation_type_id =$(this).attr('evaluate-id');
    var first_point = $(this).val();

    var params = {
        evaluation_type_id,
        first_point,
    };

    calculateEvlPointSum();

    evaluation(params)
});

$(".evaluation input[name='second_point']").keyup(function() {
    var evaluation_type_id =$(this).attr('evaluate-id');
    var second_point = $(this).val();

    var params = {
        evaluation_type_id,
        second_point,
    };

    calculateEvlPointSum();
    evaluation(params)
});

$(".evaluation input[name='third_point']").keyup(function() {
    var evaluation_type_id =$(this).attr('evaluate-id');
    var third_point = $(this).val();

    var params = {
        evaluation_type_id,
        third_point,
    };

    calculateEvlPointSum();
    evaluation(params)
});

function evaluation(params) {
    var data = {
        '_token': $('#evl_csrf').attr('content'), ...params
    };

    var url = $('#evl_route').val();
    $.ajax({
        type: "post",
        url: url,
        data: data
    }).then(function (response) {
        if ('success' === response.status) {
            if (response.shouldDisplayToast === false) {
                window.location.href = response.redirectUrl;
            } else {
                ElementHelpers.customToastr(response.msg ? response.msg : 'Successfully Saved.');
                if(response.redirectUrl) {
                    setTimeout(function () {
                        window.location.href = response.redirectUrl;
                    }, 300);
                }
            }
        } else if ('error' === response.status) {
            ElementHelpers.customToastr(response.msg ? response.msg : 'Some error occuring.', 'error');

            ElementHelpers.enableElement(self);
            ElementHelpers.hideOverlay();
        }
    }).catch(function (err, xhr, text) {
        // ElementHelpers.customToastr('Error Occur.', 'error');
        if (err.status === 422) {

            $(document).find('.ajax-text-danger').remove();

            for (var fieldName in err.responseJSON.errors) {

                var refineFieldname = fieldName.split('.')[0];

                if (typeof (err.responseJSON.errors[fieldName][0]) !== 'undefined') {
                    var fileValidationMsgWrapper = $(document).find('#' + refineFieldname).parents('div.file-selection-wrapper').siblings('div.validation-msg');
                    if (fileValidationMsgWrapper.length > 0) {
                        $('<span style="display: block;" class="text-danger ajax-text-danger">' + err.responseJSON.errors[fieldName][0] + '</span>').appendTo(fileValidationMsgWrapper);
                    } else {
                        $('<span style="display: block;" class="text-danger ajax-text-danger">' + err.responseJSON.errors[fieldName][0] + '</span>').appendTo($('[name="' + refineFieldname + '"]').parent('div'));
                    }
                }
            }

        } else if (err.status === 500) {
            ElementHelpers.customToastr(serverErrorMsg, 'error');
        }
        ElementHelpers.enableElement(self);
        ElementHelpers.hideOverlay();
        
    });
}

function calculateEvlPointSum() {
    var first_point_sum = 0;
    $(".evaluation input[name='first_point']").each(function() {
        if (!isNaN(this.value) && this.value.length != 0) {
            first_point_sum += parseInt(this.value);
        }
    });

    var second_point_sum = 0;
    $(".evaluation input[name='second_point']").each(function() {
        if (!isNaN(this.value) && this.value.length != 0) {
            second_point_sum += parseInt(this.value);
        }
    });

    var third_point_sum = 0;
    $(".evaluation input[name='third_point']").each(function() {
        if (!isNaN(this.value) && this.value.length != 0) {
            third_point_sum += parseInt(this.value);
        }
    });

    $('#evl_total_first_point').text(first_point_sum != 0 ? first_point_sum : null);
    $('#evl_total_second_point').text(second_point_sum != 0 ? second_point_sum : null);
    $('#evl_total_third_point').text(third_point_sum != 0 ? third_point_sum : null);
}
