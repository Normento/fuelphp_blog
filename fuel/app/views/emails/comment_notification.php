<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<style>
		body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
		.container { max-width: 600px; margin: 0 auto; padding: 20px; }
		.header { background-color: #007bff; color: white; padding: 20px; text-align: center; }
		.content { background-color: #f8f9fa; padding: 20px; margin-top: 20px; }
		.footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
	</style>
</head>
<body>
	<div class="container">
		<div class="header">
			<h2>Nouveau commentaire</h2>
		</div>
		<div class="content">
			<p>Bonjour,</p>
			<p>Un nouveau commentaire a été posté sur l'article : <strong><?php echo htmlspecialchars($article->title); ?></strong></p>
			<p><strong>Auteur :</strong> <?php echo htmlspecialchars($user->username); ?> (<?php echo htmlspecialchars($user->email); ?>)</p>
			<p><strong>Commentaire :</strong></p>
			<div style="background-color: white; padding: 15px; border-left: 4px solid #007bff; margin: 10px 0;">
				<?php echo nl2br(htmlspecialchars($comment->content)); ?>
			</div>
			<p>
				<a href="<?php echo \Uri::base() . 'admin/comments'; ?>" style="background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">
					Voir le commentaire
				</a>
			</p>
		</div>
		<div class="footer">
			<p>Ceci est un email automatique, merci de ne pas y répondre.</p>
		</div>
	</div>
</body>
</html>

