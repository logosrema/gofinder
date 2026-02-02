<?php

class accountController extends Controller
{

    public function notfound()
    {
        $this->view("html/notfound");
        $this->view->render();
    }

    //NOTE -
    //////////////TRANSACTION FUNCTIONS -//////////
    public function transactiondata($pageNumber, $limit)
    {
        $this->view('exec/account', ['page' => $pageNumber, 'limit' => $limit, 'flag' => 'transactiondata']);
        $this->view->render();
   

    }
     

}
