<?php
require 'config.php';
$title = 'Home - CricketHub';
include 'header.php';

// 🔴 Demo live match data (API se later connect kar sakte ho)
$live_scores = [
  ['match' => 'Pakistan vs India', 'score' => 'PAK 245/6 (45.3 ov)'],
  ['match' => 'Australia vs England', 'score' => 'ENG 178/4 (32.1 ov)'],
  ['match' => 'New Zealand vs South Africa', 'score' => 'NZ 210/3 (40.0 ov)']
];

// 🏆 Fetch matches from DB
$stmt = $conn->prepare("SELECT m.*, ta.name as team_a, tb.name as team_b FROM matches m 
LEFT JOIN teams ta ON m.team_a_id=ta.id 
LEFT JOIN teams tb ON m.team_b_id=tb.id 
ORDER BY match_date DESC");
$stmt->execute();
$res = $stmt->get_result();
$matches = $res->fetch_all(MYSQLI_ASSOC);
?>

<!-- 🔥 Live Score Bar Start -->
<style>
  .live-ticker {
    background: linear-gradient(90deg, #b30000, #ff5e00);
    color: #fff;
    font-weight: bold;
    padding: 10px 0;
    overflow: hidden;
    white-space: nowrap;
    position: relative;
  }
  .live-ticker::before {
    content: "🔴 LIVE SCORES: ";
    font-weight: bold;
    margin-right: 20px;
    color: #fff;
  }
  .ticker-content {
    display: inline-block;
    animation: scrollLeft 20s linear infinite;
  }
  @keyframes scrollLeft {
    0% { transform: translateX(100%); }
    100% { transform: translateX(-100%); }
  }
</style>

<div class="live-ticker">
  <div class="ticker-content">
    <?php foreach($live_scores as $live): ?>
      <?= htmlspecialchars($live['match']) ?> — <?= htmlspecialchars($live['score']) ?> &nbsp;&nbsp; | &nbsp;&nbsp;
    <?php endforeach; ?>
  </div>
</div>
<!-- 🔥 Live Score Bar End -->

<!-- 🌟 Hero Banner -->
<section class="hero" style="background: url('https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat; height: 80vh; display: flex; align-items: center; justify-content: center; text-align: center; color: #fff; position: relative;">
  <div class="hero-overlay" style="position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6);"></div>
  <div class="hero-content" style="position:relative; z-index:2;">
    <h1 class="fw-bold display-4">🏏 Welcome to CricketHub</h1>
    <p class="lead">Live Matches • Scores • Players • Updates — All in one place!</p>
    <?php if(isLoggedIn()): ?>
      <a href="dashboard.php" class="btn btn-success btn-lg mt-3">Go to Dashboard</a>
    <?php else: ?>
      <a href="login.php" class="btn btn-light btn-lg mt-3">Login to Get Started</a>
    <?php endif; ?>
  </div>
</section>

<!-- 🏆 Upcoming Matches Section -->
<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary">🏆 Upcoming & Recent Matches</h2>
  </div>

  <div class="row">
    <?php if(count($matches) > 0): ?>
      <?php foreach($matches as $m): ?>
        <div class="col-md-6 col-lg-4 mb-4">
          <div class="card shadow-sm border-0">
            <img src="https://source.unsplash.com/600x300/?cricket,stadium" class="card-img-top" alt="Match Image">
            <div class="card-body">
              <h5 class="card-title text-success"><?= htmlspecialchars($m['title']) ?></h5>
              <p class="card-text">
                <strong><?= htmlspecialchars($m['team_a']) ?></strong> vs 
                <strong><?= htmlspecialchars($m['team_b']) ?></strong><br>
                🗓 <?= htmlspecialchars($m['match_date']) ?><br>
                📍 <?= htmlspecialchars($m['venue']) ?>
              </p>
              <?php if($m['result']): ?>
                <p class="text-success fw-bold">Result: <?= htmlspecialchars($m['result']) ?></p>
              <?php else: ?>
                <p class="text-muted">Match not played yet</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
   <?php else: ?>
  <div class="text-center py-5">
    <img src="https://cdn-icons-png.flaticon.com/512/809/809052.png" 
         alt="No Matches" width="150" class="mb-3 opacity-75">
    <h4 class="fw-bold text-secondary">No Matches Scheduled Yet 🏏</h4>
    <p class="text-muted mb-4">Stay tuned for upcoming cricket events and live matches!</p>

    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="add_match.php" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Add New Match
      </a>
    <?php else: ?>
      <a href="blog.php" class="btn btn-outline-primary">
        <i class="bi bi-newspaper"></i> Read Latest Cricket News
      </a>
    <?php endif; ?>
  </div>
<?php endif; ?>

  </div>
</div>

<!-- 🏅 Step 4: Top Players Section -->
<style>
.top-players {
  background: linear-gradient(135deg, #f8f9fa, #e9f7ef);
  padding: 60px 0;
  text-align: center;
}
.top-players h2 {
  font-weight: bold;
  color: #198754;
  margin-bottom: 40px;
}
.player-card {
  background: #fff;
  border: none;
  border-radius: 15px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  transition: all 0.3s ease-in-out;
}
.player-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 6px 15px rgba(0,0,0,0.2);
}
.player-card img {
  border-radius: 15px 15px 0 0;
  height: 230px;
  object-fit: cover;
}
.player-info {
  padding: 20px;
}
.player-info h5 {
  color: #0d6efd;
  font-weight: bold;
}
.player-info p {
  margin: 5px 0;
  font-size: 0.95rem;
}
</style>

<section class="top-players">
  <div class="container">
    <h2>🌟 Top Cricket Players of the Month</h2>
    <div class="row g-4 justify-content-center">
      <div class="col-md-4">
        <div class="card player-card">
          <img src="https://images.unsplash.com/photo-1627332161538-2f3b7c38a7c2?auto=format&fit=crop&w=800&q=60" alt="Player 1">
          <div class="player-info">
            <h5>Babar Azam</h5>
            <p>🏏 Pakistan</p>
            <p>Runs: 458 • Avg: 76.3</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card player-card">
          <img src="https://images.unsplash.com/photo-1600062972596-cae63b6b3d2a?auto=format&fit=crop&w=800&q=60" alt="Player 2">
          <div class="player-info">
            <h5>Virat Kohli</h5>
            <p>🏏 India</p>
            <p>Runs: 420 • Avg: 70.0</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card player-card">
          <img src="https://images.unsplash.com/photo-1623428186018-bb7d32094f61?auto=format&fit=crop&w=800&q=60" alt="Player 3">
          <div class="player-info">
            <h5>Kane Williamson</h5>
            <p>🏏 New Zealand</p>
            <p>Runs: 398 • Avg: 66.3</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 🏏 Cricket Ads Section -->
<div class="container ads-section my-5">
  <h3 class="fw-bold text-center mb-4 text-success">Sponsored by Top Cricket Brands 🏏</h3>
  <div class="row text-center">
    <div class="col-md-4">
      <img src="https://images.unsplash.com/photo-1587385789094-0b7b77bd97b0?auto=format&fit=crop&w=800&q=60" class="img-fluid rounded shadow-sm mb-3" alt="Cricket Ad 1">
      <p><strong>Gray-Nicolls</strong> — Premium Cricket Gear</p>
    </div>
    <div class="col-md-4">
      <img src="https://images.unsplash.com/photo-1590583312331-9cc81d338fa2?auto=format&fit=crop&w=800&q=60" class="img-fluid rounded shadow-sm mb-3" alt="Cricket Ad 2">
      <p><strong>Kookaburra</strong> — Official Ball Sponsor</p>
    </div>
    <div class="col-md-4">
      <img src="https://images.unsplash.com/photo-1521412644187-c49fa049e84d?auto=format&fit=crop&w=800&q=60" class="img-fluid rounded shadow-sm mb-3" alt="Cricket Ad 3">
      <p><strong>MRF</strong> — Trusted by the Best Players</p>
    </div>
  </div>
</div>

<!-- Footer -->
<?php include 'footer.php'; ?>
