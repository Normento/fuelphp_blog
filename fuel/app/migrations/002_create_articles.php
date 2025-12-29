<?php

namespace Fuel\Migrations;

class Create_Articles
{
	function up()
	{
		\DBUtil::create_table('articles', array(
			'id' => array('type' => 'int', 'constraint' => 11, 'auto_increment' => true),
			'user_id' => array('type' => 'int', 'constraint' => 11),
			'title' => array('type' => 'varchar', 'constraint' => 255),
			'slug' => array('type' => 'varchar', 'constraint' => 255),
			'summary' => array('type' => 'text'),
			'content' => array('type' => 'text'),
			'published' => array('type' => 'smallint', 'constraint' => 1, 'default' => 0),
			'views' => array('type' => 'int', 'constraint' => 11, 'default' => 0),
			'created_at' => array('type' => 'int', 'constraint' => 11, 'default' => 0),
			'updated_at' => array('type' => 'int', 'constraint' => 11, 'default' => 0),
		), array('id'));
		
		\DBUtil::create_index('articles', 'slug', 'slug', 'UNIQUE');
		\DBUtil::create_index('articles', 'user_id', 'user_id');
		\DBUtil::create_index('articles', 'published', 'published');
	}

	function down()
	{
		\DBUtil::drop_table('articles');
	}
}

