<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

use App\Models\ClassMain;
use App\Models\Major;
use App\Models\Rombel;

use RealRashid\SweetAlert\Facades\Alert;

class ClassRoomController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $classRooms = ClassRoom::get();

        $classMains = ClassMain::get();
        $majors = Major::get();
        $rombels = Rombel::get();

        return view('admin.class-rooms.index', compact('classRooms', 'classMains', 'majors', 'rombels'));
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
        ClassRoom::create($request->all());

        Alert::success('Berhasil', "Sukses menambahkan data kelas");
        return redirect()->route('admin.class-rooms.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ClassRoom  $classRoom
     * @return \Illuminate\Http\Response
     */
    public function show(ClassRoom $classRoom)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ClassRoom  $classRoom
     * @return \Illuminate\Http\Response
     */
    public function edit(ClassRoom $classRoom)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ClassRoom  $classRoom
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ClassRoom $classRoom)
    {
        $classRoom->update($request->all());

        Alert::success('Berhasil', "Sukses mengedit data kelas");
        return redirect()->route('admin.class-rooms.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ClassRoom  $classRoom
     * @return \Illuminate\Http\Response
     */
    public function destroy(ClassRoom $classRoom)
    {
        $classRoom->delete();

        Alert::success('Berhasil', "Sukses menghapus data kelas");
        return redirect()->route('admin.class-rooms.index');
    }
}
