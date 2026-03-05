<?php 

    class Home extends Controller
    {
        public function index($a = '')
        {
            echo "This is home controller";

            $this->view('home');
        }
    }

