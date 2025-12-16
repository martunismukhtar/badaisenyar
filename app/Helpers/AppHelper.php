<?php

namespace App\Helpers;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Session;
use Illuminate\Support\Facades\Route;
use Carbon\Carbon;

class AppHelper
{
    public static function escape_like(string $value, string $char = '\\'): string
    {
        return str_replace(
            [$char, '%', '_'],
            [$char . $char, $char . '%', $char . '_'],
            $value
        );
    }
    public static function name_app()
    {
        return "Aplikasi SMMPTN Barat 2024";
    }
    public static function viewtgljquery($tgl) {
        $tglex = explode("-", $tgl);
        $tgl = $tglex[1] . "/" . $tglex[2] . "/" . $tglex[0];
        return $tgl;
    }
    
    public static function tglinsertdata($tgl) {
        $tglex = explode("/", $tgl);
        $tgl = $tglex[2] . "-" . $tglex[1] . "-" . $tglex[0];
        return $tgl;
    }
    
    public static function viewtglweb($tgl) {
        $tglex = explode("-", $tgl);
        $tgl = $tglex[2] . "/" . $tglex[1] . "/" . $tglex[0];
        return $tgl;
    }
    
    public static function isDateFormat($dateString)
    {
        date_default_timezone_set("Asia/Jakarta"); 
        // Menentukan format tanggal yang diinginkan
        $dateFormat = 'Y-m-d'; // Sesuaikan dengan format tanggal yang diharapkan
    
        // Mengubah string menjadi objek DateTime
        $dateObj = Carbon::createFromFormat($dateFormat, $dateString);
    
        // Memeriksa apakah tanggal valid sesuai dengan format yang diinginkan
        return $dateObj && $dateObj->format($dateFormat) === $dateString;
    }
    
    public static  function desimal($nilai) {
        return $nilai = number_format($nilai, 0, ",", ".");
    }

    public static function dataSiswa($regno)
    {
        $sql = DB::table('datasiswa')->where('no_register', $regno)->first();
        return $sql;
    }
    public static function dataSiswaByIdBayar($id_bayar)
    {
        $sql = DB::table('datasiswa')->where('id_bayar', $id_bayar)->first();
        return $sql;
    }

    public static function dataSiswaByNik($nik)
    {
        $sql = DB::table('datasiswa')->where('nik', $nik)->first();
        return $sql;
    }
    public static function dataSiswaByNikPeriode($nik,$periode)
    {
        $sql = DB::table('datasiswa')->where('nik', $nik)->where('id_periode', $periode)->first();
        return $sql;
    }

    public static function jenisKelamin($jenis_kelamin)
    {
            if($jenis_kelamin=="1")
            {
                $jenis_kelamin = "Laki-laki";
            }
            else
            {
                $jenis_kelamin = "Perempuan";
            }
            return $jenis_kelamin;
    }

    public static function jumlah_bayar($param)
    {
        if($param=="9")
            return "200.000";
        else
            return "500.000";
    }

    public static function isSudahbayar($param)
    {
        $sql = DB::connection('second_db')
        ->selectone("select *from pin_lib where pin_id=? and pin_paid_flag=2",[$param]);
        if($sql)
        {
            return true;
        }
        else
        {
            return false;
        }
    }
    public static function isSudahbayarData($param, $paid_type)
    {
        $sql = DB::connection('second_db')
        ->selectone("select *from pin_lib where pin_id=? and pin_paid_flag=2 
        and paid_type=?",[$param,$paid_type]);
        if($sql)
        {
            return true;
        }
        else
        {
            return false;
        }
    }
    public static function isLogin($pin_id,$pin_pin)
    {
        $sql = DB::connection('second_db')
        ->selectone("select *from pin_lib where pin_id=? and pin_pin=? and pin_paid_flag=2",[$pin_id,$pin_pin]);
        return $sql;
    }

    public static function sedang_dibuka()
    {
        date_default_timezone_set("Asia/Jakarta"); 
        $now = date("Y-m-d H:i:s"); 
        $sql = DB::select("select p.*, 
        j.nama as nama_jalur_penerimaan
        from periode p inner join 
        jalur_penerimaan j 
        on p.id_jalur_penerimaan=j.kode
        where p.aktif_reg='1' 
        and p.tgl_akhir_reg>=? and p.tgl_mulai_reg<=?",[$now,$now]);
        
        return $sql;
        
    }
    public static function akan_dibuka()
    {
        date_default_timezone_set("Asia/Jakarta"); 
        $now = date("Y-m-d H:i:s");;
        $sql = DB::select("select p.*, 
        j.nama as nama_jalur_penerimaan
        from periode p inner join 
        jalur_penerimaan j 
        on p.id_jalur_penerimaan=j.kode
        where p.aktif_reg='1' 
        and p.tgl_mulai_reg>?",[$now]);
        
        return $sql;
    }

    public static function periode($id)
    {
        date_default_timezone_set("Asia/Jakarta"); 
        $now = date("Y-m-d H:i:s");;
        $sql = DB::selectOne("select p.*, 
        j.nama as nama_jalur_penerimaan
        from periode p inner join 
        jalur_penerimaan j 
        on p.id_jalur_penerimaan=j.kode
        where p.aktif_reg='1' 
        and p.id=?",[$id]);
        
        return $sql;
    }

    public static function nama_fakultas($id)
    {
        date_default_timezone_set("Asia/Jakarta"); 
        $now = date("Y-m-d H:i:s");;
        $sql = DB::selectOne("select nama_fakultas from fakultas where kd_fakultas2=?",[$id]);
        return $sql;
    }
    public static function shareData()
    {
        date_default_timezone_set("Asia/Jakarta"); 
        $now = date("Y-m-d H:i:s");;
        $sql = DB::select("SELECT 
                d.nisn,
                d.nama_siswa,
                d.tanggal_lahir,
                d.jenis_kelamin,
                CASE jenis_kelamin
                when '1' then 'Laki-laki'
                    ELSE 'Perempuan'
                END as nama_jenis_kelamin,
                d.alamat_siswa,
                d.kabkota_siswa,
                (select kabkota from kabkota where kabkota.kd_kabkota=d.kabkota_siswa) as nama_kabkota_siswa,
                d.propinsi_siswa,
                (select propinsi from propinsi where propinsi.kd_propinsi=d.propinsi_siswa) as nama_propinsi_siswa,
                d.telp_siswa,
                d.id_periode,
                d.email,
                d.pilihan1,
                d.pilihan2,
                d.kodepos,
                d.kabkota_lahir,
                d.propinsi_lahir,
                (select kabkota from kabkota where kabkota.kd_kabkota=d.kabkota_lahir) as nama_kabkota_lahir,
                (select propinsi from propinsi where propinsi.kd_propinsi=d.propinsi_lahir) as nama_propinsi_lahir,
                d.pin,
                d.id_bayar,
                d.nik,
                d.tanggal_isi_biodata,
                w.nama_penerimaan,
                w.tgl_mulai_reg,
                w.tgl_akhir_reg,
                w.semester,
                w.id_jalur_penerimaan
                FROM `datasiswa` d 
                inner join 
                ( select p.*,j.nama as nama_penerimaan from periode p INNER JOIN 
                jalur_penerimaan j on p.id_jalur_penerimaan=j.kode) w 
                on 
                d.id_periode=w.id 
                ");
        return $sql;
    }
    public static function shareDataByIDBayar($id_bayar)
    {
        date_default_timezone_set("Asia/Jakarta"); 
        $now = date("Y-m-d H:i:s");;
        $sql = DB::select("SELECT 
                d.nisn,
                d.nama_siswa,
                d.tanggal_lahir,
                d.jenis_kelamin,
                CASE jenis_kelamin
                when '1' then 'Laki-laki'
                    ELSE 'Perempuan'
                END as nama_jenis_kelamin,
                d.alamat_siswa,
                d.kabkota_siswa,
                (select kabkota from kabkota where kabkota.kd_kabkota=d.kabkota_siswa) as nama_kabkota_siswa,
                d.propinsi_siswa,
                (select propinsi from propinsi where propinsi.kd_propinsi=d.propinsi_siswa) as nama_propinsi_siswa,
                d.telp_siswa,
                d.id_periode,
                d.email,
                d.pilihan1,
                d.pilihan2,
                d.kodepos,
                d.kabkota_lahir,
                d.propinsi_lahir,
                (select kabkota from kabkota where kabkota.kd_kabkota=d.kabkota_lahir) as nama_kabkota_lahir,
                (select propinsi from propinsi where propinsi.kd_propinsi=d.propinsi_lahir) as nama_propinsi_lahir,
                d.pin,
                d.id_bayar,
                d.nik,
                d.tanggal_isi_biodata,
                w.nama_penerimaan,
                w.tgl_mulai_reg,
                w.tgl_akhir_reg,
                w.semester,
                w.id_jalur_penerimaan
                FROM `datasiswa` d 
                inner join 
                ( select p.*,j.nama as nama_penerimaan from periode p INNER JOIN 
                jalur_penerimaan j on p.id_jalur_penerimaan=j.kode) w 
                on 
                d.id_periode=w.id where d.id_bayar=?
                ",[$id_bayar]);
        return $sql;
    }

    public static function nama_prodi($id)
    {
        date_default_timezone_set("Asia/Jakarta"); 
        $now = date("Y-m-d H:i:s");;
        $sql = DB::selectOne("select nama_prodi, 
        (select jenjang from jenjang_prodi where id=prodi.jenjang) as nama_jenjang
        from prodi where kd_prodi=?",[$id]);
        return $sql->nama_jenjang." ".$sql->nama_prodi;
    }

    public static function nik_sudah_digunakan($nik)
    {
        $data['sql'] = DB::selectOne("select * from datasiswa where 
        REPLACE(nik,' ','')=REPLACE(?,' ','')",[$nik]);
        if($data['sql'])
        {
            return true;
        }
        else
        {
            return false;
        }
    }
    public static function nama_tgl_sudah_digunakan($nama,$tanggal_lahir)
    {
          $data['sql'] = DB::selectOne("select * from datasiswa 
          where lower(nama_siswa)=lower(?) 
          and DATE_FORMAT(tanggal_lahir,'%d/%m/%Y')=?",[$nama,$tanggal_lahir]);
        //  echo $this->db->last_query();
          if($data['sql'])
          {
              return true;
          }
          else
          {
              return false;
          }
    }

    public static function getIDPenerimaan($id_periode)
    {
          $data['sql'] = DB::selectOne("select id_jalur_penerimaan from periode 
          where id=?",[$id_periode]);
        //  echo $this->db->last_query();
        //   if($data['sql'])
        //   {
        //       return true;
        //   }
        //   else
        //   {
        //       return false;
        //   }
        return $data['sql']->id_jalur_penerimaan;
    }
    

    public static function get_select_propinsi($propinsi)
    {

        $sql=DB::select("select *from propinsi order by propinsi ASC");        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
               if($propinsi==$obj->kd_propinsi) {
                  echo '<option value="'.$obj->kd_propinsi.'" selected>'.$obj->propinsi.'</option>';
               }
               else
               {
                    echo '<option value="'.$obj->kd_propinsi.'">'.$obj->propinsi.'</option>';
               }
            }
          }
    }

    public static function get_fakultas_buka($id_periode)
    {
        $sql=DB::select("select distinct w.kd_fakultas2,w.nama_fakultas from (
            select y.* from (
                    select p.*, 
                    j.nama as nama_jalur_penerimaan,
                    pb.kd_prodi,
                    pd.nama_prodi,
                    pd.kd_fjjp7,
                    pd.kd_fakultas2,
                    pd.jenjang,
                    (select jenjang from jenjang_prodi where id=pd.jenjang) as nama_jenjang,
                    (select nama_fakultas from fakultas where kd_fakultas2=pd.kd_fakultas2) as 	nama_fakultas
                    from 
                    periode p 
                    inner join 
                    jalur_penerimaan j on p.id_jalur_penerimaan=j.kode
                    inner join 
                    prodi_buka pb on p.id=pb.id_periode
                    inner join 
                    prodi pd on pb.kd_prodi=pd.kd_prodi
                    where p.aktif_reg='1' and p.id=?
                    ) y order by y.jenjang ASC, y.kd_fakultas2 ASC
            ) w order by w.kd_fakultas2 ASC",[$id_periode]);        
          if(count($sql)!=0)
          {
            echo '<option value="" selected>Pilih Fakultas</option>';
            foreach($sql as $obj){
                echo '<option value="'.$obj->kd_fakultas2.'">'.$obj->nama_fakultas.'</option>';
            }
          }
          else
          {
             echo '<option value="" selected>Pilih Fakultas</option>';
          }
    }public static function get_prodi_buka($id_periode,$kd_fakultas)
    {
        $sql=DB::select("select y.* from (
                    select p.*, 
                    j.nama as nama_jalur_penerimaan,
                    pb.kd_prodi,
                    pd.nama_prodi,
                    pd.kd_fjjp7,
                    pd.kd_fakultas2,
                    pd.jenjang,
                    (select jenjang from jenjang_prodi where id=pd.jenjang) as nama_jenjang,
                    (select nama_fakultas from fakultas where kd_fakultas2=pd.kd_fakultas2) as 	nama_fakultas
                    from 
                    periode p 
                    inner join 
                    jalur_penerimaan j on p.id_jalur_penerimaan=j.kode
                    inner join 
                    prodi_buka pb on p.id=pb.id_periode
                    inner join 
                    prodi pd on pb.kd_prodi=pd.kd_prodi
                    where p.aktif_reg='1' and p.id=?
                    ) y order by y.jenjang ASC, y.kd_fakultas2",[$id_periode]);        
          if(count($sql)!=0)
          {
            echo '<option value="" selected>Pilih Prodi</option>';
            foreach($sql as $obj){
                echo '<option value="'.$obj->kd_prodi.'" 
                    data-kdfakultas="'.$obj->nama_fakultas.'" 
                    data-jenjang="'.$obj->nama_jenjang.'" 
                    data-kdfjjp7="'.$obj->kd_fjjp7.'"
                    data-namaprodi="'.$obj->nama_prodi.'">'.$obj->nama_jenjang.' '.$obj->nama_prodi.'</option>';
            }
          }
          else
          {
             echo '<option value="" selected>Pilih Prodi</option>';
          }
    }

    public static function get_select_kabupaten($param)
    {
      
         $sql=DB::select("select *from kabkota where substring(kd_kabkota,1,3)=? 
         order by kabkota ASC",[$param]);

         echo '<option value="">Pilih</option>';
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
    
               echo '<option value="'.$obj->kd_kabkota.'">'.$obj->kabkota.'</option>';
            }
          }
    }
    public static function selected_kabupaten($propinsi,$kabupaten)
    {
        
          $sql=DB::select("select *from kabkota where substring(kd_kabkota,1,3)=? 
          order by kabkota ASC",[$propinsi]);
        
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
               if($kabupaten==$obj->kd_kabkota) {
                    echo '<option value="'.$obj->kd_kabkota.'" selected>'.$obj->kabkota.'</option>';
               }
               else
               {
                   echo '<option value="'.$obj->kd_kabkota.'">'.$obj->kabkota.'</option>';
               }
            }
          }
          else
          {
             
          }
    }
    public static function get_sekolah($param)
    {
          
          $sql=DB::select("select *from sekolah where kd_kabkota=? 
          order by nama_sekolah ASC",[$param]);
          
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
    
               echo '<option value="'.$obj->kd_sekolah.'">'.$obj->nama_sekolah.'</option>';
            }
          }
    }
    public static function get_selected_sekolah($kab_kota,$kd_sekolah)
    {

          $sql=DB::select("select *from sekolah where kd_kabkota=? 
          order by nama_sekolah ASC",[$kab_kota]);

        
          if(count($sql)!=0)
          {
            foreach($sql as $obj)
            {
               if($kd_sekolah==$obj->kd_sekolah) 
                   {
                     echo '<option value="'.$obj->kd_sekolah.'" selected>'.$obj->nama_sekolah.'</option>';
                   }
                   else
                   {
                        echo '<option value="'.$obj->kd_sekolah.'">'.$obj->nama_sekolah.'</option>';
                   }
            }
          }
    }
    public static function get_jenis_kelamin($kd)
    {
         
        $sql=DB::select("select *from jenis_kelamin");
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
                if($kd==$obj->id){
                    echo '<option value="'.$obj->id.'" selected>'.$obj->keterangan.'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->id.'">'.$obj->keterangan.'</option>'; 
                }
            }
          }
    }
    public static function get_agama($kd)
    {

          $sql=DB::select("select *from agama");
          if(count($sql)!=0)
          {
            
            foreach($sql as $obj)
            {
                    if($kd==$obj->id){
                        echo '<option value="'.$obj->id.'" selected>'.$obj->keterangan.'</option>';
                    }
                    else
                    {
                        echo '<option value="'.$obj->id.'">'.$obj->keterangan.'</option>'; 
                    }
            }
          }
    }

    public static function get_warga_negara($kd)
    {
    
          $sql=DB::select("select *from warna_negara");
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
                if($kd==$obj->id){
                    echo '<option value="'.$obj->id.'" selected>'.$obj->keterangan.'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->id.'">'.$obj->keterangan.'</option>'; 
                }
            }
          }
    }

    public static function get_status_hidup($kd)
    {
          $sql=DB::select("select *from status_hidup");

          if(count($sql)!=0)
          {
            foreach($sql as $obj){
                if($kd==$obj->id){
                    echo '<option value="'.$obj->id.'" selected>'.$obj->keterangan.'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->id.'">'.$obj->keterangan.'</option>'; 
                }
            }
          }
    }
    public static function get_pendidikan_ortu($kd)
    {

          $sql=DB::select("select *from pendidikan_ortu");
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
                if($kd==$obj->id){
                    echo '<option value="'.$obj->id.'" selected>'.$obj->keterangan.'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->id.'">'.$obj->keterangan.'</option>'; 
                }
            }
          }
    }
    public static function get_pekerjaan_ortu($kd)
    {
       
         
          $sql=DB::select("select *from pekerjaan_ortu");
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
                if($kd==$obj->id){
                    echo '<option value="'.$obj->id.'" selected>'.$obj->keterangan.'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->id.'">'.$obj->keterangan.'</option>'; 
                }
            }
          }
    }
    public static function get_penghasilan($kd)
    {
       
         
          $sql=DB::select("select *from penghasilan_ortu");
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
                if($kd==$obj->id){
                    echo '<option value="'.$obj->id.'" selected>'.$obj->nominal.'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->id.'">'.$obj->nominal.'</option>'; 
                }
            }
          }
    }
    public static function get_kebutuhan_khusus($kd)
    {
       
         
          $sql=DB::select("select *from kebutuhan_khusus");
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
                if($kd==$obj->id){
                    echo '<option value="'.$obj->id.'" selected>'.$obj->keterangan.'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->id.'">'.$obj->keterangan.'</option>'; 
                }
            }
          }
    }
    public static  function jurusan_sekolah($kd)
    {
       
         
          $sql=DB::select("select *from jurusan_sekolah");
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
                if($kd==$obj->id){
                    echo '<option value="'.$obj->id.'" selected>'.$obj->keterangan.'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->id.'">'.$obj->keterangan.'</option>'; 
                }
            }
          }
         
    }
    public static function jenis_slta($kd)
    {
       
         
          $sql=DB::select("select *from jenis_slta");
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
                if($kd==$obj->id){
                    echo '<option value="'.$obj->id.'" selected>'.$obj->keterangan.'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->id.'">'.$obj->keterangan.'</option>'; 
                }
            }
          }
         
    }
    
    public static  function tahun_masuk($param)
    {
      
        for ($i=date("Y")-15;$i<=date("Y");$i++)
            {
                if($i==$param) {
                    echo '<option value="'.$i.'" selected>'.$i.'</option>';
                }
                else
                {
                    echo '<option value="'.$i.'">'.$i.'</option>';
                }
                
            }
    }
    public static function tahun_lulus($param)
    {
      
        for ($i=date("Y");$i>date("Y")-10;$i--)
            {
                if($i==$param) {
                    echo '<option value="'.$i.'" selected>'.$i.'</option>';
                }
                else
                {
                    echo '<option value="'.$i.'">'.$i.'</option>';
                }
                
            }
    }
    public static function kelas($param)
    {
       
         for ($i=1;$i<=3;$i++)
         {
              if($i==$param) {
                    echo '<option value="'.$i.'" selected>'.$i.'</option>';
                }
                else
                {
                    echo '<option value="'.$i.'">'.$i.'</option>';
                }
         }
    }
    public static function jumlah_saudara($param)
    {
        if(empty($param))
        {
            for ($i=0;$i<10;$i++)
            {
                    echo '<option value="'.$i.'">'.$i.'</option>';
                
            }
        }
        else
        {
            for ($i=0;$i<10;$i++)
            {
                if($param==$i) {
                    echo '<option value="'.$i.'" selected>'.$i.'</option>';
                }
                else
                {
                    echo '<option value="'.$i.'">'.$i.'</option>';
                }
            }
        }
    }
    public static function ptn($kd,$tahun_lulus_sekolah)
    {
       
         
          $current_year = date("Y");
          $past_year_2 = date("Y")-2;
          $past_year_4 = date("Y")-4;
          $past_year_5 = date("Y")-10;
          
         if($tahun_lulus_sekolah>=$past_year_2 && $tahun_lulus_sekolah<=$current_year)
          {
             
             $sql=DB::select("select *from ptn where ptn_aktif=1");
          }
          else  if($tahun_lulus_sekolah>=$past_year_4 && $tahun_lulus_sekolah<=$current_year)
          {
              $sql=DB::select("select *from ptn where ptn_aktif=1 "
                      . "and cek_tahun_lulus in ('2','3')");
          }
          else  if($tahun_lulus_sekolah>=$past_year_5 && $tahun_lulus_sekolah<=$current_year)
          {
              $sql=DB::select("select *from ptn where ptn_aktif=1 "
                      . "and cek_tahun_lulus='3'");
          }
    
        //  $sql=DB::select("select *from ptn where ptn_aktif=1");
    
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
                if($kd==$obj->kd_ptn)
                {
                    echo '<option value="'.$obj->kd_ptn.'" selected>'.$obj->nama_ptn.'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->kd_ptn.'">'.$obj->nama_ptn.'</option>';
                }
            }
          }
    }
    public static function ptn_lokasi_ujian_cama($kd)
    {
  
        $sql=DB::select("select *from ptn where ptn_aktif=1");
    
      
        if(count($sql)!=0)
          {
            foreach($sql as $obj){
                if($kd==$obj->kd_ptn)
                {
                    echo '<option value="'.$obj->kd_ptn.'" selected>'.$obj->nama_ptn.'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->kd_ptn.'">'.$obj->nama_ptn.'</option>';
                }
            }
          }
    }
    public static function get_ptn_ujian_keterampilan($ptn,$tahun_lulus_sekolah,$ket_uk)
    {
       
         
          $current_year = date("Y");
          $past_year_2 = date("Y")-2;
          $past_year_4 = date("Y")-4;
          $past_year_5 = date("Y")-10;
          
    //     if($tahun_lulus_sekolah>=$past_year_2 && $tahun_lulus_sekolah<=$current_year)
    //      {
    //         
    //         
    //      }
    //      else  if($tahun_lulus_sekolah>=$past_year_4 && $tahun_lulus_sekolah<=$current_year)
    //      {
    //          $sql=DB::select("select *from ptn where ptn_aktif=1 "
    //                  . "and cek_tahun_lulus in ('2','3')");
    //      }
    //       else  if($tahun_lulus_sekolah>=$past_year_5 && $tahun_lulus_sekolah<=$current_year)
    //      {
    //          $sql=DB::select("select *from ptn where ptn_aktif=1 "
    //                  . "and cek_tahun_lulus='3'");
    //      }
          
          $sql=DB::select("SELECT distinct (a.kd_ptn) as kd_ptn, (SELECT nama_ptn from ptn where kd_ptn=a.kd_ptn) as nama_ptn from (
        SELECT substring(kd_prodi,1,3) as kd_ptn from prodi where ujian_keterampilan='".$ket_uk."'
            )a");
          
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
                if($ptn==$obj->kd_ptn)
                {
                    echo '<option value="'.$obj->kd_ptn.'" selected>'.$obj->nama_ptn.'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->kd_ptn.'">'.$obj->nama_ptn.'</option>';
                }
            }
          }
    }
    public static  function get_ptn($tahun_lulus_sekolah)
    {
       
         
          $current_year = date("Y");
          $past_year_2 = date("Y")-2;
          $past_year_4 = date("Y")-4;
          $past_year_5 = date("Y")-10;
          
          if($tahun_lulus_sekolah>=$past_year_2 && $tahun_lulus_sekolah<=$current_year)
          {
               $sql=DB::select("select *from ptn where ptn_aktif=1");
            
                if(count($sql)!=0)
                {
                  foreach($sql as $obj){
                          echo '<option value="'.$obj->kd_ptn.'">'.$obj->nama_ptn.'</option>';
                      
                  }
                }
          }
          else if($tahun_lulus_sekolah>=$past_year_4 && $tahun_lulus_sekolah<=$current_year)
          {
                $sql=DB::select("select *from ptn where ptn_aktif=1 and cek_tahun_lulus in ('2','3')");
              
                if(count($sql)!=0)
                {
                  foreach($sql as $obj)
                  {
                     
                          echo '<option value="'.$obj->kd_ptn.'">'.$obj->nama_ptn.'</option>';
                  }
                }
          }
          else if($tahun_lulus_sekolah>=$past_year_5 && $tahun_lulus_sekolah<=$current_year)
          {
                $sql=DB::select("select *from ptn where ptn_aktif=1 and cek_tahun_lulus='3'");
              
                if(count($sql)!=0)
                {
                  foreach($sql as $obj)
                  {
                     
                          echo '<option value="'.$obj->kd_ptn.'">'.$obj->nama_ptn.'</option>';
                  }
                }
          }
          else
          {
               
          }
    }
    public static function get_jenis_ps($jenis_ps)
    {
       
         
          $sql=DB::select("select *from jenisps where kd_jenis_ps in(1,2)");
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj)
            {
               if($jenis_ps==$obj->kd_jenis_ps)
               {
                 echo '<option value="'.$obj->kd_jenis_ps.'" selected>'.$obj->jenis_ps.'</option>';
               }
               else
               {
                    echo '<option value="'.$obj->kd_jenis_ps.'">'.$obj->jenis_ps.'</option>';
               }
            }
          }
    }
    public static function get_lokasi($param)
    {
       
          echo '<option value="">Pilih</option>';
          $sql=DB::select("select *from zona_ujian where kd_ptn='".$param."'");
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
    
               echo '<option value="'.$obj->kd_zona.'">'.$obj->nama_zona.'</option>';
            }
          }
    }
    public static function get_lokasi_selected($kd_ptn,$lokasi)
    {
       
         
          $sql=DB::select("select *from zona_ujian where kd_ptn='".$kd_ptn."'");
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
                if($lokasi==$obj->kd_zona)
                {
                    echo '<option value="'.$obj->kd_zona.'" selected>'.$obj->nama_zona.'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->kd_zona.'">'.$obj->nama_zona.'</option>';
                }
            }
          }
    }
    // public static function get_ptn_pertama($param)
    // {
       
         
    //       $sql=DB::select("select *from ptn where ptn_aktif=1");
        
    //       if(count($sql)!=0)
    //       {
    //         foreach($sql as $obj){
    
    //            echo '<option value="'.$obj->kd_ptn.'">'.$obj->nama_ptn.'</option>';
    //         }
    //       }
    // }
    public static  function get_ptn_pilihan($pilihan_ptn,$tahun_lulus_sekolah)
    {
       
         
          $current_year = date("Y");
          $past_year_2 = date("Y")-2;
          $past_year_4 = date("Y")-4;
          $past_year_5 = date("Y")-10;
          
          if($tahun_lulus_sekolah>=$past_year_2 && $tahun_lulus_sekolah<=$current_year)
          {
             
             $sql=DB::select("select *from ptn where ptn_aktif=1");
          }
          else  if($tahun_lulus_sekolah>=$past_year_4 && $tahun_lulus_sekolah<=$current_year)
          {
              $sql=DB::select("select *from ptn where ptn_aktif=1 "
                      . "and cek_tahun_lulus in ('2','3')");
          }
           else  if($tahun_lulus_sekolah>=$past_year_5 && $tahun_lulus_sekolah<=$current_year)
          {
              $sql=DB::select("select *from ptn where ptn_aktif=1 "
                      . "and cek_tahun_lulus='3'");
          }
         // echo $sql;
    
         // $sql=DB::select("select *from ptn where ptn_aktif=1");
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj)
            {
                if($pilihan_ptn==$obj->kd_ptn)
                {
                     echo '<option value="'.$obj->kd_ptn.'" selected>'.$obj->nama_ptn.'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->kd_ptn.'">'.$obj->nama_ptn.'</option>';
                }
            }
          }
    }
    public static  function get_pilihan_pertama($param,$jenis_ps,$kategori_bayar,$syarat_slta,$lulus_paket_c)
    {
       
         
        //   if($lulus_paket_c=="1")
        //   {
        //       $and = "and kd_jenis_ps='".$jenis_ps."'";
        //      // $and = "and kd_jenis_ps='".$jenis_ps."' and blok_paket_c!=1";
        //   }
        //   else
        //   {
        //       $and = "and kd_jenis_ps='".$jenis_ps."'";
        //   }
          
        // 
        //   $sql=DB::select("select *from prodi where substring(kd_prodi,1,3)='".$param."' "
        //               . "and JSON_CONTAINS(syarat_slta, '[$syarat_slta]') $and "
        //                 . "order by nama_prodi ASC");
    
        if($lulus_paket_c=="1")
          {
              $and = "and blok_paket_c!=1";
          }
          else
          {
              $and = "";
          }
        
          $sql=DB::select("select *from prodi where kd_ptn='".$param."' 
          $and order by jenjang, nama_prodi ASC");
          
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
    
               echo '<option value="'.$obj->kd_prodi.'" data-uk="'.$obj->ujian_keterampilan.'" >'.jenjang($obj->jenjang).' '.strtoupper($obj->nama_prodi).'</option>';
            }
          }
    }
    public static  function jenjang($param)
    {
        if($param=="1")
        {
            return "S1";
        }
        else if($param=="2")
        {
            return "D3";
        }
        else if($param=="3")
        {
            return "D4";
        }
        else
        {
            return "-";
        }
    }
    public static  function get_pilihan_pertama_selected($kd_ptn,$kd_prodi,$jenis_ps,$kategori_bayar,$syarat_slta,$lulus_paket_c)
    {
       
         
        //   if($lulus_paket_c=="1")
        //   {
        //       $and = "and blok_paket_c!=1 and kd_jenis_ps='".$jenis_ps."'";
        //   }
        //   else
        //   {
        //       $and = "and kd_jenis_ps='".$jenis_ps."'";
        //   }
    
          if($lulus_paket_c=="1")
          {
              $and = "and blok_paket_c!=1";
          }
          else
          {
              $and = "";
          }
          
          
          
            //  $sql=DB::select("select *from prodi where substring(kd_prodi,1,3)='".$kd_ptn."' "
            //          . "and JSON_CONTAINS(syarat_slta, '[$syarat_slta]') $and order by nama_prodi ASC");
          
          
          $sql=DB::select("select *from prodi where kd_ptn='".$kd_ptn."' $and  
                     order by jenjang, nama_prodi ASC");   
    
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj)
            {
               if($kd_prodi==$obj->kd_prodi)
               {
                 echo '<option value="'.$obj->kd_prodi.'" data-uk="'.$obj->ujian_keterampilan.'"  selected>'.jenjang($obj->jenjang).' '.strtoupper($obj->nama_prodi).'</option>';
               }
               else
               {
                    echo '<option value="'.$obj->kd_prodi.'" data-uk="'.$obj->ujian_keterampilan.'" >'.jenjang($obj->jenjang).' '.strtoupper($obj->nama_prodi).'</option>';
               }
            }
          }
    }
    public static  function get_pilihan_kedua($param,$jenis_ps,$kategori_bayar,$syarat_slta,$lulus_paket_c)
    {
       
         
        //   if($lulus_paket_c=="1")
        //   {
        //       $and = "and kd_jenis_ps='".$jenis_ps."' and blok_paket_c!=1";
        //   }
        //   else
        //   {
        //       $and = "and kd_jenis_ps='".$jenis_ps."'";
        //   }
          
            //  $sql=DB::select("select *from prodi where substring(kd_prodi,1,3)='".$param."' and "
            //           . "JSON_CONTAINS(syarat_slta, '[$syarat_slta]') $and "
            //             . "order by nama_prodi ASC");
    
            if($lulus_paket_c=="1")
          {
              $and = "and blok_paket_c!=1";
          }
          else
          {
              $and = "";
          }
        
        $sql=DB::select("select *from prodi where kd_ptn='".$param."' $and 
            order by jenjang, nama_prodi ASC");   
          
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
    
               echo '<option value="'.$obj->kd_prodi.'" data-uk="'.$obj->ujian_keterampilan.'" >'.jenjang($obj->jenjang).' '.strtoupper($obj->nama_prodi).'</option>';
            }
          }
    }
    public static  function get_pilihan_prodi($kd_ptn,$kd_prodi,$jenis_ps,$kategori_bayar,$syarat_slta,$lulus_paket_c)
    {
       
    
          if($lulus_paket_c=="1")
          {
              $and = "and blok_paket_c!=1";
          }
          else
          {
              $and = "";
          }
          
          
        //   $sql=DB::select("select *from prodi where substring(kd_prodi,1,3)='".$kd_ptn."' and "
        //               . "JSON_CONTAINS(syarat_slta, '[$syarat_slta]') $and order by nama_prodi ASC");
    
        $sql=DB::select("select *from prodi where kd_ptn='".$kd_ptn."' $and 
            order by jenjang, nama_prodi ASC");  
          
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
                if($kd_prodi==$obj->kd_prodi) {
                     echo '<option value="'.$obj->kd_prodi.'" data-uk="'.$obj->ujian_keterampilan.'"  selected>'.jenjang($obj->jenjang).' '.strtoupper($obj->nama_prodi).'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->kd_prodi.'" data-uk="'.$obj->ujian_keterampilan.'" >'.jenjang($obj->jenjang).' '.strtoupper($obj->nama_prodi).'</option>';
                }
            }
          }
    }
    public static function get_pilihan_ketiga($param,$jenis_ps,$kategori_bayar,$syarat_slta,$lulus_paket_c)
    {
       
         
          if($lulus_paket_c=="1")
          {
              $and = "and blok_paket_c!=1";
          }
          else
          {
              $and = "";
          }
          
          
              $sql=DB::select("select *from prodi where substring(kd_prodi,1,3)='".$param."' "
                      . "and JSON_CONTAINS(syarat_slta, '[$syarat_slta]') $and "
                        . " order by nama_prodi ASC");
          
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
    
               echo '<option value="'.$obj->kd_prodi.'" data-uk="'.$obj->ujian_keterampilan.'" >'.strtoupper($obj->nama_prodi).'</option>';
            }
          }
    }
    
    public static function get_pilihan_ketiga_selected($kd_ptn,$kd_prodi,$jenis_ps,$kategori_bayar,$syarat_slta,$lulus_paket_c)
    {
       
         
          if($lulus_paket_c=="1")
          {
              $and = "and blok_paket_c!=1";
          }
          else
          {
              $and = "";
          }
          
          
              $sql=DB::select("select *from prodi where substring(kd_prodi,1,3)='".$kd_ptn."' "
                      . "and JSON_CONTAINS(syarat_slta, '[$syarat_slta]') $and order by nama_prodi ASC");
          
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
    
               if($kd_prodi==$obj->kd_prodi) {
                     echo '<option value="'.$obj->kd_prodi.'" data-uk="'.$obj->ujian_keterampilan.'"  selected>'.strtoupper($obj->nama_prodi).'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->kd_prodi.'" data-uk="'.$obj->ujian_keterampilan.'">'.strtoupper($obj->nama_prodi).'</option>';
                }
            }
          }
    }
    public static function get_pilihan_keempat($param,$syarat_slta,$lulus_paket_c)
    {
        if($lulus_paket_c=="1")
          {
              $and = "and blok_paket_c!=1";
          }
          else
          {
              $and = "";
          }
          
       
         
              $sql=DB::select("select *from prodi where substring(kd_prodi,1,3)='".$param."' and "
                      . "JSON_CONTAINS(syarat_slta, '[$syarat_slta]') $and "
                        . "order by nama_prodi ASC");
          
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
    
               echo '<option value="'.$obj->kd_prodi.'" data-uk="'.$obj->ujian_keterampilan.'">'.strtoupper($obj->nama_prodi).'</option>';
            }
          }
    }
    public static function get_pilihan_keempat_selected($kd_ptn,$kd_prodi,$syarat_slta,$lulus_paket_c)
    {
       
         
          if($lulus_paket_c=="1")
          {
              $and = "and blok_paket_c!=1";
          }
          else
          {
              $and = "";
          }
          
          $sql=DB::select("select *from prodi where substring(kd_prodi,1,3)='".$kd_ptn."' and "
                  . "JSON_CONTAINS(syarat_slta, '[$syarat_slta]') $and order by nama_prodi ASC"); 
        
          if(count($sql)!=0)
          {
            foreach($sql as $obj){
    
               if($kd_prodi==$obj->kd_prodi) {
                     echo '<option value="'.$obj->kd_prodi.'" data-uk="'.$obj->ujian_keterampilan.'"  selected>'.strtoupper($obj->nama_prodi).'</option>';
                }
                else
                {
                    echo '<option value="'.$obj->kd_prodi.'" data-uk="'.$obj->ujian_keterampilan.'" >'.strtoupper($obj->nama_prodi).'</option>';
                }
            }
          }
    }
    public static function view_pt_lokasi_ujian($kd)
    {
       
         
          $sql=DB::select("select *from ptn where ptn_aktif=1 and kd_ptn='".$kd."'");
          if(count($sql)!=0)
          {
              return $sql->row()->nama_ptn;
          }
          else
          {
              return "-";
          }
    }
    public static  function view_lokasi($kd_ptn,$kd_zona)
    {
       
         
          $sql=DB::select("select *from zona_ujian where kd_ptn='".$kd_ptn."' and kd_zona='".$kd_zona."'");
          if(count($sql)!=0)
          {
              return $sql->row()->nama_zona;
          }
          else
          {
              return "-";
          }
         
    }
    public static function cek_ujian_keterampilan($kd_prodi)
    {
       
         
          $sql=DB::select("select *from prodi where kd_prodi='".$kd_prodi."'");
            if(count($sql)!=0)
            {
                $row = $sql->row();
                if(!empty($row->ujian_keterampilan))
                {
                    return $row->ujian_keterampilan;
                }
                else
                {
                    return "-";
                }
            }
            else
            {
                return "-";
            }
    }
    public static  function cek_prodi_harus_fortopolio($kd_prodi)
    {
  
        $sql=DB::select("select *from prodi where kd_prodi='".$kd_prodi."'");
        return $sql;
    }
    public static function cek_prodi_harus_fortopolio_valid($kd_prodi)
    {
         
           
            $sql=DB::select("select *from prodi where kd_prodi='".$kd_prodi."'");
            if(count($sql)!=0)
            {
                $row = $sql->row();
                if(!empty($row->ujian_keterampilan))
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
            else
            {
                return false;
            }
    }
    public static function is_fortopolio_belum_isi($pil1,
    $pil2,
    $pil3,
    $portopolio_pil1,
    $portopolio_pil2,
    $portopolio_pil3)
    {
        if(cek_prodi_harus_fortopolio_valid($pil1) && empty($portopolio_pil1))
        {
            return true;
        }
        else if(cek_prodi_harus_fortopolio_valid($pil2) && empty($portopolio_pil2))
        {
            return true;
        }
        else if(cek_prodi_harus_fortopolio_valid($pil3) && empty($portopolio_pil3))
        {
            return true;
        }
        else
        {
            return false;
        }
    }
    public static  function lulus_paket_c($param)
    {
        if($param=="1")
        {
            $sel1 = "selected";
            $sel2 = "";
        }
        else if($param=="0")
        {
            $sel1="";
            $sel2 = "selected";
        }
        else
        {
            $sel1="";
            $sel2="";
        }
        echo '<option value="" selected>Pilih</option>';
        echo '<option value="0" '.$sel2.'>Tidak</option>';
        echo '<option value="1" '.$sel1.'>Ya</option>';
       
    }
    public static  function get_nilai_spi($param)
       {
         
           
            $sql=DB::select("select *from prodi where kd_prodi='".$param."'");
            if(count($sql)!=0)
            {
                $row = $sql->row();
                if($row->spi!=0)
                {
                    return $row->spi;
                }
                else
                {
                    return 0;
                }
            }
            else
            {
                return 0;
            }
           // echo "tes";
       }
}
?>