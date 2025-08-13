<?php

class my_coursesController extends Handler
{
    public function index(){
        $user_course = new WCP_Dashboard_User();
        $params = ['user_courses'=>$user_course->findUserCourses()];
        
        View::LoadView('View.MyCoursesView', $params );
    }
}