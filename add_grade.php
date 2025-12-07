<?php
require 'db.php';

if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher') {
    header('Location: index.php');
    exit;
}

$user = $_SESSION['user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student = (int)$_POST['student'];
    $subject = (int)$_POST['subject'];
    $group = (int)$_POST['group'];
    $rating = (int)$_POST['rating'];
    $sem = (int)$_POST['sem'];
    $teacher = (int)$user['id'];

    // Перевірка валідності оцінки
    if ($rating < 1 || $rating > 12) {
        $msg = 'Оцінка має бути від 1 до 12.';
    } else {
        $q = "INSERT INTO proggres (ID_student, ID_teacher, ID_group, ID_subject, rating, semestr)
              VALUES ($student, $teacher, $group, $subject, $rating, $sem)";
        if (mysqli_query($conn, $q)) {
            $msg = '✅ Оцінку успішно додано!';
        } else {
            $msg = '❌ Помилка: ' . mysqli_error($conn);
        }
    }
}
?>
<!doctype html>
<html lang="uk">
<head>
<meta charset="utf-8">
<title>Додати оцінку</title>
<link rel="stylesheet" href="style1.css">
</head>
<body>
<header class="top-header nav-version">
  <div class="header-left">
  <img src="logo1.png" alt="Логотип" class="logo">
  </div>
  <nav class="header-center">
    <a href="home.php">Таблиця успішності учнів</a>
    <a href="grades.php">Зв’язок з нами</a>
  </nav>
  <div class="header-right">
    <div class="user-icon">👤 <?= htmlspecialchars($user['surename'].' '.$user['name']) ?></div>
    <form action="logout.php" method="post">
      <button class="logout-btn">Вийти</button>
    </form>
  </div>
</header>

<main class="page-main">
  <h2 class="page-subtitle">Додавання оцінки</h2>
  <?php if (!empty($msg)) echo '<div class="ok">'.$msg.'</div>'; ?>

  <form method="post" class="form-card">
    <label>Група:
      <select name="group" required>
        <?php
        $groups = mysqli_query($conn, "SELECT * FROM `group`");
        while ($g = mysqli_fetch_assoc($groups))
            echo '<option value="'.$g['ID_group'].'">'.$g['group'].'</option>';
        ?>
      </select>
    </label>

    <label>Студент:
      <select name="student" required>
        <?php
        $stud = mysqli_query($conn, "SELECT * FROM student");
        while ($s = mysqli_fetch_assoc($stud))
            echo '<option value="'.$s['ID_student'].'">'.$s['surename'].' '.$s['name'].'</option>';
        ?>
      </select>
    </label>

    <label>Предмет:
      <select name="subject" required>
        <?php
        $subjects = mysqli_query($conn, "SELECT * FROM subject");
        while ($s = mysqli_fetch_assoc($subjects))
            echo '<option value="'.$s['ID_subject'].'">'.$s['Subject'].'</option>';
        ?>
      </select>
    </label>

    <label>Оцінка:
      <input type="number" name="rating" min="1" max="12" value="12" required>
    </label>

    <label>Семестр:
      <input type="number" name="sem" min="1" max="2" value="1" required>
    </label>

    <button type="submit" class="btn-submit">Додати оцінку</button>
  </form>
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
