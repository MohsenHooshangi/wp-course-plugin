<?php

class WCP_Dashboard_Teacher
{
    private $db,
        $teacherTable;
    public function __construct()
    {
        global $wpdb;
        $this->db = $wpdb;
        $this->teacherTable = $this->db->prefix . 'wcp_course_teacher';

    }
    
    public function find()
    {
        $stmt = $this->db->get_results("SELECT * FROM {$this->teacherTable} ORDER BY id DESC");
        if ($stmt) {
            return $stmt;
        }
        return false;
    }
    
    public function add($data){
//        $this->isTeacherExists();
        $format_course = ['%d','%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s'];
        $stmt = $this->db->insert($this->teacherTable, $data ,$format_course);
        if($stmt){
            FlashMessage::addMsg('مدرس مورد نظر با موفقیت اضافه گردید.',1);
        }else{
            FlashMessage::addMsg('خطایی در افزودن مدرس رخ داده است !!!',0);
        }
        //update
    }
    
    public function isTeacherExists($id)
    {
        // Query SELECT WITH Condition
    }
}