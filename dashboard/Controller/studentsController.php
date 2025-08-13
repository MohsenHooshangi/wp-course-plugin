<?php

class studentsController extends Handler
{
    public function index()
    {
        
        $students = new WCP_Dashboard_Student();
        $students->keyword = sanitize_text_field($_POST['wcp_keyword']);
        $params=[
            'find_students'=> $students->find(),
            'student_search_results'=>$students->searchStudent()
            ];
        // TODO: Implement index() method.
        View::LoadView('View.StudentsView',$params);

    }
}