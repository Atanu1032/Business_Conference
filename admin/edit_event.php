<?php
// admin/edit_event.php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once '../connect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) { header('Location: dashboard.php'); exit; }

$stmt = $mysqli->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$event) { header('Location: dashboard.php'); exit; }

$error = $success = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $desc  = trim($_POST['description'] ?? '');
    $date  = $_POST['event_date'] ?? '';
    $start = $_POST['start_time'] ?? null;
    $end   = $_POST['end_time'] ?? null;
    $venue = trim($_POST['venue'] ?? '');

    if ($title === '' || $date === '') {
        $error = "Title and date are required.";
    } else {
        $u = $mysqli->prepare("UPDATE events SET title=?, description=?, event_date=?, start_time=?, end_time=?, venue=? WHERE event_id=?");
        $u->bind_param('ssssssi', $title, $desc, $date, $start, $end, $venue, $id);
        if ($u->execute()) {
            $success = "Event updated.";
        } else {
            $error = "Could not update event.";
        }
        $u->close();
    }
    // refresh event
    $stmt = $mysqli->prepare("SELECT * FROM events WHERE event_id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $event = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Event - Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <a href="dashboard.php" class="btn btn-link mb-3">&larr; Back to dashboard</a>
  <div class="card p-3">
    <h4>Edit Event</h4>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Title</label>
        <input name="title" value="<?php echo htmlspecialchars($event['title']); ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($event['description']); ?></textarea>
      </div>
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">Date</label>
          <input type="date" name="event_date" value="<?php echo htmlspecialchars($event['event_date']); ?>" class="form-control" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Start Time</label>
          <input type="time" name="start_time" value="<?php echo htmlspecialchars($event['start_time']); ?>" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">End Time</label>
          <input type="time" name="end_time" value="<?php echo htmlspecialchars($event['end_time']); ?>" class="form-control">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Venue</label>
        <input name="venue" value="<?php echo htmlspecialchars($event['venue']); ?>" class="form-control">
      </div>
      <button class="btn btn-primary">Update Event</button>
    </form>
  </div>
</div>
</body>
</html>
