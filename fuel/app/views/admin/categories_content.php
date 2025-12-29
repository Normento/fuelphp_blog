<div class="d-flex justify-content-between align-items-center mb-4">
	<h2>Catégories</h2>
	<a href="/admin/category/create" class="btn btn-primary">
		<i class="fas fa-plus"></i> Nouvelle catégorie
	</a>
</div>

<div class="card">
	<div class="card-body">
		<table class="table table-striped">
			<thead>
				<tr>
					<th>ID</th>
					<th>Nom</th>
					<th>Slug</th>
					<th>Description</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($categories as $category): ?>
					<tr>
						<td><?php echo $category->id; ?></td>
						<td><?php echo htmlspecialchars($category->name); ?></td>
						<td><?php echo htmlspecialchars($category->slug); ?></td>
						<td><?php echo htmlspecialchars(substr($category->description, 0, 50)); ?>...</td>
						<td>
							<a href="/admin/category/edit/<?php echo $category->id; ?>" class="btn btn-sm btn-warning">
								<i class="fas fa-edit"></i>
							</a>
							<a href="/admin/category/delete/<?php echo $category->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr ?');">
								<i class="fas fa-trash"></i>
							</a>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>

