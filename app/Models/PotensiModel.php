<?php

namespace App\Models;

use CodeIgniter\Model;

class PotensiModel extends Model
{
    protected $table            = 'potensi_desa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['kategori', 'deskripsi', 'foto'];
}