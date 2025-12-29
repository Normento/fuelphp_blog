<?php
$view = \View::forge('admin/template', array('title' => 'Gestion des commentaires'));
$view->set('content', \View::forge('admin/comments_content', array('comments' => $comments)));
echo $view;
?>

