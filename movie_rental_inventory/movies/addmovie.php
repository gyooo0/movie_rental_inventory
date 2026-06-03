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
    <script src="addmovie.js"></script>
</head>
<body>
    <button class="exit" id="exit" onclick="back()">&larr;</button>
    <div class="form">
    <h2>ADD MOVIE</h2>
    <form action="addmovie.php" class="details" method="post" enctype="multipart/form-data">
    <div class="container">
        <fieldset>
        <p>Movie Title:<input type="text" name="movie" required></p>
        <p>Genre: <input type="text" name="genre" required></p>
        <p>Release Year: <input type="text" name="release_year" required></p>
        <p>Price: <input type="text" name="rental_price" required></p>
        <label for="status">Status: </label>
            <select id="status" name="status" required>
                <option value="" disabled selected hidden>Status</option>
                <option value="returned">Available</option>
                <option value="unreturned">Unavailable</option>
            </select>
        <p>Rating: <input type="text" name="rating" required></p>
        <p>Stock: <input type="text" name="available_copies" required></p>
        <p>Poster: <input type="file" name="image" id="image" accept="image/*" required></p>
        </fieldset>
    </div>
    <div class="submit">
        <button class="button" id="submit" name="submit">Submit</button>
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
    $image_folder = "../images/";
    $image_name = basename($_FILES["image"]["name"]);
    $file_name = $image_folder . $image_name;


    if (move_uploaded_file($_FILES["image"]["tmp_name"], $file_name)) {
        $image_path = $file_name; 
    } else {
        $image_path = null;
    }

    $movie_title = $_POST['movie'];
    $genre = $_POST['genre'];
    $release_year = $_POST['release_year'];
    $rental_price = $_POST['rental_price'];
    $status = $_POST['status'];
    $rating = $_POST['rating'];
    $available_copies = $_POST['available_copies'];
    $movie_poster = $image_path;

        $query = "INSERT INTO movies (movie_title, genre, release_year, rental_price, status, rating, available_copies, movie_poster)
            Values ($1, $2, $3, $4, $5, $6, $7, $8);";
        $result = pg_query_params($conn, $query, array($movie_title, $genre, $release_year, $rental_price, 
                    $status, $rating, $available_copies, $image_path));

if ($result) {
    echo "<script>alert('Movie added successfully!'); window.location.href='addmovie.php';</script>";
} else {
    echo "<script>alert('Unsucessful!: ". pg_last_error($conn) ."'); window.location.href='addmovie.php';</script>";
}

}


pg_close($conn);    

?>