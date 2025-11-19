<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $table = 'm_kendaraan';
    protected $primaryKey = 'id_kendaraan';
    public $timestamps = true;
    
    protected $fillable = ['merk', 'jenis', 'nama', 'nopol'];
    
    protected $casts = [
        'id_kendaraan' => 'integer',
    ];

    public function titipan()
    {
        return $this->hasMany(Titipan::class, 'id_kendaraan', 'id_kendaraan');
    }
}