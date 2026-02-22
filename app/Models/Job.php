<?php

namespace App\Models;

use App\Core\BaseModel;
use App\Models\JobCost;

class Job extends BaseModel
{
    protected static $table = 'jobs';

    public static function costs($id)
    {
        return JobCost::findbyId($id);
    }
    public static function findByClientId($clientId)
    {
        $stmt = self::db()->prepare("SELECT * FROM jobs WHERE client_id = ? ORDER BY created_at DESC");
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }
}
