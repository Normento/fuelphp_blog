# Activation de l'extension PostgreSQL pour PHP

## Problème
L'erreur "could not find driver" indique que l'extension PDO PostgreSQL n'est pas activée.

## Solution

### 1. Ouvrir php.ini
Ouvrez le fichier : `C:\Program Files\php\php.ini` (en tant qu'administrateur)

### 2. Activer l'extension
Recherchez la ligne :
```ini
;extension=pdo_pgsql
```

Décommentez-la (enlevez le point-virgule) :
```ini
extension=pdo_pgsql
```

### 3. Vérifier que les DLL sont présentes
Assurez-vous que les fichiers suivants existent dans le dossier PHP :
- `php_pdo_pgsql.dll`
- `libpq.dll` (peut être dans le dossier PHP ou dans le PATH système)

### 4. Redémarrer
- Redémarrez Apache/Nginx si vous utilisez un serveur web
- Ou redémarrez simplement votre terminal

### 5. Vérifier
Exécutez :
```bash
php -m | findstr pdo_pgsql
```

Vous devriez voir `pdo_pgsql` dans la liste.

## Alternative : Utiliser MySQL temporairement

Si vous préférez utiliser MySQL en attendant, modifiez `fuel/app/config/development/db.php` :

```php
return array(
	'default' => array(
		'type'       => 'pdo',
		'connection' => array(
			'dsn'      => 'mysql:host=localhost;dbname=fuelphp_blog',
			'username' => 'root',
			'password' => '',
		),
	),
);
```

Puis créez la base de données MySQL :
```sql
CREATE DATABASE fuelphp_blog;
```

