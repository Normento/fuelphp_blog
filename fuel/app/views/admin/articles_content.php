<div class="d-flex justify-content-between align-items-center mb-4">
	<h2>Articles</h2>
	<a href="/admin/articles/create" class="btn btn-primary">
		<i class="fas fa-plus"></i> Nouvel article
	</a>
</div>

<div class="card">
	<div class="card-body">
		<table class="table table-striped">
			<thead>
				<tr>
					<th>ID</th>
					<th>Titre</th>
					<th>Auteur</th>
					<th>Publié</th>
					<th>Vues</th>
					<th>Date</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php if (count($articles) > 0): ?>
					<?php foreach ($articles as $article): ?>
						<tr>
						<td><?php echo $article->id; ?></td>
						<td><?php echo htmlspecialchars($article->title); ?></td>
						<td><?php echo htmlspecialchars($article->user->username); ?></td>
						<td>
							<?php if ($article->published): ?>
								<span class="badge bg-success">Oui</span>
							<?php else: ?>
								<span class="badge bg-secondary">Non</span>
							<?php endif; ?>
						</td>
						<td><?php echo $article->views; ?></td>
						<td><?php echo date('d/m/Y', $article->created_at); ?></td>
						<td>
							<a href="/blog/view/<?php echo $article->slug; ?>" class="btn btn-sm btn-info" target="_blank">
								<i class="fas fa-eye"></i>
							</a>
							<a href="/admin/articles/edit/<?php echo $article->id; ?>" class="btn btn-sm btn-warning">
								<i class="fas fa-edit"></i>
							</a>
							<a href="/admin/articles/delete/<?php echo $article->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr ?');">
								<i class="fas fa-trash"></i>
							</a>
						</td>
					</tr>
					<?php endforeach; ?>
				<?php else: ?>
					<tr>
						<td colspan="7" class="text-center">Aucun article trouvé.</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>

