<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>All Notices - KGASC</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Roboto', sans-serif;
    }
    .notice-card {
      background-color: #fff;
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    .notice-card h5 {
      color: #12599f;
      font-weight: bold;
    }
    .notice-date {
      font-size: 0.9rem;
      color: #6c757d;
    }
  </style>
</head>
<body>

  <div class="container py-5">
    <h2 class="text-center text-primary mb-4">📢 College Notices</h2>

    <?php
    $result = $conn->query("SELECT * FROM notices ORDER BY created_at DESC");
    if ($result->num_rows > 0):
      while ($notice = $result->fetch_assoc()):
    ?>
      <div class="notice-card">
        <h5><?= htmlspecialchars($notice['heading']) ?></h5>
        <p class="notice-date"><?= date("d M Y, h:i A", strtotime($notice['created_at'])) ?></p>
        <p><?= nl2br(htmlspecialchars($notice['content'])) ?></p>
      </div>
    <?php
      endwhile;
    else:
    ?>
      <div class="alert alert-warning text-center">No notices available at the moment.</div>
    <?php endif; ?>
    
    <div class="text-center mt-4">
      <a href="index.php" class="btn btn-secondary">← Back to Home</a>
    </div>
  </div>

</body>
</html>
