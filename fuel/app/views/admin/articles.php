<?php
$view = \View::forge('admin/template', array('title' => 'Gestion des articles'));
$view->set('content', \View::forge('admin/articles_content', array('articles' => $articles)));
echo $view;
?>

