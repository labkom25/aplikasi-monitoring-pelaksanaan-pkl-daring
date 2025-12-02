<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use App\Models\ClassRoom;

use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelExcel;

use App\Models\CheckIn;

use RealRashid\SweetAlert\Facades\Alert;
use Carbon\Carbon;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $students = Student::get();

        $classRooms = ClassRoom::get();

        return view('admin.students.index', compact('students', 'classRooms'));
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
        $password = Hash::make($request->password);

        $data = [
            'nisn' => $request->nisn,
            'nis' => $request->nis,
            'name' => $request->name,
            'class_room_id' => $request->class_room_id,
            'gender' => $request->gender,
            'password' => $password
        ];

        Student::create($data);

        Alert::success('Berhasil', "Sukses menambahkan data siswa");
        return redirect()->route('admin.students.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Student  $student
     * @return \Illuminate\Http\Response
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Student  $student
     * @return \Illuminate\Http\Response
     */
    public function edit(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Student  $student
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'password' => 'nullable|string|min:8|confirmed'
        ]);

        $data = [
            'nisn' => $request->nisn,
            'nis' => $request->nis,
            'name' => $request->name,
            'class_room_id' => $request->class_room_id,
            'gender' => $request->gender
        ];

        if($request->filled('password') && $request->filled('password_confirmation')){
            $password = Hash::make($request->password);

            $data['password'] = $password;

            $student->update($data);
        } else {
            $student->update($data);
        }

        Alert::success('Berhasil', "Sukses mengedit data siswa");
        return redirect()->route('admin.students.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Student  $student
     * @return \Illuminate\Http\Response
     */
    public function destroy(Student $student)
    {
        $student->delete();

        Alert::success('Berhasil', "Sukses menghapus data siswa");
        return redirect()->route('admin.students.index');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ]);

        Excel::import(new StudentsImport, $request->file('file'));

        Alert::success('Berhasil', "Sukses mengimpor data tempat siswa");
        return redirect()->route('admin.students.index');
    }
}
