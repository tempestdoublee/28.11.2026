<?php
require 'includes/db.php';
$result = $pdo->query('SELECT * FROM games ORDER BY id');
$games = $result->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Website</title>
    <link rel="stylesheet" href="css/main.css">
</head>

<body>
    <div class="wrapper">
        <?php $currentPage = 'news' ; require __DIR__ . '/includes/header.php'; ?>
        <div class="container_news">
            <h3>Новости</h3>
            <p>Количество игр: <?= count($games)?><p>
            <div class= "games">
                <?php foreach ($games as $game): ?>
                    <div class="block">
                        <img src="<?= htmlspecialchars($game['image'], ENT_QUOTES, 'UTF-8')?>">
                        <span><?= htmlspecialchars($game['name'], ENT_QUOTES, 'UTF-8')?></span>
                        <span><img src="img/fire.avg" alt=""><?=(int)$game['followers']?> Followers</span>
                </div>
                <?php endforeach; ?>
        </div>
    </div>
    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>

</html>