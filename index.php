<?php
// Database connection parameters
define('DB_USER', 'root');
define('DB_PASS', '');   // Laisser vide si pas de mot de passe
define('DB_NAME', 'todolist');
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');

// Tentative de connexion PDO
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";port=" . DB_PORT,
        DB_USER,
        DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connexion réussie à la base de données !";
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    <link rel="stylesheet" href="styles.css"> <!-- Si tu veux ajouter un fichier CSS -->
</head>
<body>

    <header>
        <h1>Ma To-Do List</h1>
        <p>Ajoutez des tâches à accomplir :</p>
    </header>

    <section id="task-list">
        <!-- Liste des tâches à venir ici -->
    </section>

    <section id="add-task">
        <h2>Ajouter une nouvelle tâche</h2>
        <form action="index.php" method="POST">
            <input type="text" name="task" placeholder="Nouvelle tâche" required>
            <button type="submit" name="add_task">Ajouter</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2025 Ma To-Do List</p>
    </footer>

</body>
</html>
