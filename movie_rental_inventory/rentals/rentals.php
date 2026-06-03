<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['User_name']) || !isset($_SESSION['token'])) {
    header("Location: ../login.html");
    exit();
}
if (isset($_COOKIE['login']) && $_SESSION['token'] !== $_COOKIE['login']) {
    header("Location: ../login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Movie Rental Inventory</title>
  <link rel="stylesheet" href="rentals.css"></link>
  <script src="rentals.js"></script>
</head>
<body>
  <div class="sidebar" id="sidebar" >
    <button class="closesidebar" id="closesidebar" onclick="closeSidebar()">✖</button>
    <h2 class="logo"><img src="../images/eye-logo.png" alt="Eye Logo"> <link href="https://fonts.googleapis.com/css2?family=Bevan&display=swap" rel="stylesheet">Nighteye</h2>
    <a href="../dashboard/dashboard.php">📌 Dashboard</a>
    <a href="../movies/movies.php">🍿 Movies</a>
    <a href=""  class="active">🧮 Rentals</a>
    <a href="../customer/customers.php">☎️ Customers</a>
  </div>

  <div class="main" id="content" >
    <div class="topbar">
      <button class="opensidebar" id="opensidebar" onclick="openSidebar()">☰</button>
      <h1>Rentals</h1>
    </div>
    <div><a href="addrental.php">
        <button class="add">+ Add Rentals</button></a>
    </div>
    <table>
          <thead>
        <tr>
          <th>No.</th>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Movie Title</th>
          <th>Rented Date</th>
          <th>Return Date</th>
          <th>Status</th>
          <th>Payment</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php include ('rentalsdata.php'); ?>
      </tbody>  
    </table>
  </div>
</body>
</html>
