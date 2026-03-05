<?php 

    class Products extends Controller
    {
        public function index($a = '')
        {
            echo "This is products controller";

            $this->view('products');
        }
    }

