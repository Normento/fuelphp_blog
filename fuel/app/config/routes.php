<?php
/**
 * Fuel is a fast, lightweight, community driven PHP 5.4+ framework.
 *
 * @package    Fuel
 * @version    1.9-dev
 * @author     Fuel Development Team
 * @license    MIT License
 * @copyright  2010-2025 Fuel Development Team
 * @link       https://fuelphp.com
 */

return array(
	'_root_' => 'blog/index',
	'_404_' => 'welcome/404',

	// Blog public
	'blog' => 'blog/index',
	'blog/view/:slug' => 'blog/view/$1',
	'blog/like/:id' => 'blog/like/$1',
	'blog/comment/:id' => 'blog/comment/$1',

	// Authentification
	'auth/login' => 'auth/login',
	'auth/register' => 'auth/register',
	'auth/logout' => 'auth/logout',

	// Admin
	'admin' => 'admin/index',
	'admin/categories' => 'admin/categories',
	'admin/category/create' => 'admin/category_create',
	'admin/category/edit/:id' => 'admin/category_edit/$1',
	'admin/category/delete/:id' => 'admin/category_delete/$1',
	'admin/articles' => 'admin/articles',
	'admin/articles/create' => 'admin/article_create',
	'admin/articles/edit/:id' => 'admin/article_edit/$1',
	'admin/articles/delete/:id' => 'admin/article_delete/$1',
	'admin/comments' => 'admin/comments',
	'admin/comments/approve/:id' => 'admin/comment_approve/$1',
	'admin/comments/delete/:id' => 'admin/comment_delete/$1',
);
