<?php

namespace Modules\ManajemenUser\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\ManajemenUser\app\Models\ManajemenUser;

class ManajemenUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // mengambil data user dari model manajemen user
        $users = ManajemenUser::users()->get();

        return view('manajemenuser::index' , compact('users'));
    }

    public function deleteRole($username, $id_level)
    {
        try {
            DB::table('hak_akses_ptn')
            ->where('username', '=', $username)
            ->where('id_level', '=', $id_level)
            ->delete();

            return redirect()->back()->with('success', 'Berhasil menghapus role');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal menghapus role');
        }
    }

    public function insertRoleUser(Request $request)
    {
        try {
            DB::table('hak_akses_ptn')->insert([
                'username' => $request->username,
                'kd_ptn' => '111',
                'id_level' => $request->id_level
            ]);

            return redirect()->back()->with('success', 'Berhasil menambahkan role');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal menambahkan role');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('manajemenuser::create');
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
        return view('manajemenuser::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('manajemenuser::edit');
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
        //
    }
}
