<?php

namespace Fuel\Migrations;

class Add_Image_To_Articles
{
	function up()
	{
		// Vérifier si la colonne image existe déjà
		if (!\DBUtil::field_exists('articles', 'image'))
		{
			\DBUtil::add_fields('articles', array(
				'image' => array('type' => 'varchar', 'constraint' => 255, 'null' => true),
			));
		}
	}

	function down()
	{
		if (\DBUtil::field_exists('articles', 'image'))
		{
			\DBUtil::drop_fields('articles', array('image'));
		}
	}
}

