<?php 
include "DBConnect.php";

echo "<h2>CREATE - add a new user</h2>";
$sql = "INSERT INTO users (name,email,message) VALUES ('Avela','avela@example.com','Hi there AV')";
mysqli_query($conn,$sql);
$newId = mysqli_insert_id($conn);
echo "Added Avela with id $newId<br>";

echo "<h2>READ - show all users </h2>";
$sql = "SELECT * FROM users";
$result  = mysqli_query($conn,$sql);
while ($row = mysqli_fetch_assoc($result)){
    echo $row ["id"] . "-" . $row["name"] . "-" . $row["email"] . "<br>";

}

echo "<h2>UPDATE Avela's record</h2>";
$sql  = "UPDATE users SET email = 'Avela.CR7@example.com' WHere id = $newId";
mysqli_query($conn,$sql);
echo "Avela's email updated.<br>";

echo "<h2>DELETE - remove Avela's email</h2>";
$sql = "DELETE FROM users WHERE id = $newId";
mysqli_query($conn,$sql);
echo "Avela deleted.<br>";

mysqli_close($conn);