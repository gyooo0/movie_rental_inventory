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

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Movie Rental Inventory</title>
    <link rel="stylesheet" href="../rentals/addrental.css">
    <script src="addcustomer.js"></script>
</head>
<body>
    <button class="exit" id="exit" onclick="back()">&larr;</button>
    <div class="form">
    <h2>ADD CUSTOMER</h2>
    <form action="addcustomer.php" class="details" method="post">
    <div class="container">
        <fieldset>
        <p>First Name:<input type="text" name="first_name" required></p>
        <p>Last Name: <input type="text" name="last_name" required></p>
        <p>Phone number: <input type="text" name="phone_number" maxlength="11" required></p>
        <p>Email address: <input type="text" name="email_address" required></p>
        </fieldset>
    </div>
    <div class="submit">
        <button class="button" id="submit">Submit</button>
    </div>
    </form>
    </div>

</body>
</html>

<?php

$host = "localhost";           
$dbname = "movieproject";     
$user = "postgres";             
$pass = "91154111"; 

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$pass");


if($_SERVER["REQUEST_METHOD"] == "POST"){

    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone_number = $_POST['phone_number'];
    $email_address = $_POST['email_address'];


    $query = "INSERT INTO customers (first_name, last_name, phone_number, email_address)
          VALUES ($1, $2, $3, $4)";
    $result = pg_query_params($conn, $query, array($first_name , $last_name, $phone_number, $email_address));


    if ($result) {
    echo "<script>alert('Customer added successfully!'); window.location.href='addcustomer.php';</script>";
    } else {
    echo "<script>alert('Unsucessful!: ". pg_last_error($conn) ."'); window.location.href='addcustomer.php';</script>";
    }
}


pg_close($conn);
?>