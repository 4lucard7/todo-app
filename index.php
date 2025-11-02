<?php
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'todolist');
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');


try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8",
        DB_USER,
        DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action === 'new' && isset($_POST['title']) && !empty(trim($_POST['title']))) {
            $title = trim($_POST['title']);
            $stmt = $pdo->prepare("INSERT INTO todo (title, done) VALUES (:title, 0)");
            $stmt->execute(['title' => $title]);
        } elseif ($action === 'delete' && isset($_POST['id'])) {
            $id = (int)$_POST['id'];
            $stmt = $pdo->prepare("DELETE FROM todo WHERE id = :id");
            $stmt->execute(['id' => $id]);
        } elseif ($action === 'toggle' && isset($_POST['id'])) {
            $id = (int)$_POST['id'];
            $stmt = $pdo->prepare("UPDATE todo SET done = 1 - done WHERE id = :id");
            $stmt->execute(['id' => $id]);
        }
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
$stmt = $pdo->query("SELECT * FROM todo ORDER BY created_at DESC");
$taches = $stmt->fetchAll(PDO::FETCH_OBJ);


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List Application</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>

 
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">
                <i class="bi bi-check2-square"></i> Todo List Application
            </span>
        </div>
    </nav>
     <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
        
                
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Ajouter une nouvelle tâche</h5>
                        <form method="post" action="">
                            <div class="input-group">
                               
                                <input type="text" 
                                       name="title" 
                                       class="form-control" 
                                       placeholder="Entrez une nouvelle tâche..." 
                                       required>
                                
                                <button type="submit" 
                                        name="action" 
                                        value="new" 
                                        class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Ajouter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                  <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            Mes tâches 
                            <span class="badge bg-secondary"><?= count($taches) ?></span>
                        </h5>
                        
                        <?php if (empty($taches)): ?>
                            <div class="alert alert-info" role="alert">
                                <i class="bi bi-info-circle"></i> Aucune tâche pour le moment.
                            </div>
                        <?php else: ?>
                            <ul class="list-group">
                                <?php foreach ($taches as $tache): ?>
                                    <!-- IMPORTANT : Classes conditionnelles -->
                                    <li class="list-group-item <?= $tache->done ? 'list-group-item-success' : 'list-group-item-warning' ?>">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="flex-grow-1">
                                                <span style="<?= $tache->done ? 'text-decoration: line-through;' : '' ?>">
                                                    <?= htmlspecialchars($tache->title) ?>
                                                </span>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="bi bi-clock"></i> 
                                                    <?= date('d/m/Y H:i', strtotime($tache->created_at)) ?>
                                                </small>
                                            </div>
</body>
</html>