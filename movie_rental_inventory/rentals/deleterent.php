<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['User_name'])) {
    header("Location: ../login.html");
    exit();
}


$host = "localhost";
$dbname = "movieproject";
$user = "postgres";
$password = "91154111";

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$password");

if(isset($_GET['rental_id'])){
    $rental_id = $_GET['rental_id'];

    $query = "DELETE FROM rentals WHERE rental_id = $1";
    $result = pg_query_params($conn, $query, array($rental_id));

    if($result){
        echo "<script>alert('DATA DELETED SUCCESSFULLY!'); window.location.href='rentals.php';</script>";
    }else{
        echo"<script>alert('ERROR DELETION!'); window.location.href='rentals.php';</script>";
    }

}
pg_close($conn);

?>