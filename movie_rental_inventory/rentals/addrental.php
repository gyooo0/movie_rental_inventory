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
$pass = "91154111"; 

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$pass");

$m_query = "SELECT movie_id, movie_title FROM movies order by movie_id ASC";
$m_result = pg_query($conn, $m_query);

$c_query = "SELECT customer_id, first_name from customers order by customer_id ASC";
$c_result = pg_query($conn, $c_query);

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $rented_date = $_POST['rented_date'];
    $return_date = $_POST['return_date'];
    $customer_id = $_POST['customer_id'];
    $movie_id = $_POST['movie_id'];
    $payment = $_POST['payment'];
    $status = $_POST['status'];

        $query = "INSERT INTO rentals (rented_date, return_date, customer_id, movie_id, payment, status)
          VALUES ($1, $2, $3, $4, $5, $6)";
        $result = pg_query_params($conn, $query, array($rented_date, $return_date, $customer_id, $movie_id, $payment, $status));


if ($result) {
    echo "<script>alert('Rental added successfully!'); window.location.href='addrental.php';</script>";
} else {
    echo "<script>alert('Unsucessful! ". pg_last_error($conn) ."');  </script>";
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Movie Rental Inventory</title>
    <link rel="stylesheet" href="addrental.css">
    <script src="addrental.js"></script>
</head>
<body>
    <button class="exit" id="exit" onclick="back()">&larr;</button>
    <div class="form">
    <h2>ADD RENTAL</h2>
    <form action="addrental.php" class="details" method="post">
    <div class="container">
        <fieldset>
        <label>Customer:</label>
        <select name="customer_id" id="customer_id" required>
            <option value="" disabled selected hidden> customers </option>
            <?php 
                while($customer = pg_fetch_assoc($c_result)){
                    echo"<option value='{$customer['customer_id']}'> {$customer['customer_id']} - {$customer['first_name']} </option>";
                }?>
        </select>
        <p>Rented date:<input type="date" name="rented_date" required></p>
        <p>Return date: <input type="date" name="return_date" required></p>
        <label>Movie:</label>
        <select name="movie_id" id="movie_id" required>
            <option value="" disabled selected hidden> movies </option>
            <?php 
                while($movie = pg_fetch_assoc($m_result)){
                    echo"<option value='{$movie['movie_id']}'> {$movie['movie_id']} - {$movie['movie_title']} </option>";
                }?>
        </select>
        <p>Payment: <input type="text" name="payment" required></p>
        <label for="status">Status: </label>
            <select id="status" name="status" required>
                <option value="" disabled selected hidden>Status</option>
                <option value="returned">Returned</option>
                <option value="unreturned">Unreturned</option>
            </select>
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
pg_close($conn);
?>