<?php

namespace Fuel\Migrations;

class Create_Categories
{
	function up()
	{
		\DBUtil::create_table('categories', array(
			'id' => array('type' => 'int', 'constraint' => 11, 'auto_increment' => true),
			'name' => array('type' => 'varchar', 'constraint' => 255),
			'slug' => array('type' => 'varchar', 'constraint' => 255),
			'description' => array('type' => 'text', 'null' => true),
			'created_at' => array('type' => 'int', 'constraint' => 11, 'default' => 0),
			'updated_at' => array('type' => 'int', 'constraint' => 11, 'default' => 0),
		), array('id'));
		
		\DBUtil::create_index('categories', 'slug', 'slug', 'UNIQUE');
	}

	function down()
	{
		\DBUtil::drop_table('categories');
	}
}

