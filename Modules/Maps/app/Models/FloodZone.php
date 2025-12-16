<?php
namespace Modules\Maps\app\Models;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FloodZone extends Model
{
    // 1. Definisikan nama tabel secara eksplisit
    protected $table = 'tb_zona_banjir';

    // 2. Sesuaikan nama kolom jika berbeda dengan konvensi Laravel
    // Misal di DB nama kolomnya 'nama_lokasi', tapi di Laravel biasanya 'name'
    protected $fillable = [
        'nama_lokasi',
        'resiko',
        'deskripsi',
        'koordinat'
    ];

    // 3. Pastikan Casting JSON tetap ada
    protected $casts = [
        'koordinat' => 'array',
    ];
}
