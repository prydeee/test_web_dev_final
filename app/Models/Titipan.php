<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Titipan extends Model
{
    protected $table = 'trans_titip';
    protected $primaryKey = 'id_titip';
    public $timestamps = true;
    
    protected $fillable = ['id_kendaraan', 'tgl_titip', 'harga_sewa', 'tgl_berakhir'];
    
    protected $casts = [
        'id_titip' => 'integer',
        'id_kendaraan' => 'integer',
        'tgl_titip' => 'date',
        'tgl_berakhir' => 'date',
        'harga_sewa' => 'integer',
    ];

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'id_kendaraan', 'id_kendaraan');
    }

    public function sewas()
    {
        return $this->hasMany(Sewa::class, 'id_titip', 'id_titip');
    }
}