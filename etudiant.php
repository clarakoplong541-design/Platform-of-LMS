<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'etudiant') { header("Location: index.php"); exit; }
require_once 'config/db.php';

$etudiant_id = $_SESSION['user_id'];

// Charger les leçons disponibles avec les infos du cours et de son évaluation
$query = "SELECT lecons.*, cours.titre AS cours_titre, cours.module_id, modules.titre AS mod_titre, 
          evaluations.question, evaluations.choix_a, evaluations.choix_b, evaluations.choix_c,
          progressions.note
          FROM lecons 
          JOIN cours ON lecons.cours_id = cours.id
          JOIN modules ON cours.module_id = modules.id
          JOIN evaluations ON evaluations.lecon_id = lecons.id
          LEFT JOIN progressions ON progressions.lecon_id = lecons.id AND progressions.etudiant_id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$etudiant_id]);
$lecons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculer le pourcentage global par module pour cet étudiant
$calculProg = $pdo->prepare("
    SELECT module_id, 
    COUNT(lecons.id) as total_lecons,
    SUM(CASE WHEN progressions.note = 100 THEN 1 ELSE 0 END) as lecons_validees
    FROM lecons
    JOIN cours ON lecons.cours_id = cours.id
    LEFT JOIN progressions ON progressions.lecon_id = lecons.id AND progressions.etudiant_id = ?
    GROUP BY module_id
");
$calculProg->execute([$etudiant_id]);
$progs = $calculProg->fetchAll(PDO::FETCH_ASSOC);

$progressions_array = [];
foreach($progs as $p) {
    $progressions_array[$p['module_id']] = ($p['total_lecons'] > 0) ? round(($p['lecons_validees'] / $p['total_lecons']) * 100) : 0;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Étudiant - Vos Formations</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background: #f0f2f5; min-height: 100vh; }
        .sidebar { width: 300px; background: #1a1a2e; color: white; padding: 20px; }
        .main { flex: 1; padding: 40px; }
        .lecon-box { background: white; border-radius: 8px; padding: 25px; margin-bottom: 25px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .progress-container { background: #e0e0e0; border-radius: 10px; height: 15px; width: 100%; margin: 10px 0; overflow: hidden; }
        .progress-bar { background: #2ecc71; height: 100%; transition: width 0.5s ease; width: 0%; }
        .badge-valide { background: #2ecc71; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .quiz-section { background: #f8f9fa; border-left: 4px solid #e67e22; padding: 15px; margin-top: 15px; border-radius: 4px; }
        .btn-check { background: #e67e22; color: white; border: none; padding: 8px 15px; margin-top: 10px; cursor: pointer; border-radius: 4px; }
        .certif-btn { background: #9b59b6; color: white; padding: 10px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px; font-weight: bold;}
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Mon Espace d'Apprentissage</h2><br>
    <p>Étudiant : <?php echo htmlspecialchars($_SESSION['nom']); ?></p><br>
    <hr><br>
    <h3>Vos Certificats :</h3><br>
    <?php foreach($progressions_array as $m_id => $pct): ?>
        <?php if($pct == 100): ?>
            <div style="background:#27ae60; padding:10px; border-radius:5px; margin-bottom:10px;">
                🎉 Module Validé !
                <a href="#" onclick="alert('Certificat généré avec succès ! Bravoir !')" class="certif-btn">Obtenir le Diplôme</a>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
    <br><a href="logout.php" style="color: #e74c3c; text-decoration: none;">Déconnexion</a>
</div>

<div class="main">
    <h1>Mes Leçons & Objectifs</h1><br>

    <?php foreach($lecons as $l): 
        $mod_id = $l['module_id'];
        $current_pct = isset($progressions_array[$mod_id]) ? $progressions_array[$mod_id] : 0;
    ?>
        <div class="lecon-box">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <h2><?php echo htmlspecialchars($l['titre']); ?> <small style="color:#7f8c8d; font-size:14px;">(Cours: <?php echo htmlspecialchars($l['cours_titre']); ?>)</small></h2>
                <?php if($l['note'] == 100): ?>
                    <span class="badge-valide">Leçon Validée !</span>
                <?php endif; ?>
            </div>
            <p style="margin: 10px 0;"><strong>Module :</strong> <?php echo htmlspecialchars($l['mod_titre']); ?></p>
            
            <p>Progression du module : <strong><?php echo $current_pct; ?>%</strong></p>
            <div class="progress-container">
                <div class="progress-bar" style="width: <?php echo $current_pct; ?>%;"></div>
            </div>

            <div style="margin: 20px 0;">
                <?php if($l['type_contenu'] === 'pdf'): ?>
                    <a href="uploads/<?php echo $l['fichier_url']; ?>" target="_blank" style="color:#2980b9; font-weight:bold;">📄 Ouvrir le document PDF de cours</a>
                <?php else: ?>
                    <video width="100%" controls style="max-width:500px; border-radius:6px;">
                        <source src="uploads/<?php echo $l['fichier_url']; ?>" type="video/mp4">
                    </video>
                <?php endif; ?>
            </div>

            <?php if($l['note'] != 100): ?>
                <div class="quiz-section" id="quiz-block-<?php echo $l['id']; ?>">
                    <p><strong>📝 Évaluation Obligatoire :</strong> <?php echo htmlspecialchars($l['question']); ?></p>
                    <form onsubmit="soumettreQuiz(event, <?php echo $l['id']; ?>)">
                        <input type="radio" name="reponse" value="A" required> A) <?php echo htmlspecialchars($l['choix_a']); ?><br>
                        <input type="radio" name="reponse" value="B"> B) <?php echo htmlspecialchars($l['choix_b']); ?><br>
                        <input type="radio" name="reponse" value="C"> C) <?php echo htmlspecialchars($l['choix_c']); ?><br>
                        <button type="submit" class="btn-check">Valider ma réponse</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<script>
function soumettreQuiz(event, leconId) {
    event.preventDefault();
    let form = event.target;
    let reponseChoisie = form.querySelector('input[name="reponse"]:checked').value;

    fetch('api/valider_quiz.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `lecon_id=${leconId}&reponse=${reponseChoisie}`
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            alert("Bonne réponse ! Progression mise à jour. La page va s'actualiser.");
            location.reload(); // On rafraîchit pour recalculer dynamiquement la barre générale et le certificat
        } else {
            alert("Mauvaise réponse... Révisez votre leçon et réessayez !");
        }
    });
}
</script>
</body>
</html>