<?php

namespace Modules\Login\app\Models;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Login\Database\factories\ProsesloginFactory;

class Proseslogin extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];
    
    protected static function newFactory(): ProsesloginFactory
    {
        //return ProsesloginFactory::new();
    }
    public function verifikasiLogin($id_bayar,$pin)
    {
        //cek apakah mahasiswa tersebut sudah melakukan proses pembayaran
            $query = DB::connection('second_db')->table('pin_lib')
            ->select('pin_id', 'pin_pin','paid_type','regno')
            ->where('pin_id', $id_bayar)
            ->where('pin_pin', $pin)
            ->where('pin_paid_flag', '2')
            ->where('reversed_flag', '0');

            $row = $query->count();
            if($row!=0)
            {
                $data['sql'] = $query->first();
                $data['pesan'] = true;
                
            }
            else
            {
                $data['sql'] = "";
                $data['pesan'] = false;
            }
            return $data;
    }
    public function updateTglLogin($regno)
    {
            $param_tgl_login = date("Y-m-d H:i:s");
            $query = DB::table('datasiswa')
            ->where('no_register', $regno)
            ->update(['tgl_login' => $param_tgl_login]);
            return $query;
    }
    public function UpdateStatusDaftar($regno)
    {
        $cek = DB::select("select status_daftar from"
        . " datasiswa where no_register=?", [$regno]);
        if(count($cek)!=0)
        {
            $query = DB::table('datasiswa')
            ->where('no_register', $regno)
            ->update(['status_daftar' => '2']);
            return $query;
        }
    }
}
