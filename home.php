<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'db.php'; // тут вже є session_start()

if (empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$user = $_SESSION['user'];

// Фільтри
$filter_group = isset($_GET['group']) ? (int)$_GET['group'] : 0;
$filter_student = isset($_GET['student']) ? (int)$_GET['student'] : 0;
$filter_teacher = isset($_GET['teacher']) ? (int)$_GET['teacher'] : 0; // NEW
?>
<!doctype html>
<html lang="uk">
<head>
<meta charset="utf-8">
<title>Таблиця успішності</title>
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

<?php if ($user['role'] === 'student'): ?>

  <h2 class="page-subtitle">Мої оцінки</h2>
  <div class="table-wrapper">
    <table class="styled-table">
      <tr>
        <th>Предмет</th>
        <th>Оцінки</th>
        <th>Викладач</th>
      </tr>

      <?php
      $id = (int)$user['id'];
      $q = "SELECT 
              s.Subject,
              GROUP_CONCAT(p.rating ORDER BY p.ID_rating SEPARATOR ', ') AS ratings,
              t.surename AS t_sur,
              t.name AS t_name
            FROM proggres p
            JOIN subject s ON p.ID_subject=s.ID_subject
            JOIN teacher t ON p.ID_teacher=t.ID_teacher
            WHERE p.ID_student=$id
            GROUP BY s.ID_subject, t.ID_teacher
            ORDER BY s.Subject";
      $r = mysqli_query($conn, $q);

      while ($row = mysqli_fetch_assoc($r)) {
        echo "<tr>
                <td>{$row['Subject']}</td>
                <td>{$row['ratings']}</td>
                <td>{$row['t_sur']} {$row['t_name']}</td>
              </tr>";
      }
      ?>
    </table>
  </div>


<?php else: ?>

  <h2 class="page-subtitle">Успішність усіх учнів</h2>

  <!-- ФОРМА ФІЛЬТРІВ -->
  <form method="get" class="form-filter">

    <select name="group">
      <option value="0">Усі групи</option>
      <?php
      $groups = mysqli_query($conn, "SELECT * FROM `group` ORDER BY `group` ASC");
      while ($g = mysqli_fetch_assoc($groups)) {
        $sel = ($filter_group == $g['ID_group']) ? 'selected' : '';
        echo "<option value='{$g['ID_group']}' $sel>{$g['group']}</option>";
      }
      ?>
    </select>

    <select name="student">
      <option value="0">Усі студенти</option>
      <?php
      $stud = mysqli_query($conn, "SELECT * FROM student ORDER BY surename");
      while ($s = mysqli_fetch_assoc($stud)) {
        $sel = ($filter_student == $s['ID_student']) ? 'selected' : '';
        echo "<option value='{$s['ID_student']}' $sel>{$s['surename']} {$s['name']}</option>";
      }
      ?>
    </select>

    <select name="teacher">
      <option value="0">Усі викладачі</option>
      <?php
      $teachers = mysqli_query($conn, "SELECT * FROM teacher ORDER BY surename ASC");
      while ($t = mysqli_fetch_assoc($teachers)) {
        $sel = ($filter_teacher == $t['ID_teacher']) ? 'selected' : '';
        echo "<option value='{$t['ID_teacher']}' $sel>{$t['surename']} {$t['name']}</option>";
      }
      ?>
    </select>

    <button type="submit" class="btn-orange">🔍 Фільтрувати</button>

    <!-- КНОПКА ОЧИСТИТИ (ТОЧНО ТАКА Ж) -->
    <button type="button" class="btn-orange" onclick="window.location='home.php';">
      ❌ Очистити
    </button>

    <button type="button" class="btn-orange" id="openModalBtn">➕ Додати оцінку</button>

  </form>

  <div class="table-wrapper">
    <table class="styled-table">
      <tr>
        <th>Група</th>
        <th>Студент</th>
        <th>Предмет</th>
        <th>Оцінки</th>
        <th>Викладач</th>
        <th>Дії</th>
      </tr>

      <?php
      $where = "1";
      if ($filter_group) $where .= " AND p.ID_group=$filter_group";
      if ($filter_student) $where .= " AND p.ID_student=$filter_student";
      if ($filter_teacher) $where .= " AND p.ID_teacher=$filter_teacher";

      $q = "SELECT 
              g.group,
              st.surename, st.name,
              s.Subject,
              GROUP_CONCAT(p.rating ORDER BY p.ID_rating SEPARATOR ', ') AS ratings,
              GROUP_CONCAT(p.ID_rating ORDER BY p.ID_rating SEPARATOR ',') AS rating_ids,
              t.surename AS t_surname,
              t.name AS t_name
            FROM proggres p
            JOIN student st ON p.ID_student=st.ID_student
            JOIN `group` g ON p.ID_group=g.ID_group
            JOIN subject s ON p.ID_subject=s.ID_subject
            JOIN teacher t ON p.ID_teacher=t.ID_teacher
            WHERE $where
            GROUP BY g.group, st.ID_student, s.ID_subject
            ORDER BY g.group, st.surename";

      $r = mysqli_query($conn, $q);

      while ($row = mysqli_fetch_assoc($r)) {
        echo "<tr>
              <td>{$row['group']}</td>
              <td>{$row['surename']} {$row['name']}</td>
              <td>{$row['Subject']}</td>
              <td>{$row['ratings']}</td>
              <td>{$row['t_surname']} {$row['t_name']}</td>
              <td>
                <button class='btn editGroupBtn'
                    data-ids='{$row['rating_ids']}'
                    data-values='{$row['ratings']}'
                    data-subject='{$row['Subject']}'
                >✏️ Редагувати</button>
              </td>
            </tr>";
      }
      ?>
    </table>
  </div>

<?php endif; ?>

</main>

<!-- МОДАЛЬНЕ ВІКНО ДОДАВАННЯ -->
<div class="modal" id="addModal">
  <div class="modal-content">
    <span class="close-btn" id="closeModal">&times;</span>
    <h3>Додати оцінку</h3>

    <form id="addGradeForm">
      <label>Група:
        <select name="group" id="selectGroup" required>
          <?php
          $groups = mysqli_query($conn, "SELECT * FROM `group` ORDER BY `group` ASC");
          while ($g = mysqli_fetch_assoc($groups))
              echo "<option value='{$g['ID_group']}'>{$g['group']}</option>";
          ?>
        </select>
      </label>

      <label>Студент:
        <select name="student" id="selectStudent" required>
          <option value="">Оберіть групу</option>
        </select>
      </label>

      <label>Предмет:
        <select name="subject" required>
        <?php
        $subjects = mysqli_query($conn, "SELECT * FROM subject ORDER BY Subject ASC");
        while ($s = mysqli_fetch_assoc($subjects))
            echo "<option value='{$s['ID_subject']}'>{$s['Subject']}</option>";
        ?>
        </select>
      </label>

      <label>Оцінка:
        <input type="number" name="rating" min="1" max="12" value="12" required>
      </label>

      <button type="submit" class="btn-orange" style="width:100%;margin-top:10px;">✅ Додати</button>
      <div id="addResult" style="margin-top:10px;"></div>

    </form>
  </div>
</div>

<!-- МОДАЛЬНЕ ВІКНО РЕДАГУВАННЯ -->
<div class="modal" id="editModal">
  <div class="modal-content">
    <span class="close-btn" id="closeEditModal">&times;</span>
    <h3 id="editTitle">Редагування оцінок</h3>

    <form id="editForm">
      <div id="editList"></div>
      <button type="submit" class="btn-orange" style="width:100%;margin-top:10px;">
        💾 Зберегти зміни
      </button>
      <div id="editResult" style="margin-top:10px;"></div>
    </form>
  </div>
</div>

<footer class="bottom-footer">
  <div class="footer-right icons">
    <a href="#"><img src="facebook.png"></a>
    <a href="#"><img src="instagram.png"></a>
    <a href="#"><img src="tiktok.png"></a>
  </div>
  <div class="footer-center">
    м. Кременчук, вул. Вадима Пугачова, 14<br>
    <strong>Тел.: 0988129367</strong>
  </div>
  <div class="footer-left">
    <img src="logo1.png" class="logo">
  </div>
</footer>

<script>
// --- МОДАЛЬНЕ ВІКНО ДОДАВАННЯ ---
const modal = document.getElementById('addModal');
document.getElementById('openModalBtn').onclick = () => modal.style.display = 'flex';
document.getElementById('closeModal').onclick = () => modal.style.display = 'none';
window.onclick = e => { if (e.target === modal) modal.style.display = 'none'; };

// --- ЗАВАНТАЖЕННЯ СТУДЕНТІВ ---
const groupSelect = document.getElementById('selectGroup');
const studentSelect = document.getElementById('selectStudent');

groupSelect.addEventListener('change', async () => {
  studentSelect.innerHTML = '<option>Завантаження...</option>';

  try {
    const res = await fetch('get_students.php?group_id=' + groupSelect.value);
    const students = await res.json();

    studentSelect.innerHTML = '';

    if (students.error) {
      studentSelect.innerHTML = '<option>Помилка SQL</option>';
      console.log(students.error);
      return;
    }

    if (students.length === 0) {
      studentSelect.innerHTML = '<option value="">(Немає студентів)</option>';
    } else {
      students.forEach(s => {
        const option = document.createElement('option');
        option.value = s.ID_student;
        option.textContent = s.surename + " " + s.name;
        studentSelect.appendChild(option);
      });
    }
  } catch (e) {
    studentSelect.innerHTML = '<option>Помилка завантаження</option>';
  }
});

// --- ДОДАВАННЯ ОЦІНКИ ---
document.getElementById('addGradeForm').onsubmit = async (e) => {
  e.preventDefault();
  await fetch('add_grade.php', {
    method: 'POST',
    body: new FormData(e.target)
  });
  document.getElementById('addResult').innerHTML = '✅ Оцінку успішно додано!';
  e.target.reset();
};

// --- РЕДАГУВАННЯ І ВИДАЛЕННЯ ОЦІНОК ---
const editModal = document.getElementById('editModal');
const closeEditModal = document.getElementById('closeEditModal');
const editList = document.getElementById('editList');
const editTitle = document.getElementById('editTitle');

document.querySelectorAll('.editGroupBtn').forEach(btn => {
    btn.onclick = () => {
        editModal.style.display = 'flex';

        const ids = btn.dataset.ids.split(',');
        const values = btn.dataset.values.split(', ');
        const subject = btn.dataset.subject;

        editTitle.textContent = "Редагування: " + subject;
        editList.innerHTML = '';

        ids.forEach((id, i) => {
            editList.innerHTML += `
                <div style="margin-bottom:5px;">
                    <input type="number" name="rating_${id}" value="${values[i]}" min="1" max="12" required>
                    <button type="button" class="delSingleBtn" data-id="${id}">🗑️</button>
                </div>`;
        });

        editList.querySelectorAll('.delSingleBtn').forEach(delBtn => {
            delBtn.onclick = async () => {
                if (!confirm('Видалити оцінку?')) return;
                const id = delBtn.dataset.id;
                await fetch('delete_rating.php', {
                    method: 'POST',
                    body: new URLSearchParams({id})
                });
                delBtn.parentElement.remove();
            };
        });
    };
});

closeEditModal.onclick = () => editModal.style.display = 'none';
window.onclick = e => { if (e.target === editModal) editModal.style.display='none'; };

document.getElementById('editForm').onsubmit = async (e) => {
    e.preventDefault();
    await fetch('edit_group_ratings.php', {
        method: 'POST',
        body: new FormData(e.target)
    });
    document.getElementById('editResult').innerHTML = "✅ Зміни збережено!";
    setTimeout(() => location.reload(), 1000);
};
</script>

</body>
</html>
