<?php

namespace App\Models;

use CodeIgniter\Model;

class UmkmModel extends Model
{
    protected $table            = 'umkm';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = ''; // Tabel umkm tidak memakai updated_at
    protected $allowedFields    = ['nama_usaha', 'pemilik', 'produk', 'deskripsi', 'foto', 'lokasi', 'kontak', 'created_at'];
}