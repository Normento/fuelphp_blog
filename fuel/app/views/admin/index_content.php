<div class="row">
	<div class="col-md-3">
		<div class="card text-white bg-primary mb-3">
			<div class="card-body">
				<h5 class="card-title">Articles</h5>
				<h2><?php echo $articles_count; ?></h2>
			</div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="card text-white bg-success mb-3">
			<div class="card-body">
				<h5 class="card-title">Catégories</h5>
				<h2><?php echo $categories_count; ?></h2>
			</div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="card text-white bg-info mb-3">
			<div class="card-body">
				<h5 class="card-title">Commentaires</h5>
				<h2><?php echo $comments_count; ?></h2>
			</div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="card text-white bg-warning mb-3">
			<div class="card-body">
				<h5 class="card-title">En attente</h5>
				<h2><?php echo $pending_comments; ?></h2>
			</div>
		</div>
	</div>
</div>

<div class="row mt-4">
	<div class="col-md-12">
		<div class="card">
			<div class="card-header">
				<h5>Actions rapides</h5>
			</div>
			<div class="card-body">
				<a href="/admin/articles/create" class="btn btn-primary me-2">
					<i class="fas fa-plus"></i> Nouvel article
				</a>
				<a href="/admin/categories" class="btn btn-success me-2">
					<i class="fas fa-tags"></i> Gérer les catégories
				</a>
				<a href="/admin/comments" class="btn btn-warning">
					<i class="fas fa-comments"></i> Gérer les commentaires
				</a>
			</div>
		</div>
	</div>
</div>

