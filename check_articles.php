<?php
/**
 * Script pour vérifier les articles en base de données
 */

define('DOCROOT', __DIR__ . DIRECTORY_SEPARATOR);
define('APPPATH', realpath(__DIR__.'/fuel/app/').DIRECTORY_SEPARATOR);
define('PKGPATH', realpath(__DIR__.'/fuel/packages/').DIRECTORY_SEPARATOR);
define('COREPATH', realpath(__DIR__.'/fuel/core/').DIRECTORY_SEPARATOR);
require COREPATH.'classes'.DIRECTORY_SEPARATOR.'autoloader.php';
class_alias('Fuel\\Core\\Autoloader', 'Autoloader');
require APPPATH.'bootstrap.php';

echo "=== Articles en base de données ===\n\n";

try {
	$articles = Model_Article::query()->order_by('created_at', 'desc')->get();
	
	if (count($articles) > 0) {
		echo "Nombre d'articles: " . count($articles) . "\n\n";
		foreach ($articles as $article) {
			echo "ID: {$article->id}\n";
			echo "Titre: {$article->title}\n";
			echo "Slug: {$article->slug}\n";
			echo "Publié: " . ($article->published ? 'Oui' : 'Non') . "\n";
			echo "Image: " . ($article->image ? $article->image : 'Aucune') . "\n";
			echo "Date: " . date('d/m/Y H:i', $article->created_at) . "\n";
			echo "---\n";
		}
	} else {
		echo "Aucun article trouvé en base de données.\n";
	}
}
catch (\Exception $e) {
	echo "✗ Erreur: " . $e->getMessage() . "\n";
	echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";
}

