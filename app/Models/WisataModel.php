<?php

namespace App\Models;

use CodeIgniter\Model;

class WisataModel extends Model
{
    protected $table            = 'wisata';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = ''; // Tabel wisata tidak memakai updated_at
    protected $allowedFields    = ['nama_wisata', 'deskripsi', 'foto', 'jam_buka', 'harga_tiket', 'link_gmaps', 'created_at'];
}