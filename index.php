<?php
require_once 'config.php';

$stats = ['tests' => 42, 'best' => 87, 'avg_wpm' => 64, 'avg_acc' => 96.0];
$recent = [];
$top = [];

if ($pdo) {
    try {
        $row = $pdo->query("SELECT COUNT(*) AS c, MAX(wpm) AS b, ROUND(AVG(wpm)) AS a, ROUND(AVG(accuracy), 1) AS acc FROM results")->fetch();
        if ($row && $row['c'] > 0) {
            $stats = ['tests' => (int)$row['c'], 'best' => (int)$row['b'], 'avg_wpm' => (int)$row['a'], 'avg_acc' => (float)$row['acc']];
        }
        $recent = $pdo->query("SELECT * FROM results ORDER BY created_at DESC LIMIT 5")->fetchAll();
        $top = $pdo->query("SELECT user_name, MAX(wpm) AS wpm, MAX(accuracy) AS accuracy FROM results GROUP BY user_name ORDER BY wpm DESC LIMIT 5")->fetchAll();
    } catch (PDOException $e) {
        // fall back to sample data below
    }
}

if (empty($recent)) {
    $recent = [
        ['mode' => 60, 'wpm' => 87, 'accuracy' => 97.50, 'created_at' => 'Today'],
        ['mode' => 30, 'wpm' => 82, 'accuracy' => 96.20, 'created_at' => 'Today'],
        ['mode' => 60, 'wpm' => 79, 'accuracy' => 95.80, 'created_at' => 'Yesterday'],
        ['mode' => 120, 'wpm' => 74, 'accuracy' => 94.60, 'created_at' => 'Yesterday'],
        ['mode' => 30, 'wpm' => 71, 'accuracy' => 93.40, 'created_at' => '2 days ago'],
    ];
}
if (empty($top)) {
    $top = [
        ['user_name' => 'Hammad Khan', 'wpm' => 87, 'accuracy' => 97.50],
        ['user_name' => 'Ayesha R.', 'wpm' => 81, 'accuracy' => 95.10],
        ['user_name' => 'Bilal M.', 'wpm' => 76, 'accuracy' => 93.80],
        ['user_name' => 'Sara K.', 'wpm' => 72, 'accuracy' => 94.20],
        ['user_name' => 'Usman A.', 'wpm' => 68, 'accuracy' => 91.50],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TypeFlow - Typing Speed Test</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">&# ⌨ TypeFlow<span class="logo-dot">.</span></a>
    <div class="d-flex align-items-center gap-3">
      <a class="nav-link active" href="index.php">Dashboard</a>
      <a class="nav-link" href="test.php">Take a Test</a>
      <a class="nav-link" href="history.php">History</a>
      <a class="nav-link" href="leaderboard.php">Leaderboard</a>
      <span class="avatar">HK</span>
      <span class="fw-bold">Hammad Khan</span>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="row mb-4">
    <div class="col">
      <h1 class="fw-bold">How fast can you type?</h1>
      <p class="text-muted mb-0">Pick a mode, type the passage, and beat your best WPM. Every test is saved to your history.</p>
    </div>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card stat-card p-3 text-center"><div class="stat-value"><?= $stats['tests'] ?></div><div class="stat-label">Tests Taken</div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3 text-center"><div class="stat-value"><?= $stats['best'] ?></div><div class="stat-label">Best WPM</div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3 text-center"><div class="stat-value"><?= $stats['avg_wpm'] ?></div><div class="stat-label">Average WPM</div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3 text-center"><div class="stat-value"><?= $stats['avg_acc'] ?>%</div><div class="stat-label">Avg Accuracy</div></div></div>
  </div>

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="card p-4 mb-3">
        <h4 class="fw-bold mb-3">Start a new test</h4>
        <p class="text-muted">Choose your time and jump in. The timer starts on your first keystroke.</p>
        <div class="d-flex gap-2 flex-wrap mb-4">
          <a href="test.php?mode=30" class="btn mode-btn">30s</a>
          <a href="test.php?mode=60" class="btn mode-btn active">60s</a>
          <a href="test.php?mode=120" class="btn mode-btn">120s</a>
        </div>
        <a href="test.php?mode=60" class="btn btn-accent">Start Typing &rarr;</a>
        <div class="mt-4">
          <div class="d-flex justify-content-between small text-muted mb-1"><span>Progress to 100 WPM</span><span><?= $stats['best'] ?> / 100</span></div>
          <div class="progress"><div class="progress-bar" style="width: <?= $stats['best'] ?>%"></div></div>
        </div>
      </div>

      <div class="card p-4">
        <h5 class="fw-bold mb-3">Recent Results</h5>
        <table class="table table-borderless mb-0">
          <thead><tr><th>Mode</th><th>WPM</th><th>Accuracy</th><th>When</th></tr></thead>
          <tbody>
          <?php foreach ($recent as $r): ?>
            <tr>
              <td><span class="badge badge-mode"><?= (int)$r['mode'] ?>s</span></td>
              <td class="fw-bold"><?= (int)$r['wpm'] ?></td>
              <td><?= number_format((float)$r['accuracy'], 1) ?>%</td>
              <td class="text-muted"><?= htmlspecialchars($r['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card p-4 mb-3">
        <h5 class="fw-bold mb-3">Top Typists</h5>
        <table class="table table-borderless mb-0">
          <tbody>
          <?php $rank = 1; foreach ($top as $t): ?>
            <tr>
              <td class="rank-<?= $rank ?>">#<?= $rank ?></td>
              <td class="fw-bold"><?= htmlspecialchars($t['user_name']) ?></td>
              <td class="text-end fw-bold"><?= (int)$t['wpm'] ?> WPM</td>
              <td class="text-end text-muted"><?= number_format((float)$t['accuracy'], 1) ?>%</td>
            </tr>
          <?php $rank++; endforeach; ?>
          </tbody>
        </table>
        <a href="leaderboard.php" class="btn btn-outline-light btn-sm mt-3">View full leaderboard</a>
      </div>

      <div class="card p-4">
        <h5 class="fw-bold mb-2">Typing Tip</h5>
        <p class="text-muted mb-0">Accuracy first, speed follows. Slowing down by 5% to cut your errors in half usually raises your real WPM, because every mistake costs you two keystrokes.</p>
      </div>
    </div>
  </div>

  <footer class="text-center mt-5">TypeFlow &middot; Built by Hammad Khan &middot; HTML, CSS, JavaScript, Bootstrap, PHP &amp; MySQL</footer>
</div>
</body>
</html>
