<?php include 'db.php'; session_start();
if(!isset($_SESSION['user'])){ header("Location: index.php"); exit; }
$results = []; $searched = false;
if(isset($_POST['search'])){
    $searched = true;
    $keyword = "%".trim($_POST['keyword'])."%";
    $stmt = $conn->prepare("SELECT id, username, email, created_at FROM users WHERE username LIKE ? OR email LIKE ? ORDER BY id DESC");
    $stmt->bind_param("ss", $keyword, $keyword);
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>بحث عن مستخدم</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <div class="nav">
      <a class="btn" href="dashboard.php">🏠 لوحة التحكم</a>
    </div>
    <h2>🔍 بحث عن مستخدم</h2>
    <form method="post">
      <input class="form-control" type="text" name="keyword" placeholder="اكتب الاسم أو البريد...">
      <button type="submit" name="search">بحث</button>
    </form>
    <?php if($searched): ?>
      <?php if(count($results)): ?>
        <table class="table">
          <tr><th>#</th><th>الاسم</th><th>البريد</th><th>تاريخ</th></tr>
          <?php foreach($results as $r): ?>
            <tr>
              <td><?php echo $r['id']; ?></td>
              <td><?php echo htmlspecialchars($r['username']); ?></td>
              <td><?php echo htmlspecialchars($r['email']); ?></td>
              <td><?php echo $r['created_at']; ?></td>
            </tr>
          <?php endforeach; ?>
        </table>
      <?php else: ?>
        <div class="alert error">لا توجد نتائج مطابقة.</div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
