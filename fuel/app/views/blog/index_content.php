<div class="row">
	<div class="col-md-3">
		<div class="card mb-4">
			<div class="card-header">
				<h5>Recherche</h5>
			</div>
			<div class="card-body">
				<form method="get" action="/blog">
					<div class="mb-3">
						<input type="text" class="form-control" name="search" placeholder="Rechercher..." value="<?php echo $search; ?>">
					</div>
					<button type="submit" class="btn btn-primary btn-sm w-100">Rechercher</button>
				</form>
			</div>
		</div>

		<div class="card">
			<div class="card-header">
				<h5>Catégories</h5>
			</div>
			<div class="card-body">
				<ul class="list-unstyled">
					<li><a href="/blog" class="text-decoration-none <?php echo !$selected_category ? 'fw-bold' : ''; ?>">Toutes</a></li>
					<?php foreach ($categories as $category): ?>
						<li>
							<a href="/blog?category=<?php echo $category->id; ?>" 
							   class="text-decoration-none <?php echo $selected_category == $category->id ? 'fw-bold' : ''; ?>">
								<?php echo $category->name; ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>

	<div class="col-md-9">
		<?php if (count($articles) > 0): ?>
			<?php foreach ($articles as $article): ?>
				<div class="card mb-4">
					<?php if ($article->image): ?>
						<img src="/<?php echo htmlspecialchars($article->image); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($article->title); ?>" style="max-height: 300px; object-fit: cover;">
					<?php endif; ?>
					<div class="card-body">
						<h3 class="card-title">
							<a href="/blog/view/<?php echo $article->slug; ?>" class="text-decoration-none">
								<?php echo $article->title; ?>
							</a>
						</h3>
						<p class="text-muted">
							<small>
								<i class="fas fa-calendar"></i> <?php echo date('d/m/Y', $article->created_at); ?>
								<i class="fas fa-user ms-2"></i> <?php echo $article->user->username; ?>
								<i class="fas fa-eye ms-2"></i> <?php echo $article->views; ?>
								<i class="fas fa-heart ms-2"></i> <?php echo $article->get_likes_count(); ?>
							</small>
						</p>
						<?php if (count($article->categories) > 0): ?>
							<p>
								<?php foreach ($article->categories as $cat): ?>
									<span class="badge bg-secondary"><?php echo $cat->name; ?></span>
								<?php endforeach; ?>
							</p>
						<?php endif; ?>
						<p class="card-text"><?php echo $article->summary; ?></p>
						<a href="/blog/view/<?php echo $article->slug; ?>" class="btn btn-primary">Lire la suite</a>
					</div>
				</div>
			<?php endforeach; ?>
		<?php else: ?>
			<div class="alert alert-info">
				<p class="mb-0">Aucun article trouvé.</p>
			</div>
		<?php endif; ?>
	</div>
</div>

