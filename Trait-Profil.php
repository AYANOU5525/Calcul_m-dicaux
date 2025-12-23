<?php
session_start();
require 'db.php'; // Inclure le fichier de connexion à la base de données

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Traitement du formulaire si soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $age = $_POST['age'];
    $sex = $_POST['sex'];
    $country = $_POST['country'];
    $email = $_POST['email'];
    $photo = $_POST['photo'];
    
    // Vérifier si un profil existe déjà pour cet utilisateur
    $check = $pdo->prepare("SELECT * FROM profiles WHERE user_id = ?");
    $check->execute([$user_id]);
    
    if ($check->fetch()) {
        // Mise à jour du profil existant
        $stmt = $pdo->prepare("UPDATE profiles SET full_name = ?, username = ?, age = ?, sex = ?, country = ?, email = ?, photo = ? WHERE user_id = ?");
        if ($stmt->execute([$full_name, $username, $age, $sex, $country, $email, $photo, $user_id])) {
            $_SESSION['success'] = "Profil mis à jour avec succès!";
            header("Location: profile.php");
            exit();
        } else {
            $_SESSION['error'] = "Erreur lors de la mise à jour du profil.";
        }
    } else {
        // Création d'un nouveau profil
        $stmt = $pdo->prepare("INSERT INTO profiles (user_id, full_name, username, age, sex, country, email, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$user_id, $full_name, $username, $age, $sex, $country, $email, $photo])) {
            $_SESSION['success'] = "Profil créé avec succès!";
            header("Location: profile.php");
            exit();
        } else {
            $_SESSION['error'] = "Erreur lors de la création du profil.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <title>Créer un Profil</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        
        .profile-container {
            width: 100%;
            max-width: 600px;
            perspective: 1000px;
        }
        
        .profile-box {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 40px;
            transform-style: preserve-3d;
            transition: transform 0.6s, box-shadow 0.6s;
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .profile-box:hover {
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.25);
        }
        
        h2 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 600;
            font-size: 28px;
            position: relative;
        }
        
        h2:after {
            content: '';
            position: absolute;
            width: 60px;
            height: 4px;
            background: linear-gradient(to right, #667eea, #764ba2);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }
        
        form {
            display: flex;
            flex-direction: column;
        }
        
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }
        
        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #555;
        }
        
        input, select {
            width: 100%;
            padding: 15px;
            border: none;
            background-color: #f5f5f5;
            border-radius: 8px;
            font-size: 15px;
            color: #333;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }
        
        input:focus, select:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.5);
            background-color: #fff;
        }
        
        input::placeholder, select::placeholder {
            color: #999;
            font-weight: 300;
        }
        
        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23333' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 15px;
        }
        
        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }
        
        button {
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            font-family: 'Poppins', sans-serif;
            width: 100%;
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(102, 126, 234, 0.6);
        }
        
        button:active {
            transform: translateY(1px);
        }
        
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .back-link:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        
        .error-message {
            background-color: rgba(244, 67, 54, 0.1);
            color: #f44336;
            padding: 12px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 14px;
            text-align: center;
            border-left: 4px solid #f44336;
        }
        
        .success-message {
            background-color: rgba(76, 175, 80, 0.1);
            color: #4CAF50;
            padding: 12px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 14px;
            text-align: center;
            border-left: 4px solid #4CAF50;
        }
        
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }
        
        .form-col {
            flex: 1 0 50%;
            padding: 0 10px;
        }
        
        @media (max-width: 768px) {
            .form-col {
                flex: 1 0 100%;
            }
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-box">
            <h2>Créer un Profil</h2>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="error-message"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <form action="trait-profil.php" method="POST">
                <div class="form-row">
                    <div class="form-col">
                        <div class="input-group">
                            <label for="full_name">Nom complet</label>
                            <input type="text" id="full_name" name="full_name" placeholder="Votre nom complet" required>
                        </div>
                    </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="input-group">
                            <label for="age">Âge</label>
                            <input type="number" id="age" name="age" placeholder="Votre âge" min="1" max="120" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="input-group">
                            <label for="sex">Sexe</label>
                            <select id="sex" name="sex" required>
                                <option value="">Sélectionnez votre sexe</option>
                                <option value="Homme">Homme</option>
                                <option value="Femme">Femme</option>
                                <option value="Autre">Autre</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="input-group">
                    <label for="country">Pays</label>
                    <input type="text" id="country" name="country" placeholder="Votre pays" required>
                </div>
                
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Votre adresse email" required>
                </div>
                
                <button type="submit">Enregistrer le Profil</button>
            </form>
            
            <a href="profile.php" class="back-link">← Retour au profil</a>
        </div>
    </div>
</body>
</html>