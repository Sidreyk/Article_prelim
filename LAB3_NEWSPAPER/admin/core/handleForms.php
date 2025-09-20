<?php  
require_once '../classloader.php';

if (isset($_POST['insertNewUserBtn'])) {
	$username = htmlspecialchars(trim($_POST['username']));
	$email = htmlspecialchars(trim($_POST['email']));
	$password = trim($_POST['password']);
	$confirm_password = trim($_POST['confirm_password']);

	if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {

		if ($password == $confirm_password) {

			if (!$userObj->usernameExists($username)) {

				if ($userObj->registerUser($username, $email, $password)) {
					header("Location: ../login.php");
				}

				else {
					$_SESSION['message'] = "An error occured with the query!";
					$_SESSION['status'] = '400';
					header("Location: ../register.php");
				}
			}

			else {
				$_SESSION['message'] = $username . " as username is already taken";
				$_SESSION['status'] = '400';
				header("Location: ../register.php");
			}
		}
		else {
			$_SESSION['message'] = "Please make sure both passwords are equal";
			$_SESSION['status'] = '400';
			header("Location: ../register.php");
		}
	}
	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../register.php");
	}
}

if (isset($_POST['loginUserBtn'])) {
	$email = trim($_POST['email']);
	$password = trim($_POST['password']);

	if (!empty($email) && !empty($password)) {

		if ($userObj->loginUser($email, $password)) {
			header("Location: ../index.php");
		}
		else {
			$_SESSION['message'] = "Username/password invalid";
			$_SESSION['status'] = "400";
			header("Location: ../login.php");
		}
	}

	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../login.php");
	}

}

if (isset($_GET['logoutUserBtn'])) {
	$userObj->logout();
	header("Location: ../index.php");
}

if (isset($_POST['insertAdminArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$category_id = isset($_POST['category_id']) && !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
	$author_id = $_SESSION['user_id'];
	$image_url = null;
	if (!empty($_FILES['image']['name'])) {
		$uploadDir = __DIR__ . '/../../uploads/';
		if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }
		$filename = time() . '_' . basename($_FILES['image']['name']);
		$target = $uploadDir . $filename;
		if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
			$image_url = 'uploads/' . $filename;
		}
	}
	if ($articleObj->createArticle($title, $description, $author_id, $image_url, $category_id)) {
		header("Location: ../index.php");
	}
}

if (isset($_POST['editArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$category_id = isset($_POST['category_id']) && !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
	$article_id = $_POST['article_id'];
	$image_url = null;
	if (!empty($_FILES['image']['name'])) {
		$uploadDir = __DIR__ . '/../../uploads/';
		if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }
		$filename = time() . '_' . basename($_FILES['image']['name']);
		$target = $uploadDir . $filename;
		if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
			$image_url = 'uploads/' . $filename;
		}
	}
	if ($articleObj->updateArticle($article_id, $title, $description, $image_url, $category_id)) {
		header("Location: ../articles_submitted.php");
	}
}

if (isset($_POST['deleteArticleBtn'])) {
	$article_id = $_POST['article_id'];
	$article = $articleObj->getArticles($article_id);
	$ok = $articleObj->deleteArticle($article_id);
	if ($ok && $article) {
		$articleObj->notifyUser($article['author_id'], 'Your article "' . $article['title'] . '" was deleted by an admin.');
	}
	header("Location: ../index.php");
}

if (isset($_POST['updateArticleVisibility'])) {
	$article_id = $_POST['article_id'];
	$status = $_POST['status'];
	echo $articleObj->updateArticleVisibility($article_id,$status);
}

if (isset($_POST['decideEditRequest'])) {
	$request_id = (int)$_POST['request_id'];
	$accept = (int)$_POST['accept'] === 1;
	$articleObj->decideEditRequest($request_id, $accept);
	echo 1;
}

if (isset($_POST['requestEditAccess'])) {
	$article_id = (int)$_POST['article_id'];
	$requester_id = $_SESSION['user_id'];
	$articleObj->requestEditAccess($article_id, $requester_id);
	header("Location: ../index.php");
}

if (isset($_POST['insertCategoryBtn'])) {
	$category_name = htmlspecialchars(trim($_POST['category_name']));
	if (!empty($category_name)) {
		if ($categoryObj->addCategory($category_name)) {
			header("Location: ../categories.php");
		} else {
			$_SESSION['message'] = "An error occurred while adding the category.";
			$_SESSION['status'] = '400';
			header("Location: ../categories.php");
		}
	} else {
		$_SESSION['message'] = "Category name cannot be empty.";
		$_SESSION['status'] = '400';
		header("Location: ../categories.php");
	}
}

if (isset($_POST['deleteCategoryBtn'])) {
	$category_id = (int)$_POST['category_id'];
	if ($categoryObj->deleteCategory($category_id)) {
		header("Location: ../categories.php");
	} else {
		$_SESSION['message'] = "An error occurred while deleting the category.";
		$_SESSION['status'] = '400';
		header("Location: ../categories.php");
	}
}

if (isset($_POST['editCategoryBtn'])){
	$category_id = (int)$_POST['category_id'];
	$category_name = htmlspecialchars(trim($_POST['category_name']));
	if (!empty($category_name)) {
		if ($categoryObj->editCategory($category_id, $category_name)) {
			header("Location: ../categories.php");
		} else {
			$_SESSION['message'] = "An error occurred while editing the category.";
			$_SESSION['status'] = '400';
			header("Location: ../categories.php");
		}
	} else {
		$_SESSION['message'] = "Category name cannot be empty.";
		$_SESSION['status'] = '400';
		header("Location: ../categories.php");
	}
}