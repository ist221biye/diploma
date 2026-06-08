<?php

namespace controllers;

use core\Controller;
use models\Category;
use models\User;

class CategoryController extends Controller
{
    /** Public: list all categories */
    public function indexAction(): string
    {
        $categories = Category::getAll();
        return $this->render('views/category/index.php', ['categories' => $categories]);
    }

    /** Admin: create a new category */
    public function createAction(): string
    {
        if (!User::IsUserAdmin()) {
            header('Location: /main/index');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $name = trim($_POST['name'] ?? '');
            if ($name === '' || mb_strlen($name) > 100) {
                return $this->render('views/category/form.php', [
                    'errors' => ['Category name is required (max 100 chars).'],
                    'category' => null,
                ]);
            }
            Category::create($name);
            header('Location: /admin/dashboard');
            exit();
        }

        return $this->render('views/category/form.php', ['category' => null]);
    }

    /** Admin: edit an existing category */
    public function editAction(): string
    {
        if (!User::IsUserAdmin()) {
            header('Location: /main/index');
            exit();
        }

        $id       = intval($_GET['id'] ?? 0);
        $category = Category::getById($id);
        if (!$category) {
            header('Location: /admin/dashboard');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $name = trim($_POST['name'] ?? '');
            if ($name === '' || mb_strlen($name) > 100) {
                return $this->render('views/category/form.php', [
                    'errors' => ['Category name is required (max 100 chars).'],
                    'category' => $category,
                ]);
            }
            Category::update($id, $name);
            header('Location: /admin/dashboard');
            exit();
        }

        return $this->render('views/category/form.php', ['category' => $category]);
    }

    /** Admin: delete a category */
    public function deleteAction(): void
    {
        if (!User::IsUserAdmin()) {
            header('Location: /main/index');
            exit();
        }
        $id = intval($_GET['id'] ?? 0);
        Category::delete($id);
        header('Location: /admin/dashboard');
        exit();
    }
}
