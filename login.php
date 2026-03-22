<?php
session_start();
require './cfg.php';
$aerr = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['name'])) {
  $name = trim($_POST['name'] ?? '');
  $password = $_POST['userpassword'] ?? '';

  if (empty($name)) $aerr[] = "name обязательное для ввода";
  if (empty($password)) $aerr[] = "password обязательное для ввода";

  if (empty($aerr)) {
    try {
      $qu = $pdo->prepare("SELECT * FROM todo_user WHERE `name` = ?");
      $qu->execute([$name]);
      $user = $qu->fetch();
      if ($user) {
        if (password_verify($password, $user["pass"])) {
          $_SESSION['user_id'] = $user['id'];
          $_SESSION['user_name'] = $user['name'];
          header('Location: ./index.php');
          exit;
        } else {
          $aerr[] = "Пароль неверный";
        }
      } else {
        $aerr[] = "Пользователь не найден";
      }
    } catch (PDOException $pdoerror) {
      $aerr[] = "Ошибка базы данных";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Login</title>
</head>

<body>
  <h1>Login</h1>

  <?php foreach ($aerr as $err): ?>
    <p style="color: red;"><?= $err ?></p>
  <?php endforeach; ?>

  <form action="" method="POST">
    <div class="form-group">
      <span>name:</span>
      <input type="text" name="name" required>
    </div>
    <div class="form-group">
      <span>password:</span>
      <input type="password" name="userpassword" required>
    </div>
    <button name="login">log in</button>
    <a href="./reg.php">reg</a>
  </form>
</body>

</html>