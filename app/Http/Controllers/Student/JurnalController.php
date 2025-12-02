<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Jurnal;
use Illuminate\Http\Request;

use App\Models\CheckIn;

use RealRashid\SweetAlert\Facades\Alert;

use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;

class JurnalController extends Controller
{
    private $photoActivityStoragePath;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:student');

        $this->photoActivityStoragePath = "pkl/activities/";
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $jurnals = Jurnal::whereStudentId(auth()->user()->id)->get();

        return view('students.jurnals.index', compact('jurnals'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $today = Carbon::now()->format('Y-m-d');
        $checkInStatus = CheckIn::whereStudentId(auth()->user()->id)->whereDate('created_at', $today)->first();
        $jurnalStatus = Jurnal::whereStudentId(auth()->user()->id)->whereDate('created_at', $today)->first();

        if(!$checkInStatus){
            Alert::error('Error', "Silahkan lakukan absen masuk terlebih dahulu, sebelum menambahkan jurnal harian!");

            return redirect()->route('student.home');
        } else {
            if($jurnalStatus){
                Alert::error('Error', "Hari ini kamu sudah menambahkan jurnal!");

                return redirect()->route('student.jurnals.index');
            } else {
                return view('students.jurnals.create');
            }
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $today = Carbon::now()->format('Y-m-d');

        $jurnal = Jurnal::whereStudentId(auth()->user()->id)->whereDate('created_at', $today)->first();

        if($jurnal){
            Alert::success('Error', "Hari ini, kamu sudah menambahkan jurnal!");

            return redirect()->route('student.jurnals.index');
        }

        $request->validate([
            'work' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $photoName = Str::slug(auth()->user()->name) . '-' . Carbon::now()->isoFormat('DD-MM-Y-HH-mm-ss'). '.' . $request->file('photo')->getClientOriginalExtension();
        $img = Image::make($request->file('photo'))->encode($request->file('photo')->getClientOriginalExtension());
        $img = $img->stream();

        Storage::disk('s3')->put($this->photoActivityStoragePath . $photoName, $img);

        Jurnal::create([
            'student_id' => auth()->user()->id,
            'work' => $request->work,
            'photo' => $photoName
        ]);

        Alert::success('Berhasil', "Sukses menambahkan data jurnal harian, sekarang kamu bisa melakukan absen keluar");
        return redirect()->route('student.home');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Jurnal  $jurnal
     * @return \Illuminate\Http\Response
     */
    public function show(Jurnal $jurnal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Jurnal  $jurnal
     * @return \Illuminate\Http\Response
     */
    public function edit(Jurnal $jurnal)
    {
        return view('students.jurnals.edit', compact('jurnal'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Jurnal  $jurnal
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Jurnal $jurnal)
    {
        $request->validate([
            'work' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if($request->has('photo')){
            Storage::disk('s3')->delete('pkl/activities/'.$jurnal->photo);

            $photoName = Str::slug(auth()->user()->name) . '-' . Carbon::now()->isoFormat('DD-MM-Y-HH-mm-ss'). '.' . $request->file('photo')->getClientOriginalExtension();
            $img = Image::make($request->file('photo'))->encode($request->file('photo')->getClientOriginalExtension());
            $img = $img->stream();

            Storage::disk('s3')->put($this->photoActivityStoragePath . $photoName, $img);

            $jurnal->update([
                'photo' => $photoName
            ]);
        }

        // Jika jurnal sebelumnya ditolak, ubah statusnya kembali menjadi IN_REVIEW
        $newStatus = $jurnal->status === 'REJECTED' ? 'IN_REVIEW' : $jurnal->status;

        $jurnal->update([
            'work' => $request->work,
            'status' => $newStatus,
            'reject_reason' => null // Hapus alasan penolakan karena sudah diperbaiki
        ]);

        Alert::success('Berhasil', "Sukses mengubah data jurnal harian");
        return redirect()->route('student.jurnals.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Jurnal  $jurnal
     * @return \Illuminate\Http\Response
     */
    public function destroy(Jurnal $jurnal)
    {
        //
    }

    public function recap(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $jurnals = Jurnal::whereStudentId(auth()->user()->id)->whereDate('created_at', '>=', $startDate)->whereDate('created_at', '<=', $endDate)->get();

        return view('students.jurnals.recap', compact('jurnals'));
      }
}
