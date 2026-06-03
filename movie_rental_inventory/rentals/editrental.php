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

$conn = pg_connect("host = $host dbname = $dbname user = $user password = $password");

if(isset($_GET['rental_id'])){
    $rental_id = $_GET['rental_id'];

    $query = "SELECT * FROM rentals WHERE rental_id = $1";
    $result = pg_query_params($conn, $query, array($rental_id));

    if($result && pg_num_rows($result) > 0){
        $row_data = pg_fetch_assoc($result);
    }
}

$c_query = "SELECT customer_id, first_name from customers order by customer_id ASC";
$c_result = pg_query($conn, $c_query);

$m_query = "SELECT movie_id, movie_title FROM movies order by movie_id ASC";
$m_result = pg_query($conn, $m_query);

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $rental_id = $_POST['rental_id'];
    $rented_date = $_POST['rented_date'];
    $return_date = $_POST['return_date'];
    $customer_id = $_POST['customer_id'];
    $movie_id = $_POST['movie_id'];
    $payment = $_POST['payment'];
    $status = $_POST['status'];

        $query = "UPDATE rentals SET rented_date = $1, return_date = $2, customer_id = $3, movie_id = $4, payment = $5, status = $6 WHERE rental_id = $7";
        $result = pg_query_params($conn, $query, array($rented_date, $return_date, $customer_id, $movie_id, $payment, $status, $rental_id));

if ($result) {
    echo "<script>alert('Update successfully!'); window.location.href='rentals.php';</script>";
} else {
    echo "<script>alert('Unsucessful update!: ". pg_last_error($conn) ."'); window.location.href='editrental.php';</script>";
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
    <h2>EDIT RENTAL</h2>
    <form action="editrental.php" class="details" method="post">
    <div class="container">
        <fieldset>
        <input type="hidden" name="rental_id" value="<?php echo $row_data['rental_id'] ?>" >
        <label>Customer:</label>
        <select name="customer_id" id="customer_id" required>
            <option value="" disabled selected hidden> customers </option>
            <?php 
                 $c_query = "SELECT customer_id, first_name from customers order by customer_id ASC";
                 $c_result = pg_query($conn, $c_query);
                while($customer = pg_fetch_assoc($c_result)){
                    $customer_name = ($row_data['customer_id'] == $customer['customer_id']) ? "selected" : "";
                    echo "<option value='{$customer['customer_id']}' $customer_name> {$customer['customer_id']} - {$customer['first_name']} </option>" ;
                }?>
        </select>
        <p>Rented date:<input type="date" name="rented_date" value="<?php echo $row_data['rented_date'] ?>"  required></p>
        <p>Return date: <input type="date" name="return_date" value="<?php echo $row_data['return_date'] ?>"  required></p>
        <label>Movie:</label>
        <select name="movie_id" id="movie_id" required>
            <option value="" disabled selected hidden> movies </option>
            <?php 
                $m_query = "SELECT movie_id, movie_title FROM movies order by movie_id ASC";
                $m_result = pg_query($conn, $m_query);
                while($movie = pg_fetch_assoc($m_result)){
                    $movie_name =($row_data['movie_id'] == $movie['movie_id']) ? "selected" : "";
                    echo"<option value='{$movie['movie_id']}' $movie_name> {$movie['movie_id']} - {$movie['movie_title']} </option>";
                }?>
        </select>
        <p>Payment: <input type="text" name="payment" value="<?php echo $row_data['payment'] ?>"  required></p>
        <label for="status">Status: </label>
            <select id="status" name="status" required>
                <option value="" disabled selected hidden>Status</option>
                <option value="returned" <?php if(($row_data['status'] ?? '') === 'returned') echo 'selected'; ?>>returned</option>
                <option value="unreturned" <?php if(($row_data['status'] ?? '') === 'unreturned') echo 'selected'; ?>>unreturned</option>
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