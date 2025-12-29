<?php

namespace Fuel\Migrations;

class Create_Article_Categories
{
	function up()
	{
		\DBUtil::create_table('article_categories', array(
			'article_id' => array('type' => 'int', 'constraint' => 11),
			'category_id' => array('type' => 'int', 'constraint' => 11),
		), array('article_id', 'category_id'));
		
		\DBUtil::create_index('article_categories', 'article_id', 'article_id');
		\DBUtil::create_index('article_categories', 'category_id', 'category_id');
	}

	function down()
	{
		\DBUtil::drop_table('article_categories');
	}
}

