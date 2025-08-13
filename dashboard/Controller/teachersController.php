<?php
class teachersController extends Handler
{
//    public $tid;
    
    public function index()
    {
        $teachers = new WCP_Dashboard_Teacher();
        $params = [
            'teachers' => $teachers->find(),
        ];
        // TODO: Implement index() method.
        View::LoadView('View.TeachersView', $params);
    }
}
