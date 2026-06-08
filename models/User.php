<?php

namespace models;

use core\Core;
use core\DB;

class User
{
    protected static  $tableName = "User";
    public static function register($login, $password, $firstname, $lastname, $role)
    {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        \core\Core::getInstance()->db->insert(
            self::$tableName, [
                'login' => $login,
                'password' => $hashed,
                'firstname' => $firstname,
                'lastname' => $lastname,
                'role' => $role
            ]
        );
    }

    public function AuthenticateUser($userRow)
    {
        $login    = $userRow['login'];
        $password = $userRow['password'];

        $db    = Core::getInstance()->db;
        $users = $db->Run(
            "SELECT * FROM " . self::$tableName . " WHERE login = ?",
            [$login]
        );

        if (count($users) > 0 && password_verify($password, $users[0]['password'])) {
            return $users[0];
        }
        return false;
    }

    public static function IsUserAdmin()
    {
        $currentUser = self::GetCurrentUser();
        return $currentUser && $currentUser['role'] == 1;
    }

    public static function IsUserAuthenticated()
    {
        return isset($_SESSION['user']);
    }
    public  static function GetCurrentUser()
    {
        if(self::IsUserAuthenticated())
        {
            $user = $_SESSION['user'];
            $user = self::GetUserByID($user['id']);
            return $user;
        }

        else return null;
    }

    public static function GetUserByID($ID, $fields = null)
    {
        $db = Core::getInstance()->db;
        if ($fields == null) {
            $fields = "*";
        }
        $result = $db->SelectValuesAt(self::$tableName, $fields, ['id' => $ID]);
        if (count($result) > 0) {
            return $result[0];
        }
        return null;
    }
}
?>
