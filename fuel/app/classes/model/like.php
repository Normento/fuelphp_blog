<?php

class Model_Like extends \Orm\Model
{
	protected static $_properties = array(
		'article_id',
		'user_id',
		'created_at',
	);

	protected static $_observers = array(
		'Orm\Observer_CreatedAt' => array(
			'events' => array('before_insert'),
			'mysql_timestamp' => false,
		),
	);

	protected static $_table_name = 'likes';

	protected static $_primary_key = array('article_id', 'user_id');

	protected static $_belongs_to = array(
		'article' => array(
			'key_from' => 'article_id',
			'model_to' => 'Model_Article',
			'key_to' => 'id',
		),
		'user' => array(
			'key_from' => 'user_id',
			'model_to' => '\Auth\Model\Auth_User',
			'key_to' => 'id',
		),
	);
}

