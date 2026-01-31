<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['authenticated'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['password'] ?? '') === 'bus') {
        $_SESSION['authenticated'] = true;
        header("Location: control.php");
        exit;
    } else {
        echo '<form method="POST"><input type="password" name="password" placeholder="Password"><input type="submit" value="Login"></form>';
        exit;
    }
}
require 'db.php';
require 'bus_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_all'])) {
    $pdo->exec("UPDATE bus_status SET display_order = 0");
    header("Location: control.php"); // refresh to reflect changes
    exit;
}

$buses = $pdo->query("SELECT * FROM bus_status ORDER BY display_order ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bus Control</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: auto; }
        .bus-row { display: flex; justify-content: space-between; margin: 10px 0; align-items: center; }
        .bus-name { padding: 10px; border-radius: 5px; cursor: pointer; min-width: 150px; text-align: center; }
        .green { background-color: green; color: white; }
        .red { background-color: red; color: white; }
    </style>
    <script>
    // Pass PHP colors to JS
    const busColors = <?= json_encode($bus_colors) ?>;
    </script>
</head>
<body>
<h2>Bus Control Panel</h2>

<form method="post">
  <button type="submit" name="reset_all" class="btn btn-danger" style="margin-bottom: 20px;">
    Reset All
  </button>
</form>

<div id="busList">
    <?php foreach ($buses as $bus): ?>
        <div class="bus-row" data-name="<?= $bus['name'] ?>">
            <div class="bus-name" style="background-color: <?= $bus['color'] ?>;" onclick="toggleColor(this)">
                <img src="<?= str_replace(' ', '_', $bus['name']) ?>.png" alt="<?= $bus['name'] ?>" style="height: 30px; vertical-align: middle; margin-right: 10px;">
                <span style="color: white; font-weight: bold; text-shadow: 1px 1px 2px black;"><?= $bus['name'] ?></span>
            </div>
            <select onchange="updateOrderSelect(this)">
<?php
$currentPos = $bus['display_order'];
?>
<option value="0" <?= $currentPos == 0 ? 'selected' : '' ?>>None</option>
<?php for ($i = 1; $i <= 7; $i++): ?>
    <option value="<?= $i ?>" <?= $currentPos == $i ? 'selected' : '' ?>><?= $i ?></option>
<?php endfor; ?>

            </select>
        </div>
    <?php endforeach; ?>
</div>

<style>
    body {
        font-family: sans-serif;
        max-width: 600px;
        margin: auto;
        padding: 20px;
        background-color: #f4f4f4;
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 1.8em;
    }

    .bus-row {
        display: flex;
        flex-direction: column;
        align-items: center;
        background-color: white;
        border-radius: 10px;
        padding: 15px;
        margin: 15px 0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .bus-name {
        padding: 12px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1.5em;
        width: 100%;
        text-align: center;
        margin-bottom: 10px;
    }

    .green { background-color: green; color: white; }
    .red { background-color: red; color: white; }

    select {
        font-size: 1.2em;
        padding: 8px 12px;
        width: 100%;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    @media (min-width: 480px) {
        .bus-row {
            flex-direction: row;
            justify-content: space-between;
        }

        .bus-name {
            width: 60%;
            margin-bottom: 0;
        }

        select {
            width: 35%;
        }
    }
</style>
<script>
function toggleColor(el) {
    const row = el.closest('.bus-row');
    const name = row.dataset.name;
    const currentColor = el.style.backgroundColor;
    
    // Normalize color comparison
    const isRed = (c) => c === 'red' || c === 'rgb(255, 0, 0)' || c === '#ff0000';
    
    const schoolColor = busColors[name];
    let targetColor = 'red';

    if (isRed(currentColor)) {
        targetColor = schoolColor;
    } else {
        targetColor = 'red';
    }

    fetch('update_color.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `name=${encodeURIComponent(name)}&color=${encodeURIComponent(targetColor)}`
    }).then(() => location.reload());
}

function updateOrderSelect(el) {
    const row = el.closest('.bus-row');
    const name = row.dataset.name;
    const order = el.value;

    fetch('update_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify([{ name, order }])
    }).then(() => location.reload());
}
</script>

</body>
</html>
