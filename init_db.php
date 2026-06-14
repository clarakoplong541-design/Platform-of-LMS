<?php
// init_db.php
$db_dir = __DIR__ . '/config';
$db_file = $db_dir . '/lms_database.sq3';

if (!is_dir($db_dir)) {
    mkdir($db_dir, 0777, true);
}
if (!is_dir(__DIR__ . '/uploads')) {
    mkdir(__DIR__ . '/uploads', 0777, true);
}

try {
    $pdo = new PDO("sqlite:" . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Table Utilisateurs
    $pdo->exec("CREATE TABLE IF NOT EXISTS utilisateurs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nom TEXT NOT NULL,
        email TEXT UNIQUE NOT NULL,
        mot_de_passe TEXT NOT NULL,
        role TEXT NOT NULL CHECK(role IN ('promoteur', 'enseignant', 'etudiant'))
    );");

    // 2. Table Modules
    $pdo->exec("CREATE TABLE IF NOT EXISTS modules (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        titre TEXT NOT NULL,
        description TEXT
    );");

    // 3. Table Cours
    $pdo->exec("CREATE TABLE IF NOT EXISTS cours (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        module_id INTEGER NOT NULL,
        titre TEXT NOT NULL,
        FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE
    );");

    // 4. Table Leçons
    $pdo->exec("CREATE TABLE IF NOT EXISTS lecons (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        cours_id INTEGER NOT NULL,
        titre TEXT NOT NULL,
        type_contenu TEXT NOT NULL CHECK(type_contenu IN ('pdf', 'video')),
        fichier_url TEXT NOT NULL,
        FOREIGN KEY (cours_id) REFERENCES cours(id) ON DELETE CASCADE
    );");

    // 5. Table Évaluations (Quiz par leçon)
    $pdo->exec("CREATE TABLE IF NOT EXISTS evaluations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        lecon_id INTEGER UNIQUE NOT NULL,
        question TEXT NOT NULL,
        choix_a TEXT NOT NULL,
        choix_b TEXT NOT NULL,
        choix_c TEXT NOT NULL,
        reponse_correcte TEXT NOT NULL CHECK(reponse_correcte IN ('A', 'B', 'C')),
        FOREIGN KEY (lecon_id) REFERENCES lecons(id) ON DELETE CASCADE
    );");

    // 6. Table Progressions (Suivi des étudiants)
    $pdo->exec("CREATE TABLE IF NOT EXISTS progressions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        etudiant_id INTEGER NOT NULL,
        lecon_id INTEGER NOT NULL,
        note INTEGER NOT NULL, -- 100 si validé, 0 si échoué par exemple
        FOREIGN KEY (etudiant_id) REFERENCES utilisateurs(id),
        FOREIGN KEY (lecon_id) REFERENCES lecons(id),
        UNIQUE(etudiant_id, lecon_id)
    );");

    // Insertion des comptes de test si vides
    $check = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
    if ($check == 0) {
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Jean Promoteur', 'admin@lms.com', '123456', 'promoteur']);
        $stmt->execute(['Dr. Sali', 'prof@lms.com', '123456', 'enseignant']);
        $stmt->execute(['Marc Etudiant', 'eleve@lms.com', '123456', 'etudiant']);
    }

    echo "Base de données SQLite initialisée avec succès ! Vous pouvez fermer cette page.";
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>