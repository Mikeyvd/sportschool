<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Les;


class Reservering extends Model
{
    use HasFactory;

      protected $table = 'reserveringen'; // forceert Laravel om de juiste tabel te gebruiken

    protected $fillable = [
        'user_id',
        'les_id',
    ];

    // Elke reservering hoort bij een gebruiker
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Elke reservering hoort bij een les
    public function les()
    {
        return $this->belongsTo(Les::class);
    }
}
