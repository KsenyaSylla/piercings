<?php
session_start();
$url = explode("/",$_SERVER['REQUEST_URI']);
require_once("php/db.php");
require_once("php/classes/User.php");


if($url[1]=="auth"){
  $content = file_get_contents("pages/login.php");
}else if ($url[1]=="reg"){
  $content = file_get_contents("pages/register.html");
}else if ($url[1]=="calendar"){
  $content = file_get_contents("pages/calendar.php");
}else if ($url[1]=="contacts"){
  $content = file_get_contents("pages/contacts.php");
}else if ($url[1]=="piercing"){
  $content = file_get_contents("pages/piercing.php");
}else if ($url[1]=="price"){
  $content = file_get_contents("pages/price.php");
}else if ($url[1]=="jewelry"){
  $content = file_get_contents("pages/jewelry.php");
}else if ($url[1]=="users"){
  require_once("pages/users/index.html");
}else if ($url[1]=="addUser"){
  echo User::addUser($_POST['name'],$_POST['lastname'],$_POST['email'],$_POST['pass']);
}else if ($url[1]=="authUser"){
  echo User::authUser($_POST['email'],$_POST['pass']);
}else if($url[1]=="getUser"){
  echo User::getUser($_SESSION['id']);
}else if ($url[1]=="getUsers"){
  echo User::getUsers();
}
else{
  $content = file_get_contents("pages/index.php");
}


if (!empty($content))
  require_once("header-footer-content.php");
?>