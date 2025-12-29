<?php

class Controller_Blog extends Controller
{
	public function action_index()
	{
		$category_id = \Input::get('category', null);
		$search = \Input::get('search', null);

		$query = Model_Article::query()
			->where('published', 1)
			->order_by('created_at', 'desc');

		if ($category_id) {
			$query->related('categories')
				->where('categories.id', $category_id);
		}

		if ($search) {
			$query->where_open()
				->where('title', 'like', '%' . $search . '%')
				->or_where('summary', 'like', '%' . $search . '%')
				->or_where('content', 'like', '%' . $search . '%')
				->where_close();
		}

		$articles = $query->get();
		$categories = Model_Category::query()->get();

		$data = array(
			'articles' => $articles,
			'categories' => $categories,
			'selected_category' => $category_id,
			'search' => $search,
		);

		return \Response::forge(\View::forge('blog/index', $data));
	}

	public function action_view($slug = null)
	{
		if (!$slug) {
			\Response::redirect('/blog');
		}

		$article = Model_Article::query()
			->where('slug', $slug)
			->where('published', 1)
			->get_one();

		if (!$article) {
			\Response::redirect('/blog');
		}

		// Incrémenter les vues
		$article->views++;
		$article->save();

		// Charger les commentaires approuvés
		$comments = Model_Comment::query()
			->where('article_id', $article->id)
			->where('approved', 1)
			->order_by('created_at', 'asc')
			->get();

		$data = array(
			'article' => $article,
			'comments' => $comments,
			'is_liked' => \Auth::check() ? $article->is_liked_by_user(\Auth::get_user_id()[1]) : false,
		);

		return \Response::forge(\View::forge('blog/view', $data));
	}

	public function action_like($article_id = null)
	{
		if (!\Auth::check()) {
			\Session::set_flash('error', 'Vous devez être connecté pour liker un article.');
			\Response::redirect_back();
		}

		if (!$article_id) {
			\Response::redirect('/blog');
		}

		$article = Model_Article::query()->where('id', $article_id)->get_one();
		if (!$article) {
			\Response::redirect('/blog');
		}

		$user_id = \Auth::get_user_id()[1];

		// Vérifier si déjà liké
		$existing_like = Model_Like::query()
			->where('article_id', $article_id)
			->where('user_id', $user_id)
			->get_one();

		if ($existing_like) {
			// Supprimer le like directement avec SQL
			\DB::delete('likes')
				->where('article_id', $article_id)
				->where('user_id', $user_id)
				->execute();
			\Session::set_flash('success', 'Like retiré.');
		} else {
			// Utiliser une insertion directe pour éviter les problèmes avec les clés primaires composites
			try {
				\DB::insert('likes')
					->set(array(
						'article_id' => $article_id,
						'user_id' => $user_id,
						'created_at' => time(),
					))
					->execute();
				\Session::set_flash('success', 'Article liké !');
			} catch (\Exception $e) {
				\Session::set_flash('error', 'Erreur lors du like: ' . $e->getMessage());
			}
		}

		\Response::redirect_back();
	}

	public function action_comment($article_id = null)
	{
		if (!\Auth::check()) {
			\Session::set_flash('error', 'Vous devez être connecté pour commenter.');
			\Response::redirect_back();
		}

		if (!$article_id) {
			\Response::redirect('/blog');
		}

		$article = Model_Article::query()->where('id', $article_id)->get_one();
		if (!$article) {
			\Response::redirect('/blog');
		}

		$val = \Validation::forge();
		$val->add_field('content', 'Commentaire', 'required|min_length[3]');

		if ($val->run()) {
			$comment = Model_Comment::forge(array(
				'article_id' => $article_id,
				'user_id' => \Auth::get_user_id()[1],
				'content' => \Input::post('content'),
				'approved' => 0, // Nécessite approbation admin
			));
			$comment->save();

			// Envoyer un email à l'admin
			$this->send_comment_notification($article, $comment);

			\Session::set_flash('success', 'Votre commentaire a été soumis et sera publié après approbation.');
		} else {
			\Session::set_flash('error', 'Erreur : ' . implode(', ', $val->error()));
		}

		\Response::redirect('/blog/view/' . $article->slug);
	}

	protected function send_comment_notification($article, $comment)
	{
		try {
			$user = \Auth\Model\Auth_User::find($comment->user_id);
			$admin_users = \Auth\Model\Auth_User::query()
				->related('roles')
				->where('roles.name', 'Administrator')
				->get();

			foreach ($admin_users as $admin) {
				$email = \Email::forge();
				$email->from(\Config::get('email.defaults.from.email'), \Config::get('email.defaults.from.name'));
				$email->to($admin->email);
				$email->subject('Nouveau commentaire sur l\'article : ' . $article->title);
				$email->html_body(\View::forge('emails/comment_notification', array(
					'article' => $article,
					'comment' => $comment,
					'user' => $user,
				))->render());

				$email->send();
			}
		} catch (\Exception $e) {
			\Log::error('Erreur envoi email notification commentaire: ' . $e->getMessage());
		}
	}
}

