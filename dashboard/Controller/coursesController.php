<?php

class coursesController extends Handler
{
    public function index()
    {
     
     $courses = NEW WCP_Dashboard_Course();
        $params=[
       'courses'=>$courses->findCourses()
            ];
        // TODO: Implement index() method.
        View::LoadView('View.CoursesView',$params);

    }
}