<?php
$is_edit = isset($article);
$view = \View::forge('admin/template', array('title' => $is_edit ? 'Modifier l\'article' : 'Nouvel article'));
$view->set('content', \View::forge('admin/article_form_content', array(
	'article' => isset($article) ? $article : null,
	'categories' => $categories,
	'selected_categories' => isset($selected_categories) ? $selected_categories : array(),
)));
echo $view;
?>

