<?php
 use Josantonius\Session\Session;
//  session_start();

class Controller{
    protected  $view;
    public function view($viewName,$data=[]){
      $this->view = new View($viewName,$data);
      return $this->view;
    }

    public function isUserLoggedIn(){  
      return (new Session)->has("isUserLoggedIn");
    }

    public function getSeesion(string $name){
      return (new Session)->get($name);
    }

    public function getUsername(string $fullname){
      return  AdminModel::getUsername($fullname);
    }


}