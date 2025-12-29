<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo isset($title) ? $title . ' - Admin' : 'Admin - Blog FuelPHP'; ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
	<style>
		.sidebar {
			min-height: 100vh;
			background-color: #343a40;
		}
		.sidebar .nav-link {
			color: rgba(255,255,255,0.8);
		}
		.sidebar .nav-link:hover {
			color: white;
		}
		.sidebar .nav-link.active {
			color: white;
			background-color: #007bff;
		}
	</style>
</head>
<body>
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-2 sidebar p-3">
				<h4 class="text-white mb-4">Admin Panel</h4>
				<ul class="nav flex-column">
					<li class="nav-item">
						<a class="nav-link" href="/admin">
							<i class="fas fa-home"></i> Dashboard
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="/admin/articles">
							<i class="fas fa-file-alt"></i> Articles
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="/admin/categories">
							<i class="fas fa-tags"></i> Catégories
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="/admin/comments">
							<i class="fas fa-comments"></i> Commentaires
						</a>
					</li>
					<li class="nav-item mt-3">
						<a class="nav-link" href="/blog">
							<i class="fas fa-arrow-left"></i> Retour au blog
						</a>
					</li>
				</ul>
			</div>
			<div class="col-md-10 p-4">
				<?php if (\Session::get_flash('success')): ?>
					<div class="alert alert-success alert-dismissible fade show">
						<?php echo \Session::get_flash('success'); ?>
						<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
					</div>
				<?php endif; ?>

				<?php if (\Session::get_flash('error')): ?>
					<div class="alert alert-danger alert-dismissible fade show">
						<?php echo \Session::get_flash('error'); ?>
						<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
					</div>
				<?php endif; ?>

				<?php echo $content; ?>
			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

