<?php

class add_teacherController extends Handler
{
    public function index()
    {
        $teacher = new WCP_Dashboard_Teacher();
        $params = [
            'find_teachers' => $teacher->find()
        ];
        // TODO: Implement index() method.
        View::LoadView('View.AddTeacherView', $params);
        
    }
    
    public static function addAction()
    {
        if (isset($_POST['teacher_add'])) {
            if (empty($_POST['_add_teacher']) || !wp_verify_nonce($_POST['_add_teacher'], '_add_teacher')) {
                die('access denied!!!');
            }
            if (empty($_POST['t_fullname']) || empty($_POST['t_email']) || empty($_POST['t_phone']) || empty($_POST['t_desc'])) {
                FlashMessage::addMsg('تکمیل تمامی فیلد ها الزامی می باشد', 0);
                return;
            }
            if(!is_email($_POST['t_email'])){
                FlashMessage::addMsg('ایمیل وارد شده معتبر نمی باشد!', 0);
                return;
            }
            if(!preg_match('/^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/',$_POST['t_phone'])){
                FlashMessage::addMsg('شماره تماس وارد شده معتبر نمی باشد!', 0);
                return;
            }
        
        $t_id = Helper::getUserDataBy('email',$_POST['t_email']);
        $data = [
            't_id' => $t_id->ID,
            't_fullname' => sanitize_text_field($_POST['t_fullname']),
            't_email' => sanitize_text_field($_POST['t_email']),
            't_phone' => sanitize_text_field($_POST['t_phone']),
            't_desc' => wp_kses($_POST['t_desc'], Helper::allowHtmlTag(), Helper::allowProtocols()),
            't_facebook' => sanitize_text_field($_POST['t_facebook']),
            't_twitter' => sanitize_text_field($_POST['t_twitter']),
            't_instagram' => sanitize_text_field($_POST['t_instagram']),
            't_linkedin' => sanitize_text_field($_POST['t_linkedin']),
        ];
        $teacher = new WCP_Dashboard_Teacher();
        $teacher->add($data);
    }
    }
}