<?php
$view = \View::forge('admin/template', array('title' => 'Dashboard Admin'));
$view->set('content', \View::forge('admin/index_content', array(
	'articles_count' => $articles_count,
	'categories_count' => $categories_count,
	'comments_count' => $comments_count,
	'pending_comments' => $pending_comments,
)));
echo $view;
?>

