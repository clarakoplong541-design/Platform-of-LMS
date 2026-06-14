<?php
// inscription_process.php
session_start();
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // 1. Vérifier si l'email existe déjà dans la base SQLite
    $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE email = ?");
    $stmtCheck->execute([$email]);
    $emailExists = $stmtCheck->fetchColumn();

    if ($emailExists > 0) {
        // Redirection avec erreur si l'email existe déjà
        header("Location: inscription.php?error=email_exists");
        exit;
    } else {
        // 2. Insérer le nouvel utilisateur
        // Note : On garde le mot de passe en clair pour tes tests comme demandé au début, 
        // mais en production on utiliserait password_hash()
        $stmtInsert = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)");
        
        try {
            $stmtInsert->execute([$nom, $email, $password, $role]);
            // Redirection vers la page d'inscription avec un message de succès
            header("Location: inscription.php?success=1");
            exit;
        } catch (PDOException $e) {
            die("Erreur lors de l'inscription : " . $e->getMessage());
        }
    }
} else {
    header("Location: inscription.php");
    exit;
}
?>