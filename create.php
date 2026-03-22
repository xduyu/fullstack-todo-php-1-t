<?php
session_start();
require './cfg.php';
$arrErr = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
  $todo_title = $_POST['todo-title'] ?? null;
  $todo_content = $_POST['todo-content'] ?? null;
  $user_id = $_SESSION['user_id'];
  if (empty($todo_title)) {
    $arrErr[] = "Title cant be empty";
  }
  if (strlen($todo_content) > 255) {
    $arrErr[] = "Content cant be larger than 255 chars";
  }
  if (empty($arrErr)) {
    try {
      $q = $pdo->prepare("INSERT INTO `todo`(`user_id`,`title`, `content`) VALUES (?,?,?)");
      $q->execute([$user_id, $todo_title, $todo_content]);
      header('Location: ./index.php');
      exit();
    } catch (PDOException $pd) {
      echo $pd;
    }
  }
}
