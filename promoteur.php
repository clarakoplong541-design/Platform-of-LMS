<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'promoteur') { header("Location: index.php"); exit; }
require_once 'config/db.php';

$modules = $pdo->query("SELECT * FROM modules ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Promoteur - Gestion des Modules</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background: #f4f6f9; min-height: 100vh; }
        .sidebar { width: 250px; background: #2c3e50; color: white; padding: 20px; }
        .sidebar h2 { color: #3498db; margin-bottom: 20px; text-align: center; }
        .main { flex: 1; padding: 40px; }
        .header { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .grid { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #2ecc71; color: white; border: none; padding: 12px; width: 100%; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .item { background: #f8f9fa; padding: 15px; border-left: 5px solid #3498db; margin-bottom: 15px; border-radius: 4px; }
    </style>
</head>
<body>
<div class="sidebar">
    <h2>LMS Admin</h2>
    <p>Rôle : Promoteur</p>
    <br><a href="logout.php" style="color: #e74c3c; text-decoration: none;">Déconnexion</a>
</div>
<div class="main">
    <div class="header">
        <h1>Gestion des Modules Éducatifs</h1>
    </div>
    <div class="grid">
        <div class="card">
            <h3>Créer un Module</h3><br>
            <form id="modForm">
                <input type="text" id="titre" placeholder="Nom du module (Ex: Programmation Web)" required>
                <textarea id="desc" placeholder="Description du module..." rows="4" required></textarea>
                <button type="submit">Enregistrer via AJAX</button>
            </form>
        </div>
        <div class="card">
            <h3>Liste des Modules</h3><br>
            <div id="modList">
                <?php foreach($modules as $m): ?>
                    <div class="item">
                        <h4><?php echo htmlspecialchars($m['titre']); ?></h4>
                        <p><?php echo htmlspecialchars($m['description']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('modForm').addEventListener('submit', function(e) {
    e.preventDefault();
    let titre = document.getElementById('titre').value;
    let desc = document.getElementById('desc').value;

    fetch('api/ajouter_module.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `titre=${encodeURIComponent(titre)}&desc=${encodeURIComponent(desc)}`
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            let div = document.createElement('div');
            div.className = 'item';
            div.innerHTML = `<h4>${titre}</h4><p>${desc}</p>`;
            document.getElementById('modList').insertBefore(div, document.getElementById('modList').firstChild);
            document.getElementById('modForm').reset();
        }
    });
});
</script>
</body>
</html>