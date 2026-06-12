<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['User_name'] ?? '';
    $password = $_POST['Pass_input'] ?? '';
  }
//sample database 
$host = "localhost";           
$dbname = "movieproject";     
$user = "postgres";            
$pass = "91154111";       

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$pass");


if($_SERVER['REQUEST_METHOD'] == "POST"){
  $query_name = "SELECT * FROM Admin WHERE admin_username = $1";
  $result_name = pg_query_params($conn, $query_name, array($username));

    if (pg_num_rows($result_name) <= 0) { 
      echo"<script> alert('Invalid Username'); window.location.href='login.html';</script>";
      exit();
    }

    $row = pg_fetch_assoc($result_name);
    $hashpass = $row['password']; 

    if($password === $hashpass){
      
      $tokenlog = bin2hex(random_bytes(16));
      $_SESSION['token'] = $tokenlog;
      $_SESSION['User_name'] = $username;
      setcookie("login", $tokenlog, time() + 86400, "/"); 
      echo"<script>alert('WELCOME ADMIN!');</script>";
      header("Location: dashboard/dashboard.php");
      exit();

    } else {
        echo "<script>alert('Invalid Password'); window.location.href='login.html';</script>";
        exit();
    };

}
pg_close($conn);
?>
