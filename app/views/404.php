<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page introuvable</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            text-align: center;
        }

        .code {
            font-size: 120px;
            font-weight: bold;
            color: #4f46e5;
            line-height: 1;
        }

        h1 {
            font-size: 24px;
            color: #333;
            margin: 16px 0 8px;
        }

        p {
            color: #888;
            font-size: 15px;
            margin-bottom: 32px;
        }

        a {
            background: #4f46e5;
            color: white;
            padding: 12px 28px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 15px;
            transition: background 0.2s;
        }

        a:hover { background: #4338ca; }
    </style>
</head>
<body>
    <div class="container">
        <div class="code">404</div>
        <h1>Page introuvable</h1>
        <p>La page que vous cherchez n'existe pas ou a été déplacée.</p>
        <a href="<?= defined('BASE_URL') ? BASE_URL : '/' ?>">Retour à l'accueil</a>
    </div>
</body>
</html>