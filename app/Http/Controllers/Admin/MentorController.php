<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mentor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class MentorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $mentors = Mentor::all();
        return view('admin.mentors.index', compact('mentors'));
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
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'phone' => 'nullable|string|max:20',
        ]);

        // Buat user baru dengan username
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make('password123'), // Default password
        ]);

        // Berikan role "Mentor"
        $user->assignRole('Mentor');

        // Buat mentor dengan user_id yang sesuai
        Mentor::create([
            'user_id' => $user->id,
            'phone' => $request->phone,
        ]);

        Alert::success('Berhasil', "Sukses menambahkan data mentor");
        return redirect()->route('admin.mentors.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Mentor  $mentor
     * @return \Illuminate\Http\Response
     */
    public function show(Mentor $mentor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Mentor  $mentor
     * @return \Illuminate\Http\Response
     */
    public function edit(Mentor $mentor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Mentor  $mentor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Mentor $mentor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $mentor->User?->update([
            'name' => $request->name,
        ]);

        $mentor->update($request->only('phone'));

        Alert::success('Berhasil', "Mentor berhasil diperbarui");
        return redirect()->route('admin.mentors.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Mentor  $mentor
     * @return \Illuminate\Http\Response
     */
    public function destroy(Mentor $mentor)
    {
        $mentor->User?->delete();
        $mentor->delete();

        Alert::success('Berhasil', "Mentor berhasil dihapus");
        return redirect()->route('admin.mentors.index');
    }
}
