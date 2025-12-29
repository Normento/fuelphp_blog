<?php

namespace Fuel\Migrations;

class Add_Salt_To_Users
{
	function up()
	{
		// Vérifier si la colonne salt existe déjà
		if (!\DBUtil::field_exists('users', 'salt'))
		{
			// PostgreSQL ne supporte pas AFTER, on ajoute simplement la colonne
			\DBUtil::add_fields('users', array(
				'salt' => array('type' => 'varchar', 'constraint' => 255, 'null' => true),
			));
		}
	}

	function down()
	{
		if (\DBUtil::field_exists('users', 'salt'))
		{
			\DBUtil::drop_fields('users', array('salt'));
		}
	}
}

