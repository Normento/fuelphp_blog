# Installation du Blog FuelPHP

## Prérequis

- PHP 7.4 ou supérieur
- PostgreSQL 12 ou supérieur
- Composer
- Serveur web (Apache/Nginx) ou PHP built-in server

## Configuration

### 1. Base de données PostgreSQL

Créez la base de données :
```sql
CREATE DATABASE fuelphp_blog;
```

Les paramètres de connexion sont configurés dans `fuel/app/config/development/db.php` :
- Host: localhost
- Port: 5432
- Database: fuelphp_blog
- Username: postgres
- Password: admin

### 2. Exécuter les migrations

D'abord, exécutez les migrations d'authentification :
```bash
php oil refine migrate:up --packages=auth
```

Ensuite, exécutez les migrations de l'application :
```bash
php oil refine migrate
```

### 3. Créer un utilisateur administrateur

Créez un utilisateur via l'interface d'inscription, puis assignez-lui le rôle Administrator via la base de données :

```sql
-- Trouver l'ID de l'utilisateur
SELECT id, username, email FROM users;

-- Trouver l'ID du rôle Administrator
SELECT id, name FROM users_roles WHERE name = 'Administrator';

-- Assigner le rôle (remplacez USER_ID et ROLE_ID)
INSERT INTO users_roles_users (user_id, role_id) VALUES (USER_ID, ROLE_ID);
```

### 4. Configuration Email

La configuration email est dans `fuel/app/config/email.php`. Les paramètres SMTP sont configurés pour :
- Host: localhost
- Port: 1025
- Username: noreply@admin.com
- Password: admin

**Note:** Pour la production, modifiez ces paramètres avec vos vraies informations SMTP.

## Utilisation

### Accès public
- Blog: http://localhost:8000/blog
- Connexion: http://localhost:8000/auth/login
- Inscription: http://localhost:8000/auth/register

### Accès admin
- Dashboard: http://localhost:8000/admin
- Gestion articles: http://localhost:8000/admin/articles
- Gestion catégories: http://localhost:8000/admin/categories
- Gestion commentaires: http://localhost:8000/admin/comments

## Fonctionnalités

### Public
- ✅ Liste des articles avec filtres par catégorie
- ✅ Recherche d'articles
- ✅ Page de détail d'article
- ✅ Système de likes (nécessite connexion)
- ✅ Système de commentaires (nécessite connexion)

### Admin
- ✅ Dashboard avec statistiques
- ✅ Gestion des catégories (CRUD)
- ✅ Gestion des articles avec éditeur riche (TinyMCE)
- ✅ Gestion des commentaires (approbation/suppression)
- ✅ Notifications email lors de nouveaux commentaires

## Structure

- **Modèles:** `fuel/app/classes/model/`
- **Contrôleurs:** `fuel/app/classes/controller/`
- **Vues:** `fuel/app/views/`
- **Migrations:** `fuel/app/migrations/`
- **Config:** `fuel/app/config/`

## Notes importantes

1. Les commentaires nécessitent une approbation admin avant d'être visibles
2. Les emails de notification sont envoyés à tous les administrateurs
3. L'éditeur riche utilise TinyMCE (version gratuite sans clé API)
4. Pour la production, changez le salt dans `fuel/app/config/auth.php`

