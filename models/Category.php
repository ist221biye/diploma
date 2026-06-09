<?php

namespace models;

use core\Core;

class Category
{
    protected static string $tableName = 'categories';

    public static function getAll(): array
    {
        $db = Core::getInstance()->db;
        return $db->Run("SELECT * FROM " . self::$tableName . " ORDER BY name ASC");
    }

    public static function getById(int $id): ?array
    {
        $db   = Core::getInstance()->db;
        $rows = $db->SelectValuesAt(self::$tableName, '*', ['id' => $id]);
        return $rows[0] ?? null;
    }

    public static function create(string $name): void
    {
        Core::getInstance()->db->insert(self::$tableName, ['name' => $name]);
    }

    public static function update(int $id, string $name): void
    {
        Core::getInstance()->db->UPDATE(self::$tableName, ['name' => $name], ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        Core::getInstance()->db->DELETE(self::$tableName, ['id' => $id]);
    }
}
