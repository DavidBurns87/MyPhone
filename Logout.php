<?
include_once ("./DisplayAuth.php");

session_start();
session_unset();
session_destroy();

WriteAuthForm();

?>
