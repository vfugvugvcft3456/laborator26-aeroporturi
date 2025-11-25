<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Aeroporturi GB</title>
    <style>
        .container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .card {
            flex: 1 1 calc(25% - 20px); 
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
            background-color: #f9f9f9;
        }
        .card h3 {
            margin: 0 0 10px;
            font-size: 1.1em;
            color: #333;
        }
        .card p {
            margin: 5px 0;
            font-size: 0.95em;
        }
    </style>
</head>
<body>
    <h1>Aeroporturi din Marea Britanie</h1>
    <div class="container">
        <?php if (!empty($aeroporturi)): ?>
    <?php foreach ($aeroporturi as $aeroport): ?>
        <div class="card">
            <h3><?= htmlspecialchars($aeroport->name) ?></h3>
            <p><strong>City:</strong> <?= htmlspecialchars($aeroport->city) ?></p>
            <p><strong>Region:</strong> <?= htmlspecialchars($aeroport->region) ?></p>
            <p><strong>Country:</strong> <?= htmlspecialchars($aeroport->country) ?></p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Nu există aeroporturi disponibile pentru GB.</p>
<?php endif; ?>

    </div>
</body>
</html>
