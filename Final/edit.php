<?php


include "DBConnect.php";

$id = $_GET["id"];


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    $sql = "UPDATE users SET name='$name', email='$email', message='$message' WHERE id=$id";
    mysqli_query($conn, $sql);

    
    header("Location: index.php");
    exit;
}


$sql = "SELECT * FROM users WHERE id = $id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Record</title>
</head>
<body>

    <h1>Edit Record</h1>

    <form method="POST" action="edit.php?id=<?php echo $id; ?>">
        Name: <input type="text" name="name" value="<?php echo $user["name"]; ?>"><br><br>
        Email: <input type="text" name="email" value="<?php echo $user["email"]; ?>"><br><br>
        Message: <textarea name="message"><?php echo $user["message"]; ?></textarea><br><br>
        <input type="submit" value="Update">
    </form>

    <a href="index.php">Back to list</a>

</body>
</html>