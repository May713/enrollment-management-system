
if ($('#has_announcement_session').length) {
    var variableFromLaravel=$("#has_announcement_session").text();
    var jsonString = JSON.parse(variableFromLaravel)
    $('#announcement_content_editor').summernote('pasteHTML', jsonString.description);

} else {
    $('#announcement_content_editor').summernote({
        height: 400
    });
}

