<?php require "auth.php";
if($_SESSION['role']!=="moderator"){
    header("HTTP/1.1 403 Forbidden");
    exit;
};