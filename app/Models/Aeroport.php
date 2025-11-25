<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aeroport extends Model {
    protected $table = 'aeroporturi';
    public $timestamps = false;

    protected $fillable = ['name', 'city', 'region', 'country'];
}