<?php
// --- Database Connection ---
$servername = "localhost";
$username = "root";   // change if needed
$password = "";       // change if needed
$dbname = "lost_found_db";  // your database name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// --- Fetch Lost and Found Items ---
$lostItems = [];
$foundItems = [];

$lostQuery = "SELECT * FROM lost_items";
$foundQuery = "SELECT * FROM found_items";

$lostResult = $conn->query($lostQuery);
$foundResult = $conn->query($foundQuery);

if ($lostResult && $lostResult->num_rows > 0) {
  while ($row = $lostResult->fetch_assoc()) {
    $lostItems[$row['id']] = $row;
  }
}

if ($foundResult && $foundResult->num_rows > 0) {
  while ($row = $foundResult->fetch_assoc()) {
    $foundItems[] = $row;
  }
}

// --- Match Lost and Found by matchId ---
$matches = [];
foreach ($foundItems as $found) {
  $matchId = strtoupper(trim($found['matchId'] ?? ''));
  if ($matchId && isset($lostItems[$matchId])) {
    $matches[] = [
      'lost' => $lostItems[$matchId],
      'found' => $found
    ];
  }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Matched Items</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
  body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#eef9f1,#f7fff9);margin:0;padding:30px}
  h1{text-align:center;color:#0b8043;margin:0 0 20px}
  .grid{display:grid;grid-template-columns:repeat(2,1fr);gap:24px;max-width:1100px;margin:0 auto}
  @media(max-width:800px){.grid{grid-template-columns:1fr}}
  .pair{display:flex;gap:12px;align-items:stretch;background:#fff;border-radius:12px;padding:12px;box-shadow:0 8px 30px rgba(0,0,0,.06)}
  .box{flex:1;background:#fafafa;border-radius:10px;padding:10px;text-align:center}
  .box img{width:100%;height:180px;object-fit:cover;border-radius:8px}
  .meta{font-size:13px;color:#333;margin-top:8px}
  .no{max-width:700px;margin:40px auto;text-align:center;color:#666}
</style>
</head>
<body>
<h1>Matched Lost & Found</h1>

<div class="grid">
<?php if (empty($matches)): ?>
  <p class="no">No matches yet.</p>
<?php else: ?>
  <?php foreach ($matches as $pair): ?>
    <div class="pair">
      <div class="box">
        <h3 style="margin:6px 0 0;color:#0b8043">Lost Item</h3>
        <?php if (!empty($pair['lost']['image'])): ?>
          <img src="<?= htmlspecialchars($pair['lost']['image']) ?>" alt="lost">
        <?php endif; ?>
        <div class="meta"><strong>ID:</strong> <?= htmlspecialchars($pair['lost']['id']) ?></div>
        <div class="meta"><strong>Name:</strong> <?= htmlspecialchars($pair['lost']['itemName']) ?></div>
        <div class="meta"><strong>Location:</strong> <?= htmlspecialchars($pair['lost']['location']) ?></div>
      </div>

      <div class="box">
        <h3 style="margin:6px 0 0;color:#0b8043">Found Item</h3>
        <?php if (!empty($pair['found']['image'])): ?>
          <img src="<?= htmlspecialchars($pair['found']['image']) ?>" alt="found">
        <?php endif; ?>
        <div class="meta"><strong>Found ID:</strong> <?= htmlspecialchars($pair['found']['id']) ?></div>
        <div class="meta"><strong>Match ID:</strong> <?= htmlspecialchars($pair['found']['matchId']) ?></div>
        <div class="meta"><strong>Found at:</strong> <?= htmlspecialchars($pair['found']['location']) ?></div>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>
</div>
</body>
</html>
