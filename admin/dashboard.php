<?php
// admin/dashboard.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../connect.php';

// fetch events
$stmt = $mysqli->prepare("SELECT event_id, title, event_date, venue FROM events ORDER BY event_date DESC");
$stmt->execute();
$events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard - Business Conference 2025</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-light bg-white shadow-sm">
  <div class="container">
    <span class="navbar-brand">Admin - Business Conference 2025</span>
    <div>
      <a class="btn btn-outline-secondary me-2" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="d-flex justify-content-between mb-3">
    <h3>Events</h3>
    <a href="create_event.php" class="btn btn-success">Create Event</a>
  </div>

  <?php if(empty($events)): ?>
    <div class="alert alert-info">No events created yet.</div>
  <?php else: ?>
    <table class="table table-striped">
      <thead>
        <tr><th>Title</th><th>Date</th><th>Venue</th><th>Actions</th></tr>
      </thead>
      <tbody>
      <?php foreach($events as $e): ?>
        <tr>
          <td><?php echo htmlspecialchars($e['title']); ?></td>
          <td><?php echo htmlspecialchars($e['event_date']); ?></td>
          <td><?php echo htmlspecialchars($e['venue']); ?></td>
          <td>
            <a class="btn btn-sm btn-primary" href="edit_event.php?id=<?php echo $e['event_id']; ?>">Edit</a>
            <a class="btn btn-sm btn-info" href="participants.php?id=<?php echo $e['event_id']; ?>">Participants</a>
            <a class="btn btn-sm btn-danger" href="delete_event.php?id=<?php echo $e['event_id']; ?>"
               onclick="return confirm('Delete this event and all registrations?');">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
</body>
</html>
