<?php

namespace Modules\Login\app\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Login\app\Models\Proseslogin;
use Illuminate\Support\Facades\Session;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *  @return Renderable
     */
    public function index(Request $request)
    {

        $value = $request->session()->get('ambil_id');

        if (empty($value)) {
            return view('login::index');
        }
        else
        {
            return redirect('/registrasi');
        };
      
    }
    function logout(Request $request)
    {
        $request->session()->invalidate();
        return redirect()->route('login');
    }

    public function prosesLogin(Request $request)
    {

        $id_bayar = $request->input('id_bayar');
        $pin = $request->input('pin');

        $login_model = new Proseslogin();
        $verifikasi =  $login_model->verifikasiLogin($id_bayar, $pin);
        
        if(empty($id_bayar) or empty($pin))
        {
            $err="Mohon isikan ID Bayar dan PIN";
            $klas="#id_bayar";
        }
        else
        {
                if($verifikasi['pesan'])
                {
                // echo "Anda Sudah Terdaftar";
                
                    
                    // buat session
                    $session_data = array(
                        'pin_id' => $verifikasi['sql']->pin_id,
                        'pin_pin' =>  $verifikasi['sql']->pin_pin,
                        'id_periode' => '8',
                        'ambil_id' => $verifikasi['sql']->regno,
                        'kategori_bayar' => $verifikasi['sql']->paid_type
                    );
                    Session::put($session_data);

                    //update tlg login
                    $update_tgl = $login_model->updateTglLogin($verifikasi['sql']->regno);

                    //update status daftar menjadi 2
                    $update_status_daftar = $login_model->UpdateStatusDaftar($verifikasi['sql']->regno);

                   // $err=$request->session()->get('ambil_id');
                    $err="s";
                    $klas="";
                }
                else
                {
                    //echo "Anda Belum Terdaftar";
                    $err="Anda Belum Terdaftar";
                    $klas="#pin";
                }
        }
        $arr = array ('err'=>$err);
        echo json_encode($arr);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('login::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('login::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('login::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //$request->session()->invalidate();
    }
}
