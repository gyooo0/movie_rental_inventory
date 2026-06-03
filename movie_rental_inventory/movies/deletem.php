<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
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

if (isset($_GET['movie_id'])) {

    $movie_id = $_GET['movie_id'];

    $delete_rentals = "DELETE FROM rentals WHERE movie_id = $1";
    pg_query_params($conn, $delete_rentals, array($movie_id));

    $delete_movie = "DELETE FROM movies WHERE movie_id = $1";
    $results = pg_query_params($conn, $delete_movie, array($movie_id));

    if ($results) {
        echo "<script>alert('Movie deleted successfully!'); window.location.href='movies.php';</script>";
    } else {
        echo"<script>alert('ERROR DELETION!'); window.location.href='movies.php';</script>";
    }
}

pg_close($conn);
?>