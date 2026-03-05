<?php

session_start();
require "../app/core/init.php";

$app = new App; # instantiate app class
$app->loadController();

