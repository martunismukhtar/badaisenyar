<?php

namespace Modules\Preregistrasi\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Preregistrasi\app\Models\RegistrasiModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\Auth as AuthLaravel;
use App\Helpers\AppHelper;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Dompdf\Dompdf;

class PreregistrasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nama = AppHelper::name_app();
        return view('preregistrasi::index',
        [
            'nama_aplikasi' => $nama
        ]);
        //echo $nama;
    }
    public function dev()
    {
        $nama = AppHelper::name_app();
        return view('preregistrasi::preregistrasi',
        [
            'nama_aplikasi' => $nama
        ]);
        //echo $nama;
    }
    public function previewcetak(Request $request)
    {
        $segments = $request->segments();
        $regno =  $segments[2];
        $datasiswa = AppHelper::dataSiswa($regno);
        if($datasiswa)
        {
            $data['nama_siswa'] = $datasiswa->nama_siswa;
            $data['nik'] = $datasiswa->nik;
            $data['nisn'] = $datasiswa->nisn;
            $data['alamat_siswa'] = $datasiswa->alamat_siswa;
            $data['jenis_kelamin'] = AppHelper::jenisKelamin($datasiswa->jenis_kelamin);
            $data['tanggal_lahir'] = AppHelper::viewtglweb($datasiswa->tanggal_lahir);
            $data['periode'] = AppHelper::periode($datasiswa->id_periode);
            $data['jumlah_bayar'] = AppHelper::jumlah_bayar($data['periode']->id_jalur_penerimaan);
            $data['id_bayar'] = $datasiswa->id_bayar;
            // $data['nama_fakultas'] = AppHelper::nama_fakultas($datasiswa->fakultas)->nama_fakultas;
            $data['nama_pil1'] = AppHelper::nama_prodi($datasiswa->pilihan1);
            if(!empty($datasiswa->pilihan2))
            {
                $data['nama_pil2'] = AppHelper::nama_prodi($datasiswa->pilihan2);
            }
            else 
            {
                $data['nama_pil2'] = "";
            }
            $data['pin'] = $datasiswa->pin;
            $data['regno'] = $regno;
           
        }
            $data['datasiswa']=$datasiswa;
        return view('preregistrasi::previewcetak',$data);
    }
    public function ShareData(Request $request)
    {
        $token = $request->input("token");
        $data = array();
        $paid_type  = '9';
        if($token=="J47X00PHE2")
        {
            $sql = AppHelper::shareData();
            /* cek apakah sudah bayar */
            // $jsonValue = $sql->toJson();
            if(count($sql)>0)
            {
                $i=0;
                foreach($sql as $row)
                {
                    if(AppHelper::isSudahbayarData($row->id_bayar,$paid_type))
                    {
                        $data[$i]['nisn'] = $row->pin;
                        $data[$i]['nama_siswa'] = $row->nama_siswa;
                        $data[$i]['tanggal_lahir'] = $row->tanggal_lahir;
                        $data[$i]['jenis_kelamin'] = $row->jenis_kelamin;
                        $data[$i]['nama_jenis_kelamin'] = $row->nama_jenis_kelamin;
                        $data[$i]['alamat_siswa'] = $row->alamat_siswa;
                        $data[$i]['kabkota_siswa'] = $row->kabkota_siswa;
                        $data[$i]['nama_kabkota_siswa'] = $row->nama_kabkota_siswa;
                        $data[$i]['propinsi_siswa'] = $row->propinsi_siswa;
                        $data[$i]['nama_propinsi_siswa'] = $row->nama_propinsi_siswa;
                        $data[$i]['telp_siswa'] = $row->telp_siswa;
                        $data[$i]['id_periode'] = $row->id_periode;
                        $data[$i]['email'] = $row->email;
                        $data[$i]['pilihan1'] = $row->pilihan1;
                        $data[$i]['pilihan2'] = $row->pilihan2;
                        $data[$i]['kodepos'] = $row->kodepos;
                        $data[$i]['kabkota_lahir'] = $row->kabkota_lahir;
                        $data[$i]['propinsi_lahir'] = $row->propinsi_lahir;
                        $data[$i]['nama_kabkota_lahir'] = $row->nama_kabkota_lahir;
                        $data[$i]['nama_propinsi_lahir'] = $row->nama_propinsi_lahir;
                        $data[$i]['pin'] = $row->pin;
                        $data[$i]['id_bayar'] = $row->id_bayar;
                        $data[$i]['nik'] = $row->nik;
                        $data[$i]['nama_penerimaan'] = $row->nama_penerimaan;
                        $data[$i]['tgl_mulai_reg'] = $row->tgl_mulai_reg;
                        $data[$i]['tgl_akhir_reg'] = $row->tgl_akhir_reg;
                        $data[$i]['semester'] = $row->semester;

                        $i++;
                    }
                    
                }
            }
            else
            {
                $data = array();
            }
           
        }
        else
        {
            $data = array();
        }
        echo json_encode($data);


    }

    public function ShareDataPPI(Request $request)
    {
        $token = $request->input("token");
        $data = array();
        $paid_type ="3";
        if($token=="J47X00PHE2")
        {
            $sql = AppHelper::shareData();
            /* cek apakah sudah bayar */
            // $jsonValue = $sql->toJson();
            if(count($sql)>0)
            {
                $i=0;
                foreach($sql as $row)
                {
                    if(AppHelper::isSudahbayarData($row->id_bayar, $paid_type))
                    {
                        $data[$i]['nisn'] = $row->pin;
                        $data[$i]['nama_siswa'] = $row->nama_siswa;
                        $data[$i]['tanggal_lahir'] = $row->tanggal_lahir;
                        $data[$i]['jenis_kelamin'] = $row->jenis_kelamin;
                        $data[$i]['nama_jenis_kelamin'] = $row->nama_jenis_kelamin;
                        $data[$i]['alamat_siswa'] = $row->alamat_siswa;
                        $data[$i]['kabkota_siswa'] = $row->kabkota_siswa;
                        $data[$i]['nama_kabkota_siswa'] = $row->nama_kabkota_siswa;
                        $data[$i]['propinsi_siswa'] = $row->propinsi_siswa;
                        $data[$i]['nama_propinsi_siswa'] = $row->nama_propinsi_siswa;
                        $data[$i]['telp_siswa'] = $row->telp_siswa;
                        $data[$i]['id_periode'] = $row->id_periode;
                        $data[$i]['email'] = $row->email;
                        $data[$i]['pilihan1'] = $row->pilihan1;
                        $data[$i]['pilihan2'] = $row->pilihan2;
                        $data[$i]['kodepos'] = $row->kodepos;
                        $data[$i]['kabkota_lahir'] = $row->kabkota_lahir;
                        $data[$i]['propinsi_lahir'] = $row->propinsi_lahir;
                        $data[$i]['nama_kabkota_lahir'] = $row->nama_kabkota_lahir;
                        $data[$i]['nama_propinsi_lahir'] = $row->nama_propinsi_lahir;
                        $data[$i]['pin'] = $row->pin;
                        $data[$i]['id_bayar'] = $row->id_bayar;
                        $data[$i]['nik'] = $row->nik;
                        $data[$i]['nama_penerimaan'] = $row->nama_penerimaan;
                        $data[$i]['tgl_mulai_reg'] = $row->tgl_mulai_reg;
                        $data[$i]['tgl_akhir_reg'] = $row->tgl_akhir_reg;
                        $data[$i]['semester'] = $row->semester;

                        $i++;
                    }
                    
                }
            }
            else
            {
                $data = array();
            }
           
        }
        else
        {
            $data = array();
        }
        echo json_encode($data);


    }

    public function ShareDataBelumBayarPPI(Request $request)
    {
        $token = $request->input("token");
        $data = array();
        $paid_type ="3";
        if($token=="J47X00PHE2")
        {
            $sql = AppHelper::shareData();
            /* cek apakah sudah bayar */
            // $jsonValue = $sql->toJson();
            if(count($sql)>0)
            {
                $i=0;
                foreach($sql as $row)
                {
                    if(!AppHelper::isSudahbayarData($row->id_bayar, $paid_type))
                    {
                        if($row->id_jalur_penerimaan=="3")
                        {
                            $data[$i]['nisn'] = $row->pin;
                            $data[$i]['nama_siswa'] = $row->nama_siswa;
                            $data[$i]['tanggal_lahir'] = $row->tanggal_lahir;
                            $data[$i]['jenis_kelamin'] = $row->jenis_kelamin;
                            $data[$i]['nama_jenis_kelamin'] = $row->nama_jenis_kelamin;
                            $data[$i]['alamat_siswa'] = $row->alamat_siswa;
                            $data[$i]['kabkota_siswa'] = $row->kabkota_siswa;
                            $data[$i]['nama_kabkota_siswa'] = $row->nama_kabkota_siswa;
                            $data[$i]['propinsi_siswa'] = $row->propinsi_siswa;
                            $data[$i]['nama_propinsi_siswa'] = $row->nama_propinsi_siswa;
                            $data[$i]['telp_siswa'] = $row->telp_siswa;
                            $data[$i]['id_periode'] = $row->id_periode;
                            $data[$i]['email'] = $row->email;
                            $data[$i]['pilihan1'] = $row->pilihan1;
                            $data[$i]['pilihan2'] = $row->pilihan2;
                            $data[$i]['kodepos'] = $row->kodepos;
                            $data[$i]['kabkota_lahir'] = $row->kabkota_lahir;
                            $data[$i]['propinsi_lahir'] = $row->propinsi_lahir;
                            $data[$i]['nama_kabkota_lahir'] = $row->nama_kabkota_lahir;
                            $data[$i]['nama_propinsi_lahir'] = $row->nama_propinsi_lahir;
                            $data[$i]['pin'] = $row->pin;
                            $data[$i]['id_bayar'] = $row->id_bayar;
                            $data[$i]['nik'] = $row->nik;
                            $data[$i]['nama_penerimaan'] = $row->nama_penerimaan;
                            $data[$i]['tgl_mulai_reg'] = $row->tgl_mulai_reg;
                            $data[$i]['tgl_akhir_reg'] = $row->tgl_akhir_reg;
                            $data[$i]['semester'] = $row->semester;

                            $i++;
                        }
                    }
                    
                }
            }
            else
            {
                $data = array();
            }
           
        }
        else
        {
            $data = array();
        }
        echo json_encode($data);


    }


    public function ShareDataPPIbyID(Request $request)
    {
        $token = $request->input("token");
        $id_bayar = $request->input("id_bayar");
        $data = array();
        $paid_type ="3";
        if($token=="J47X00PHE2")
        {
            $sql = AppHelper::shareDataByIDBayar($id_bayar);
            if(count($sql)>0)
            {
                $i=0;
                foreach($sql as $row)
                {
                    if(AppHelper::isSudahbayarData($row->id_bayar, $paid_type))
                    {
                        $data[$i]['nisn'] = $row->pin;
                        $data[$i]['nama_siswa'] = $row->nama_siswa;
                        $data[$i]['tanggal_lahir'] = $row->tanggal_lahir;
                        $data[$i]['jenis_kelamin'] = $row->jenis_kelamin;
                        $data[$i]['nama_jenis_kelamin'] = $row->nama_jenis_kelamin;
                        $data[$i]['alamat_siswa'] = $row->alamat_siswa;
                        $data[$i]['kabkota_siswa'] = $row->kabkota_siswa;
                        $data[$i]['nama_kabkota_siswa'] = $row->nama_kabkota_siswa;
                        $data[$i]['propinsi_siswa'] = $row->propinsi_siswa;
                        $data[$i]['nama_propinsi_siswa'] = $row->nama_propinsi_siswa;
                        $data[$i]['telp_siswa'] = $row->telp_siswa;
                        $data[$i]['id_periode'] = $row->id_periode;
                        $data[$i]['email'] = $row->email;
                        $data[$i]['pilihan1'] = $row->pilihan1;
                        $data[$i]['pilihan2'] = $row->pilihan2;
                        $data[$i]['kodepos'] = $row->kodepos;
                        $data[$i]['kabkota_lahir'] = $row->kabkota_lahir;
                        $data[$i]['propinsi_lahir'] = $row->propinsi_lahir;
                        $data[$i]['nama_kabkota_lahir'] = $row->nama_kabkota_lahir;
                        $data[$i]['nama_propinsi_lahir'] = $row->nama_propinsi_lahir;
                        $data[$i]['pin'] = $row->pin;
                        $data[$i]['id_bayar'] = $row->id_bayar;
                        $data[$i]['nik'] = $row->nik;
                        $data[$i]['nama_penerimaan'] = $row->nama_penerimaan;
                        $data[$i]['tgl_mulai_reg'] = $row->tgl_mulai_reg;
                        $data[$i]['tgl_akhir_reg'] = $row->tgl_akhir_reg;
                        $data[$i]['semester'] = $row->semester;

                        $i++;
                    }
                    
                }
            }
            else
            {
                $data = array();
            }
        }
        else
        {
            $data = array();
        }
        echo json_encode($data);
    }


    public function ShareDataBelumBayar(Request $request)
    {
        $paid_type  = '9';
        $token = $request->input("token");
        $data = array();
        if($token=="J47X00PHE2")
        {
            $sql = AppHelper::shareData();
            /* cek apakah sudah bayar */
            // $jsonValue = $sql->toJson();
            if(count($sql)>0)
            {
                $i=0;
                foreach($sql as $row)
                {
                    if(!AppHelper::isSudahbayarData($row->id_bayar,$paid_type ))
                    {
                        $data[$i]['nisn'] = $row->pin;
                        $data[$i]['nama_siswa'] = $row->nama_siswa;
                        $data[$i]['tanggal_lahir'] = $row->tanggal_lahir;
                        $data[$i]['jenis_kelamin'] = $row->jenis_kelamin;
                        $data[$i]['nama_jenis_kelamin'] = $row->nama_jenis_kelamin;
                        $data[$i]['alamat_siswa'] = $row->alamat_siswa;
                        $data[$i]['kabkota_siswa'] = $row->kabkota_siswa;
                        $data[$i]['nama_kabkota_siswa'] = $row->nama_kabkota_siswa;
                        $data[$i]['propinsi_siswa'] = $row->propinsi_siswa;
                        $data[$i]['nama_propinsi_siswa'] = $row->nama_propinsi_siswa;
                        $data[$i]['telp_siswa'] = $row->telp_siswa;
                        $data[$i]['id_periode'] = $row->id_periode;
                        $data[$i]['email'] = $row->email;
                        $data[$i]['pilihan1'] = $row->pilihan1;
                        $data[$i]['pilihan2'] = $row->pilihan2;
                        $data[$i]['kodepos'] = $row->kodepos;
                        $data[$i]['kabkota_lahir'] = $row->kabkota_lahir;
                        $data[$i]['propinsi_lahir'] = $row->propinsi_lahir;
                        $data[$i]['nama_kabkota_lahir'] = $row->nama_kabkota_lahir;
                        $data[$i]['nama_propinsi_lahir'] = $row->nama_propinsi_lahir;
                        $data[$i]['pin'] = $row->pin;
                        $data[$i]['id_bayar'] = $row->id_bayar;
                        $data[$i]['nik'] = $row->nik;
                        $data[$i]['nama_penerimaan'] = $row->nama_penerimaan;
                        $data[$i]['tgl_mulai_reg'] = $row->tgl_mulai_reg;
                        $data[$i]['tgl_akhir_reg'] = $row->tgl_akhir_reg;
                        $data[$i]['semester'] = $row->semester;

                        $i++;
                    }
                    
                }
            }
            else
            {
                $data = array();
            }
           
        }
        else
        {
            $data = array();
        }
        echo json_encode($data);


    }

    public function isLogin(Request $request)
    {
        $token = $request->input("token");
        $id_bayar = $request->input("id_bayar");
        $pin = $request->input("pin");
        $ada = ['status'=>'false'];
        if($token=="J47X00PHE2")
        {
            $sql = AppHelper::isLogin($id_bayar,$pin);
            if($sql)
            {
                $data = ['status'=>'true'];
            }
            else
            {
                $data = ['status'=>'false'];
            }
        }
        else
        {
            $data = ['status'=>'false'];
        }
        echo json_encode($data);

    }

    public function cekIDBayar()
    {
        return view('preregistrasi::cekidbayar');
    }
    public function cekSudahBayar()
    {
        return view('preregistrasi::ceksudahbayar');
    }
    
    public function prosesCekIDBayar(Request $request)
    {
        $nik = $request->input("nik");
        $id_periode= $request->input("id_periode");
        $cek = AppHelper::dataSiswaByNikPeriode($nik,$id_periode); 
        if(empty($id_periode))
        {
            $err="Silahkan pilih jalur penerimaan";
            $klas="";
            $param="";
        }
        else if(empty($nik))
        {
            $err="Silahkan masukkan nomor induk kependudukan";
            $klas="";
            $param="";
        }
        else
        {
            if($cek)
            {
                $regno = $cek->no_register;
                $err="s";
                $klas="";
                $param=$regno; 
            }
            else
            {
                $err="NIK yang anda masukkan tidak terdaftar";
                $klas="";
                $param="";
            }
        }

        $arr = array('err'=>$err,'klas'=>$klas,'param'=>$param);
        echo json_encode($arr);
    }

    public function prosesCekSudahBayar(Request $request)
    {
        $id_bayar = $request->input("id_bayar");
        if(!empty($id_bayar))
        {
            if(AppHelper::isSudahbayar($id_bayar))
            {
                $err = "s";
            }
            else
            {
                $err = "ID BAYAR YANG ANDA MASUKKAN BELUM MELAKUKAN PEMBAYARAN DI BANK";
            }
        }
        else
        {
            $err = "Masukkan ID Bayar";
        }
        $arr = array('err'=>$err);
        echo json_encode($arr);

    }
    
    public function pdfCetakIDbayar(Request $request)
    {
        $segments = $request->segments();
        $regno =  $segments[2];
        $datasiswa = AppHelper::dataSiswa($regno);
        $data['nama_siswa'] = $datasiswa->nama_siswa;
        $data['nik'] = $datasiswa->nik;
        $data['nisn'] = $datasiswa->nisn;
        $data['alamat_siswa'] = $datasiswa->alamat_siswa;
        $data['jenis_kelamin'] = AppHelper::jenisKelamin($datasiswa->jenis_kelamin);
        $data['tanggal_lahir'] = AppHelper::viewtglweb($datasiswa->tanggal_lahir);
        $data['periode_daftar'] = AppHelper::periode($datasiswa->id_periode);
        $data['jumlah_bayar'] =  AppHelper::jumlah_bayar($data['periode_daftar']->id_jalur_penerimaan);
        $data['id_bayar'] = $datasiswa->id_bayar;
        // $data['nama_fakultas'] = AppHelper::nama_fakultas($datasiswa->fakultas)->nama_fakultas;
        $data['nama_pil1'] = AppHelper::nama_prodi($datasiswa->pilihan1);
        if(!empty($datasiswa->pilihan2))
            {
                $data['nama_pil2'] = AppHelper::nama_prodi($datasiswa->pilihan2);
            }
            else 
            {
                $data['nama_pil2'] = "";
            }
        $data['pin'] = $datasiswa->pin;
        $data['regno'] = $regno;
        
        $data['nama_jalur_penerimaan'] = AppHelper::periode($datasiswa->id_periode)->nama_jalur_penerimaan;
        //$data['nama_jalur_penerimaan'] = "";
        $tgl_mulai_reg = AppHelper::periode($datasiswa->id_periode)->tgl_mulai_reg;
        $tgl_akhir_reg = AppHelper::periode($datasiswa->id_periode)->tgl_akhir_reg;
        $data['periode'] = date_format(date_create($tgl_mulai_reg),"d-m-Y H:i:s")." s/d ".date_format(date_create($tgl_akhir_reg),"d-m-Y H:i:s");

        $data['tanggal_pengisian'] = date_format(date_create($datasiswa->tanggal_isi_biodata),"d-m-Y H:i:s");
        
        $url = url('/preregistrasi/previewcetak/'.$regno);
        $qrcode = base64_encode(QrCode::format('svg')->size(100)->errorCorrection('H')->generate($url));
        $data['qr'] = $qrcode;

        $file_name = $data['id_bayar']."_".date("dmYhis").".pdf";

        $dompdf = new Dompdf();
        $dompdf->loadHtml(view('preregistrasi::previewcetakidbayar', compact('data')));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream($file_name, ['Attachment' => false]);

      //  return view('preregistrasi::previewcetakidbayar',$data);

    //    $pdf = PDF::loadView('preregistrasi::previewcetakidbayar', $data);
    //    return $pdf->download($file_name, array("Attachment" => false));

    }


    function prosesDaftar(Request $request)
    {
                 $data["nik"] = $request->input("nik");
                 $konfirmasi_nik = $request->input("konfirmasi_nik");
                 $data["nama_siswa"] = $request->input("nama_siswa");
                 $nama_siswa_exubp = $request->input("nama_siswa");
                 $data["nama_lju"] = $request->input("nama_lju");
                 $data["nisn"] = $request->input("nisn");
                 $data["alamat_siswa"] = $request->input("alamat_siswa");
                 $data["propinsi_siswa"] = $request->input("propinsi_siswa");
                 $data['kabkota_siswa'] = $request->input("kabkota_siswa");
                 $data["kodepos"] =  $request->input("kodepos");
                 $data["telp_siswa"] =  $request->input("telp_siswa");
                 $data["email"] =  $request->input("email");
                 $data["propinsi_lahir"] =  $request->input("propinsi_lahir");
                 $data['kabkota_lahir'] =  $request->input("kabkota_lahir");
                 $tanggal_lahir = $request->input("tanggal_lahir");
                 $data["jenis_kelamin"] =  $request->input("jenis_kelamin");
                 $data['kategori_bayar'] = "";
                 $data['status_daftar'] = "1";

                 $data["id_periode"] = $request->input("jalur_penerimaan");
               
                //  $data["fakultas"] = $request->input("fakultas");

                 $data["pilihan1"] = $request->input("prodi_a");
                 $data["pilihan2"] = $request->input("prodi_b");


                 date_default_timezone_set("Asia/Jakarta"); 
                 $data['tanggal_isi_biodata'] =  date("Y-m-d H:i:s");
                 $Model = new RegistrasiModel();
                 $file  = $request->file('file');

                            // $file_cek=$this->input->post("file");
                            
                            // if($file_cek=='undefined')
                            //  {
                            //      $err="Masukkan file ktp/kk yang akan diunggah";
                            //      $klas="#file";
                            //  }
                            if(empty($data['id_periode']))
                             {
                                 $err="Mohon pilih jalur penerimaan";
                                 $klas="#id_periode";
                                 $param="";
                             }
                            //  else if(empty($data['fakultas']))
                            //  {
                            //      $err="Mohon pilih fakultas";
                            //      $klas="#fakultas";
                            //      $param="";
                            //  }
                             else if(empty($data['pilihan1']))
                             {
                                 $err="Mohon pilih pilihan prodi pertama";
                                 $klas="#pilihan1";
                                 $param="";
                             }
                            //  else if(empty($data['pilihan2']))
                            //  {
                            //      $err="Mohon pilih pilihan prodi kedua";
                            //      $klas="#pilihan2";
                            //      $param="";
                            //  }
                             else if($data['pilihan1']==$data['pilihan2'])
                             {
                                 $err="Pilihan pertama tidak sama dengan pilihan kedua";
                                 $klas="#pilihan2";
                                 $param="";
                             }
                            else if(empty($data['nik']))
                             {
                                 $err="Mohon isi nomor induk kependudukan";
                                 $klas="#nik";
                                 $param="";
                             }
                             else if(strlen($data['nik'])!=16)
                             {
                                 $err="Jumlah karakter nik harus 16 digit";
                                 $klas="#nik";
                                 $param="";
                             }
                             else if(empty($konfirmasi_nik))
                             {
                                 $err="Mohon isi konfirmasi nomor induk kependudukan";
                                 $klas="#konfirmasi_nik";
                                 $param="";
                             }
                             else if(strlen($konfirmasi_nik)!=16)
                             {
                                 $err="Jumlah karakter konfirmasi nik harus 16 digit";
                                 $klas="#konfirmasi_nik";
                                 $param="";
                             }
                             else if($data['nik']!=$konfirmasi_nik)
                             {
                                 $err="Isian konfirmasi NIK tidak sama dengan isian nomor NIK";
                                 $klas="#konfirmasi_nik";
                                 $param="";
                             }
                            //  else if(AppHelper::nik_sudah_digunakan($data['nik']))
                            //  {

                            //      $err="NIK yang anda masukkan sudah digunakan";
                            //      $klas="#nik";
                            //      $param="";
                            //  }
                             else if(empty($data['nama_siswa']))
                             {
                                 $err="Mohon isi nama peserta sesuai dengan ijazah";
                                 $klas="#nama_siswa";
                                 $param="";
                             }
                             else if(is_numeric(preg_replace("/[^0-9]{1,4}/", '', $data['nama_siswa'])))
                             {
                                 $err="Isian nama peserta tidak boleh mengandung angka";
                                 $klas="#nama_siswa";
                                 $param="";
                             }
                            //  else if(empty($data['nama_lju']))
                            //  {
                            //      $err="Mohon isi nama Peserta di lembaran ujian (lju)";
                            //      $klas="#nama_lju";
                            //      $param="";
                            //  }
                            //  else if(is_numeric(preg_replace("/[^0-9]{1,4}/", '', $data['nama_lju'])))
                            //  {
                            //      $err="Isian nama peserta di lembar ujian tidak boleh mengandung angka";
                            //      $klas="#nama_lju";
                            //      $param="";
                            //  }
                             else if(empty($data['nisn']))
                             {
                                 $err="Mohon isi Nomor induk sekolah nasional (NISN)";
                                 $klas="#nisn";
                                 $param="";
                             }
                             else if(strlen($data['nisn'])!=10)
                             {
                                 $err="Jumlah karakter nisn harus 10 digit";
                                 $klas="#nisn";
                                 $param="";
                             }
                         
                             else if(empty($data['alamat_siswa']))
                             {
                                 $err="Mohon isi alamat tetap";
                                 $klas="#alamat_siswa";
                                 $param="";
                             }
                             else if(empty($data['propinsi_siswa']))
                             {
                                 $err="Mohon isi propinsi alamat siswa";
                                 $klas="#propinsi_siswa";
                                 $param="";
                             }
                              else if(empty($data['kabkota_siswa']))
                             {
                                 $err="Mohon isi kabupaten alamat siswa";
                                 $klas="#kabkota_siswa";
                                 $param="";
                             }
                              else if(empty($data['kodepos']))
                             {
                                 $err="Mohon isi kode pos";
                                 $klas="#kodepos";
                                 $param="";
                             }
                             else if(strlen($data['kodepos'])!=5)
                             {
                                 $err="Jumlah karakter kode pos harus 5 digit";
                                 $klas="#kodepos";
                             }
                              else if(empty($data['telp_siswa']))
                             {
                                 $err="Mohon isi telepon siswa";
                                 $klas="#telp_siswa";
                                 $param="";
                             }
                             else if(strlen($data['telp_siswa'])<10 || strlen($data['telp_siswa'])>15)
                             {
                                 $err="Jumlah Karakter Nomor telepon adalah antara 10 s/d 15";
                                 $klas="#telp_siswa";
                                 $param="";
                             }
                              else if(empty($data['email']))
                             {
                                 $err="Mohon isi alamat email siswa";
                                 $klas="#email";
                                 $param="";
                             }
                             else  if(!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                                 $err="Email yang anda masukkan tidak valid";
                                 $klas="#email";
                                 $param="";
                             }
                               else if(empty($data['propinsi_lahir']))
                             {
                                 $err="Mohon isi propinsi lahir";
                                 $klas="#propinsi_lahir";
                                 $param="";
                             }
                                else if(empty($data['kabkota_lahir']))
                             {
                                 $err="Mohon isi kabupaten lahir";
                                 $klas="#kabkota_lahir";
                                 $param="";
                             }
                             else if(empty($tanggal_lahir))
                             {
                                 $err="Mohon isi tanggal lahir siswa";
                                 $klas="#tanggal_lahir";
                                 $param="";
                             } 
                             else if(AppHelper::nama_tgl_sudah_digunakan($data['nama_siswa'],$tanggal_lahir))
                             {
                                 // $err="ss";
                                 // $klas="#sudah";
                                 // $param=$this->data_nama_tgl_sudah_digunakan($data['nama_siswa'],$tanggal_lahir);
                                 $err="Anda sudah mendaftar dengan nama dan tanggal yang dimasukkan";
                                 $klas="#nama";
                                 $param="";
                             }
                             else if(empty($data['jenis_kelamin']))
                             {
                                 $err="Mohon pilih status jenis kelamin";
                                 $klas="#jenis_kelamin";
                                 $param="";
                             }
                            //   else if(empty($data['kategori_bayar']))
                            //  {
                            //      $err="Mohon pilih kategori bayar";
                            //      $klas="#kategori_bayar";
                            //      $param="";
                            //  }
                             
                             else
                             {
                                    $data['tanggal_lahir'] = date("Y-m-d", strtotime($tanggal_lahir));;
                                      if(!AppHelper::isDateFormat($data['tanggal_lahir']))
                                      {
                                         $err="Mohon periksa tanggal lahir anda karena tidak valid. harap klik sekali lagi di kolom tanggal lahir";
                                         $klas="#tanggal_lahir";
                                         $param="";  
                                      } 
                                      else
                                      {    
                                        
                                             $cek=$Model->getKodebayar($data['kategori_bayar']);

                                             if($cek)
                                             {
                                                        $data['no_register'] =$cek->regno;
                                                        $data['pin'] =$cek->pin_pin;
                                                        $data['id_bayar'] =$cek->pin_id;

                                                        /** */

                                                         $fakultas = $request->input("fakultas");
                                                         $jenjang = $request->input("jenjang");
                                                         $prodi = $request->input("prodi");
                                                         $kd_fjjp7 = $request->input("kd_fjjp7");
                                                         $angkatan = date("Y");
                                                         $semester = $request->input("semester");
                                                         $paid_type = AppHelper::getIDPenerimaan($data["id_periode"]);

                                                        // update bahwa data itu tidak boleh di ambil yang lain
                                                        $update_pin=$Model->UpdateKodeBayar($nama_siswa_exubp,
                                                        $data['tanggal_lahir'],
                                                        $data['tanggal_isi_biodata'],
                                                        $data['no_register'],
                                                        $fakultas,
                                                        $jenjang,
                                                        $prodi,
                                                        $kd_fjjp7,
                                                        $angkatan,
                                                        $paid_type,
                                                        $data['id_periode'],
                                                        $semester);

                                                    }
                                                    else
                                                    {
                                                        $data['no_register'] ="";
                                                        $data['pin'] ="";
                                                        $data['id_bayar']="";
                                                    }
                                                    
                                                    if(!empty($data['no_register']) && !empty($data['pin']) && !empty($data['id_bayar']))
                                                    {
                                                    
                                                        // apakah id bayar dan pin sudah ada di data siswa
        
                                                        $cek_lagi = $Model->getRegnoExist($data['no_register']);
        
                                                        if($cek_lagi)
                                                        {
                                                                $err="ID dan PIN sudah digunakan, mohon refresh halaman website anda dan isi kembali";
                                                                $klas="";
                                                                $param="";
                                                        }
                                                        else
                                                        {
                                                                 $result = $Model->InsertPregistrasi($data);
                                                                    if($result)
                                                                    {       
                                                                        $err="s";
                                                                        $klas="";
                                                                        $param=$data['no_register'];
                                                                    }
                                                                    else
                                                                    {
                                                                        $err="s";
                                                                        $klas="";
                                                                        $param="";
                                                                    }
                                                                // $fileExt = $file->extension();
                                                                // $nama_file = $data["nik"].".".strtolower($fileExt);
                                                                // $validasi = $request->validate([
                                                                //     'file' => 'required|image|mimes:jpeg,jpg|max:300'
                                                                // ]);
                                                                // if($validasi) //validasi file
                                                                // {
                                                                //     /**upload file */
                                                                //     $upload  = $request->file->move(public_path('upload'), $nama_file);
                                                                //     //simpan data ke database
                                                                //     $result = $Model->InsertPregistrasi($data);
                                                                //     if($result)
                                                                //     {       
                                                                //         $err="s";
                                                                //         $klas="";
                                                                //         $param=$data['no_register'];
                                                                //     }
                                                                //     else
                                                                //     {
                                                                //         $err="s";
                                                                //         $klas="";
                                                                //         $param="";
                                                                //     }
                                                                // }
                                                                // else
                                                                // {
                                                                //     $err=$validasi->errors();
                                                                //     $klas="";
                                                                //     $param="";
                                                                // }
        
                                                        }
                                                    }
                                                    else {
                                                        
                                                        $err = "Akses aplikasi ditolak, mohon refresh halaman website anda";
                                                        $klas="";
                                                        $param="";
                                                    }
                                         
                                     }
                             }
                             
            $arr = array('err'=>$err,'klas'=>$klas,'param'=>$param);
            echo json_encode($arr);
    }

    public function tesUpload(Request $request)
    {
        $file  = $request->file('file');
        
        $fileExt = $file->extension();
        $nama_file = "1234.".strtolower($fileExt);
        $validasi = $request->validate([
            'file' => 'required|image|mimes:jpeg,jpg|max:300'
        ]);
        if($validasi)
        {
            /**upload file */
          //  $upload  = Storage::putFileAs ($file,'upload',$nama_file);
          $upload =  $request->file->move(public_path('upload'), $nama_file);

            if ($upload)
            {     
               // $result = $Model->InsertPregistrasi($data);

                $err="s";
                $klas="";
                //$param=$data['no_register'];
            }
            else
            {
                $err="Gagal proses upload file";
                $klas="";
            }
        }

    }

    public function getKabupaten(Request $request)
    {
        $kode_propinsi = $request->input('kode_propinsi');
        $kabupaten = AppHelper::get_select_kabupaten($kode_propinsi);
        echo $kabupaten;
    }
   

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('preregistrasi::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    
    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('preregistrasi::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('preregistrasi::edit');
    }

   
}
