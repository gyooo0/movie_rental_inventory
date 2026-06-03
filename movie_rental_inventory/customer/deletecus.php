<?php
session_start();

if (!isset($_SESSION['User_name'])) {
    header("Location: ../login.html");
    exit();
}

$host = "localhost";
$dbname = "movieproject";
$user = "postgres";
$password = "91154111";

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$password");

if (isset($_GET['customer_id'])) {
    $customer_id = $_GET['customer_id'];


    $delete_rentals = "DELETE FROM rentals WHERE customer_id = $1";
    pg_query_params($conn, $delete_rentals, array($customer_id));

    $delete_customer = "DELETE FROM customers WHERE customer_id = $1";
    $result = pg_query_params($conn, $delete_customer, array($customer_id));

    if ($result) {
        echo "<script>alert('Customer deleted successfully.'); window.location.href='customers.php';</script>";
    } else {
        echo"<script>alert('ERROR DELETION!'); window.location.href='customers.php';</script>";
    }
}

pg_close($conn);