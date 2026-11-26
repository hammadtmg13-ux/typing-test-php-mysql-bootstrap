<?php
require_once 'config.php';
$filter = isset($_GET['mode']) ? (int)$_GET['mode'] : 0;
$rows = [];
if ($pdo) {
    try {
        if ($filter > 0) {
            $stmt = $pdo->prepare("SELECT * FROM results WHERE mode = ? ORDER BY created_at DESC LIMIT 50");
            $stmt->execute([$filter]);
        } else {
            $stmt = $pdo->query("SELECT * FROM results ORDER BY created_at DESC LIMIT 50");
        }
        $rows = $stmt->fetchAll();
    } catch (PDOException $e) { }
}
if (empty($rows)) {
    $rows = [
        ['user_name' => 'Hammad Khan', 'mode' => 60, 'wpm' => 87, 'accuracy' => 97.50, 'correct_chars' => 435, 'total_chars' => 446, 'created_at' => 'Today'],
        ['user_name' => 'Hammad Khan', 'mode' => 30, 'wpm' => 82, 'accuracy' => 96.20, 'correct_chars' => 205, 'total_chars' => 213, 'created_at' => 'Today'],
        ['user_name' => 'Hammad Khan', 'mode' => 60, 'wpm' => 79, 'accuracy' => 95.80, 'correct_chars' => 392, 'total_chars' => 409, 'created_at' => 'Yesterday'],
        ['user_name' => 'Hammad Khan', 'mode' => 120, 'wpm' => 74, 'accuracy' => 94.60, 'correct_chars' => 738, 'total_chars' => 780, 'created_at' => 'Yesterday'],
        ['user_name' => 'Hammad Khan', 'mode' => 30, 'wpm' => 71, 'accuracy' => 93.40, 'correct_chars' => 178, 'total_chars' => 190, 'created_at' => '2 days ago'],
        ['user_name' => 'Hammad Khan', 'mode' => 60, 'wpm' => 68, 'accuracy' => 92.10, 'correct_chars' => 339, 'total_chars' => 368, 'created_at' => '2 days ago'],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>History - TypeFlow</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">&# ⌨ TypeFlow<span class="logo-dot">.</span></a>
    <div class="d-flex align-items-center gap-3">
      <a class="nav-link" href="index.php">Dashboard</a>
      <a class="nav-link" href="test.php">Take a Test</a>
      <a class="nav-link active" href="history.php">History</a>
      <a class="nav-link" href="leaderboard.php">Leaderboard</a>
      <span class="avatar">HK</span>
      <span class="fw-bold">Hammad Khan</span>
    </div>
  </div>
</nav>
<div class="container py-4">
  <h2 class="fw-bold mb-1">Test History</h2>
  <p class="text-muted">Every test you finish is saved here.</p>
  <div class="d-flex gap-2 mb-3">
    <a href="history.php" class="btn mode-btn <?= $filter === 0 ? 'active' : '' ?>">All</a>
    <a href="history.php?mode=30" class="btn mode-btn <?= $filter === 30 ? 'active' : '' ?>">30s</a>
    <a href="history.php?mode=60" class="btn mode-btn <?= $filter === 60 ? 'active' : '' ?>">60s</a>
    <a href="history.php?mode=120" class="btn mode-btn <?= $filter === 120 ? 'active' : '' ?>">120s</a>
  </div>
  <div class="card p-4">
    <table class="table mb-0">
      <thead><tr><th>Typist</th><th>Mode</th><th>WPM</th><th>Accuracy</th><th>Correct / Total</th><th>When</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td class="fw-bold"><?= htmlspecialchars($r['user_name']) ?></td>
          <td><span class="badge badge-mode"><?= (int)$r['mode'] ?>s</span></td>
          <td class="fw-bold"><?= (int)$r['wpm'] ?></td>
          <td><?= number_format((float)$r['accuracy'], 1) ?>%</td>
          <td class="text-muted"><?= (int)$r['correct_chars'] ?> / <?= (int)$r['total_chars'] ?></td>
          <td class="text-muted"><?= htmlspecialchars($r['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <footer class="text-center mt-5">TypeFlow &middot; Built by Hammad Khan</footer>
</div>
</body>
</html>
