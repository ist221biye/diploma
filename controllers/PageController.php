<?php

namespace controllers;

use core\Controller;
use models\ContactMessage;

class PageController extends Controller
{
    /** Static "About Us" page */
    public function aboutAction(): string
    {
        return $this->render('views/page/about.php');
    }

    /** Contact form page */
    public function contactAction(): string
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $name    = trim($_POST['name']    ?? '');
            $email   = trim($_POST['email']   ?? '');
            $subject = trim($_POST['subject'] ?? '');
            $message = trim($_POST['message'] ?? '');

            $errors = [];
            if ($name === '' || mb_strlen($name) > 255) {
                $errors[] = 'Name is required (max 255 characters).';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'A valid email address is required.';
            }
            if ($message === '') {
                $errors[] = 'Message cannot be empty.';
            }

            if (!empty($errors)) {
                return $this->render('views/page/contact.php', [
                    'errors'  => $errors,
                    'old'     => $_POST,
                ]);
            }

            ContactMessage::create($name, $email, $subject, $message);

            return $this->render('views/page/contact.php', [
                'success' => true,
            ]);
        }

        return $this->render('views/page/contact.php');
    }
}
