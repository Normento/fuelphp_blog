<?php
/**
 * Script pour réinitialiser le mot de passe d'un utilisateur admin
 * Usage: php reset_admin_password.php [username] [nouveau_password]
 */

define('DOCROOT', __DIR__ . DIRECTORY_SEPARATOR);
define('APPPATH', realpath(__DIR__.'/fuel/app/').DIRECTORY_SEPARATOR);
define('PKGPATH', realpath(__DIR__.'/fuel/packages/').DIRECTORY_SEPARATOR);
define('COREPATH', realpath(__DIR__.'/fuel/core/').DIRECTORY_SEPARATOR);
require COREPATH.'classes'.DIRECTORY_SEPARATOR.'autoloader.php';
class_alias('Fuel\\Core\\Autoloader', 'Autoloader');
require APPPATH.'bootstrap.php';

echo "=== Réinitialisation du mot de passe administrateur ===\n\n";

// Vérifier si des arguments sont fournis
$username = isset($argv[1]) ? $argv[1] : 'admin';
$new_password = isset($argv[2]) ? $argv[2] : 'admin123';

try {
	// Trouver l'utilisateur
	$user = \Auth\Model\Auth_User::query()
		->where('username', $username)
		->or_where('email', $username)
		->get_one();
	
	if (!$user) {
		echo "✗ Erreur: Utilisateur '$username' non trouvé.\n";
		exit(1);
	}
	
	// Réinitialiser le mot de passe en utilisant la méthode Auth
	// Ormauth hash le mot de passe avec: hash_password(password + salt)
	// Le salt est stocké dans la colonne salt de l'utilisateur
	
	// Générer ou récupérer le salt
	if (empty($user->salt)) {
		// Générer un nouveau salt si l'utilisateur n'en a pas
		$user->salt = \Str::random('alnum', 32);
	}
	
	// Utiliser la méthode hash_password de Auth (comme dans Ormauth)
	$auth_instance = \Auth::instance();
	$hashed_password = $auth_instance->hash_password($new_password . $user->salt);
	
	$user->password = $hashed_password;
	$user->save();
	
	echo "✓ Mot de passe réinitialisé avec succès !\n";
	echo "  Username: {$user->username}\n";
	echo "  Email: {$user->email}\n";
	echo "  Nouveau password: $new_password\n\n";
	echo "Vous pouvez maintenant vous connecter avec ces identifiants.\n";
}
catch (\Exception $e) {
	echo "✗ Erreur: " . $e->getMessage() . "\n";
	echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";
}

