<?php
// event.php
require_once 'connect.php';

$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($event_id <= 0) {
    header('Location: index.php');
    exit;
}

// fetch event
$stmt = $mysqli->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->bind_param('i', $event_id);
$stmt->execute();
$res = $stmt->get_result();
$event = $res->fetch_assoc();
$stmt->close();
if (!$event) {
    header('Location: index.php');
    exit;
}

// handle registration
$success = null;
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '' || $email === '') {
        $error = "Name and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please provide a valid email address.";
    } else {
        $ins = $mysqli->prepare("INSERT INTO participants (name, email, phone, event_id) VALUES (?, ?, ?, ?)");
        $ins->bind_param('sssi', $name, $email, $phone, $event_id);
        if ($ins->execute()) {
            $success = "Registration successful! Your registration ID is #".$ins->insert_id;
        } else {
            $error = "Unable to register. Please try again later.";
        }
        $ins->close();
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($event['title']); ?> - Business Conference 2025</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <a class="btn btn-link mb-3" href="index.php">&larr; Back to events</a>
  <div class="row">
    <div class="col-md-8">
      <h2><?php echo htmlspecialchars($event['title']); ?></h2>
      <p><strong>Date:</strong> <?php echo htmlspecialchars($event['event_date']); ?></p>
      <p><strong>Time:</strong> <?php echo $event['start_time'] ? htmlspecialchars(substr($event['start_time'],0,5)).' - '.htmlspecialchars(substr($event['end_time'],0,5)) : 'TBD'; ?></p>
      <p><strong>Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?></p>
      <hr>
      <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Register for this event</h5>

          <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
          <?php endif; ?>
          <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
          <?php endif; ?>

          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Phone (optional)</label>
              <input type="text" name="phone" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary w-100">Register</button>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
