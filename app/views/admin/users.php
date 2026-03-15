<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Gestion des utilisateurs</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; min-height: 100vh; }
        nav { background: #4f46e5; padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; }
        nav .brand { color: white; font-size: 18px; font-weight: bold; }
        nav .user-info { color: white; font-size: 14px; display: flex; align-items: center; gap: 16px; }
        nav a { color: white; text-decoration: none; font-size: 14px; background: rgba(255,255,255,0.2); padding: 6px 12px; border-radius: 4px; }
        nav a:hover { background: rgba(255,255,255,0.3); }
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .container h1 { color: #333; margin-bottom: 24px; font-size: 22px; }
        .error { background: #fee2e2; color: #dc2626; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        table { width: 100%; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); border-collapse: collapse; overflow: hidden; }
        thead { background: #4f46e5; color: white; }
        thead th { padding: 14px 16px; text-align: left; font-size: 14px; }
        tbody tr { border-bottom: 1px solid #f0f0f0; }
        tbody tr:hover { background: #f9f9ff; }
        tbody td { padding: 12px 16px; font-size: 14px; color: #444; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-admin { background: #ede9fe; color: #6d28d9; }
        .badge-editeur { background: #dbeafe; color: #1d4ed8; }
        .badge-visiteur { background: #f3f4f6; color: #6b7280; }
        .badge-active { background: #dcfce7; color: #16a34a; }
        .badge-inactive { background: #fee2e2; color: #dc2626; }
        .btn { padding: 6px 12px; border-radius: 4px; font-size: 13px; text-decoration: none; display: inline-block; margin-right: 4px; }
        .btn-edit { background: #dbeafe; color: #1d4ed8; }
        .btn-delete { background: #fee2e2; color: #dc2626; }
        .btn:hover { opacity: 0.8; }
        .edit-form { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); max-width: 500px; }
        .edit-form h2 { margin-bottom: 20px; color: #333; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; color: #555; font-size: 14px; }
        input, select { width: 100%; padding: 10px 14px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; outline: none; }
        input:focus, select:focus { border-color: #4f46e5; }
        .btn-submit { background: #4f46e5; color: white; border: none; padding: 12px 24px; border-radius: 6px; font-size: 15px; cursor: pointer; margin-top: 8px; }
        .btn-submit:hover { background: #4338ca; }
        .btn-cancel { color: #6b7280; text-decoration: none; font-size: 14px; margin-left: 16px; }
    </style>
</head>
<body>
    <nav>
        <div class="brand">⚙️ Admin CMS</div>
        <div class="user-info">
            Bonjour, <strong><?= htmlspecialchars($_SESSION['username'] ?? '') ?></strong>
            <a href="/logout">Déconnexion</a>
        </div>
    </nav>
    <div class="container">
        <?php if (isset($user) && $user): ?>
            <h1>Modifier l'utilisateur</h1>
            <?php if (!empty($error)): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <div class="edit-form">
                <form method="POST" action="/admin/users/edit?id=<?= $user['id'] ?>">
                    <div class="form-group">
                        <label>Nom d'utilisateur</label>
                        <input type="text" name="username" required value="<?= htmlspecialchars($user['username']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required value="<?= htmlspecialchars($user['email']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Rôle</label>
                        <select name="role">
                            <option value="visiteur" <?= $user['role'] === 'visiteur' ? 'selected' : '' ?>>Visiteur</option>
                            <option value="editeur"  <?= $user['role'] === 'editeur'  ? 'selected' : '' ?>>Éditeur</option>
                            <option value="admin"    <?= $user['role'] === 'admin'    ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-submit">Enregistrer</button>
                    <a href="/admin/users" class="btn-cancel">Annuler</a>
                </form>
            </div>
        <?php else: ?>
            <h1>Gestion des utilisateurs</h1>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Créé le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td><?= htmlspecialchars($u['username']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><span class="badge badge-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
                            <td>
                                <?php if ($u['is_active']): ?>
                                    <span class="badge badge-active">Actif</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">Inactif</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <a href="/admin/users/edit?id=<?= $u['id'] ?>" class="btn btn-edit">✏️ Modifier</a>
                                <?php if ($u['id'] !== (int)$_SESSION['user_id']): ?>
                                    <a href="/admin/users/delete?id=<?= $u['id'] ?>" class="btn btn-delete" onclick="return confirm('Supprimer ?')">🗑️ Supprimer</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align:center; padding: 30px; color: #888;">Aucun utilisateur.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
