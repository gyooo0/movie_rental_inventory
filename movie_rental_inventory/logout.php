<?php
//delete the previous cookie 
setcookie("login", "", time() - 86400, "/"); 
session_unset();
session_destroy();


setcookie(session_name(), "", time() - 86400, "/");
//babalik sa login
header("Location: login.html"); 
exit();
?>