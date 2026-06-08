<?php

namespace models;

use core\Core;

class ContactMessage
{
    protected static string $tableName = 'contact_messages';

    public static function create(string $name, string $email, string $subject, string $message): void
    {
        Core::getInstance()->db->insert(self::$tableName, [
            'name'    => $name,
            'email'   => $email,
            'subject' => $subject,
            'message' => $message,
        ]);
    }

    public static function getAll(): array
    {
        $db = Core::getInstance()->db;
        return $db->Run("SELECT * FROM " . self::$tableName . " ORDER BY id DESC");
    }

    public static function getById(int $id): ?array
    {
        $db   = Core::getInstance()->db;
        $rows = $db->SelectValuesAt(self::$tableName, '*', ['id' => $id]);
        return $rows[0] ?? null;
    }

    public static function delete(int $id): void
    {
        Core::getInstance()->db->DELETE(self::$tableName, ['id' => $id]);
    }
}
