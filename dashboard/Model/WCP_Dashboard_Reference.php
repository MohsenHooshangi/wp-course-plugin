<?php

class WCP_Dashboard_Reference
{
    private $db,
        $referenceTable;
    
    public function __construct()
    {
        global $wpdb;
        $this->db = $wpdb;
        $this->referenceTable = $this->db->prefix . 'wcp_course_references';
        $this->courseVideoTable = $this->db->prefix . 'wcp_course_video';
        
    }
    
    public function find($c_id)
    {
        $stmt = $this->db->get_results("SELECT * FROM {$this->referenceTable} WHERE c_id = {$c_id} ORDER BY id");
        if ($stmt) {
            return $stmt;
        }
        return false;
    }
    public function findSubReference($c_id)
    {
        $stmt = $this->db->get_results("SELECT * FROM {$this->courseVideoTable} WHERE c_id = {$c_id} ORDER BY id");
        if ($stmt) {
            return $stmt;
        }
        return false;
    }
    
    public function deleteReference($cid, $rid)
    {
        $where = [
            'c_id' => $cid,
            'id' => $rid
        ];
//        var_dump($where);
        $where_format = ['%d', '%d'];
        $stmt = $this->db->delete($this->referenceTable, $where, $where_format);
        if ($stmt) {
            FlashMessage::addMsg('سرفصل مورد نظر شما با موفقیت حذف شد.', 1);
        } else {
            FlashMessage::addMsg(' خطایی در حذف سرفصل مورد نظر شما رخ داده است!', 0);
        }
    }
    
    public function updateReferenceTitle($data)
    {
        $format = ['%d','%d','%s'];
        $where = ['id' => $data['id']];
        $where_format = ['%d'];
        $stmt = $this->db->update($this->referenceTable, $data, $where, $format, $where_format);
        if ($stmt) {
            wp_send_json([
                'success' => true,
                'message' => 'سرفصل مورد نظر با موفقیت بروزرسانی گردید'
            ], 200);
        } else {
            wp_send_json([
                'error' => true,
                'message' => 'خطایی در بروزرسانی سرفصل مورد نظر رخ داده است!'
            ], 403);
        }
    }
    
    public function insertReferenceTitle($data)
    {
        $format = ['%d','%s','%d','%s'];
     
        $stmt = $this->db->insert($this->referenceTable, $data ,$format);
        if ($stmt) {
            wp_send_json([
                'success' => true,
                'message' => 'سرفصل مورد نظر با موفقیت افزوده شد '
            ], 200);
        } else {
            wp_send_json([
                'error' => true,
                'message' => 'خطایی در افزودن سرفصل مورد نظر رخ داده است!'
            ], 403);
        }
    }
    
    public function getCoursesTitle($data)
    {
//        var_dump($data['c_id']);
        $stmt = $this->db->get_results($this->db->prepare("SELECT c_id,c_slug,r_number,title FROM {$this->referenceTable} WHERE c_id = %d ORDER BY id",$data['c_id']));
        if ($stmt) {
//        var_dump($stmt);
            foreach ($stmt as $row){
                $outPut[]=[
                  'c_id'=>$row->c_id,
                    'c_slug'=>$row->c_slug,
                    'r_number'=>$row->r_number,
                    'title'=>$row->title
                ];
            }
            wp_send_json($outPut);
            wp_die();
        }
        return false;
    }
    
    public function addSession($data)
    {
//        var_dump($data);
        $format = ['%d','%d','%s','%d','%s','%s','%s','%s','%d','%d'];
        
        $stmt = $this->db->insert($this->courseVideoTable, $data ,$format);
        if ($stmt) {
           FlashMessage::addMsg('جلسه جدید با موفقیت افزوده شد',1);
        } else {
            FlashMessage::addMsg('خطایی در افزودن جلسه جدید رخ داده است!',0);
        }
    }
    
}