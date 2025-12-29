<?php

namespace Fuel\Migrations;

class Create_Comments
{
	function up()
	{
		\DBUtil::create_table('comments', array(
			'id' => array('type' => 'int', 'constraint' => 11, 'auto_increment' => true),
			'article_id' => array('type' => 'int', 'constraint' => 11),
			'user_id' => array('type' => 'int', 'constraint' => 11),
			'content' => array('type' => 'text'),
			'approved' => array('type' => 'smallint', 'constraint' => 1, 'default' => 0),
			'created_at' => array('type' => 'int', 'constraint' => 11, 'default' => 0),
			'updated_at' => array('type' => 'int', 'constraint' => 11, 'default' => 0),
		), array('id'));
		
		\DBUtil::create_index('comments', 'article_id', 'article_id');
		\DBUtil::create_index('comments', 'user_id', 'user_id');
		\DBUtil::create_index('comments', 'approved', 'approved');
	}

	function down()
	{
		\DBUtil::drop_table('comments');
	}
}

