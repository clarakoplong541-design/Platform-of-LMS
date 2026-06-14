<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'enseignant') { header("Location: index.php"); exit; }
require_once 'config/db.php';

// 1. Récupérer les modules
$reqModules = $pdo->query("SELECT * FROM modules");
$modules = $reqModules->fetchAll(PDO::FETCH_ASSOC);

// 2. Récupérer les cours avec le titre du module
$reqCours = $pdo->query("SELECT cours.id, cours.titre, modules.titre AS mod_titre FROM cours JOIN modules ON cours.module_id = modules.id");
$cours = $reqCours->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Enseignant - Espace de Cours</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background: #f4f6f9; min-height: 100vh; }
        .sidebar { width: 250px; background: #34495e; color: white; padding: 20px; }
        .main { flex: 1; padding: 40px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        input, select, textarea { width: 100%; padding: 10px; margin-bottom: 12px; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #3498db; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    </style>
</head>
<body>
<div class="sidebar">
    <h2>Espace Enseignant</h2>
    <p>Ajoutez vos contenus</p><br>
    <a href="logout.php" style="color: #e74c3c; text-decoration: none;">Déconnexion</a>
</div>
<div class="main">
    <h1>Tableau de bord Enseignant</h1><br>

    <div class="grid">
        <div class="card">
            <h3>1. Ajouter un Cours dans un Module</h3><br>
            <form action="api/ajouter_cours.php" method="POST">
                <input type="hidden" name="action" value="creer_cours">
                <label>Sélectionner le Module :</label>
                <select name="module_id">
                    <?php foreach($modules as $m): ?>
                        <option value="<?php echo $m['id']; ?>"><?php echo htmlspecialchars($m['titre']); ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="titre_cours" placeholder="Titre du cours (Ex: Les variables en JS)" required>
                <button type="submit">Créer le cours</button>
            </form>
        </div>

        <div class="card">
            <h3>2. Ajouter une Leçon & son Évaluation</h3><br>
            <form action="api/ajouter_cours.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="ajouter_lecon">
                <label>Associer au Cours :</label>
                <select name="cours_id">
                    <?php foreach($cours as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['titre'] . " [".$c['mod_titre']."]"); ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="titre_lecon" placeholder="Titre de la leçon" required>
                
                <label>Type de support :</label>
                <select name="type_contenu">
                    <option value="pdf">Document PDF</option>
                    <option value="video">Vidéo (MP4)</option>
                </select>
                
                <input type="file" name="fichier" required>

                <hr style="margin: 15px 0;"><p><strong>Évaluation de la leçon (Quiz Unique) :</strong></p><br>
                <input type="text" name="question" placeholder="Question du quiz" required>
                <input type="text" name="choix_a" placeholder="Option A" required>
                <input type="text" name="choix_b" placeholder="Option B" required>
                <input type="text" name="choix_c" placeholder="Option C" required>
                <label>Bonne réponse :</label>
                <select name="reponse_correcte">
                    <option value="A">Option A</option>
                    <option value="B">Option B</option>
                    <option value="C">Option C</option>
                </select>

                <button type="submit" style="background:#2ecc71;">Publier le pack Leçon + Quiz</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>