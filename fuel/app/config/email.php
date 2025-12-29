<?php
/**
 * Email configuration for blog application
 *
 * @package    app
 * @version    1.0
 */

return array(
	'default_setup' => 'default',
	
	'setups' => array(
		'default' => array(),
	),
	
	'defaults' => array(
		'useragent' => 'FuelPHP Blog',
		'driver' => 'smtp',
		'is_html' => true,
		'charset' => 'utf-8',
		'encode_headers' => true,
		'encoding' => '8bit',
		'priority' => \Email::P_NORMAL,
		
		'from' => array(
			'email' => 'noreply@admin.com',
			'name'  => 'FUEL PHP',
		),
		
		'force_to' => null,
		'validate' => true,
		'auto_attach' => true,
		'generate_alt' => true,
		'force_mixed' => false,
		'wordwrap' => 76,
		'sendmail_path' => '/usr/sbin/sendmail',
		
		'smtp' => array(
			'host'     => 'localhost',
			'port'     => 1025,
			'username' => 'noreply@admin.com',
			'password' => 'admin',
			'timeout'  => 5,
			'starttls' => false,
			'options'  => array(),
		),
		
		'newline' => "\n",
		'attach_paths' => array(
			'',
			DOCROOT,
		),
		'return_path' => false,
		'remove_html_comments' => true,
		'relative_protocol_replacement' => false,
	),
);

