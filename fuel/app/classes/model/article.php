<?php

class Model_Article extends \Orm\Model
{
	protected static $_properties = array(
		'id',
		'user_id',
		'title',
		'slug',
		'summary',
		'content',
		'image',
		'published',
		'views',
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
			'source' => 'title',
		),
	);

	protected static $_table_name = 'articles';

	protected static $_belongs_to = array(
		'user' => array(
			'key_from' => 'user_id',
			'model_to' => '\Auth\Model\Auth_User',
			'key_to' => 'id',
		),
	);

	protected static $_many_many = array(
		'categories' => array(
			'key_from' => 'id',
			'key_through_from' => 'article_id',
			'table_through' => 'article_categories',
			'key_through_to' => 'category_id',
			'model_to' => 'Model_Category',
			'key_to' => 'id',
		),
	);

	protected static $_has_many = array(
		'comments' => array(
			'key_from' => 'id',
			'model_to' => 'Model_Comment',
			'key_to' => 'article_id',
			'cascade_delete' => true,
		),
		'likes' => array(
			'key_from' => 'id',
			'model_to' => 'Model_Like',
			'key_to' => 'article_id',
			'cascade_delete' => true,
		),
	);

	public function get_likes_count()
	{
		return count($this->likes);
	}

	public function is_liked_by_user($user_id)
	{
		if (!$user_id) {
			return false;
		}
		$like = Model_Like::query()
			->where('article_id', $this->id)
			->where('user_id', $user_id)
			->get_one();
		return $like ? true : false;
	}
}

