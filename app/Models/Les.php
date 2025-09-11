<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Les extends Model
{
    use HasFactory;

  protected $table = 'lessen';
    protected $fillable = ['naam','omschrijving','starttijd','eindtijd','instructeur'];

public function reserveringen()
{
    return $this->hasMany(Reservering::class);
}
}

