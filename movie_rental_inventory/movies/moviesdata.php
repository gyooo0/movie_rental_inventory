<?php

$host = "localhost";           
$dbname = "movieproject";     
$user = "postgres";            
$pass = "91154111"; 

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$pass");

$query = "SELECT * FROM movies ORDER BY movie_title ASC";
$result = pg_query($conn, $query);

$number = 1;

while($row = pg_fetch_assoc($result)) {
    echo "
      <tr>
        <td> $number </td>
        <td><img src='{$row['movie_poster']}' width='120' height='151.25' alt='Poster'></td>
        <td>{$row['movie_title']}</td>
        <td>{$row['genre']}</td>
        <td>{$row['release_year']}</td>
        <td>{$row['rental_price']}</td>
        <td>{$row['status']}</td>
        <td>{$row['rating']}</td>
        <td>{$row['available_copies']}</td>
        <td>
          <div class='actions'>
            <a href='editmovie.php?movie_id=$row[movie_id]'
            onclick=\"javascript : return confirm('Are you sure you want to update this record?');\"
            ><button class='edit' name='edit' id='edit'>Edit</button></a>
            <a href='deletem.php?movie_id=$row[movie_id]' 
            onclick=\"javascript : return confirm('Are you sure you want to delete this record?');\"
            ><button class='delete' name='delete' id='delete'>Delete</button></a>
          </div>
        </td>
      </tr>
    ";
    $number++;
}



pg_close($conn);
?>