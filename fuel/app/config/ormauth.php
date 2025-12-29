<?php

return array(
	'db_connection' => null,
	'db_write_connection' => null,
	'table_name' => 'users',
	'table_columns' => null,
	'cache_prefix' => 'auth',
	'guest_login' => true,
	'remember_me' => array(
		'enabled' => true,
		'cookie_name' => 'rmcookie',
		'expiration' => 86400 * 31,
	),
	'multiple_logins' => false,
	'login_hash_suffix' => 'change_this_suffix_in_production',
);

