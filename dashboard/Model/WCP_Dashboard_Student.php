<?php

class WCP_Dashboard_Student
{
    private $db,
        $courseTable,
        $studentTable;
    public $keyword = '';
    
    public function __construct()
    {
        global $wpdb;
        $this->db = $wpdb;
        $this->studentTable = $this->db->prefix . 'wcp_course_students';
        add_action('wp_ajax_deleteStudent', [$this, 'deleteStudent']);
        add_action('wp_ajax_updateStudentStatus', [$this, 'updateStudentStatus']);
    
    }
    
    public function find()
    {
        $stmt = $this->db->get_results("SELECT * FROM {$this->studentTable} ORDER BY id DESC ");
        if ($stmt) {
            return $stmt;
        }
        return false;
    }
    
    public function deleteStudent()
    {
        if (isset($_POST['_nonce']) && !wp_verify_nonce($_POST['_nonce'])) {
            die('access denied!!!');
        }
        $where = ['id' => intval($_POST['id'])];
        $where_format = ['%d'];
        $stmt = $this->db->delete($this->studentTable, $where, $where_format);
        if ($stmt) {
            wp_send_json([
                'success' => true,
                'message' => 'دانشجوی مورد نظر از دوره حذف گردید.'
            ], 200);
        } else {
            wp_send_json([
                'error' => true,
                'message' => 'خطایی در حذف دانشجو مورد نظر رخ داده است!'
            ], 403);
        }
        
    }
    
    public function updateStudentStatus()
    {
        if (isset($_POST['_nonce']) && !wp_verify_nonce($_POST['_nonce'])) {
            die('access denied!!!');
        }
        $data = [
            'status' => intval($_POST['status']),
        ];
        $format = ['%d'];
        $where = ['id' => intval($_POST['id'])];
        $where_format = ['%d'];
        $stmt = $this->db->update($this->studentTable, $data, $where, $format, $where_format);
        if ($stmt) {
            wp_send_json([
                'success' => true,
                'message' => 'وضعیت دسترسی دانشجو به دوره مورد نظر تغیر کرد'
            ], 200);
        } else {
            wp_send_json([
                'error' => true,
                'message' => 'خطایی در تغیر وضعیت دانشجو رخ داده است!'
            ], 403);
        }
    }
    
    public function searchStudent()
    {
        if (empty($this->keyword)) {
            return false;
        }
        /*var_dump($this->keyword);*/
        $stmt = $this->db->get_results($this->db->prepare("SELECT * FROM {$this->studentTable} WHERE email LIKE %s OR phone LIKE %s", '%' . $this->keyword . '%', '%' . $this->keyword . '%'));
        if ($stmt) {
            return $stmt;
        }
        return false;
    }
}