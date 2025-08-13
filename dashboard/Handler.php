<?php

abstract class Handler
{
    public function __construct()
    {
        $this->checkIsUserLoggedIn();
        $this->checkIsUserAdmin();
        
    }
    abstract protected function index();

    protected function checkIsUserLoggedIn()
    {
        if (!is_user_logged_in()) {
            die('شما اجازه دسترسی به این بخش را ندارید!!!');
        }
    }
protected function checkIsUserAdmin(){
            if(!current_user_can('manage_options')){
                die('شما اجازه دسترسی به این بخش را ندارید!!!');
    }
}
    }