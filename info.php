<?php
// Informations publiques et non sensibles sur l'application.
$appName = 'TP Docker - Application PHP';
$appVersion = getenv('APP_VERSION') ?: '1.0.0';
$phpVersion = PHP_VERSION;
$runtime = 'PHP avec Apache';
$serverDate = date('d/m/Y H:i:s');

// Échapper les valeurs avant leur affichage dans le HTML.
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations sur l'application</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 40px 16px;
            font-family: Arial, sans-serif;
            color: #1f2937;
            background: #f3f4f6;
        }
        main {
            max-width: 650px;
            margin: 0 auto;
            padding: 28px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .08);
        }
        h1 { margin-top: 0; color: #111827; }
        p { color: #4b5563; line-height: 1.5; }
        dl { margin: 24px 0; }
        .info {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 14px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        dt { font-weight: 600; }
        dd { margin: 0; text-align: right; overflow-wrap: anywhere; }
        a { color: #2563eb; text-decoration: none; }
        a:hover { text-decoration: underline; }
        @media (max-width: 480px) {
            .info { flex-direction: column; gap: 6px; }
            dd { text-align: left; }
        }
    </style>
</head>
<body>
    <main>
        <h1>Informations sur l'application</h1>
        <p>Cette page présente quelques informations générales sur l'application et son environnement d'exécution.</p>

        <dl>
            <div class="info">
                <dt>Nom de l'application</dt>
                <dd><?= escapeHtml($appName) ?></dd>
            </div>
            <div class="info">
                <dt>Version de l'application</dt>
                <dd><?= escapeHtml($appVersion) ?></dd>
            </div>
            <div class="info">
                <dt>Version de PHP</dt>
                <dd><?= escapeHtml($phpVersion) ?></dd>
            </div>
            <div class="info">
                <dt>Environnement d'exécution</dt>
                <dd><?= escapeHtml($runtime) ?></dd>
            </div>
            <div class="info">
                <dt>Date et heure du serveur</dt>
                <dd><?= escapeHtml($serverDate) ?></dd>
            </div>
        </dl>

        <p><a href="index.php">Retour à l'accueil</a></p>
    </main>
</body>
</html>
