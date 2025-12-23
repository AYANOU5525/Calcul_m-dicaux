<?php
session_start();
require 'DB.php';
header('Content-Type: text/html; charset=utf-8');
// Fonction pour calculer la prochaine menstruation (copiée depuis Menstruation.php)
function calculerProchaineMenstruation($date_debut, $cycle) {
    if (!$date_debut || !$cycle) return null;
    $date = new DateTime($date_debut);
    $date->modify("+{$cycle} days");
    return $date->format('Y-m-d');
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Suivi Santé</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e9e6f7 100%);
            color: #333;
            position: relative;
        }
        .background-waves {
            display: none;
        }
        .site-header {
            width: 100%;
            background: #fff;
            box-shadow: 0 2px 8px rgba(102,126,234,0.07);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 40px 22px 40px;
            min-height: 70px;
            margin-bottom: 40px;
        }
        .site-title {
            font-size: 2.1rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: #4a5568;
        }
        .header-actions a {
            margin-left: 18px;
            color: #667eea;
            background: #f3f0fa;
            border-radius: 50%;
            padding: 10px;
            display: inline-flex;
            align-items: center;
            transition: background 0.2s, color 0.2s;
        }
        .header-actions a:hover {
            background: #e0e7ff;
            color: #5a4ca2;
        }
        .site-slogan {
            text-align: center;
            font-size: 1.15rem;
            color: #4a5568;
            margin: 18px 0 36px 0;
            font-weight: 400;
            opacity: 0.92;
        }
        .calculs-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 32px;
            max-width: 1200px;
            margin: 0 auto 40px auto;
            z-index: 2;
            position: relative;
        }
        @media (max-width: 1100px) {
            .calculs-row { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 700px) {
            .calculs-row { grid-template-columns: 1fr; }
        }
        .calcul-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 6px 32px rgba(102,126,234,0.10);
            padding: 36px 24px 28px 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: box-shadow 0.18s, transform 0.18s;
            margin-bottom: 0;
            animation: fadeIn 0.7s cubic-bezier(.23,1.01,.32,1) both;
        }
        .calcul-card:hover {
            box-shadow: 0 12px 36px rgba(118,75,162,0.13);
            transform: translateY(-2px) scale(1.01);
        }
        .calcul-card-blue { border-top: 6px solid #667eea; }
        .calcul-card-pink { border-top: 6px solid #f472b6; }
        .calcul-card-green { border-top: 6px solid #34d399; }
        .calcul-card-orange { border-top: 6px solid #fbbf24; }
        .calcul-card-violet { border-top: 6px solid #a18cd1; }
        .calcul-card-blue .calcul-icon-bg { background: linear-gradient(135deg, #667eea 60%, #a18cd1 100%); }
        .calcul-card-pink .calcul-icon-bg { background: linear-gradient(135deg, #f472b6 60%, #fbc2eb 100%); }
        .calcul-card-green .calcul-icon-bg { background: linear-gradient(135deg, #34d399 60%, #bbf7d0 100%); }
        .calcul-card-orange .calcul-icon-bg { background: linear-gradient(135deg, #fbbf24 60%, #fde68a 100%); }
        .calcul-card-violet .calcul-icon-bg { background: linear-gradient(135deg, #a18cd1 60%, #fbc2eb 100%); }
        .calcul-icon-bg {
            background: linear-gradient(135deg, #667eea 60%, #a18cd1 100%);
            border-radius: 50%;
            width: 68px; height: 68px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 20px;
            box-shadow: 0 2px 12px rgba(102,126,234,0.18);
        }
        .calcul-title {
            font-size: 1.18rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: #4a5568;
            text-align: center;
            letter-spacing: 0.5px;
        }
        .calcul-title::before {
            content: '✨';
            font-size: 1.3em;
            margin-right: 6px;
            animation: wiggle 2.5s infinite;
        }
        @keyframes wiggle {
            0%,100% { transform: rotate(-8deg); }
            20% { transform: rotate(8deg); }
            40% { transform: rotate(-8deg); }
            60% { transform: rotate(8deg); }
            80% { transform: rotate(-8deg); }
        }
        .calcul-desc {
            font-size: 0.98rem;
            color: #555;
            text-align: center;
            margin-bottom: 18px;
        }
        .btn-glow {
            background: #667eea;
            color: #fff;
            border: none;
            padding: 12px 32px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: background 0.18s, transform 0.18s, box-shadow 0.18s;
            box-shadow: 0 4px 15px rgba(102,126,234,0.10);
            text-decoration: none;
            display: block;
            margin: 0 auto;
        }
        .btn-glow:hover {
            background: #4a5568;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(102,126,234,0.18);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px);}
            to { opacity: 1; transform: translateY(0);}
        }
        footer {
            background: #f8fafc;
            color: #4a5568;
            text-align: center;
            padding: 18px 0 10px 0;
            font-size: 1rem;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 2;
        }
    </style>
</head>
<body>
    <div class="background-waves"></div>
    <header class="site-header">
        <div class="site-title">
            <svg width="38" height="38" viewBox="0 0 38 38" fill="none"><circle cx="19" cy="19" r="19" fill="#667eea"/><text x="50%" y="55%" text-anchor="middle" fill="#fff" font-size="18" font-family="Poppins" dy=".3em">S</text></svg>
            Mon Suivi Santé
        </div>
        <div class="header-actions">
            <a href="profile.php" title="Profil">
                <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-3.3137 3.134-6 7-6s7 2.6863 7 6"/></svg>
            </a>
            <a href="logout.php" title="Se déconnecter">
                <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/><path d="M12 19v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5a2 2 0 0 1 2 2v2"/></svg>
            </a>
        </div>
    </header>
    <div class="site-slogan">Prenez soin de vous avec style !</div>
    <div class="calculs-row">
        <div class="calcul-card calcul-card-blue">
            <div class="calcul-title">IMC</div>
            <div class="calcul-desc">Calculez votre Indice de Masse Corporelle pour évaluer votre corpulence.</div>
            <a href="IMC.php" class="btn-glow">Accéder</a>
        </div>
        <div class="calcul-card calcul-card-pink">
            <div class="calcul-title">Menstruations</div>
            <div class="calcul-desc">Suivez vos cycles menstruels et anticipez vos prochaines règles.</div>
            <a href="Menstruation.php" class="btn-glow">Accéder</a>
        </div>
        <div class="calcul-card calcul-card-orange">
            <div class="calcul-title">Besoins Caloriques</div>
            <div class="calcul-desc">Calculez vos besoins caloriques journaliers selon votre activité.</div>
            <a href="Calories.php" class="btn-glow">Accéder</a>
        </div>
        <div class="calcul-card calcul-card-violet">
            <div class="calcul-title">Poids Idéal</div>
            <div class="calcul-desc">Découvrez votre poids idéal selon différentes formules.</div>
            <a href="Poids-Ideal.php" class="btn-glow">Accéder</a>
        </div>
        <div class="calcul-card calcul-card-blue">
            <div class="calcul-title">Taille-Hanches</div>
            <div class="calcul-desc">Évaluez votre risque cardiovasculaire avec le rapport taille-hanches.</div>
            <a href="Taille-Hanches.php" class="btn-glow">Accéder</a>
        </div>
        <div class="calcul-card calcul-card-pink">
            <div class="calcul-title">Masse Grasse</div>
            <div class="calcul-desc">Estimez votre pourcentage de masse grasse corporelle.</div>
            <a href="Masse-Grasse.php" class="btn-glow">Accéder</a>
        </div>
        <div class="calcul-card calcul-card-orange">
            <div class="calcul-title">FC Max</div>
            <div class="calcul-desc">Calculez votre fréquence cardiaque maximale pour le sport.</div>
            <a href="FCMax.php" class="btn-glow">Accéder</a>
        </div>
        <div class="calcul-card calcul-card-green">
            <div class="calcul-title">Hydratation</div>
            <div class="calcul-desc">Déterminez la quantité d'eau à boire chaque jour.</div>
            <a href="Hydratation.php" class="btn-glow">Accéder</a>
        </div>
    </div>
    <footer>
        © 2025 Mon Suivi Santé. Tous droits réservés.
    </footer>
</body>
</html>