<div class="mb-4">
	<h2>Commentaires</h2>
</div>

<div class="card">
	<div class="card-body">
		<table class="table table-striped">
			<thead>
				<tr>
					<th>ID</th>
					<th>Article</th>
					<th>Auteur</th>
					<th>Commentaire</th>
					<th>Approuvé</th>
					<th>Date</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($comments as $comment): ?>
					<tr>
						<td><?php echo $comment->id; ?></td>
						<td>
							<a href="/blog/view/<?php echo $comment->article->slug; ?>" target="_blank">
								<?php echo htmlspecialchars($comment->article->title); ?>
							</a>
						</td>
						<td><?php echo htmlspecialchars($comment->user->username); ?></td>
						<td><?php echo htmlspecialchars(substr($comment->content, 0, 50)); ?>...</td>
						<td>
							<?php if ($comment->approved): ?>
								<span class="badge bg-success">Oui</span>
							<?php else: ?>
								<span class="badge bg-warning">Non</span>
							<?php endif; ?>
						</td>
						<td><?php echo date('d/m/Y H:i', $comment->created_at); ?></td>
						<td>
							<?php if (!$comment->approved): ?>
								<a href="/admin/comments/approve/<?php echo $comment->id; ?>" class="btn btn-sm btn-success">
									<i class="fas fa-check"></i> Approuver
								</a>
							<?php endif; ?>
							<a href="/admin/comments/delete/<?php echo $comment->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr ?');">
								<i class="fas fa-trash"></i>
							</a>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>

