<?php
// api/ajouter_module.php
session_start();
require_once '../config/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'promoteur') {
    echo json_encode(['success' => false]); exit;
}

if(isset($_POST['titre'])) {
    $stmt = $pdo->prepare("INSERT INTO modules (titre, description) VALUES (?, ?)");
    $stmt->execute([$_POST['titre'], $_POST['desc']]);
    echo json_encode(['success' => true]);
}
?>