<?php

$host = "localhost";           
$dbname = "movieproject";     
$user = "postgres";            
$pass = "91154111"; 

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$pass");

$query = 'SELECT * FROM customers ORDER BY first_name ASC';
$result = pg_query($conn, $query);

$number = 1;

while($row = pg_fetch_assoc($result)){
  echo"
        <tr>
          <td>$number</td>
          <td>$row[first_name]</td>
          <td>$row[last_name]</td>
          <td>$row[phone_number]</td>
          <td>$row[email_address]</td>
          <td>
            <div class='actions'>
              <a onclick=\"javascript : return confirm('Are you sure you want to update this record?'); \"
               href='editcustomer.php?customer_id=$row[customer_id]'><button class='edit'>Edit</button></a>
              <a onclick=\"javascript : return confirm('Are you sure you want to delete this record?'); \"
              href='deletecus.php?customer_id=$row[customer_id]'><button class='delete'>Delete</button></a>
            </div>
          </td>
        </tr>
  ";
  $number++;
}

pg_close($conn);

?>