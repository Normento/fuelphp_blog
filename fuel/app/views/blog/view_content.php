<div class="row">
	<div class="col-md-12">
		<article class="card mb-4">
			<?php if ($article->image): ?>
				<img src="/<?php echo htmlspecialchars($article->image); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($article->title); ?>" style="max-height: 400px; object-fit: cover;">
			<?php endif; ?>
			<div class="card-body">
				<h1><?php echo $article->title; ?></h1>
				<p class="text-muted">
					<small>
						<i class="fas fa-calendar"></i> <?php echo date('d/m/Y H:i', $article->created_at); ?>
						<i class="fas fa-user ms-2"></i> <?php echo $article->user->username; ?>
						<i class="fas fa-eye ms-2"></i> <?php echo $article->views; ?> vues
					</small>
				</p>
				<?php if (count($article->categories) > 0): ?>
					<p>
						<?php foreach ($article->categories as $cat): ?>
							<span class="badge bg-secondary"><?php echo $cat->name; ?></span>
						<?php endforeach; ?>
					</p>
				<?php endif; ?>
				<hr>
				<div class="article-content">
					<?php echo $article->content; ?>
				</div>
				<hr>
				<div class="d-flex justify-content-between align-items-center">
					<div>
						<?php if (\Auth::check()): ?>
							<a href="/blog/like/<?php echo $article->id; ?>" class="btn btn-outline-danger">
								<i class="fas fa-heart <?php echo $is_liked ? 'text-danger' : ''; ?>"></i>
								Liker (<?php echo $article->get_likes_count(); ?>)
							</a>
						<?php else: ?>
							<span class="text-muted">
								<i class="fas fa-heart"></i> <?php echo $article->get_likes_count(); ?> likes
							</span>
						<?php endif; ?>
					</div>
					<a href="/blog" class="btn btn-secondary">Retour aux articles</a>
				</div>
			</div>
		</article>

		<div class="card">
			<div class="card-header">
				<h4>Commentaires (<?php echo count($comments); ?>)</h4>
			</div>
			<div class="card-body">
				<?php if (\Auth::check()): ?>
					<form method="post" action="/blog/comment/<?php echo $article->id; ?>" class="mb-4">
						<div class="mb-3">
							<label for="content" class="form-label">Votre commentaire</label>
							<textarea class="form-control" id="content" name="content" rows="3" required></textarea>
						</div>
						<button type="submit" class="btn btn-primary">Poster un commentaire</button>
					</form>
				<?php else: ?>
					<div class="alert alert-info">
						<a href="/auth/login">Connectez-vous</a> pour poster un commentaire.
					</div>
				<?php endif; ?>

				<?php if (count($comments) > 0): ?>
					<?php foreach ($comments as $comment): ?>
						<div class="border-bottom pb-3 mb-3">
							<div class="d-flex justify-content-between">
								<strong><?php echo $comment->user->username; ?></strong>
								<small class="text-muted"><?php echo date('d/m/Y H:i', $comment->created_at); ?></small>
							</div>
							<p class="mt-2 mb-0"><?php echo nl2br(htmlspecialchars($comment->content)); ?></p>
						</div>
					<?php endforeach; ?>
				<?php else: ?>
					<p class="text-muted">Aucun commentaire pour le moment.</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

