<?php
$view = \View::forge('template', array('title' => 'Blog - Articles'));
$view->set('content', \View::forge('blog/index_content', array(
	'articles' => $articles,
	'categories' => $categories,
	'selected_category' => $selected_category,
	'search' => $search,
)));
echo $view;
?>

