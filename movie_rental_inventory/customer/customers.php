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
  <link rel="stylesheet" href="customers.css"></link>
  <script src="customers.js"></script>
</head>
<body>
<div class="sidebar" id="sidebar" >
    <button class="closesidebar" id="closesidebar" onclick="closeSidebar()">✖</button>
    <h2 class="logo"><img src="../images/eye-logo.png" alt="Eye Logo"> <link href="https://fonts.googleapis.com/css2?family=Bevan&display=swap" rel="stylesheet">Nighteye</h2>
    <a href="../dashboard/dashboard.php">📌 Dashboard</a>
    <a href="../movies/movies.php">🍿 Movies</a>
    <a href="../rentals/rentals.php">🧮 Rentals</a>
    <a href=""  class="active">☎️ Customers</a>
  </div>

  <div class="main" id="content" >
    <div class="topbar">
      <button class="opensidebar" id="opensidebar" onclick="openSidebar()">☰</button>
      <h1>Customers</h1>
    </div>
    <div><a href="addcustomer.php">
      <button class="add" >+ Add Customer</button></a>
    </div>
    <table>
          <thead>
        <tr>
          <th>No.</th>
          <th>First name</th>
          <th>Last name</th>
          <th>Phone number</th>
          <th>Email address</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php include('customerdata.php'); ?>
      </tbody>
    </table>
  </div>
</body>
</html>
