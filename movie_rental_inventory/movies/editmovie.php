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


if (isset($_GET['movie_id'])) {
    $movie_id = $_GET['movie_id'];

    $query = "SELECT * FROM movies WHERE movie_id = $1";
    $result = pg_query_params($conn, $query, array($movie_id));
    if($result && pg_num_rows($result) > 0){
        $row_data = pg_fetch_assoc($result);
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $image_folder = "../images/";
    $image_name = basename($_FILES["image"]["name"]);
    $file_name = $image_folder . $image_name;


    if (move_uploaded_file($_FILES["image"]["tmp_name"], $file_name)) {
        $image_path = $file_name; 
    } else {
        $image_path = null;
    }

    $movie_id = $_POST['movie_id'];
    $movie_title = $_POST['movie_title'];
    $genre = $_POST['genre'];
    $release_year = $_POST['release_year'];
    $rental_price = $_POST['rental_price'];
    $status = $_POST['status'];
    $rating = $_POST['rating'];
    $available_copies = $_POST['available_copies'];
    $movie_poster = $image_path;

        $query = "UPDATE movies SET movie_title = $1, genre = $2, release_year = $3, rental_price = $4,
        status = $5, rating = $6, available_copies = $7, movie_poster = $8 WHERE movie_id = $9";
        $result = pg_query_params($conn, $query, array($movie_title, $genre, $release_year, $rental_price, $status, $rating, $available_copies, $image_path, $movie_id));

if ($result) {
    echo "<script>alert('Update successfully!'); window.location.href='movies.php';</script>";
} else {
    echo "<script>alert('Unsucessful update!: ". pg_last_error($conn) ."'); window.location.href='addmovie.php';</script>";
}

}


pg_close($conn);    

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
    <h2>EDIT MOVIE</h2>
    <form action="editmovie.php" class="details" method="post" enctype="multipart/form-data">
    <div class="container">
        <fieldset>
        <input type="hidden" name="movie_id" value="<?php echo $movie_id ?>">
        <p>Movie Title:<input type="text" name="movie_title" value="<?php echo $row_data['movie_title'] ?>" required></p>
        <p>Genre: <input type="text" name="genre" value="<?php echo $row_data['genre'] ?>" required></p>
        <p>Release Year: <input type="text" name="release_year" value="<?php echo $row_data['release_year'] ?>" required></p>
        <p>Price: <input type="text" name="rental_price" value="<?php echo $row_data['rental_price']?>" required></p>
        <label for="status">Status: </label>
            <select id="status" name="status" required>
                <option value="" disabled selected hidden>Status</option>
                <option value="Available" <?php if(($row_data['status'] ?? '') === 'Available') echo 'selected'; ?> >Available</option>
                <option value="Unavailable" <?php if(($row_data['status'] ?? '') === 'Unavailable') echo 'selected'; ?> >Unavailable</option>
            </select>
        <p>Rating: <input type="text" name="rating" value="<?php echo $row_data['rating'] ?>" required></p>
        <p>Stock: <input type="text" name="available_copies" value="<?php echo $row_data['available_copies'] ?>" required></p>
        <p>Poster: <input type="file" name="image" id="image" accept="image/*" ></p>
        </fieldset>
    </div>
    <div class="submit">
        <button class="button" id="submit">Submit</button>
    </div>
    </form>
    </div>

</body>
</html>