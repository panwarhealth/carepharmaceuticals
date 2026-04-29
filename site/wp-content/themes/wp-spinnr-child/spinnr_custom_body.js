jQuery(document).ready(function($) {
    $( 'form[name="aphraForm"]' ).on( 'submit', function() {
        var form_data = $( this ).serializeArray();
         
        // Here we add our nonce (The one we created on our functions.php. WordPress needs this code to verify if the request comes from a valid source.
        form_data.push( { "name" : "ajax_aphra_nonce", "value" : ajax_aphra_nonce } );
        
        var el = $(this);

        

        // Here is the ajax petition.
        $.ajax({
            url : ajax_url, // Here goes our WordPress AJAX endpoint.
            type : 'post',
            data : form_data,
            beforeSend : function( response ) {
                $("#aphra_login_btn").attr('disabled',true);
                $("#aphra_login_btn i").removeClass('d-none');
                $('input[name="ahpra_id"]').attr('disabled',true);
                $("#form_message").fadeOut();
            },
            success : function( response ) {
                // You can craft something here to handle the message return
                if(response.success == true){
                    window.location.reload();
                }
                else{
                    $("#form_message").html('Unexpected error.').fadeIn();
                }
            },
            error : function( err ) {
                // You can craft something here to handle an error if something goes wrong when doing the AJAX request.
                if(err.status == 422 || err.status == 500){
                    $("#form_message").html(err.responseJSON.message).fadeIn();
                }
                else{
                    alert(err.responseJSON.message);
                }
            },
            complete : function( response ) {
                if(response.status == 422 || response.status == 500){
                }
                else{
                    var pathname = encodeURIComponent(window.location.pathname);
                    if(window.location.pathname == '/register/'){
                        pathname = encodeURIComponent('/');
                    }
                    else{
                        // continue with the page reload instead
                        return false;
                    }

                    if(response.status == 200){
                        window.location.href = '/register?previous='+pathname;
                    }
                }
                
                $("#aphra_login_btn").attr('disabled',false);
                $("#aphra_login_btn i").addClass('d-none');
                $('input[name="ahpra_id"]').attr('disabled',false);
            }
        });
         
        // This return prevents the submit event to refresh the page.
        return false;
    });
    
    if( location.hash && location.hash.length && $('.filters.wp-post-list-filter-group').length > 0 ) {
        var hash = decodeURIComponent(location.hash.substr(1));
        $('.filters.wp-post-list-filter-group .dropdown-filter:nth-child(1)').val('.' + hash).change();
    }
});

jQuery(window).load(function() {
    if(jQuery('#pb-element-wp-post-list-16').length > 0){
        jQuery('#pb-element-wp-post-list-16').isotope(); // refreshes isotope when the images are all loaded
    }
});