<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo isset($title) ? $title : 'Blog FuelPHP'; ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
	<style>
		body {
			background-color: #f8f9fa;
		}
		.navbar {
			box-shadow: 0 2px 4px rgba(0,0,0,.1);
		}
		.card {
			transition: transform 0.2s;
		}
		.card:hover {
			transform: translateY(-5px);
		}
		.footer {
			background-color: #343a40;
			color: white;
			padding: 2rem 0;
			margin-top: 3rem;
		}
	</style>
</head>
<body>
	<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
		<div class="container">
			<a class="navbar-brand" href="/blog">
				<i class="fas fa-blog"></i> Blog FuelPHP
			</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav me-auto">
					<li class="nav-item">
						<a class="nav-link" href="/blog">Accueil</a>
					</li>
				</ul>
				<ul class="navbar-nav">
					<?php if (\Auth::check()): ?>
						<?php
						$user_id_array = \Auth::get_user_id();
						$user_id = $user_id_array ? $user_id_array[1] : null;
						$user = \Auth\Model\Auth_User::find($user_id);
						$is_admin = false;
						foreach ($user->roles as $role) {
							if ($role->name === 'Administrator') {
								$is_admin = true;
								break;
							}
						}
						?>
						<?php if ($is_admin): ?>
							<li class="nav-item">
								<a class="nav-link" href="/admin">
									<i class="fas fa-cog"></i> Admin
								</a>
							</li>
						<?php endif; ?>
						<li class="nav-item">
							<span class="nav-link"><?php echo \Auth::get('username'); ?></span>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="/auth/logout">Déconnexion</a>
						</li>
					<?php else: ?>
						<li class="nav-item">
							<a class="nav-link" href="/auth/login">Connexion</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="/auth/register">Inscription</a>
						</li>
					<?php endif; ?>
				</ul>
			</div>
		</div>
	</nav>

	<div class="container mt-4">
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

	<footer class="footer">
		<div class="container text-center">
			<p>&copy; <?php echo date('Y'); ?> Blog FuelPHP. Tous droits réservés.</p>
		</div>
	</footer>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

