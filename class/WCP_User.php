<?php

class WCP_User
{
    private $db;
    private $table;
    
    public function __construct()
    {
        global $wpdb;
        $this->db = $wpdb;
        $this->table = $this->db->prefix . 'wcp_course_students';
    }
    
    public function is_user_student()
    {
        $user_id = get_current_user_id();
        $stmt = $this->db->get_row($this->db->prepare("SELECT user_id FROM {$this->table} WHERE user_id =%d", $user_id));
        if ($stmt) {
            return true;
        }
        return false;
    }
    
}