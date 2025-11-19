<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sewa extends Model
{
    protected $table = 'trans_sewa';
    protected $primaryKey = 'id_sewa';
    public $timestamps = true;
    
    protected $fillable = ['id_titip', 'tgl_awal', 'tgl_akhir'];
    
    protected $casts = [
        'id_sewa' => 'integer',
        'id_titip' => 'integer',
        'tgl_awal' => 'date',
        'tgl_akhir' => 'date',
    ];

    public function titipan()
    {
        return $this->belongsTo(Titipan::class, 'id_titip', 'id_titip');
    }
}