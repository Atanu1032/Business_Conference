<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../connect.php';


$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: dashboard.php');
    exit;
}


$s = $mysqli->prepare("SELECT title FROM events WHERE event_id = ?");
$s->bind_param('i', $id);
$s->execute();
$s->bind_result($title);
$s->fetch();
$s->close();


$stmt = $mysqli->prepare("SELECT id, name, email, phone, registered_at FROM participants WHERE event_id = ? ORDER BY registered_at DESC");
$stmt->bind_param('i', $id);
$stmt->execute();
$participants = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Participants - Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <a href="dashboard.php" class="btn btn-link mb-3">&larr; Back to dashboard</a>
  <h4>Participants for: <?php echo htmlspecialchars($title); ?></h4>

  <?php if (empty($participants)): ?>
    <div class="alert alert-info mt-3">No participants registered yet.</div>
  <?php else: ?>
    <table class="table table-bordered mt-3">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Registered At</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($participants as $p): ?>
        <tr>
          <td><?php echo $p['id']; ?></td>
          <td><?php echo htmlspecialchars($p['name']); ?></td>
          <td><?php echo htmlspecialchars($p['email']); ?></td>
          <td><?php echo htmlspecialchars($p['phone']); ?></td>
          <td><?php echo $p['registered_at']; ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
</body>
</html>
