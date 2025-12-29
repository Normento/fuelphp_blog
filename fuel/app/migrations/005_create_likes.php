<?php

namespace Fuel\Migrations;

class Create_Likes
{
	function up()
	{
		\DBUtil::create_table('likes', array(
			'article_id' => array('type' => 'int', 'constraint' => 11, 'null' => false),
			'user_id' => array('type' => 'int', 'constraint' => 11, 'null' => false),
			'created_at' => array('type' => 'int', 'constraint' => 11, 'default' => 0),
		), array('article_id', 'user_id'));
		
		\DBUtil::create_index('likes', 'article_id', 'article_id');
		\DBUtil::create_index('likes', 'user_id', 'user_id');
	}

	function down()
	{
		\DBUtil::drop_table('likes');
	}
}

