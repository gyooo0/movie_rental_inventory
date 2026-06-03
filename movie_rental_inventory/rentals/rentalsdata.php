<?php

$host = "localhost";           
$dbname = "movieproject";     
$user = "postgres";            
$pass = "91154111"; 

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$pass");

$query = 'SELECT 
    r.rental_id,
    c.first_name,
    c.last_name,
	  m.movie_title,
    r.rented_date,
    r.return_date,
	  r.status,
	  r.payment
FROM Rentals r
JOIN Movies m ON r.movie_id = m.movie_id
JOIN Customers c ON r.customer_id = c.customer_id
ORDER BY first_name ASC';
$result = pg_query($conn, $query);

$number = 1;

while($row = pg_fetch_assoc($result)){
    echo"
        <tr>
          <td>$number</td>
          <td>$row[first_name]</td>
          <td>$row[last_name]</td>
          <td>$row[movie_title]</td>
          <td>$row[rented_date]</td>
          <td>$row[return_date]</td>
          <td>$row[status]</td>
          <td>$row[payment]</td>
          <td>
            <div class='actions'>
              <a onclick=\"javascipt : return confirm('Are you sure you want to update this record?'); \" 
              href='editrental.php?rental_id=$row[rental_id]'><button class='edit' name='edit' id='edit'>Edit</button></a>
              <a onclick=\"javascipt : return confirm('Are you sure you want to delete this record?'); \"
              href='deleterent.php?rental_id=$row[rental_id]'>
              <button class='delete' name='delete' id='delete'>Delete</button>
              </a>
            </div>
          </td>
        </tr>
    ";
    $number++;
}

pg_close($conn);


?>