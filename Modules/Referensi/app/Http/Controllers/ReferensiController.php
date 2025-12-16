<?php

namespace Modules\Referensi\app\Http\Controllers;


use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\Auth as AuthLaravel;
use App\Helpers\AppHelper;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Dompdf\Dompdf;


class ReferensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('referensi::index');
    }

    public function getLokasi(Request $request)
    {
        $ptn = $request->input('ptn');
        $lokasi = AppHelper::get_lokasi($ptn);
        echo $lokasi;
    }
    public function getKabupaten(Request $request)
    {
        $kode_propinsi = $request->input('kode_propinsi');
        $kabupaten = AppHelper::get_select_kabupaten($kode_propinsi);
        echo $kabupaten;
    }
    public function getFakultasBuka(Request $request)
    {
        $id_periode = $request->input('param');
        $fakultas_buka = AppHelper::get_fakultas_buka($id_periode);
        echo $fakultas_buka;

    }
    public function getProdiBuka(Request $request)
    {
        
        $id_periode = $request->input('id_periode');
        $fakultas = $request->input('fakultas');
        $prodi_buka = AppHelper::get_prodi_buka($id_periode,$fakultas);
        echo $prodi_buka;
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('referensi::create');
    }

   

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('referensi::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('referensi::edit');
    }

   
}
