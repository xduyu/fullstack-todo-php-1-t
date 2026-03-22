<?php
require './cfg.php';
session_start();
if (!$_SESSION['user_id']) {
  header('Location: login.php');
  exit();
}
$tasks = [];
$editTask = null;
$user_id = $_SESSION['user_id'];
// echo $user_id;
try {
  $q = $pdo->prepare("SELECT * FROM todo WHERE user_id = ? ORDER BY id DESC");
  $q->execute([$user_id]);
  $tasks = $q->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $pd) {
  echo $pd;
}
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  try {
    $q = $pdo->prepare('DELETE FROM `todo` WHERE id = ?');
    $q->execute([$id]);
    header('Location: index.php');
  } catch (PDOException $pd) {
    echo $pd;
  }
}
if (isset($_GET['edit'])) {
  $id = $_GET['edit'];
  try {
    $q = $pdo->prepare("SELECT * FROM todo WHERE id = ?");
    $q->execute([$id]);
    $editTask = $q->fetch();
    // print_r($editTask);
  } catch (PDOException $pd) {
    echo $pd;
  }
}
if (isset($_POST['update'])) {
  $id = $_POST['id'];
  $newtitle = $_POST['U-todo-title'];
  $newcontent = $_POST['U-todo-content'];

  if (empty($newtitle)) {
    echo 'Err';
  } else {
    try {
      $q = $pdo->prepare("UPDATE `todo` SET `title`=?,`content`=? WHERE id = ?");
      $q->execute([$newtitle, $newcontent, $id]);
      header('Location: index.php');
      $editTask = null;
    } catch (PDOException $pd) {
      echo $pd;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./style.css">
  <title>Document</title>
</head>

<body>
  <h1>Hello, <?php echo $_SESSION['user_name'] ?>!</h1>
  <a href="./logout.php">log out</a>
  <div class="">
    <?php if ($editTask): ?>
      <form action="" method="POST">
        <input type="hidden" name="id" value="<?= $editTask['id'] ?>">
        <div class="">
          <p>Todo's Title</p>
          <input type="text" id="title" placeholder="title" value="<?= $editTask['title'] ?>" name="U-todo-title">
        </div>
        <div class="">
          <p>Todo's Content</p>
          <input type="text" id="content" placeholder="content" value="<?= $editTask['content'] ?>" name="U-todo-content">
        </div>
        <button name="update">update</button>
      </form>
    <?php else: ?>
      <form action="./create.php" method="post">
        <div class="">
          <p>Todo's Title</p>
          <input type="text" id="title" placeholder="title" name="todo-title">
        </div>
        <div class="">
          <p>Todo's Content</p>
          <textarea type="text" id="content" placeholder="content" name="todo-content"> </textarea>
        </div>
        <button name="add">Create</button>
      </form>
    <?php endif ?>
  </div>
  <div class="">
    <ul class="todo-list">
      <?php if (!empty($tasks)): ?>
        <?php foreach ($tasks as $task): ?>
          <li class="todo-item">
            <div class="todo-items-content">
              <h3 class="todo-title"><?php echo ($task['title']) ?></h3>
              <?php if (!empty($task['content'])): ?>
                <p class="todo-content"><?php echo ($task['content']) ?></p>
              <?php else: ?>
                <p>There's no content</p>
              <?php endif ?>
              <p class="todo-date">created: <?php echo ($task['created_date']) ?> | edited: <?php echo ($task['edited_date']) ?></p>
              <div class="" style="display: flex;gap: 5px;">
                <div class="todo-edi">
                  <a href="?edit=<?php echo ($task['id']) ?>">edit</a>
                </div>
                <div class="todo-del">
                  <a href="?delete=<?php echo ($task['id']) ?>">delete</a>
                </div>
              </div>
            </div>
          </li>
        <?php endforeach; ?>
      <?php else: ?>
        <p>There's no any tasks</p>
      <?php endif; ?>
    </ul>
  </div>
</body>

</html>