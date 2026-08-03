<?php



include "DBConnect.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    $sql = "INSERT INTO users (name, email, message) VALUES ('$name', '$email', '$message')";
    mysqli_query($conn, $sql);
}


$result = mysqli_query($conn, "SELECT * FROM users");
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Records</title>
</head>
<body>

    <h1>Add a Record</h1>

    <form method="POST" action="index.php">
        Name: <input type="text" name="name"><br><br>
        Email: <input type="text" name="email"><br><br>
        Message: <textarea name="message"></textarea><br><br>
        <input type="submit" value="Save">
    </form>

    <h1>All Records</h1>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo $row["name"]; ?></td>
                <td><?php echo $row["email"]; ?></td>
                <td><?php echo $row["message"]; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row["id"]; ?>">Edit</a>
                    |
                    <a href="delete.php?id=<?php echo $row["id"]; ?>"
                       onclick="return confirm('Delete this record?')">Delete</a>
                </td>
            </tr>
        <?php } ?>

    </table>

</body>
</html>