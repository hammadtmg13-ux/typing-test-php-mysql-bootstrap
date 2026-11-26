<?php
$mode = isset($_GET['mode']) ? (int)$_GET['mode'] : 60;
if (!in_array($mode, [30, 60, 120])) $mode = 60;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Take a Test - TypeFlow</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">&# ⌨ TypeFlow<span class="logo-dot">.</span></a>
    <div class="d-flex align-items-center gap-3">
      <a class="nav-link" href="index.php">Dashboard</a>
      <a class="nav-link active" href="test.php">Take a Test</a>
      <a class="nav-link" href="history.php">History</a>
      <a class="nav-link" href="leaderboard.php">Leaderboard</a>
      <span class="avatar">HK</span>
      <span class="fw-bold">Hammad Khan</span>
    </div>
  </div>
</nav>

<div class="container py-4" style="max-width: 900px;">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
    <div>
      <h2 class="fw-bold mb-0">Typing Test</h2>
      <p class="text-muted mb-0" id="passageTitle">Passage: The Programmer</p>
    </div>
    <div class="d-flex gap-2">
      <a href="test.php?mode=30" class="btn mode-btn <?= $mode === 30 ? 'active' : '' ?>">30s</a>
      <a href="test.php?mode=60" class="btn mode-btn <?= $mode === 60 ? 'active' : '' ?>">60s</a>
      <a href="test.php?mode=120" class="btn mode-btn <?= $mode === 120 ? 'active' : '' ?>">120s</a>
    </div>
  </div>

  <div class="card p-3 mb-3">
    <div class="row text-center">
      <div class="col-4 live-stat"><div class="value" id="liveWpm">0</div><div class="label">WPM</div></div>
      <div class="col-4 live-stat"><div class="value" id="liveAcc">100%</div><div class="label">Accuracy</div></div>
      <div class="col-4"><div class="timer-ring" id="timer"><?= $mode ?>s</div><div class="label text-muted small fw-bold">TIME LEFT</div></div>
    </div>
  </div>

  <div class="passage-box" id="passageBox" tabindex="0"></div>
  <input type="hidden" id="modeInput" value="<?= $mode ?>">

  <div class="d-flex gap-2 mt-3">
    <button class="btn btn-accent" id="restartBtn">Restart Test</button>
    <button class="btn btn-outline-light" id="newPassageBtn">New Passage</button>
    <a href="index.php" class="btn btn-outline-light">Back to Dashboard</a>
  </div>
  <p class="text-muted mt-3 small">Click the passage and start typing. The timer starts on your first keystroke. Backspace is allowed.</p>

  <div class="card p-4 mt-4 d-none" id="resultCard">
    <div class="text-center">
      <h4 class="fw-bold text-muted">Your Result</h4>
      <div class="result-wpm"><span id="finalWpm">0</span> <small class="fs-4">WPM</small></div>
      <div class="row mt-3">
        <div class="col-4 live-stat"><div class="value" id="finalAcc">0%</div><div class="label">Accuracy</div></div>
        <div class="col-4 live-stat"><div class="value" id="finalCorrect">0</div><div class="label">Correct Chars</div></div>
        <div class="col-4 live-stat"><div class="value" id="finalTotal">0</div><div class="label">Total Chars</div></div>
      </div>
      <p class="text-muted mt-3 mb-0" id="saveMsg">Result saved to your history.</p>
      <div class="d-flex gap-2 justify-content-center mt-3">
        <button class="btn btn-accent" id="againBtn">Try Again</button>
        <a href="history.php" class="btn btn-outline-light">View History</a>
      </div>
    </div>
  </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
