<?php
$view = \View::forge('template', array('title' => 'Connexion'));
$view->set('content', \View::forge('auth/login_form'));
echo $view;
?>

