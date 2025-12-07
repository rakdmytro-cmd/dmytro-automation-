<?php
require 'db.php';

if (!isset($_SESSION)) {
    session_start();
}

if (empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$user = $_SESSION['user'];

if (!function_exists('esc')) {
    function esc($str) {
        return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
    }
}

// -------------------------------------------
//  ОТРИМАННЯ НАЗВИ ГРУПИ ДЛЯ СТУДЕНТА
// -------------------------------------------
$group_name = '';
$group_id = null;
if (isset($user['group']) && !empty($user['group'])) {
    $group_id = (int)$user['group'];
} elseif (isset($user['group_id']) && !empty($user['group_id'])) {
    $group_id = (int)$user['group_id'];
}

if ($user['role'] === 'student' && $group_id) {
    $q_group = "SELECT `group` FROM `group` WHERE ID_group=$group_id LIMIT 1";
    $r_group = mysqli_query($conn, $q_group);
    if ($r_group && $g = mysqli_fetch_assoc($r_group)) {
        $group_name = $g['group'];
    }
}

// -------------------------------------------
//  ОБРОБКА ВІДПРАВКИ ФОРМИ
// -------------------------------------------
$ok = "";
$admin_email_default = "admin@college.com";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $msg  = isset($_POST['message']) ? esc($_POST['message']) : '';
    $name = isset($_POST['name'])    ? esc($_POST['name'])    : '';

    $email = $admin_email_default;

    if ($user['role'] === 'student') {

        $send_to = isset($_POST['send_to']) ? $_POST['send_to'] : 'admin';

        if ($send_to === 'admin') {
            $email_input = isset($_POST['admin_email']) ? trim($_POST['admin_email']) : '';
            $email = $email_input !== '' ? esc($email_input) : $admin_email_default;

        } elseif ($send_to === 'teacher') {
            $teacher_email = isset($_POST['teacher_email']) ? esc($_POST['teacher_email']) : '';
            if ($teacher_email !== '') {
                $email = $teacher_email;
            } else {
                if (!empty($_POST['teacher_id'])) {
                    $tid = (int)$_POST['teacher_id'];
                    $q = "SELECT `Email/login` AS email FROM teacher WHERE ID_teacher=$tid LIMIT 1";
                    $res = mysqli_query($conn, $q);
                    if ($res && $row = mysqli_fetch_assoc($res)) {
                        $email = $row['email'];
                    }
                }
            }
        }

    } else {
        // ВЧИТЕЛЬ — завжди адміністрації
        $email = $admin_email_default;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $ok = "Невірна email-адреса: " . htmlspecialchars($email);
    } else {
        $subject = "Повідомлення з сайту від " . ($name ?: 'невідомо');
        $body = "Від: " . ($name ?: 'невідомо') . "\r\n\r\n" . $msg;

        $sent = @mail($email, $subject, $body);

        if ($sent) {
            $ok = "Повідомлення успішно надіслано!";
        } else {
            $ok = "Помилка надсилання повідомлення. Спробуйте пізніше.";
        }
    }
}
?>
<!doctype html>
<html lang="uk">
<head>
<meta charset="utf-8">
<title>Зв’язок з нами</title>
<link rel="stylesheet" href="style1.css">
</head>
<body>

<header class="top-header nav-version">
  <div class="header-left">
    <img src="logo1.png" alt="Логотип" class="logo">
  </div>
  <nav class="header-center">
    <a href="home.php">Таблиця успішності учнів</a>
    <a href="grades.php" class="active">Зв’язок з нами</a>
  </nav>
  <div class="header-right">
    <div class="user-icon">👤 <?= htmlspecialchars($user['surename'].' '.$user['name']) ?></div>
    <form action="logout.php" method="post"><button class="logout-btn">Вийти</button></form>
  </div>
</header>

<main class="page-main" style="display:flex; justify-content:center; align-items:center; padding:40px 0;">
  <form method="post" class="form-card"
        style="background:#fff; padding:35px 40px; border-radius:12px; 
        box-shadow:0 4px 25px rgba(0,0,0,0.15); width:420px; text-align:left;">

    <h2 style="text-align:center; color:#1d2e3a; margin-bottom:25px;">Форма зв’язку</h2>

<?php if ($user['role'] === 'teacher'): ?>

    <!-- Хто пише -->
    <label style="font-weight:bold; margin-top:10px;">Ім’я та прізвище:
      <input type="text" name="name" required
             value="<?= htmlspecialchars($user['surename'].' '.$user['name']) ?>"
             style="width:100%; padding:10px; margin-top:5px; border-radius:6px; border:1px solid #ccc;">
    </label>

    <!-- Підпис Вчитель -->
    <label style="font-weight:bold; margin-top:15px;">Вчитель:
      <input type="text" value="Вчитель" readonly
             style="width:100%; padding:10px; margin-top:5px; border-radius:6px; 
             background:#eee; border:1px solid #ccc;">
    </label>

    <!-- Прихований email адміністрації -->
    <input type="hidden" name="admin_email" value="admin@college.com">

    <!-- Повідомлення -->
    <label style="font-weight:bold; margin-top:15px;">Повідомлення:
      <textarea name="message" rows="5" required
                style="width:100%; padding:10px; margin-top:5px; border-radius:6px; 
                border:1px solid #ccc; resize:none;"></textarea>
    </label>

<?php else: ?>

    <label style="font-weight:bold; margin-top:10px;">Ваше ім’я та прізвище:
      <input type="text" name="name" required
             style="width:100%; padding:10px; margin-top:5px; border-radius:6px; border:1px solid #ccc;">
    </label>

    <label style="font-weight:bold; margin-top:15px;">Кому відправити?
      <select name="send_to" id="send_to" required onchange="toggleRecipient()"
              style="width:100%; padding:10px; margin-top:5px; border-radius:6px; border:1px solid #ccc;">
        <option value="admin">Адміністрації</option>
        <option value="teacher">Вчителю</option>
      </select>
    </label>

    <div id="admin_email_block" style="margin-top:10px;">
      <label style="font-weight:bold;">Email адміністрації:
        <input type="email" name="admin_email" value="admin@college.com"
               style="width:100%; padding:10px; margin-top:5px; 
               border-radius:6px; border:1px solid #ccc;">
      </label>
    </div>

    <div id="teacher_block" style="display:none; margin-top:10px;">
      <label style="font-weight:bold;">Виберіть вчителя:
        <select name="teacher_id" id="teacher_id" onchange="loadTeacherEmail()"
                style="width:100%; padding:10px; margin-top:5px; border-radius:6px; border:1px solid #ccc;">
          <option value="">-- Оберіть вчителя --</option>
          <?php
          $q_t = mysqli_query($conn, "SELECT ID_teacher, surename, name, `Email/login` AS email 
                                      FROM teacher ORDER BY surename");
          while ($t = mysqli_fetch_assoc($q_t)) {
              $sur = htmlspecialchars($t['surename']);
              $nm  = htmlspecialchars($t['name']);
              $em  = htmlspecialchars($t['email']);
              $id  = (int)$t['ID_teacher'];
              echo "<option data-email=\"{$em}\" value=\"{$id}\">{$sur} {$nm}</option>";
          }
          ?>
        </select>
      </label>

      <label style="font-weight:bold; margin-top:10px;">Email вчителя:
        <input type="email" id="teacher_email" name="teacher_email" readonly
               style="width:100%; padding:10px; margin-top:5px; border-radius:6px; border:1px solid:#ccc;">
      </label>
    </div>

    <label style="font-weight:bold; margin-top:15px;">Повідомлення:
      <textarea name="message" rows="5" required
                style="width:100%; padding:10px; margin-top:5px; border-radius:6px; 
                border:1px solid #ccc; resize:none;"></textarea>
    </label>

<?php endif; ?>

    <button type="submit" class="btn-submit"
            style="width:100%; padding:12px; background:#ff7a33; color:white; 
            border:none; border-radius:8px; margin-top:20px; font-weight:bold; cursor:pointer;">
      Надіслати
    </button>

    <?php if (!empty($ok)): ?>
      <p style="color:green; text-align:center; margin-top:15px;">
        <?= htmlspecialchars($ok) ?>
      </p>
    <?php endif; ?>

  </form>
</main>

<footer class="bottom-footer">
    <div class="footer-right icons">
      <a href="#"><img src="facebook.png" alt=""></a>
      <a href="#"><img src="instagram.png" alt=""></a>
      <a href="#"><img src="tiktok.png" alt=""></a>
    </div>
    <div class="footer-center">
      м. Кременчук, вул. Вадима Пугачова, 14<br>
      <strong>Тел.: 0988129367</strong>
    </div>
  <div class="footer-left">
    <img src="logo1.png" alt="Логотип" class="logo">
  </div>
</footer>

<script>
function toggleRecipient() {
    const send_to = document.getElementById('send_to').value;
    document.getElementById('admin_email_block').style.display =
        (send_to === 'admin') ? 'block' : 'none';

    document.getElementById('teacher_block').style.display =
        (send_to === 'teacher') ? 'block' : 'none';
}

function loadTeacherEmail() {
    const select = document.getElementById('teacher_id');
    const opt = select.options[select.selectedIndex];
    const email = opt ? opt.getAttribute('data-email') : '';
    document.getElementById('teacher_email').value = email || '';
}
</script>

</body>
</html>
