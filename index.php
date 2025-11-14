<?php
// index.php
require_once 'connect.php';
$stmt = $mysqli->prepare("SELECT event_id, title, event_date, start_time, venue FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC");
$stmt->execute();
$res = $stmt->get_result();
$events = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Business Conference 2025</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">Business Conference 2025</a>
    <div class="ms-auto">
      <a class="btn btn-outline-primary" href="admin/login.php">Admin</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h1 class="mb-4">Upcoming Events</h1>

  <?php if (empty($events)): ?>
    <div class="alert alert-info">No upcoming events at the moment.</div>
  <?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 g-4">
      <?php foreach ($events as $e): ?>
        <div class="col">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title"><?php echo htmlspecialchars($e['title']); ?></h5>
              <p class="card-text mb-1"><strong>Date:</strong> <?php echo htmlspecialchars($e['event_date']); ?></p>
              <p class="card-text mb-1"><strong>Time:</strong> <?php echo $e['start_time'] ? htmlspecialchars(substr($e['start_time'],0,5)) : 'TBD'; ?></p>
              <p class="card-text"><strong>Venue:</strong> <?php echo htmlspecialchars($e['venue']); ?></p>
              <a href="event.php?id=<?php echo $e['event_id']; ?>" class="btn btn-primary">View & Register</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<footer class="bg-light text-center py-3">
  <small>© Business Conference 2025</small>
</footer>
</body>
</html>
