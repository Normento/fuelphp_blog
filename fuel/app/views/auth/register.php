<?php
$view = \View::forge('template', array('title' => 'Inscription'));
$view->set('content', \View::forge('auth/register_form'));
echo $view;
?>

