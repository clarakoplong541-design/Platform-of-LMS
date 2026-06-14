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
    <title>Connexion - LMS Créatif</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); height: 100vh; display: flex; justify-content: center; align-items: center; }
        .login-card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); width: 100%; max-width: 400px; text-align: center; }
        h2 { margin-bottom: 20px; color: #333; }
        .input-group { margin-bottom: 20px; text-align: left; }
        .input-group label { display: block; margin-bottom: 5px; color: #666; font-size: 14px; }
        .input-group input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px; outline: none; }
        .input-group input:focus { border-color: #1e3c72; }
        .btn { width: 100%; padding: 12px; background: #1e3c72; border: none; color: white; font-size: 16px; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .btn:hover { background: #2a5298; }
        .error { color: #e53e3e; background: #fed7d7; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; }
    </style>
</head>
<body>
<div class="login-card">
    <h2>Connexion LMS</h2>
    <?php if(isset($_GET['error'])): ?>
        <div class="error">Identifiants incorrects.</div>
    <?php endif; ?>
    <form action="login_process.php" method="POST">
        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" required placeholder="Ex: eleve@lms.com">
        </div>
        <div class="input-group">
            <label>Mot de passe</label>
            <input type="password" name="password" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn">Se connecter</button>
    </form>
    <a href="inscription.php" style="margin-top: 15px; display: block; color: #1e3c72; text-decoration: none; font-size: 14px;">Pas encore de compte ? S'inscrire</a>
</div>
</body>
</html>