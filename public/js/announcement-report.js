

$('#createProductAnnouncement').on('click', function(e){
    var product_ids = [];
    $.each($('.product_check_id'), function(key, checkInput){
        if( $(checkInput).is(":checked") ) { 
            var check = $('#announcement-'+$(checkInput).val()).val();
            product_ids.push(
                $(checkInput).val()
            );
        }
    })
     var product_id = JSON.stringify(product_ids);
     $(".product_ids").val(product_id);
     
 }
);
    
  




