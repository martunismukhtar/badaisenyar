<?php

namespace Modules\ManajemenUser\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Modules\ManajemenUser\Database\factories\ManajemenUserFactory;

class ManajemenUser extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];
    
    protected static function newFactory(): ManajemenUserFactory
    {
        //return ManajemenUserFactory::new();
    }

    public static function users()
    {
        $sql = DB::table('users')
        ->leftJoin('hak_akses_ptn', 'users.username', '=', 'hak_akses_ptn.username')
        ->leftJoin('leveluser', 'hak_akses_ptn.id_level', '=', 'leveluser.id_level')
        ->select('users.username', 'users.id', DB::raw('GROUP_CONCAT(leveluser.id_level SEPARATOR \', \') as id_level'))
        ->groupBy('users.username');

        return $sql;
    }

    public static function userRoleAvailable($username, $nama_level)
    {
        $sql = DB::select('SELECT * FROM leveluser WHERE nama_level NOT IN (SELECT nama_level FROM leveluser WHERE id_level IN (SELECT id_level FROM hak_akses_ptn WHERE username = ?)) AND nama_level != ?', [$username, $nama_level]);

        if(count($sql)!=0)
        {
            foreach($sql as $obj) {
                echo '<option value="'.$obj->id_level.'">'.$obj->nama_level.'</option>';
            }
        }
    }
}
