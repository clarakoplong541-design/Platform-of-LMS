<?php
// api/ajouter_cours.php
session_start();
require_once '../config/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'enseignant') { die("Accès refusé"); }

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if($_POST['action'] === 'creer_cours') {
        $stmt = $pdo->prepare("INSERT INTO cours (module_id, titre) VALUES (?, ?)");
        $stmt->execute([$_POST['module_id'], $_POST['titre_cours']]);
        header("Location: ../enseignant.php?success=1");
        exit;
    }

    if($_POST['action'] === 'ajouter_lecon') {
        $titre_lecon = $_POST['titre_lecon'];
        $cours_id = $_POST['cours_id'];
        $type_contenu = $_POST['type_contenu'];

        // Gestion du fichier uploadé
        $file_name = time() . '_' . $_FILES['fichier']['name'];
        $target_path = '../uploads/' . $file_name;

        if(move_uploaded_file($_FILES['fichier']['tmp_name'], $target_path)) {
            // Insérer la leçon
            $stmt = $pdo->prepare("INSERT INTO lecons (cours_id, titre, type_contenu, fichier_url) VALUES (?, ?, ?, ?)");
            $stmt->execute([$cours_id, $titre_lecon, $type_contenu, $file_name]);
            $lecon_id = $pdo->lastInsertId();

            // Insérer l'évaluation correspondante
            $stmtQuiz = $pdo->prepare("INSERT INTO evaluations (lecon_id, question, choix_a, choix_b, choix_c, reponse_correcte) VALUES (?, ?, ?, ?, ?, ?)");
            $stmtQuiz->execute([$lecon_id, $_POST['question'], $_POST['choix_a'], $_POST['choix_b'], $_POST['choix_c'], $_POST['reponse_correcte']]);

            header("Location: ../enseignant.php?success=2");
            exit;
        }
    }
}
?>