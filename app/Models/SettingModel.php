<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table            = 'settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['key_name', 'value', 'updated_at'];

    // Helper untuk mengambil nilai setting berdasarkan key_name dengan cepat
    public function getSetting($key)
    {
        $row = $this->where('key_name', $key)->first();
        return $row ? $row['value'] : null;
    }
}