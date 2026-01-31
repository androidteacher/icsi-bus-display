<?php require 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Bus Display</title>
    <meta http-equiv="refresh" content="5">
    <style>
        body { background-color: black; color: white; font-family: sans-serif; text-align: center; margin-top: 50px; }
        .bus { padding: 20px; margin: 15px auto; width: 50%; font-size: 2em; border-radius: 10px; }
        .green { background-color: green; }
        .red { background-color: red; }
    </style>
</head>
<body>
<?php
$buses = $pdo->query(
    "SELECT * FROM bus_status
     WHERE display_order > 0
     ORDER BY display_order ASC"
)->fetchAll(PDO::FETCH_ASSOC);

if (empty($buses)) {
    // No rows returned – show a big blue message
    echo "<div style='text-align:center;
                      font-size:2rem;
                      font-weight:bold;
                      color:#0066ff;
                      margin:1rem 0;'>
            NO&nbsp;BUSES&nbsp;PRESENT
          </div>";
} else {
    foreach ($buses as $bus) {
        $img = str_replace(' ', '_', $bus['name']) . '.png';
        echo "<div class='bus'
                 style='background:{$bus['color']};
                        display:flex;
                        align-items:center;
                        padding:10px;
                        margin-bottom:8px;
                        border-radius:6px;'>
                <img src='{$img}'
                     alt='{$bus['name']}'
                     style='height:40px; margin-right:10px;' />
                <span style='font-size:1.2rem; font-weight:bold;'>
                    {$bus['name']}
                </span>
              </div>";
    }
}
?>

</body>
</html>

