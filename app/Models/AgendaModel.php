<?php

namespace App\Models;

use CodeIgniter\Model;

class AgendaModel extends Model
{
    protected $table            = 'agenda';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = ''; // Tabel agenda tidak memakai updated_at
    protected $allowedFields    = ['nama_kegiatan', 'slug', 'deskripsi', 'lokasi', 'tgl_mulai', 'tgl_selesai', 'created_at'];
}