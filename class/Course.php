<?php

class Course
{
    private $db;
    private $table;
    private $meta_table;
    private $reference_table;
    private $video_table;
    private $teacher_table;
    private $student_table;
    public function __construct()
    {
        global $wpdb;
        $this->db = $wpdb;
        $this->table = $this->db->prefix.'wcp_course';
        $this->meta_table = $this->db->prefix.'wcp_coursemeta';
        $this->reference_table = $this->db->prefix.'wcp_course_references';
        $this->video_table = $this->db->prefix.'wcp_course_video';
        $this->teacher_table = $this->db->prefix.'wcp_course_teacher';
        $this->student_table = $this->db->prefix.'wcp_course_students';
    }
    
    public function find()
    {
        $stmt = $this->db->get_results("SELECT * FROM {$this->table} ORDER BY id DESC");
        if($stmt){
            return $stmt;
        }
        return false;
    }
    
    public function find_by_slug($c_slug){
        $c_slug = sanitize_text_field($c_slug);
        $stmt = $this->db->get_row($this->db->prepare("SELECT * FROM {$this->table} WHERE c_slug = %s",$c_slug));
        if($stmt){
            return $stmt;
        }
        return false;
    }
    
    public function find_course_title($c_slug){
        $stmt = $this->db->get_row($this->db->prepare("SELECT c_title FROM {$this->table} WHERE c_slug = %s",$c_slug));
        if($stmt){
            return $stmt;
        }
        return false;
    }
  
    public function find_course_meta_by_slug($c_slug)
    {
        $c_slug = sanitize_text_field($c_slug);
        $stmt = $this->db->get_row($this->db->prepare("SELECT * FROM {$this->meta_table} WHERE c_slug = %s",$c_slug));
        if($stmt){
            return $stmt;
        }
        return false;
    }
    
    public function course_level($level)
    {
        switch ($type){
            case 0 :
                return '<p class="text-primary">مقدماتی</p>';
                break;
            case 1 :
                return '<p class="text-warning">متوسط</p>';
                break;
            case 2 :
                return '<p class="text-success">پیشرفته</p>';
                break;
        }
    }
    
    public function course_lang($lang)
    {
        switch ($lang){
            case 0 :
                return '<p class="text-primary">فارسی</p>';
                break;
            case 1 :
                return '<p class="text-success">انگلیسی</p>';
                break;
        }
    }
    
    public function course_type($type)
    {
        switch ($type){
            case 0 :
                return '<p class="text-success">رایگان</p>';
                break;
            case 1 :
                return '<p class="text-danger">غیر رایگان</p>';
                break;
        }
    }
    
    public function find_references($c_slug)
    {
        $c_slug = sanitize_text_field($c_slug);
        $stmt = $this->db->get_results($this->db->prepare("SELECT * FROM {$this->reference_table} WHERE c_slug = %s",$c_slug));
        if($stmt){
            return $stmt;
        }
        return false;
    }
    
    public function find_course_video($c_slug,$r_number)
    
    {
        $c_slug = sanitize_text_field($c_slug);
        $stmt = $this->db->get_results($this->db->prepare("SELECT * FROM {$this->video_table} WHERE c_slug = %s AND r_number = %d",$c_slug,$r_number));
        if($stmt){
            return $stmt;
        }
        return false;
    }
    
    public function find_course_teacher($t_id){
      
        $stmt = $this->db->get_row($this->db->prepare("SELECT * FROM {$this->teacher_table} WHERE t_id = %d",$t_id));
        if($stmt){
            return $stmt;
        }
        return false;
    }
    
    public function get_course_meta($course_slug,$key,$single = false)
    {
      $stmt = $this->db->get_row($this->db->prepare("SELECT {$key} FROM {$this->meta_table} WHERE c_slug = %s",$course_slug));
      if($stmt){
          switch ($single){
              case false:
                  return $stmt;
                  break;
              case true:
                  return $stmt->$key;
                  break;
          }
      }
      return false;
    }
    
    public function count_teacher_course($teacher_id)
    {
        $rowcount = $this->db->get_var($this->db->prepare("SELECT COUNT(t_id) FROM {$this->table} WHERE t_id = %d", $teacher_id));
        if ($rowcount) {
            return $rowcount;
        }
        return false;
    }
    
    public function count_course_student($c_slug)
    {
        $rowcount = $this->db->get_var($this->db->prepare("SELECT COUNT(c_slug) FROM {$this->student_table} WHERE c_slug = %s", $c_slug));
        if ($rowcount) {
            return $rowcount;
        }
        return '0';
    }
    
    public function count_course()
    {
        $rowcount = $this->db->get_var($this->db->prepare("SELECT COUNT(id) FROM {$this->table}"));
        if ($rowcount) {
            return $rowcount;
        }
        return '0';
    }
    
    public function count_teacher()
    {
        $rowcount = $this->db->get_var($this->db->prepare("SELECT COUNT(id) FROM {$this->teacher_table}"));
        if ($rowcount) {
            return $rowcount;
        }
        return '0';
    }
    
    public function count_student()
    {
        $rowcount = $this->db->get_var($this->db->prepare("SELECT COUNT(id) FROM {$this->student_table}"));
        if ($rowcount) {
            return $rowcount;
        }
        return '0';
    }
    
}
