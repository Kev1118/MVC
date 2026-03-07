<?php 
if($_SERVER['SERVER_NAME'] == 'localhost'){
    /** Database config **/ 
    define('DBNAME', 'my_db');
    define('DBHOST', 'localhost');
    define('DBUSER', 'root');
    define('DBPASS', 'P@ssw0rd');


    define('ROOT', 'http://localhost/mvc/public');
}else{
     /** Database config **/ 
    define('DBNAME', '');
    define('DBHOST', '');
    define('DBUSER', '');
    define('DBPASS', '');

    define('ROOT', 'https://www.yourwebsite.com');
}

define('APP_NAME', 'My Website');
define('APP_DESC', 'Test Web app');

/** True means show errors **/ 
define('DEBUG', true);