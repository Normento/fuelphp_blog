<?php

class Controller_Admin extends Controller
{
	public function before()
	{
		parent::before();

		if (!\Auth::check()) {
			\Response::redirect('/auth/login?redirect=' . \Uri::current());
		}

		// Vérifier si l'utilisateur est admin
		$user_id_array = \Auth::get_user_id();
		$user_id = $user_id_array ? $user_id_array[1] : null;
		$user = \Auth\Model\Auth_User::find($user_id);
		$is_admin = false;
		foreach ($user->roles as $role) {
			if ($role->name === 'Administrator') {
				$is_admin = true;
				break;
			}
		}

		if (!$is_admin) {
			\Session::set_flash('error', 'Accès refusé. Vous devez être administrateur.');
			\Response::redirect('/blog');
		}
	}

	public function action_index()
	{
		$data = array(
			'articles_count' => Model_Article::query()->count(),
			'categories_count' => Model_Category::query()->count(),
			'comments_count' => Model_Comment::query()->count(),
			'pending_comments' => Model_Comment::query()->where('approved', 0)->count(),
		);

		return \Response::forge(\View::forge('admin/index', $data));
	}

	// Gestion des catégories
	public function action_categories()
	{
		$categories = Model_Category::query()->order_by('name', 'asc')->get();
		return \Response::forge(\View::forge('admin/categories', array('categories' => $categories)));
	}

	public function action_category_create()
	{
		$val = \Validation::forge();
		$val->add_field('name', 'Nom', 'required|min_length[2]|max_length[255]');
		$val->add_field('description', 'Description', 'max_length[1000]');

		if ($val->run()) {
			$category = Model_Category::forge(array(
				'name' => \Input::post('name'),
				'description' => \Input::post('description', ''),
			));
			$category->save();

			\Session::set_flash('success', 'Catégorie créée avec succès.');
			\Response::redirect('/admin/categories');
		}

		return \Response::forge(\View::forge('admin/category_form'));
	}

	public function action_category_edit($id = null)
	{
		if (!$id) {
			\Response::redirect('/admin/categories');
		}

		$category = Model_Category::find($id);
		if (!$category) {
			\Response::redirect('/admin/categories');
		}

		$val = \Validation::forge();
		$val->add_field('name', 'Nom', 'required|min_length[2]|max_length[255]');
		$val->add_field('description', 'Description', 'max_length[1000]');

		if ($val->run()) {
			$category->name = \Input::post('name');
			$category->description = \Input::post('description', '');
			$category->save();

			\Session::set_flash('success', 'Catégorie modifiée avec succès.');
			\Response::redirect('/admin/categories');
		}

		return \Response::forge(\View::forge('admin/category_form', array('category' => $category)));
	}

	public function action_category_delete($id = null)
	{
		if ($id) {
			$category = Model_Category::find($id);
			if ($category) {
				$category->delete();
				\Session::set_flash('success', 'Catégorie supprimée.');
			}
		}
		\Response::redirect('/admin/categories');
	}

	// Gestion des articles
	public function action_articles()
	{
		$articles = Model_Article::query()
			->order_by('created_at', 'desc')
			->get();
		return \Response::forge(\View::forge('admin/articles', array('articles' => $articles)));
	}

	public function action_article_create()
	{
		$categories = Model_Category::query()->order_by('name', 'asc')->get();

		$val = \Validation::forge();
		$val->add_field('title', 'Titre', 'required|min_length[3]|max_length[255]');
		$val->add_field('summary', 'Résumé', 'required|min_length[10]');
		$val->add_field('content', 'Contenu', 'required|min_length[20]');
		$val->add_field('published', 'Publié', 'valid_string[numeric]');
		// Les catégories sont optionnelles, on les vérifie manuellement

		if ($val->run()) {
			try {
				// Gérer l'upload de l'image
				$image_path = null;
				$uploaded_file = \Input::file('image');
				
				if ($uploaded_file && $uploaded_file['error'] === UPLOAD_ERR_OK) {
					$config = array(
						'path' => DOCROOT . 'assets/uploads/articles/',
						'randomize' => true,
						'ext_whitelist' => array('img', 'jpg', 'jpeg', 'gif', 'png'),
						'max_size' => 5242880, // 5MB
					);
					
					try {
						\Upload::process($config);
						
						if (\Upload::is_valid()) {
							\Upload::save();
							$uploaded_files = \Upload::get_files();
							if (!empty($uploaded_files) && isset($uploaded_files[0]['saved_as'])) {
								$image_path = 'assets/uploads/articles/' . $uploaded_files[0]['saved_as'];
							}
						} else {
							$errors = \Upload::get_errors();
							if (!empty($errors)) {
								\Session::set_flash('error', 'Erreur upload image: ' . implode(', ', array_column($errors, 'error')));
							}
						}
					} catch (\Exception $e) {
						\Session::set_flash('error', 'Erreur lors de l\'upload de l\'image: ' . $e->getMessage());
					}
				}
				
				$article = Model_Article::forge(array(
					'user_id' => \Auth::get_user_id()[1],
					'title' => \Input::post('title'),
					'summary' => \Input::post('summary'),
					'content' => \Input::post('content'),
					'image' => $image_path,
					'published' => \Input::post('published', 0) ? 1 : 0,
				));
				$article->save();

				// Associer les catégories
				$category_ids = \Input::post('categories', array());
				if (!empty($category_ids) && is_array($category_ids)) {
					$categories = Model_Category::query()
						->where('id', 'IN', $category_ids)
						->get();
					
					foreach ($categories as $category) {
						\DB::insert('article_categories')
							->set(array(
								'article_id' => $article->id,
								'category_id' => $category->id,
							))
							->execute();
					}
				}

				\Session::set_flash('success', 'Article créé avec succès.');
				\Response::redirect('/admin/articles');
			} catch (\Exception $e) {
				\Session::set_flash('error', 'Erreur lors de la création de l\'article: ' . $e->getMessage());
				\Log::error('Erreur création article: ' . $e->getMessage());
			}
		} else {
			// Afficher les erreurs de validation
			$errors = $val->error();
			if (!empty($errors)) {
				$error_messages = array();
				foreach ($errors as $field => $error) {
					// $error est un objet Validation_Error
					if (is_object($error) && method_exists($error, 'get_message')) {
						$error_messages[] = $field . ': ' . $error->get_message();
					} else {
						$error_messages[] = $field . ': Erreur de validation';
					}
				}
				\Session::set_flash('error', 'Erreurs de validation: ' . implode(' | ', $error_messages));
			} else {
				// Si pas d'erreurs mais validation échouée, afficher un message générique
				if (\Input::method() === 'POST') {
					\Session::set_flash('error', 'Le formulaire n\'a pas été validé. Vérifiez que tous les champs requis sont remplis correctement.');
				}
			}
		}

		return \Response::forge(\View::forge('admin/article_form', array('categories' => $categories)));
	}

	public function action_article_edit($id = null)
	{
		if (!$id) {
			\Response::redirect('/admin/articles');
		}

		$article = Model_Article::find($id);
		if (!$article) {
			\Response::redirect('/admin/articles');
		}

		$categories = Model_Category::query()->order_by('name', 'asc')->get();

		$val = \Validation::forge();
		$val->add_field('title', 'Titre', 'required|min_length[3]|max_length[255]');
		$val->add_field('summary', 'Résumé', 'required|min_length[10]');
		$val->add_field('content', 'Contenu', 'required|min_length[20]');
		$val->add_field('published', 'Publié', 'valid_string[numeric]');
		// Les catégories sont optionnelles, on les vérifie manuellement

		if ($val->run()) {
			// Gérer l'upload de l'image si une nouvelle image est fournie
			$uploaded_file = \Input::file('image');
			
			if ($uploaded_file && $uploaded_file['error'] === UPLOAD_ERR_OK) {
				$config = array(
					'path' => DOCROOT . 'assets/uploads/articles/',
					'randomize' => true,
					'ext_whitelist' => array('img', 'jpg', 'jpeg', 'gif', 'png'),
					'max_size' => 5242880, // 5MB
				);
				
				try {
					\Upload::process($config);
					
					if (\Upload::is_valid()) {
						\Upload::save();
						$uploaded_files = \Upload::get_files();
						if (!empty($uploaded_files) && isset($uploaded_files[0]['saved_as'])) {
							// Supprimer l'ancienne image si elle existe
							if ($article->image && file_exists(DOCROOT . $article->image)) {
								@unlink(DOCROOT . $article->image);
							}
							$article->image = 'assets/uploads/articles/' . $uploaded_files[0]['saved_as'];
						}
					} else {
						$errors = \Upload::get_errors();
						if (!empty($errors)) {
							\Session::set_flash('error', 'Erreur upload image: ' . implode(', ', array_column($errors, 'error')));
						}
					}
				} catch (\Exception $e) {
					\Session::set_flash('error', 'Erreur lors de l\'upload de l\'image: ' . $e->getMessage());
				}
			}
			
			$article->title = \Input::post('title');
			$article->summary = \Input::post('summary');
			$article->content = \Input::post('content');
			$article->published = \Input::post('published', 0) ? 1 : 0;
			$article->save();

			// Mettre à jour les catégories
			$category_ids = \Input::post('categories', array());
			if (is_array($category_ids)) {
				// Supprimer toutes les associations existantes
				\DB::delete('article_categories')
					->where('article_id', $article->id)
					->execute();
				
				// Ajouter les nouvelles associations
				if (!empty($category_ids)) {
					$categories = Model_Category::query()
						->where('id', 'IN', $category_ids)
						->get();
					
					foreach ($categories as $category) {
						\DB::insert('article_categories')
							->set(array(
								'article_id' => $article->id,
								'category_id' => $category->id,
							))
							->execute();
					}
				}
			}

			\Session::set_flash('success', 'Article modifié avec succès.');
			\Response::redirect('/admin/articles');
		}

		$selected_categories = array();
		foreach ($article->categories as $cat) {
			$selected_categories[] = $cat->id;
		}

		return \Response::forge(\View::forge('admin/article_form', array(
			'article' => $article,
			'categories' => $categories,
			'selected_categories' => $selected_categories,
		)));
	}

	public function action_article_delete($id = null)
	{
		if ($id) {
			$article = Model_Article::find($id);
			if ($article) {
				$article->delete();
				\Session::set_flash('success', 'Article supprimé.');
			}
		}
		\Response::redirect('/admin/articles');
	}

	// Gestion des commentaires
	public function action_comments()
	{
		$comments = Model_Comment::query()
			->order_by('created_at', 'desc')
			->get();
		return \Response::forge(\View::forge('admin/comments', array('comments' => $comments)));
	}

	public function action_comment_approve($id = null)
	{
		if ($id) {
			$comment = Model_Comment::find($id);
			if ($comment) {
				$comment->approved = 1;
				$comment->save();
				\Session::set_flash('success', 'Commentaire approuvé.');
			}
		}
		\Response::redirect('/admin/comments');
	}

	public function action_comment_delete($id = null)
	{
		if ($id) {
			$comment = Model_Comment::find($id);
			if ($comment) {
				$comment->delete();
				\Session::set_flash('success', 'Commentaire supprimé.');
			}
		}
		\Response::redirect('/admin/comments');
	}
}

