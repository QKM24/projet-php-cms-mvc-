<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h1 { text-align: center; margin-bottom: 8px; color: #333; font-size: 24px; }
        p.subtitle { text-align: center; color: #888; font-size: 14px; margin-bottom: 24px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; color: #555; font-size: 14px; }
        input { width: 100%; padding: 10px 14px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; outline: none; }
        input:focus { border-color: #4f46e5; }
        button { width: 100%; padding: 12px; background: #4f46e5; color: white; border: none; border-radius: 6px; font-size: 15px; cursor: pointer; margin-top: 8px; }
        button:hover { background: #4338ca; }
        .error { background: #fee2e2; color: #dc2626; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .success { background: #dcfce7; color: #16a34a; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .links { text-align: center; margin-top: 16px; font-size: 14px; }
        .links a { color: #4f46e5; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <?php if (!empty($token)): ?>
            <h1>Nouveau mot de passe</h1>
            <p class="subtitle">Choisissez un nouveau mot de passe.</p>
            <?php if (!empty($error)): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="success"><?= $success ?></div>
            <?php endif; ?>
            <form method="POST" action="/reset-password">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                <div class="form-group">
                    <label for="password">Nouveau mot de passe <small>(min. 8 caractères)</small></label>
                    <input type="password" id="password" name="password" required placeholder="••••••••">
                </div>
                <button type="submit">Réinitialiser</button>
            </form>
        <?php else: ?>
            <h1>Mot de passe oublié</h1>
            <p class="subtitle">Entrez votre email pour recevoir un lien.</p>
            <?php if (!empty($error)): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="success"><?= $success ?></div>
            <?php endif; ?>
            <form method="POST" action="/forgot-password">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required placeholder="votre@email.com">
                </div>
                <button type="submit">Envoyer le lien</button>
            </form>
        <?php endif; ?>
        <div class="links">
            <a href="/login">Retour à la connexion</a>
        </div>
    </div>
</body>
</html>
