<?php

namespace App\Models;

use CodeIgniter\Model;

class AparaturModel extends Model
{
    protected $table            = 'aparatur_desa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama', 'jabatan', 'foto', 'sambutan', 'is_kades', 'urutan', 'periode'];
}