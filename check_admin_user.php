<?php
/**
 * Script pour vérifier les informations de l'utilisateur admin
 */

define('DOCROOT', __DIR__ . DIRECTORY_SEPARATOR);
define('APPPATH', realpath(__DIR__.'/fuel/app/').DIRECTORY_SEPARATOR);
define('PKGPATH', realpath(__DIR__.'/fuel/packages/').DIRECTORY_SEPARATOR);
define('COREPATH', realpath(__DIR__.'/fuel/core/').DIRECTORY_SEPARATOR);
require COREPATH.'classes'.DIRECTORY_SEPARATOR.'autoloader.php';
class_alias('Fuel\\Core\\Autoloader', 'Autoloader');
require APPPATH.'bootstrap.php';

echo "=== Informations de l'utilisateur admin ===\n\n";

try {
	// Trouver l'utilisateur admin
	$user = \Auth\Model\Auth_User::query()
		->where('username', 'admin')
		->get_one();
	
	if (!$user) {
		echo "✗ Utilisateur 'admin' non trouvé.\n";
		echo "\nUtilisateurs existants:\n";
		$all_users = \Auth\Model\Auth_User::query()->get();
		foreach ($all_users as $u) {
			echo "  - ID: {$u->id}, Username: {$u->username}, Email: {$u->email}\n";
		}
		exit(1);
	}
	
	echo "✓ Utilisateur trouvé:\n";
	echo "  ID: {$user->id}\n";
	echo "  Username: {$user->username}\n";
	echo "  Email: {$user->email}\n";
	
	// Vérifier les rôles
	$roles = array();
	foreach ($user->roles as $role) {
		$roles[] = $role->name;
	}
	echo "  Rôles: " . (empty($roles) ? 'Aucun' : implode(', ', $roles)) . "\n";
	
	echo "\n⚠ IMPORTANT: Pour vous connecter, utilisez l'EMAIL, pas le username !\n";
	echo "  Email de connexion: {$user->email}\n";
	echo "\nSi le mot de passe ne fonctionne pas, exécutez:\n";
	echo "  php reset_admin_password.php admin nouveau_password\n";
}
catch (\Exception $e) {
	echo "✗ Erreur: " . $e->getMessage() . "\n";
}

