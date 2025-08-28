
$('#base_column_code_id').bind('keyup',function() { 
    $(this).val($(this).val().replace(/[\s]/g, '_'))
    $(this).val($(this).val().replace(/[^A-Za-z_]/g,''))
});
