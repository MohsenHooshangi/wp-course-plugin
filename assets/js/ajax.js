jQuery(document).ready(function($){
    $('#student-comment-form').on('submit', function (e) {
        e.preventDefault();
        let comment_body = $('.student-comment').val();
        let rate = $('.star-rate:checked').val();
        let c_slug = $('.c_slug').val();
        let cid = $('.cid').val();
        $.ajax({
            url: wcp_ajax.ajax_url,
            type: "POST",
            dataType: "JSON",
            data: {
                action: "add_student_comment",
                comment_body:comment_body,
                rate:rate,
                c_slug:c_slug,
                cid:cid,
                _nonce:wcp_ajax._nonce
            },
            beforeSend: function () {
                $('.loading-icon').show();
            },
            success: function (response) {
                if (response) {
                    jQuery.toast({
                        text: response.message,
                        icon: 'success',
                        loader: true,        // Change it to false to disable loader
                        position: 'top-left',
                        bgColor: '#2ed573',
                        textColor: 'white',
                        textAlign: 'right',
                        loaderBg: '#7bed9f',  // To change the background
                        allowToastClose: false
                    })
                }
            },
            error: function (error) {
                if (error) {
                    /* alert(error.responseJSON.message);*/
                    jQuery.toast({
                        /*    heading: 'خطا',*/
                        text: error.responseJSON.message,
                        icon: 'error',
                        loader: true,        // Change it to false to disable loader
                        position: 'top-left',
                        bgColor: '#ff4757',
                        textColor: 'white',
                        textAlign: 'right',
                        loaderBg: '#ff6b81', // To change the background
                        allowToastClose: false
                    })
                }
            },
            complete: function () {
                $('.loading-icon').hide();
            },
        });

    });
})