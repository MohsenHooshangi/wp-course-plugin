<?php

class dashboardController extends Handler
{
    public function __construct()
    {
//        parent::__construct();
    }
    public function index(){
     /*   $user_course = new WCP_Dashboard_User();
        $params = ['user_courses'=>$user_course->findUserCourse()];*/
        View::LoadView('View.DashboardView',[]);
    }
}

