<?php
require_once 'config.php';
$rows = [];
if ($pdo) {
    try {
        $rows = $pdo->query("SELECT user_name, MAX(wpm) AS wpm, MAX(accuracy) AS accuracy, COUNT(*) AS tests FROM results GROUP BY user_name ORDER BY wpm DESC LIMIT 10")->fetchAll();
    } catch (PDOException $e) { }
}
if (empty($rows)) {
    $rows = [
        ['user_name' => 'Hammad Khan', 'wpm' => 87, 'accuracy' => 97.50, 'tests' => 42],
        ['user_name' => 'Ayesha R.', 'wpm' => 81, 'accuracy' => 95.10, 'tests' => 31],
        ['user_name' => 'Bilal M.', 'wpm' => 76, 'accuracy' => 93.80, 'tests' => 27],
        ['user_name' => 'Sara K.', 'wpm' => 72, 'accuracy' => 94.20, 'tests' => 19],
        ['user_name' => 'Usman A.', 'wpm' => 68, 'accuracy' => 91.50, 'tests' => 15],
        ['user_name' => 'Fatima Z.', 'wpm' => 64, 'accuracy' => 92.70, 'tests' => 12],
        ['user_name' => 'Ali H.', 'wpm' => 59, 'accuracy' => 90.40, 'tests' => 9],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Leaderboard - TypeFlow</title>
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
      <a class="nav-link" href="history.php">History</a>
      <a class="nav-link active" href="leaderboard.php">Leaderboard</a>
      <span class="avatar">HK</span>
      <span class="fw-bold">Hammad Khan</span>
    </div>
  </div>
</nav>
<div class="container py-4" style="max-width: 800px;">
  <h2 class="fw-bold mb-1">Leaderboard</h2>
  <p class="text-muted">Top 10 fastest typists by best WPM.</p>
  <div class="card p-4">
    <table class="table mb-0">
      <thead><tr><th>Rank</th><th>Typist</th><th>Best WPM</th><th>Accuracy</th><th>Tests</th></tr></thead>
      <tbody>
      <?php $rank = 1; foreach ($rows as $r): ?>
        <tr>
          <td class="rank-<?= $rank ?>">#<?= $rank ?></td>
          <td class="fw-bold"><?= htmlspecialchars($r['user_name']) ?><?= $r['user_name'] === 'Hammad Khan' ? ' <span class="badge badge-mode">you</span>' : '' ?></td>
          <td class="fw-bold"><?= (int)$r['wpm'] ?> WPM</td>
          <td><?= number_format((float)$r['accuracy'], 1) ?>%</td>
          <td class="text-muted"><?= (int)$r['tests'] ?></td>
        </tr>
      <?php $rank++; endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="text-center mt-4">
    <a href="test.php?mode=60" class="btn btn-accent">Beat Your Best &rarr;</a>
  </div>
  <footer class="text-center mt-5">TypeFlow &middot; Built by Hammad Khan</footer>
</div>
</body>
</html>
