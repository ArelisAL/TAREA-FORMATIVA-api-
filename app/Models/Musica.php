<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
#[table('musicas')]
#[fillable(['nombre','duracion','genero','artista']) ]
class Musica extends Model
{
    
}