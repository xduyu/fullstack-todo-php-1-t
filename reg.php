<?php
require './cfg.php';
session_start();
$arrerr = [];

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['create_account'])) {
  $name = trim($_POST['name'] ?? '');
  $password = trim($_POST['password'] ?? '');

  if (empty($name)) {
    $arrerr[] = "name cant be empty";
  }
  if (empty($password)) {
    $arrerr[] = "password cant be empty";
  }

  if (empty($arrerr)) {
    try {
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

      $q = $pdo->prepare("INSERT INTO todo_user(`name`, `pass`) VALUES (?, ?)");
      $q->execute([$name, $hashedPassword]);

      header('Location: ./login.php');
      exit;
    } catch (PDOException $e) {
      $arrerr[] = "Registration failed (maybe name is taken?)";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <h1>Registration</h1>
  <div class="">
    <form action="" method="POST">
      <div class="">
        <p>name</p>
        <input type="text" name="name" placeholder="name">
      </div>
      <div class="">
        <p>Password</p>
        <input type="password" name="password" placeholder="passwrod">
      </div>
      <button name="create_account">create account</button>
    </form>
  </div>
</body>

</html>