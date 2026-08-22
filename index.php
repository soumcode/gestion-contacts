<?php
    require 'config.php';
    $stmt = $pdo->query("SELECT * FROM contacts ORDER BY nom ASC");
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Carnet contact</h1>
    
    <a href="ajouter.php">Ajouter</a>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Telephone</th>
            <th>Email</th>
            <th>Ajouter le</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($contacts as $contact): ?>
        <tr>
            <td><?= htmlspecialchars($contact['nom']) ?></td>
            <td><?= htmlspecialchars($contact['prenom']) ?></td>
            <td><?= htmlspecialchars($contact['telephone']) ?></td>
            <td><?= htmlspecialchars($contact['email']) ?></td>
            <td><?= htmlspecialchars($contact['date_ajout']) ?></td>
            <td><?= $contact['nom'] ?></td>
            <td>
                <a href="modifier.php?id=<?= $contact['id'] ?>">Modifier</a>
                <a href="supprimer.php?id=<?= $contact['id'] ?>" onclick="return confirm('Supprimer ce contact ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>