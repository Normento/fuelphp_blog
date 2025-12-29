<?php
/**
 * Script pour créer un utilisateur administrateur ou assigner le rôle admin à un utilisateur existant
 * Usage: php create_admin.php [username] [email] [password]
 *       php create_admin.php admin admin@example.com admin123
 */

define('DOCROOT', __DIR__ . DIRECTORY_SEPARATOR);
define('APPPATH', realpath(__DIR__.'/fuel/app/').DIRECTORY_SEPARATOR);
define('PKGPATH', realpath(__DIR__.'/fuel/packages/').DIRECTORY_SEPARATOR);
define('COREPATH', realpath(__DIR__.'/fuel/core/').DIRECTORY_SEPARATOR);
require COREPATH.'classes'.DIRECTORY_SEPARATOR.'autoloader.php';
class_alias('Fuel\\Core\\Autoloader', 'Autoloader');
require APPPATH.'bootstrap.php';

echo "=== Création/Configuration d'un utilisateur administrateur ===\n\n";

// Vérifier si des arguments sont fournis
$username = isset($argv[1]) ? $argv[1] : 'admin';
$email = isset($argv[2]) ? $argv[2] : 'admin@example.com';
$password = isset($argv[3]) ? $argv[3] : 'admin123';

try {
	$user_id = null;
	$user_exists = false;
	
	// Vérifier si l'utilisateur existe déjà
	$existing_user = \DB::select('id')
		->from('users')
		->where('username', $username)
		->execute()
		->current();
	
	// Si pas trouvé par username, chercher par email
	if (!$existing_user) {
		$existing_user = \DB::select('id')
			->from('users')
			->where('email', $email)
			->execute()
			->current();
	}
	
	if ($existing_user) {
		$user_id = $existing_user['id'];
		$user_exists = true;
		echo "ℹ Utilisateur existant trouvé (ID: $user_id)\n";
	} else {
		// Créer l'utilisateur
		$user_id = \Auth::create_user($username, $password, $email);
		$user_id = $user_id[0];
		echo "✓ Nouvel utilisateur créé (ID: $user_id)\n";
	}
	
	// Récupérer le rôle Administrator
	$admin_role = \DB::select('id')
		->from('users_roles')
		->where('name', 'Administrator')
		->execute()
		->current();
	
	if ($admin_role)
	{
		// Vérifier si l'utilisateur a déjà le rôle Administrator
		// Le nom de la table dépend de la configuration ormauth
		$table_name = \Config::get('ormauth.table_name', 'users');
		$link_table = $table_name . '_user_roles';
		
		$has_role = \DB::select('user_id')
			->from($link_table)
			->where('user_id', $user_id)
			->where('role_id', $admin_role['id'])
			->execute()
			->current();
		
		if ($has_role) {
			echo "ℹ L'utilisateur a déjà le rôle Administrator.\n";
		} else {
			// Assigner le rôle Administrator
			$table_name = \Config::get('ormauth.table_name', 'users');
			$link_table = $table_name . '_user_roles';
			
			\DB::insert($link_table)
				->set(array(
					'user_id' => $user_id,
					'role_id' => $admin_role['id'],
				))
				->execute();
			
			echo "✓ Rôle Administrator assigné avec succès !\n";
		}
		
		echo "\n=== Informations de connexion ===\n";
		if (!$user_exists) {
			echo "  Username: $username\n";
			echo "  Email: $email\n";
			echo "  Password: $password\n";
		} else {
			echo "  Username: $username\n";
			echo "  Email: $email\n";
			echo "  (Mot de passe existant)\n";
		}
		echo "  Rôle: Administrator\n\n";
		echo "Vous pouvez maintenant vous connecter avec ces identifiants.\n";
	}
	else
	{
		echo "✗ Erreur: Le rôle Administrator n'a pas été trouvé.\n";
	}
}
catch (\Exception $e) {
	echo "✗ Erreur: " . $e->getMessage() . "\n";
}

