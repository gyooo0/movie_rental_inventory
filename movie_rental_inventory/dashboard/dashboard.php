<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");


if (!isset($_SESSION['User_name']) || !isset($_SESSION['token'])) {
    header("Location: ../login.html");
    exit();
}
if (isset($_COOKIE['login']) && $_SESSION['token'] !== $_COOKIE['login']) {
    header("Location: ../login.html");
    exit();
}

$host = "localhost";           
$dbname = "movieproject";     
$user = "postgres";             
$pass = "91154111"; 

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$pass");

$total_movies = pg_query($conn, "SELECT COUNT(*) AS total_movies FROM movies");
$row_movies = pg_fetch_assoc($total_movies);
$result_movies = $row_movies['total_movies'];

$total_rents = pg_query($conn, "SELECT COUNT(*) AS total_rents FROM rentals");
$row_rents = pg_fetch_assoc($total_rents);
$result_rents = $row_rents['total_rents'];

$total_customers = pg_query($conn, "SELECT COUNT(*) AS total_customers FROM customers");
$row_customers = pg_fetch_assoc($total_customers);
$result_customers = $row_customers['total_customers'];

$sum_movies = pg_query($conn, "SELECT SUM(available_copies) AS available FROM movies");
$row_sum = pg_fetch_assoc($sum_movies);
$result_sum = $row_sum['available'];

$rented_now = pg_query($conn, "SELECT COUNT(*) AS rented_today FROM rentals WHERE DATE(rented_date) = CURRENT_DATE");
$row_rented = pg_fetch_assoc($rented_now);
$result_rented = $row_rented['rented_today'];

$rental_pending = pg_query($conn, "SELECT COUNT(*) AS pending_rental FROM rentals WHERE status = 'unreturned'");
$row_pending = pg_fetch_assoc($rental_pending);
$result_pending = $row_pending['pending_rental'];

$rental_overdue = pg_query($conn, "SELECT COUNT(*) AS overdue_rental FROM rentals WHERE DATE(return_date) = CURRENT_DATE");
$row_overdue = pg_fetch_assoc($rental_overdue);
$result_overdue = $row_overdue['overdue_rental'];

$rental_payment = pg_query($conn, "SELECT SUM(payment) AS rental_payments FROM rentals");
$row_payment = pg_fetch_assoc($rental_payment);
$result_payment = $row_payment['rental_payments'];

pg_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Movie Rental Inventory</title>
  <link rel="stylesheet" href="dashboard.css"></link>
  <script src="dashboard.js"></script>
</head>
<body>
  <div class="sidebar" id="sidebar" >
    <button class="closesidebar" id="closesidebar" onclick="closeSidebar()">✖</button>
    <h2 class="logo"><img src="../images/eye-logo.png" alt="Eye Logo"> <link href="https://fonts.googleapis.com/css2?family=Bevan&display=swap" rel="stylesheet">Nighteye</h2>
    <a href="" class="active">📌 Dashboard</a>
    <a href="../movies/movies.php">🍿 Movies</a>
    <a href="../rentals/rentals.php">🧮 Rentals</a>
    <a href="../customer/customers.php">☎️ Customers</a>
  </div>

  <div class="main" id="content" >
      <div>
        <button class="logout" id="logout" name="logout" onclick="logOut()">LOG OUT</button>
      </div>
    <div class="topbar" id="topbar">
      <button class="opensidebar" id="opensidebar" onclick="openSidebar()">☰</button>
      <h1>Movie Rental Inventory</h1>
    </div>
    <br><br><br>
        <h2 class="section-title">Business Summary</h2>
    <div class="cards">
      <div id="total-movies" class="card" name="total_movies">
        <h3> <?php echo $result_movies; ?> </h3>
        <p>Total Movies</p>
      </div>
      <div id="rented-today" class="card" name="total_rentals">
        <h3><?php echo $result_rents ?></h3>
        <p>Total Rents</p>
      </div>
      <div id="available-stock" class="card">
        <h3><?php echo $result_sum ?></h3>
        <p>Available Stock</p>
      </div>
      <div id="total-customers" class="card" name="total_customers">
        <h3><?php echo $result_customers ?></h3>
        <p>Total Customers</p>
      </div>
    </div>

    <h2 class="section-title">Activity Summary</h2>
    <div class="cards">
      <div class="card">
        <h3><?php echo $result_rented ?></h3>
        <p>Rented Today</p>
      </div>
      <div class="card">
        <h3><?php echo $result_overdue ?></h3>
        <p>Overdue Rentals</p>
      </div>
      <div class="card">
        <h3><?php echo $result_pending ?></h3>
        <p>Pending Returns</p>
      </div>
      <div class="card">
        <h3> ₱<?php echo $result_payment ?>.00</h3>
        <p>Total payment</p>
      </div>

    
      </div>
      <h2 class="section-title">Arriving Movies to Rent</h2>

      <div class="movie-dash">
    <div class="movie-card">
        <img src="../images/zootopia.jpg" alt="">
        <h4>Zootopia 2</h4>
        <p>2025</p>
    </div>
    <div class="movie-card">
        <img src="../images/five nights at freddy's.jpg.jpg" alt="">
        <h4>Five Nights at Freddy's 2</h4>
        <p>2025</p>
    </div>
    <div class="movie-card">
        <img src="../images/wicked.jpg" alt="">
        <h4>Wicked</h4>
        <p>2025</p>
    </div>
    <div class="movie-card">
        <img src="../images/vinci2.jpg" alt="">
        <h4>Vinci 2</h4>
        <p>2025</p>
    </div>
    <div class="movie-card">
        <img src="../images/the running man.jpg." alt="">
        <h4>The running man</h4>
        <p>2024</p>
    </div>
     <div class="movie-card">
        <img src="../images/Predator Badlands.jpg" alt="">
        <h4>Predator: Badlands</h4>
        <p>2024</p>
    </div>
  </div>
</body>
</html>
