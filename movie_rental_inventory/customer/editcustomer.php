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

$host = 'localhost';
$dbname = 'movieproject';
$user = 'postgres';
$password = '91154111';

$conn = pg_connect("host = $host dbname = $dbname user = $user password = $password");

if(isset($_GET['customer_id'])){

    $customer_id = $_GET['customer_id'];

    $query = "SELECT * FROM customers WHERE customer_id = $1";
    $result = pg_query_params($conn, $query, array($customer_id));

    if($result && pg_num_rows($result) > 0){
        $row_data = pg_fetch_assoc($result);
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $customer_id = $_POST['customer_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone_number = $_POST['phone_number'];
    $email_address = $_POST['email_address'];


    $query = "UPDATE customers
            SET first_name = $1 , last_name = $2, phone_number = $3, email_address = $4 WHERE customer_id = $5";
    $result = pg_query_params($conn, $query, array($first_name , $last_name, $phone_number, $email_address, $customer_id));


    if ($result) {
    echo "<script>alert('Update successfully!'); window.location.href='customers.php';</script>";
    } else {
    echo "<script>alert('Unsucessful update!: ". pg_last_error($conn) ."'); window.location.href='editcustomer.php';</script>";
    }
}


pg_close($conn);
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
    <h2>EDIT CUSTOMER</h2>
    <form action="editcustomer.php" class="details" method="post">
    <div class="container">
        <fieldset>
        <input type="hidden" name="customer_id" value="<?php echo $row_data['customer_id'] ?>" >
        <p>First Name:<input type="text" name="first_name" value="<?php echo $row_data['first_name'] ?>" required></p>
        <p>Last Name: <input type="text" name="last_name" value="<?php echo $row_data['last_name'] ?>"  required></p>
        <p>Phone number: <input type="text" name="phone_number" maxlength="11" value="<?php echo $row_data['phone_number'] ?>"  required></p>
        <p>Email address: <input type="text" name="email_address" value="<?php echo $row_data['email_address'] ?>"  required></p>
        </fieldset>
    </div>
    <div class="submit">
        <button class="button" id="submit">Submit</button>
    </div>
    </form>
    </div>

</body>
</html>