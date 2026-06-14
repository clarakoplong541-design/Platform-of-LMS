<?php
session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: " . $_SESSION['role'] . ".php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - LMS Créatif</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); height: 100vh; display: flex; justify-content: center; align-items: center; }
        .register-card { background: white; padding: 35px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); width: 100%; max-width: 450px; text-align: center; }
        h2 { margin-bottom: 15px; color: #333; }
        .input-group { margin-bottom: 15px; text-align: left; }
        .input-group label { display: block; margin-bottom: 5px; color: #666; font-size: 14px; }
        .input-group input, .input-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 15px; outline: none; }
        .input-group input:focus, .input-group select:focus { border-color: #1e3c72; }
        .btn { width: 100%; padding: 12px; background: #2ecc71; border: none; color: white; font-size: 16px; border-radius: 6px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        .btn:hover { background: #27ae60; }
        .error { color: #e53e3e; background: #fed7d7; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; }
        .success { color: #27ae60; background: #d4edda; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; }
        .link { margin-top: 15px; display: block; color: #1e3c72; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
<div class="register-card">
    <h2>Créer un compte</h2>
    
    <?php if(isset($_GET['error']) && $_GET['error'] == 'email_exists'): ?>
        <div class="error">Cette adresse email est déjà utilisée.</div>
    <?php endif; ?>
    
    <?php if(isset($_GET['success'])): ?>
        <div class="success">Inscription réussie ! Vous pouvez maintenant vous connecter.</div>
    <?php endif; ?>

    <form action="inscription_process.php" method="POST">
        <div class="input-group">
            <label>Nom complet</label>
            <input type="text" name="nom" required placeholder="Ex: Paul Mba">
        </div>
        <div class="input-group">
            <label>Adresse Email (ex: votre adresse gmail)</label>
            <input type="email" name="email" required placeholder="Ex: monadresse@gmail.com">
        </div>
        <div class="input-group">
            <label>Mot de passe</label>
            <input type="password" name="password" required placeholder="••••••••">
        </div>
        <div class="input-group">
            <label>Vous êtes ?</label>
            <select name="role" required>
                <option value="etudiant">Étudiant (pour suivre des cours)</option>
                <option value="enseignant">Enseignant (pour dispenser des cours)</option>
            </select>
        </div>
        <button type="submit" class="btn">S'inscrire</button>
    </form>
    
    <a href="index.php" class="link">Déjà inscrit ? Se connecter</a>
</div>
</body>
</html>