<?php

class Controller_Auth extends Controller
{
	public function action_login()
	{
		if (\Auth::check()) {
			\Response::redirect('/blog');
		}

		$val = \Validation::forge();
		$val->add_field('email', 'Email', 'required|valid_email');
		$val->add_field('password', 'Password', 'required|min_length[6]');

		if ($val->run()) {
			$email = \Input::post('email');
			$password = \Input::post('password');

			if (\Auth::login($email, $password)) {
				\Response::redirect(\Input::post('redirect', '/blog'));
			} else {
				\Session::set_flash('error', 'Email ou mot de passe incorrect.');
			}
		}

		return \Response::forge(\View::forge('auth/login'));
	}

	public function action_register()
	{
		if (\Auth::check()) {
			\Response::redirect('/blog');
		}

		$val = \Validation::forge();
		$val->add_field('username', 'Username', 'required|min_length[3]|max_length[50]');
		$val->add_field('email', 'Email', 'required|valid_email');
		$val->add_field('password', 'Password', 'required|min_length[6]');
		$val->add_field('password_confirm', 'Confirm Password', 'required|match_field[password]');

		if ($val->run()) {
			try {
				$user = \Auth::create_user(
					\Input::post('username'),
					\Input::post('password'),
					\Input::post('email')
				);

				// Assigner le rôle User par défaut
				$user_role = \Auth\Model\Auth_Role::query()->where('name', 'User')->get_one();
				if ($user_role) {
					$user->roles[] = $user_role;
					$user->save();
				}

				\Auth::login(\Input::post('email'), \Input::post('password'));
				\Session::set_flash('success', 'Inscription réussie !');
				\Response::redirect('/blog');
			} catch (\Exception $e) {
				\Session::set_flash('error', 'Erreur lors de l\'inscription : ' . $e->getMessage());
			}
		}

		return \Response::forge(\View::forge('auth/register'));
	}

	public function action_logout()
	{
		\Auth::logout();
		\Session::set_flash('success', 'Vous avez été déconnecté.');
		\Response::redirect('/blog');
	}
}

