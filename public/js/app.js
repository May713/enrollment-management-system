
var serverErrorMsg = 'An error occurs in Server.Webmaster is going to fix soon!';

var ElementHelpers = {
    displayOverlay: function(msg) {
        var overlay = $('<div class="form-overlay" style="text-align: center;padding-top: 180px;top: 0;bottom: 0;left: 0;right: 0;background-color: rgba(255,255,255,0.7) !important;position: fixed;z-index: 30000;overflow: hidden;"><div class="spinner-border" style="width: 3rem; height: 3rem;" role="status"><span class="sr-only"></span></div><br/><span style="font-size: 19px;">'+(msg?msg: 'Loading...')+'</span></div>');
        overlay.appendTo($('body'));
        $('body').addClass('hide-scroll-bar');
    },
    hideOverlay: function() {
        $('body').removeClass('hide-scroll-bar');
        $(document).find('.form-overlay').remove();
    },
    enableElement: function (element) {
        if ( $.isArray(element) ) {
            $.each(element, function(key, obj){
                obj.removeAttr('disabled');       
            });
        }

        if ( typeof(element) === 'object' ) {
        element.removeAttr('disabled');                        
        }
        return;
    },
    disableElement: function (element) {
        
        if ( $.isArray(element) ) {
            $.each(element, function(key, obj){
                console.log(">> ", obj)
            obj.attr('disabled', true);
            });
        }

        if ( typeof(element) === 'object' ) {
        element.attr('disabled', true);                  
        }
        return;
    },
    hideScrollbar: function() {
        $('body').css({overflow: "hidden !important"});
    },
    displayScrollbar: function() {
        $('body').css({overflow: "scroll !important"});
    },
    customToastr: function(msg, type = 'success') {
        toastr.options = {
        "closeButton": false,
        "debug": false,
        "newestOnTop": false,
        "progressBar": false,
        "positionClass": "toast-bottom-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "700",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "7000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
        }
        
        if ( type === 'success' ) {
            toastr.success(msg);
        }
        if ( type === 'info' ) {
            toastr.info(msg);
        }
        if ( type === 'error' ) {
            toastr.error(msg);
        }

    }
}

/**
 * create update  
 */
$('button[name="form-submit-button"]').on('click', function (e) {
    e.preventDefault();
    setupRequest({
        "method" : $('#' + $(this).attr('form')).attr('method'),
        "url" : $('#' + $(this).attr('form')).attr('action'),
        "event": e, 
        "form": $('#' + $(this).attr('form')),
        "this": $(this)
    });

});

$('button[name="create_summary_report_btn"]').on('click', function (e) {
    e.preventDefault();
    setupRequest({
        "event": e, 
        "method": "post", 
        "url" : "/reports/summary-reports/store", 
        "form" : $('#' + $(this).attr('form')),
        "this": $(this)
    });
});



$('button[name="create_multiple_announcements_btn"]').on('click', function (e) {
    e.preventDefault();
    setupRequest({
        "event": e, 
        "method": "post", 
        "url" : "/announcements/store", 
        "form" : $('#' + $(this).attr('form')),
        "this": $(this)
    });
});


$('#report_view_create_summary_report_btn').on('click', function(e){
    
    var checkedArray = [];
    $("input[name='checked_report[]']:checked").each(function() {
        checkedArray.push($(this).val());
    });

    if(checkedArray.length == 0) {
        ElementHelpers.customToastr('Please select report');
        return;
    }
    $("#report-view-announcement-filter-section").hide();
    $("#report-view-summary-filter-section").slideToggle("slow");
      
})

$('#report_view_create_annoucement_btn').on('click' , function(e) {
    var checkedArray = [];
    $("input[name='checked_report[]']:checked").each(function() {
        checkedArray.push($(this).val());
    });
    
    if(checkedArray.length == 0) {
        ElementHelpers.customToastr('Please select report');
        return;
    }
    $("#report-view-summary-filter-section").hide();
    $("#report-view-announcement-filter-section").slideToggle("slow");
     
})

$('.approve_announcement_btn').on('click', function(e){
    var checkedArray = [];
    $("input[name='announcement_ids[]']:checked").each(function() {
        checkedArray.push($(this).val());
    });
    if(checkedArray.length == 0) {
        ElementHelpers.customToastr('Please select report', 'info');
        return;
    }

})


$('.approve-data').on('click', function (e) {
    e.preventDefault();
    var self = $(this);
     
    Swal.fire({
        title: "Are you sure to approve?",
        confirmButtonColor: '#3085d6',
        icon: 'info',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes',
        showCancelButton: true,
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            ElementHelpers.disableElement(self);
            ElementHelpers.displayOverlay('Updating...<br/>Please wait!');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                method: 'put',
                url: $(this).attr('href'),
            }).then(function (response) {
                if ('success' === response.status) {
                    if (response.shouldDisplayToast === false) {
                        window.location.href = response.redirectUrl;
                    } else {
                        ElementHelpers.customToastr(response.msg ? response.msg : 'Successfully Saved.');
                        setTimeout(function () {
                            window.location.href = response.redirectUrl;
                        }, 300);
                    }
                } else if ('error' === response.status) {
                    ElementHelpers.customToastr(response.msg ? response.msg : 'Some error occuring.', 'error');
    
                    ElementHelpers.enableElement(self);
                    ElementHelpers.hideOverlay();
                }
            })
        }
    })

});


var setupRequest = function(data) {
    var form = data.form;
    var self = data.this;
    ElementHelpers.disableElement(self);
    ElementHelpers.displayOverlay('Saving...<br/>Please wait!');
    $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        method:  data.method,
        url: data.url,
        data: new FormData(form[0]),
        processData: false,
        contentType: false,
        }).then(function (response) {
            if ('success' === response.status) {
               
                if (response.shouldDisplayToast === false) {
                    window.location.href = response.redirectUrl;
                } else {
                    ElementHelpers.customToastr(response.msg ? response.msg : 'Successfully Saved.');
                    setTimeout(function () {
                        window.location.href = response.redirectUrl;
                    }, 300);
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

/**
 * delete 
 */
 $('.delete-data').on('click', function (e) {
    e.preventDefault();
    var self = $(this);

    Swal.fire({
        title: "Are you sure to delete?",
        confirmButtonColor: '#3085d6',
        icon: 'info',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes',
        showCancelButton: true,
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            ElementHelpers.disableElement(self);
            ElementHelpers.displayOverlay('Deleting...<br/>Please wait!');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                method: 'post',
                url: $(this).attr('href'),
                data: {
                    _method: 'delete',
                }
            }).then(function (response) {
                if ('success' === response.status) {
                    ElementHelpers.customToastr(response.msg ? response.msg : 'Success');
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                } else if ('error' === response.status) {
                    ElementHelpers.customToastr(response.msg ? response.msg : 'Some error occuring.', 'error');
                }
                ElementHelpers.enableElement(self);
                ElementHelpers.hideOverlay();

            }).catch(function (err, xhr, text) {
                ElementHelpers.enableElement(self);
                ElementHelpers.hideOverlay();
            });
        }
        return false;
    });
    return false;

});

/**
 * date picker
 */
 $( function() {
    $(".date-picker").datepicker({
        dateFormat: "yy-mm-dd",
        changeMonth: true,
        changeYear: true,
        yearRange: "-100:+100"
    });

    $(".month-year-picker").datepicker({
        dateFormat: 'MM yy',
        changeMonth: true,
        changeYear: true,
        yearRange: "-100:+100",
        showButtonPanel: true,

        onClose: function(dateText, inst) {
            var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
            var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
            $(this).val($.datepicker.formatDate('MM yy', new Date(year, month, 1)));
        }
    });

    $(".month-year-picker").focus(function () {
        $(".ui-datepicker-calendar").hide();
        $("#ui-datepicker-div").position({
            my: "center top",
            at: "center bottom",
            of: $(this)
        });
    });

    //date range picker start
    $(".se_date_picker").daterangepicker({
        autoUpdateInput: false,
        showDropdowns: true,
        locale: {
        format: 'DD/MM/YYYY'
        }
    });
    $(".se_date_picker").attr("autocomplete", "off");
    $('.se_date_picker').on('apply.daterangepicker', function (ev, picker) {
        $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
    });
    $('.se_date_picker').on('cancel.daterangepicker', function (ev, picker) {
        $(this).val('');
    });
    // year month date picker 
    $(".ym_se_date_picker").daterangepicker({
        autoUpdateInput: false,
        showDropdowns: true,
        locale: {
        format: 'MMMM Y'
        }
    });
    $(".ym_se_date_picker").attr("autocomplete", "off");
    $('.ym_se_date_picker').on('apply.daterangepicker', function (ev, picker) {
        $(this).val(picker.startDate.format('MMMM Y') + ' - ' + picker.endDate.format('MMMM Y'));
    });
    $('.ym_se_date_picker').on('cancel.daterangepicker', function (ev, picker) {
        $(this).val('');
    });
    //date range picker end

    $(".select2").select2();

    $(".select2").each((_i, e) => {
        var $e = $(e);
        $e.select2({
          tags: true,
          dropdownParent: $e.parent()
        });
    })
  });

// to show fast title attribute
$('.fast-title').tooltip({ show: { effect: "blind", duration: 300 } });

$(function() { 
  $('#report-template-form .add-column').on('click', function (e) {
        $('#report-template-form .base-column-add').removeClass('d-none');
        $('#report-template-form .add-column').hide();
        $('#report-template-form .show-base-column').val('1');
  });

  $("#report-template-form .base_column_id").on('change', function(){
    var id = this.value;
    $.get("is-file/"+id, function( data ) {
        if(data) {
            $("#report-template-form .input-file").removeClass('d-none');
            $('#report-template-form .show-base-column').val('2');
        } else {
            $("#report-template-form .input-file").addClass('d-none');
            $('#report-template-form .show-base-column').val('1');
        }
    });
});

});







