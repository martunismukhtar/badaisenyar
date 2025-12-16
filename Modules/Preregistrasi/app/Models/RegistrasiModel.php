<?php

namespace Modules\Preregistrasi\app\Models;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Login\Database\factories\ProsesloginFactory;

class RegistrasiModel extends Model
{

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
    public function getKodebayar($param)
    {
        $query = DB::connection('second_db')->selectOne("select z.* from 
        (select pin_id, pin_pin,regno from pin_lib where 
        pin_paid_flag='0' AND reversed_flag='0'
        order by rand() limit 50) z limit 1");
        return $query;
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
        $cek = DB::select("select status_daftar from datasiswa where no_register=?", [$regno]);
        if(count($cek)!=0)
        {
            $query = DB::table('datasiswa')
            ->where('no_register', $regno)
            ->update(['status_daftar' => '2']);
            return $query;
        }
    }
    public function UpdateKodeBayar($nama,$tanggal_lahir,$tanggal_isi_biodata,$regno,$fakultas,
    $jenjang,
    $prodi,
    $kd_fjjp7,
    $angkatan,
    $paid_type,
    $id_periode,
    $semester)
    {
        $query = DB::connection('second_db')->table('pin_lib')
        ->where('regno', $regno)
        ->update(['pin_paid_flag' => '1'
        ,'nama'=>$nama
        ,'dob'=>$tanggal_lahir
        ,'fakultas'=>$fakultas
        ,'jenjang'=>$jenjang
        ,'prodi'=>$prodi
        ,'angkatan'=>$angkatan
        ,'kd_fjjp7'=>$kd_fjjp7
        ,'paid_type'=>$paid_type
        ,'id_periode'=>$id_periode
        ,'semester'=>$semester
        ,'waktu_simpan_biodata'=>$tanggal_isi_biodata]);
        return $query;
    }
    public function getRegnoExist($param)
    {
        $query = DB::selectOne("select * from datasiswa where 
        no_register=?",[$param]);
        return $query;
    }
    public function InsertPregistrasi($data)
    {
        $query = DB::table('datasiswa')->insert([$data]);
        return $query;
    }
}
