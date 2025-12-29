<div class="card">
	<div class="card-header">
		<h3><?php echo isset($category) ? 'Modifier la catégorie' : 'Nouvelle catégorie'; ?></h3>
	</div>
	<div class="card-body">
		<form method="post" action="<?php echo isset($category) ? '/admin/category/edit/' . $category->id : '/admin/category/create'; ?>">
			<div class="mb-3">
				<label for="name" class="form-label">Nom *</label>
				<input type="text" class="form-control" id="name" name="name" 
					   value="<?php echo isset($category) ? htmlspecialchars($category->name) : ''; ?>" required>
			</div>
			<div class="mb-3">
				<label for="description" class="form-label">Description</label>
				<textarea class="form-control" id="description" name="description" rows="3"><?php echo isset($category) ? htmlspecialchars($category->description) : ''; ?></textarea>
			</div>
			<button type="submit" class="btn btn-primary">Enregistrer</button>
			<a href="/admin/categories" class="btn btn-secondary">Annuler</a>
		</form>
	</div>
</div>

