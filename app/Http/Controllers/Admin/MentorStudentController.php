<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mentor;
use App\Models\Student;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class MentorStudentController extends Controller
{
    public function index()
    {
        // Ambil semua mentor beserta siswa yang sudah dibimbing
        $mentors = Mentor::with('students')->get();

        // Ambil semua siswa yang belum memiliki mentor
        $students = Student::whereDoesntHave('mentors')->get();

        return view('admin.mentor-students.index', compact('mentors', 'students'));
    }

    public function assign(Request $request)
    {
        $request->validate([
            'mentor_id' => 'required|exists:mentors,id',
            'student_id' => 'required|exists:students,id',
        ]);

        $mentor = Mentor::findOrFail($request->mentor_id);
        $mentor->Students()->syncWithoutDetaching([$request->student_id]);

        Alert::success('Sukses', 'Siswa berhasil ditambahkan ke mentor.');
        return back();
    }

    public function remove(Request $request)
    {
        $request->validate([
            'mentor_id' => 'required|exists:mentors,id',
            'student_id' => 'required|exists:students,id',
        ]);

        $mentor = Mentor::findOrFail($request->mentor_id);
        $mentor->Students()->detach($request->student_id);

        Alert::success('Sukses', 'Siswa berhasil dihapus dari mentor.');
        return back();
    }
}
