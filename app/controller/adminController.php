<?php

class adminController extends Controller
{

    public function notfound()
    {
        $this->view("html/notfound");
        $this->view->render();
    }

    public function index()
    {
        $this->view('html/signin');
        $this->view->render();
    }

    public function home()
    {
        $this->view('html/home');
        $this->view->render();
    }

    public function signin()
    {
        $this->view('exec/signin');
        $this->view->render();
    }

    public function signout()
    {
        $this->view('exec/signout');
        $this->view->render();
    }

  
    public function admins($data)
    {
        $view = $this->view('exec/admins_exec', [
            'flag' => 'addNewAdmin',
            'data' => $data
        ]);
        $view->render();
    }

       //NOTE -
    //////////////TRANSACTION FUNCTIONS -//////////
    public function transactiondata($pageNumber, $limit)
    {
        $this->view('exec/account', ['page' => $pageNumber, 'limit' => $limit, 'flag' => 'transactiondata']);
        $this->view->render();
      

    }

}
