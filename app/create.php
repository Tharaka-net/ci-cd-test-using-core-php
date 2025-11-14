<?php 
include 'db.php';

if($_SERVER['REQUEST_METHOD']=== 'POST'){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $conn->query("INSERT INTO users (name, email) VALUES ('$name', '$email')");
    header('Location: read.php');


}
?>

<form method="POST">
  Name: <input type="text" name="name"><br>
  Email: <input type="text" name="email"><br>
  <button type="submit">Create</button>
</form>