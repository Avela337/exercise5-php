<?php 
$host = "localhost";
$user = "root";
$pass = "";
$conn = mysqli_connect($host,$user,$pass);
if (!$conn) {
    die("Connection failed: " .mysqli_connect_error());
}

mysqli_query($conn, "CREATE DATABSE IF NOT EXISTS names_db");
echo "Database ready.<br>";

mysqli_select_db($conn,"names_db");

$sql = "CREATE TABLE IF NOT EXISTS users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name varchar(100),
    email varchar (100),
    message varchar(255)
    )";
mysqli_query($conn,$sql) ;
echo "Table 'users' ready.<br>"   ;

$sql = "INSERT INTO users (name,email,message) values ('John','John@example.com','Hello there!')";
mysqli_query($conn,$sql);
echo "Sample record added. <br>";

mysqli_close($conn)
?>