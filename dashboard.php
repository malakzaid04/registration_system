<?php include 'db.php'; session_start(); 
if(!isset($_SESSION['user'])){ header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>لوحة التحكم</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <div class="nav">
      <strong>👋 مرحباً، <?php echo htmlspecialchars($_SESSION['user']); ?></strong>
      <a class="btn" href="search.php">🔍 بحث</a>
      <a class="btn" href="register.php">➕ إضافة مستخدم</a>
      <a class="btn" href="logout.php">🚪 تسجيل خروج</a>
    </div>
    <h3>قائمة المستخدمين</h3>
    <table class="table">
      <tr><th>#</th><th>الاسم</th><th>البريد</th><th>تاريخ الإنشاء</th><th>إجراءات</th></tr>
      <?php
        $res = $conn->query("SELECT id, username, email, created_at FROM users ORDER BY id DESC");
        while($row = $res->fetch_assoc()):
      ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['username']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo $row['created_at']; ?></td>
        <td>
          <a href="edit.php?id=<?php echo $row['id']; ?>">✏ تعديل</a> |
          <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('تأكيد حذف المستخدم؟');">🗑 حذف</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
</body>
</html>
