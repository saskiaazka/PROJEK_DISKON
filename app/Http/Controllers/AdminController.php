<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admin = Admin::all();
        return view('home.admin.index', compact('admin'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'namaadmin' => 'required|max:45',
                'username' => 'required',
                'notelp' => 'required',
                'password' => 'required',

            ]
            );

            Admin::create([
            'namaadmin' => $request->namaadmin,
            'username' => $request->username,
            'notelp' => $request->notelp,
            'password' => bcrypt($request->password),

            ]);

            return redirect()->route('admin.index')->with('success', 'Data Berhasil di tambahkan !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $admin = Admin::find($id);
        return view('home.admin.edit', compact('admin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
            [
                'namaadmin' => 'required|max:45',
                'username' => 'required',
                'notelp' => 'required',
            ]
            );

            $admin = Admin::find($id);
            $admin->update([
                'namaadmin' => $request->namaadmin,
                'username' => $request->username,
                'notelp' => $request->notelp,
                'password' => bcrypt($request->password),

            ]);

            return redirect()->route('admin.index')->with('success', 'Data Admin berhasil di perbaharui >w< !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $admin = Admin::find($id);
        $admin->delete();
        return redirect()->route('admin.index')->with('success', 'Admin berhasil di hapus');
    }
}
