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
  <link rel="stylesheet" href="movies.css"></link>
  <script src="movies.js"></script>
</head>
<body>
  <div class="sidebar" id="sidebar" >
    <button class="closesidebar" id="closesidebar" onclick="closeSidebar()">✖</button>
    <h2 class="logo"><img src="../images/eye-logo.png" alt="Eye Logo"> <link href="https://fonts.googleapis.com/css2?family=Bevan&display=swap" rel="stylesheet">Nighteye</h2>
    <a href="../dashboard/dashboard.php" class="active">📌 Dashboard</a>
    <a href="" class="active" >🍿 Movies</a>
    <a href="../rentals/rentals.php">🧮 Rentals</a>
    <a href="../customer/customers.php">☎️ Customers</a>
  </div>

  <div class="main" id="content" >
    <div class="topbar">
      <button class="opensidebar" id="opensidebar" onclick="openSidebar()">☰</button>
      <h1>Movie Inventory</h1>
    </div>

    <div><a href="addmovie.php">
      <button class="add" >+ Add Movie</button></a>
    </div>
    <table>
          <thead>
        <tr>
          <th>No.</th>
          <th>Movie Poster</th>
          <th>Movie Title</th>
          <th>Genre</th>
          <th>Release Year</th>
          <th>Price</th>
          <th>Status</th>
          <th>Rating</th>
          <th>Stock</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php include ('moviesdata.php'); ?>
      </tbody>  
    </table>
  </div>
</body>
</html>
