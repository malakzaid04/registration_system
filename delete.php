<?php include 'db.php'; session_start();
if(!isset($_SESSION['user'])){ header("Location: index.php"); exit; }
if(isset($_GET['id']) && ctype_digit($_GET['id'])){
  $id = intval($_GET['id']);
  $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
}
header("Location: dashboard.php");
exit;
?>
