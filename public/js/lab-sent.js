// lab sent product
$('.lab-sent-group-action').on('click', function(e){

    var redirectUrl = $(this).attr('redirect-url');
    var actionType = $(this).val();
    var caseText = $(this).attr('case-text');
    var url = $(this).attr('url');
    var office = $('#lab_office_name').val();
    var remark = $('#lab_remark').val();

    if(office == '') {
        toastr.error('Please Choose Lab Office');

        return false;
    }

    var self = $(this);

    var dataMicroArr = [];
    var dataChemicalArr = [];
    var working = true;

    $.each($('.lab-micro-checkbox'), function(key, checkInput){
        if( $(checkInput).is(":checked") ) { 
            var qty = $('#lab_sample_qty_'+$(checkInput).val()).val();
            var unit = $('#lab_sample_unit_'+$(checkInput).val()).val();

            if(qty == '' || unit == '')  {
                toastr.error('Please check lab sample qty and unit');
                $('.bd-labsent-modal-lg').modal('toggle');
                working = false;

                if(qty == '') {
                    $('#lab_sample_qty_'+$(checkInput).val()).addClass('form-control is-invalid')
                }

                if(unit == '') {
                    $('#lab_sample_unit_'+$(checkInput).val()).addClass('form-control is-invalid')
                }
            }
            
            dataMicroArr.push({
                checked: $(checkInput).val(),
                unchecked: 'null',
                sampleQty: qty,
                sampleUnit: unit,
            });
        }
        if( $(checkInput).is(":not(:checked)") ) {                    
            dataMicroArr.push({
                checked: 'null',
                unchecked: $(checkInput).val(),
                sampleQty: 'null',
                sampleUnit: 'null',
            });
        }
    });

    $.each($('.lab-chemical-checkbox'), function(key, checkInput){
        if( $(checkInput).is(":checked") ) {   
            var qty = $('#lab_sample_qty_'+$(checkInput).val()).val();
            var unit = $('#lab_sample_unit_'+$(checkInput).val()).val();
            
            if(qty == '' || unit == '')  {
                toastr.error('Please check lab sample qty and unit');
                $('.bd-labsent-modal-lg').modal('toggle');
                working = false;

                if(qty == '') {
                    $('#lab_sample_qty_'+$(checkInput).val()).addClass('form-control is-invalid')
                }
                
                if(unit == '') {
                    $('#lab_sample_unit_'+$(checkInput).val()).addClass('form-control is-invalid')
                }

            }

            dataChemicalArr.push({
                checked: $(checkInput).val(),
                unchecked: 'null',
                sampleQty: qty,
                sampleUnit: unit,
            });
        }
        if( $(checkInput).is(":not(:checked)") ) {                    
            dataChemicalArr.push({
                checked: 'null',
                unchecked: $(checkInput).val(),
                sampleQty: 'null',
                sampleUnit: 'null',
            });
        }
    });


    if(!working) {
        return false;
    }
    // console.log(dataChemicalArr.length, dataMicroArr.length, $('#csrf-token').attr('content'), url)

    if( (dataChemicalArr.length + dataMicroArr.length) > 0  && working) {             

        Swal.fire({
            title: "Are you sure to " + caseText + "?",
            icon: 'info',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes',
            showCancelButton: true,
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {

                ElementHelpers.disableElement(self);
                ElementHelpers.displayOverlay('Please wait...');
                
                $.ajax({
                    url: url,
                    method: 'post',
                    data: {
                        _token: $('#csrf-token').attr('content'),
                        caseType: 'multiple',
                        actionType: actionType,
                        redirectUrl: redirectUrl,
                        microValue: dataMicroArr,
                        chemicalValue: dataChemicalArr,
                        office: office,
                        remark: remark,
                    },
                }).then(function(response){

                    if ( 'success' === response.status ) {

                        Swal.fire({ html: response.msg, confirmButtonColor: '#3085d6', icon: 'success' }).then(function(result){
                            if ( result.isConfirmed ) {
                                window.location.href = response.redirectUrl
                            }
                        });

                    } else if ( 'error' === response.status ) {
                        Swal.fire({html: response.msg, confirmButtonColor: '#3085d6', icon: 'error'});
                    }
                    ElementHelpers.enableElement( self );
                    ElementHelpers.hideOverlay();

                }).catch(function(err, xhr, text) {

                        var validationMsgs;
                        if( err.status === 500 ) {
                            validationMsgs = 'Webmaster has trying to fix!';         
                        }

                        Swal.fire({html: validationMsgs, confirmButtonColor: '#3085d6', icon: 'error'});
                        ElementHelpers.enableElement( self );
                        ElementHelpers.hideOverlay();
                });
                
            }
        });
    }

});