<?php
namespace App\Core;

use App\Config\Database;
use PDO;

abstract class BaseModel
{
    // Child classes must override this property with their table name
    protected static $table;

    protected static function db()
    {
        return Database::connect();
    }

    protected static function tableName()
    {
        // Each child model must define a static $table property
        return static::$table;
    }

    public static function find($id)
    {
        $stmt = self::db()->prepare("SELECT * FROM " . static::tableName() . " WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function all()
    {
        $stmt = self::db()->query("SELECT * FROM " . static::tableName());
        return $stmt->fetchAll();
    }

    public static function insert(array $data)
    {
        $columns = implode(", ", array_keys($data));
        $placeholders = implode(", ", array_fill(0, count($data), '?'));
        $stmt = self::db()->prepare("INSERT INTO " . static::tableName() . " ($columns) VALUES ($placeholders)");
        return $stmt->execute(array_values($data));
    }

    public static function updateById($id, array $data)
    {
        $set = implode(", ", array_map(fn($key) => "$key = ?", array_keys($data)));
        $stmt = self::db()->prepare("UPDATE " . static::tableName() . " SET $set WHERE id = ?");
        return $stmt->execute([...array_values($data), $id]);
    }

    public static function deleteById($id)
    {
        $stmt = self::db()->prepare("DELETE FROM " . static::tableName() . " WHERE id = ?");
        return $stmt->execute([$id]);
    }
    public static function where($column, $value)
    {
        $stmt = self::db()->prepare("SELECT * FROM " . static::tableName() . " WHERE $column = ?");
        $stmt->execute([$value]);
        return $stmt->fetchAll();
    }
}
