<?php
// api/valider_quiz.php
session_start();
require_once '../config/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'etudiant') { exit; }

$etudiant_id = $_SESSION['user_id'];
$lecon_id = $_POST['lecon_id'];
$reponse_etudiant = $_POST['reponse'];

// Vérifier la bonne réponse
$stmt = $pdo->prepare("SELECT reponse_correcte FROM evaluations WHERE lecon_id = ?");
$stmt->execute([$lecon_id]);
$vrai_choix = $stmt->fetchColumn();

if($reponse_etudiant === $vrai_choix) {
    // Insérer ou mettre à jour la progression à 100% pour cette leçon
    $stmtInsert = $pdo->prepare("INSERT OR REPLACE INTO progressions (etudiant_id, lecon_id, note) VALUES (?, ?, 100)");
    $stmtInsert->execute([$etudiant_id, $lecon_id]);
    
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>