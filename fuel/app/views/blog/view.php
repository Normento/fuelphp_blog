<?php
$view = \View::forge('template', array('title' => $article->title));
$view->set('content', \View::forge('blog/view_content', array(
	'article' => $article,
	'comments' => $comments,
	'is_liked' => $is_liked,
)));
echo $view;
?>

