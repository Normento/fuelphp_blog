<?php

class Model_Category extends \Orm\Model
{
	protected static $_properties = array(
		'id',
		'name',
		'slug',
		'description',
		'created_at',
		'updated_at',
	);

	protected static $_observers = array(
		'Orm\Observer_CreatedAt' => array(
			'events' => array('before_insert'),
			'mysql_timestamp' => false,
		),
		'Orm\Observer_UpdatedAt' => array(
			'events' => array('before_update'),
			'mysql_timestamp' => false,
		),
		'Orm\Observer_Slug' => array(
			'events' => array('before_insert', 'before_update'),
			'source' => 'name',
		),
	);

	protected static $_table_name = 'categories';

	protected static $_many_many = array(
		'articles' => array(
			'key_from' => 'id',
			'key_through_from' => 'category_id',
			'table_through' => 'article_categories',
			'key_through_to' => 'article_id',
			'model_to' => 'Model_Article',
			'key_to' => 'id',
		),
	);
}

