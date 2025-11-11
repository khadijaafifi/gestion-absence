<?php
include 'nav.php';
session_start();

session_destroy();
header("location:login.php");


?>