<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = esc($_POST['email']);
    $pass = esc($_POST['password']);

    $q1 = "SELECT ID_student AS id, surename, name, middle_name, `Email(login)` AS email, `group` AS group_id, 'student' AS role 
           FROM student WHERE `Email(login)`='$email' AND password='$pass' LIMIT 1";
    $res1 = mysqli_query($conn, $q1);

    $q2 = "SELECT ID_teacher AS id, surename, name, middle_name, `Email/login` AS email, 'teacher' AS role 
           FROM teacher WHERE `Email/login`='$email' AND password='$pass' LIMIT 1";
    $res2 = mysqli_query($conn, $q2);

    if ($res1 && mysqli_num_rows($res1) == 1) {
        $_SESSION['user'] = mysqli_fetch_assoc($res1);
        header('Location: home.php');
        exit;
    } elseif ($res2 && mysqli_num_rows($res2) == 1) {
        $_SESSION['user'] = mysqli_fetch_assoc($res2);
        header('Location: home.php');
        exit;
    } else {
        $error = 'Неправильний email або пароль';
    }
}
?>
<!doctype html>
<html lang="uk">
<head>
<meta charset="utf-8">
<title>Вхід</title>
<link rel="stylesheet" href="style1.css">
</head>
<body>

<header class="top-header">
  <div class="header-left">
    <img src="logo1.png" alt="Логотип" class="logo">
  </div>
  <div class="header-center">
    «Система, що оцінює майбутнє успіху учнів»
  </div>
</header>


<main class="login-main">
  <div class="info-text">
    <h3>Кременчуцький інженерно-технологічний професійний коледж</h3>
    <img src="kitpk.png" alt="Коледж" class="college-img">
  </div>

  <div class="login-card">
    <h3>Вхід на сайт</h3>
    <?php if (!empty($error)) echo '<div class="err">'.htmlspecialchars($error).'</div>'; ?>
    <form method="post">
      <label>Логін</label>
      <input type="email" name="email" placeholder="e-mail користувача" required>
      <label>Пароль</label>
      <input type="password" name="password" placeholder="Пароль" required>
      <button type="submit" class="btn-login">Увійти</button>
    </form>
  </div>
</main>


<footer class="bottom-footer">
    <div class="footer-right icons">
    <a href="https://www.facebook.com/share/17B1aZbHPY/?mibextid=wwXIfr"><img src="facebook.png" alt=""></a>
    <a href="https://www.instagram.com/vpu7_krempo?igsh=MTVtcjg5aGI4c3JkMA=="><img src="instagram.png" alt=""></a>
    <a href="https://www.tiktok.com/@vpu7kremenchuk?is_from_webapp=1&sender_device=pc"><img src="tiktok.png" alt=""></a>
  </div>
  <div class="footer-center">
    м. Кременчук, вул. Вадима Пугачова, 14<br>
    <strong>Тел.: 0988129367</strong>
  </div>
<div class="footer-left">
    <img src="logo1.png" alt="Логотип" class="logo">
  </div>
</footer>

</body>
</html>
