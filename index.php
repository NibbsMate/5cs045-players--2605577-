<?php 
require 'connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['player_name'];
    $age = $_POST['age'];
    $city_id = $_POST['city_id'];

    try {
        $stmt = $pdo->prepare("INSERT INTO exam_players (player_name, age, city_id) VALUES (:name, :age, 
:city_id)");
        $stmt->execute([':name' => $name, ':age' => $age, ':city_id' => $city_id]);
    } catch (Exception $e) {
        die("Error: " . $e->getMessage());
    }
}

$stmt = $pdo->query("SELECT * FROM exam_players");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Player</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Players</h1>

    <?php if ($stmt->rowCount() > 0): ?>
        <div class="players-list">
            <?php foreach ($stmt as $row): ?>
                <p><?php echo htmlspecialchars($row['player_name']); ?> | 
                   <?php echo htmlspecialchars($row['age']); ?> | 
                   ID: <?php echo htmlspecialchars($row['city_id']); ?></p>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No players found.</p>
    <?php endif; ?>

    <form method="POST" action="">
        Player Name:<br>
        <input type="text" name="player_name">
        
        Age:<br>
        <input type="number" name="age">
        
        City ID:<br>
        <input type="number" name="city_id"><br><br>
        
        <button type="submit">Add</button>
    </form>
</body>
</html>