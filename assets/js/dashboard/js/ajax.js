jQuery(document).ready(function ($) {
    $('.wcp-delete-student').on('click', function (e) {
        e.preventDefault();
        let el = $(this);
        let id = el.data('id');
        $.ajax({
            url: wcp_dashboard_ajax.ajax_url,
            type: "POST",
            dataType: "JSON",
            data: {
                action: "deleteStudent",
                id: id,
                _nonce: wcp_dashboard_ajax._nonce
            },
            beforeSend: function () {
                el.find('i').removeClass('ti-trash').addClass('ti-reload loading-icon');
            },
            success: function (response) {
                if (response.success) {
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
                    });
                    el.parents('tr').remove();
                }
            },
            error: function (error) {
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
            },
            complete: function () {
                el.find('i').removeClass('ti-reload loading-icon').addClass('ti-trash');
            },
        });
    })

    $('.wcp-student-status').on('change', function () {
        let el = $(this);
        let id = el.data('id');
        let status = el.val();
        // alert(id);
        $.ajax({
            url: wcp_dashboard_ajax.ajax_url,
            type: "POST",
            dataType: "JSON",
            data: {
                action: "updateStudentStatus",
                id: id,
                status: status,
                _nonce: wcp_dashboard_ajax._nonce
            },
            beforeSend: function () {
            },
            success: function (response) {
                if (response.success) {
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
                    });
                }
            },
            error: function (error) {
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
            },
            complete: function () {

            },
        });

    });

    $('.wcp-update-reference').on('click', function (e) {
        e.preventDefault();
        let el = $(this);
        let id = el.data('id');
        let r_number = el.parents('li').find('.r-number').text();
        let title = el.parents('li').find('.r-title').text();
        $.ajax({
            url: wcp_dashboard_ajax.ajax_url,
            type: "POST",
            dataType: "JSON",
            data: {
                action: "updateReferenceAction",
                id: id,
                r_number: r_number,
                title: title,
                _nonce: wcp_dashboard_ajax._nonce
            },
            beforeSend: function () {
                el.find('i').removeClass('ti-pencil-alt').addClass('ti-reload loading-icon');
            },
            success: function (response) {
                if (response.success) {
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
                    });

                }
            },
            error: function (error) {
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
            },
            complete: function () {
                el.find('i').removeClass('ti-reload loading-icon').addClass('ti-pencil-alt');
            },
        });
    })

    $('#wcp-add-new-reference').on('submit', function (e) {
        e.preventDefault();

        let course_id_slug = $('.course-id-slug').val();
        let reference_number = $('.reference-number').val();
        let reference_new_title = $('.reference-new-title').val();
        $.ajax({
            url: wcp_dashboard_ajax.ajax_url,
            type: "POST",
            dataType: "JSON",
            data: {
                action: "insertReferenceAction",
                course_id_slug: course_id_slug,
                reference_number: reference_number,
                reference_new_title: reference_new_title,
                _nonce: wcp_dashboard_ajax._nonce
            },
            beforeSend: function () {
                $('.btn-submit-insert-reference').find('i').removeClass('ti-plus').addClass('ti-reload loading-icon');

            },
            success: function (response) {
                if (response.success) {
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
                    });
                }
                $('.reference-new-title').val('');
                $('.reference-number').val(function (i, val) {
                    return val * 1 + 1;
                })
            },
            error: function (error) {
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
            },
            complete: function () {

                $('.btn-submit-insert-reference').find('i').removeClass('ti-reload loading-icon').addClass('ti-plus');

            },
        });
    })

    $('.wcp-get-course-references').on('change', function () {
        let el = $(this);
        let cid = el.val();
        $('.references-list option').remove();
        $.ajax({
            url: wcp_dashboard_ajax.ajax_url,
            type: "POST",
            dataType: "JSON",
            data: {
                action: "getCoursesTitleAction",
                cid: cid,
                _nonce: wcp_dashboard_ajax._nonce
            },
            beforeSend: function () {
            },
            success: function (response) {
                // console.log(response[0].title);
                for(var i = 0,keys = Object.keys(response), l = keys.length; i<l; i++){
                        $('.references-list').append('<option value="'+response[i].c_id+'|'+response[i].r_number+'|'+response[i].c_slug+'">'+response[i].title+'</option>');
                }
                // if (response.success) {
                //     jQuery.toast({
                //         text: response.message,
                //         icon: 'success',
                //         loader: true,        // Change it to false to disable loader
                //         position: 'top-left',
                //         bgColor: '#2ed573',
                //         textColor: 'white',
                //         textAlign: 'right',
                //         loaderBg: '#7bed9f',  // To change the background
                //         allowToastClose: false
                //     });
                // }
            },
            error: function (error) {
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
            },
            complete: function () {

            },
        });

    });
})


