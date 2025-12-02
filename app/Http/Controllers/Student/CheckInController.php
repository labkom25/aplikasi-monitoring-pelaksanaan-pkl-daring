<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\CheckIn;
use App\Models\CheckOut;
use App\Models\Jurnal;
use Illuminate\Http\Request;

use RealRashid\SweetAlert\Facades\Alert;

use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CheckInController extends Controller
{
    private $photoCheckInStoragePath;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:student');

        $this->photoCheckInStoragePath = "pkl/attendances/check-ins/";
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

        $checkIn = CheckIn::whereStudentId(auth()->user()->id)->whereDate('created_at', $today)->first();

        if($checkIn){
            Alert::success('Error', "Hari ini, kamu sudah melakukan absensi masuk!");

            return redirect()->route('student.home');
        }

        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
            'description' => 'required|in:PRESENT,LATE,SICK,PERMISSION,HOLIDAY'
        ]);

        if($request->description == "PRESENT"){
            $request->validate([
                'imgBase64' => 'required|base64image',
            ]);

            $img = $request->imgBase64;
            $img = str_replace('data:image/png;base64,', '', $img);
            $img = str_replace(' ', '+', $img);
            $fileData = base64_decode($img);
            $imgName = Str::slug(auth()->user()->name).'-'.Carbon::now()->isoFormat('DD-MM-Y-HH-mm-ss').'.jpg';
            $img = Image::make($fileData)->encode('jpg');
            $img = $img->stream();

            Storage::disk('s3')->put($this->photoCheckInStoragePath . $imgName, $img);

            CheckIn::create([
                'student_id' => auth()->user()->id,
                'photo' => $imgName,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'description' => $request->description
            ]);
        } else {
            if ($request->description == "SICK"){
                $description = "Sakit";
            } else if($request->description == "PERMISSION"){
                $description = "Izin";
            } else if($request->description == "HOLIDAY"){
                $description = "Libur";
            }

            if($request->description == "SICK"){
                $request->validate([
                    'imgBase64' => 'required|base64image',
                ]);

                $img = $request->imgBase64;
                $img = str_replace('data:image/png;base64,', '', $img);
                $img = str_replace(' ', '+', $img);
                $fileData = base64_decode($img);
                $imgName = Str::slug(auth()->user()->name).'-'.Carbon::now()->isoFormat('DD-MM-Y-HH-mm-ss').'.jpg';
                $img = Image::make($fileData)->encode('jpg');
                $img = $img->stream();

                Storage::disk('s3')->put($this->photoCheckInStoragePath . $imgName, $img);

                $checkIn = CheckIn::create([
                    'student_id' => auth()->user()->id,
                    'photo' => $imgName,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'description' => $request->description
                ]);
            } else {
                $checkIn = CheckIn::create([
                    'student_id' => auth()->user()->id,
                    'photo' => "$request->description.jpg",
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'description' => $request->description
                ]);
            }

            CheckOut::create([
                'student_id' => auth()->user()->id,
                'photo' => "$request->description.jpg",
                'check_in_id' => $checkIn->id,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude
            ]);

            if($request->has('reason')){
                Jurnal::create([
                    'student_id' => auth()->user()->id,
                    'work' => "$description dengan alasan $request->reason",
                    'photo' => "$request->description.jpg"
                ]);
            } else {
                Jurnal::create([
                    'student_id' => auth()->user()->id,
                    'work' => $description,
                    'photo' => "$request->description.jpg"
                ]);
            }

        }

        return response()->json(['status' => 'OK', 'code' => 200]);
    }
}
