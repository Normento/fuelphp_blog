<div class="card">
	<div class="card-header">
		<h3><?php echo isset($article) ? 'Modifier l\'article' : 'Nouvel article'; ?></h3>
	</div>
	<div class="card-body">
		<form method="post" action="<?php echo isset($article) ? '/admin/articles/edit/' . $article->id : '/admin/articles/create'; ?>" enctype="multipart/form-data">
			<div class="mb-3">
				<label for="title" class="form-label">Titre *</label>
				<input type="text" class="form-control" id="title" name="title" 
					   value="<?php echo isset($article) ? htmlspecialchars($article->title) : ''; ?>" required>
			</div>
			<div class="mb-3">
				<label for="summary" class="form-label">Résumé *</label>
				<textarea class="form-control" id="summary" name="summary" rows="3" required><?php echo isset($article) ? htmlspecialchars($article->summary) : ''; ?></textarea>
			</div>
			<div class="mb-3">
				<label for="image" class="form-label">Image de l'article</label>
				<input type="file" class="form-control" id="image" name="image" accept="image/*">
				<?php if (isset($article) && $article->image): ?>
					<div class="mt-2">
						<img src="/<?php echo htmlspecialchars($article->image); ?>" alt="Image actuelle" style="max-width: 200px; max-height: 200px;" class="img-thumbnail">
						<p class="text-muted small mt-1">Image actuelle</p>
					</div>
				<?php endif; ?>
				<small class="form-text text-muted">Formats acceptés: JPG, PNG, GIF. Taille max: 5MB</small>
			</div>
			<div class="mb-3">
				<label for="content" class="form-label">Contenu *</label>
				<div id="content-editor" style="height: 400px; margin-bottom: 10px;"></div>
				<textarea class="form-control" id="content" name="content" rows="15" style="display: none;"><?php echo isset($article) ? htmlspecialchars($article->content) : ''; ?></textarea>
			</div>
			<div class="mb-3">
				<label class="form-label">Catégories</label>
				<?php foreach ($categories as $category): ?>
					<div class="form-check">
						<input class="form-check-input" type="checkbox" name="categories[]" value="<?php echo $category->id; ?>" 
							   id="cat_<?php echo $category->id; ?>"
							   <?php echo in_array($category->id, $selected_categories) ? 'checked' : ''; ?>>
						<label class="form-check-label" for="cat_<?php echo $category->id; ?>">
							<?php echo htmlspecialchars($category->name); ?>
						</label>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="mb-3">
				<div class="form-check">
					<input class="form-check-input" type="checkbox" name="published" value="1" id="published"
						   <?php echo (isset($article) && $article->published) ? 'checked' : ''; ?>>
					<label class="form-check-label" for="published">
						Publier l'article
					</label>
				</div>
			</div>
			<button type="submit" class="btn btn-primary">Enregistrer</button>
			<a href="/admin/articles" class="btn btn-secondary">Annuler</a>
		</form>
	</div>
</div>

<!-- Quill Editor - Gratuit et open source -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
// Initialiser Quill Editor sur le div au lieu du textarea
var quill = new Quill('#content-editor', {
	theme: 'snow',
	modules: {
		toolbar: [
			[{ 'header': [1, 2, 3, false] }],
			['bold', 'italic', 'underline', 'strike'],
			[{ 'list': 'ordered'}, { 'list': 'bullet' }],
			[{ 'align': [] }],
			['link', 'image'],
			['clean']
		]
	},
	placeholder: 'Rédigez votre article...'
});

// Charger le contenu existant si on est en mode édition
<?php if (isset($article) && $article->content): ?>
quill.root.innerHTML = <?php echo json_encode($article->content); ?>;
<?php endif; ?>

// Synchroniser le contenu de Quill avec le textarea avant la soumission du formulaire
var form = document.querySelector('form');
if (form) {
	form.addEventListener('submit', function(e) {
		var contentTextarea = document.querySelector('#content');
		if (contentTextarea && typeof quill !== 'undefined') {
			var html = quill.root.innerHTML;
			// Vérifier que le contenu n'est pas vide (juste un paragraphe vide)
			if (html.trim() === '<p><br></p>' || html.trim() === '<p></p>') {
				html = '';
			}
			
			// Si le contenu est vide, empêcher la soumission
			if (!html || html.trim() === '') {
				e.preventDefault();
				alert('Le contenu de l\'article est requis.');
				return false;
			}
			
			// Mettre le contenu HTML dans le textarea (après validation)
			contentTextarea.value = html;
			console.log('Contenu synchronisé, longueur:', html.length);
		} else {
			console.error('Quill ou textarea non trouvé');
			e.preventDefault();
			return false;
		}
	});
}
</script>

