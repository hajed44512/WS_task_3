<?php
$host = "localhost";
$dbname = "test_db";
$user = "root";
$pass = "";

$connection = new mysqli("localhost","root","","test_db");

if($connection->error == true){
    die("fail connection !!");
}
?>


<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title> Find Users </title>
</head>
<body>

<h2>Search Form</h2>

<form method="POST">
    <input type="text" name="username" placeholder="enter username" required>
    <input type="submit" name="search" value="search">
</form>

<?php
if (isset($_POST['search'])) {

    $username = $_POST['username'];

    $stmt = $connection->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username); // s = string
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<h3>researh result:</h3>";
        while ($row = $result->fetch_assoc()) {
            echo "Username is: " . htmlspecialchars($row['username']) . "<br>";
        }
    } else {
        echo "<h3>Not Found</h3>";
    }
}

?>

</body>
</html>
