<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class registroModel extends Model
{
    use HasFactory;
    protected $table='registro'; // aponto quem é a tabela do banco de dados que vai ser utilizada 
}
