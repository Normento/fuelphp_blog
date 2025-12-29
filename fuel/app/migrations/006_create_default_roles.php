<?php

namespace Fuel\Migrations;

class Create_Default_Roles
{
	function up()
	{
		// Vérifier si les rôles existent déjà
		$admin_exists = \DB::select()->from('users_roles')->where('name', 'Administrator')->execute();
		$user_exists = \DB::select()->from('users_roles')->where('name', 'User')->execute();

		// Créer le rôle admin s'il n'existe pas
		if (count($admin_exists) == 0)
		{
			\DB::insert('users_roles')->set(array(
				'name' => 'Administrator',
				'filter' => 'A',
				'user_id' => 0,
				'created_at' => time(),
				'updated_at' => time(),
			))->execute();
		}

		// Créer le rôle user s'il n'existe pas
		if (count($user_exists) == 0)
		{
			\DB::insert('users_roles')->set(array(
				'name' => 'User',
				'filter' => '',
				'user_id' => 0,
				'created_at' => time(),
				'updated_at' => time(),
			))->execute();
		}
	}

	function down()
	{
		\DB::delete('users_roles')->where('name', 'IN', array('Administrator', 'User'))->execute();
	}
}

