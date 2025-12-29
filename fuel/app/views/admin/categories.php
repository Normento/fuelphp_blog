<?php
$view = \View::forge('admin/template', array('title' => 'Gestion des catégories'));
$view->set('content', \View::forge('admin/categories_content', array('categories' => $categories)));
echo $view;
?>

