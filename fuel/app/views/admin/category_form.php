<?php
$is_edit = isset($category);
$view = \View::forge('admin/template', array('title' => $is_edit ? 'Modifier la catégorie' : 'Nouvelle catégorie'));
$view->set('content', \View::forge('admin/category_form_content', array('category' => isset($category) ? $category : null)));
echo $view;
?>

