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

/**
 * -----------------------------------------------------------------------------
 *  Database settings for development environment
 * -----------------------------------------------------------------------------
 *
 *  These settings get merged with the global settings.
 *
 */

return array(
	'default' => array(
		'type'       => 'pdo',
		'connection' => array(
			'dsn'      => 'pgsql:host=localhost;port=5432;dbname=fuelphp_blog',
			'username' => 'postgres',
			'password' => 'admin',
		),
		'identifier' => '"',
		'table_prefix' => '',
		'charset' => NULL,
		'enable_cache' => true,
		'profiling' => false,
		'driver' => 'pgsql',
	),
);
