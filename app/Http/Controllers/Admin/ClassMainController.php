<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassMain;
use Illuminate\Http\Request;

use RealRashid\SweetAlert\Facades\Alert;

class ClassMainController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $classMains = ClassMain::get();

        return view('admin.class-mains.index', compact('classMains'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        ClassMain::create($request->all());

        Alert::success('Berhasil', "Sukses menambahkan data nomor kelas");
        return redirect()->route('admin.class-mains.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ClassMain  $classMain
     * @return \Illuminate\Http\Response
     */
    public function show(ClassMain $classMain)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ClassMain  $classMain
     * @return \Illuminate\Http\Response
     */
    public function edit(ClassMain $classMain)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ClassMain  $classMain
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ClassMain $classMain)
    {
        $classMain->update($request->all());

        Alert::success('Berhasil', "Sukses mengedit data nomor kelas");
        return redirect()->route('admin.class-mains.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ClassMain  $classMain
     * @return \Illuminate\Http\Response
     */
    public function destroy(ClassMain $classMain)
    {
        $classMain->delete();

        Alert::success('Berhasil', "Sukses menghapus data nomor kelas");
        return redirect()->route('admin.class-mains.index');
    }
}
