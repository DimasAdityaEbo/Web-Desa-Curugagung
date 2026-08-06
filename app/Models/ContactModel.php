<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactModel extends Model
{
    protected $table            = 'kontak';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['alamat', 'maps', 'email', 'whatsapp', 'facebook', 'instagram', 'youtube', 'created_at', 'updated_at'];
}
