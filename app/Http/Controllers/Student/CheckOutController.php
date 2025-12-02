<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\CheckOut;
use Illuminate\Http\Request;

use RealRashid\SweetAlert\Facades\Alert;

use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CheckOutController extends Controller
{
    private $photoCheckOutStoragePath;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:student');

        $this->photoCheckOutStoragePath = "pkl/attendances/check-outs/";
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

        $checkOut = CheckOut::whereStudentId(auth()->user()->id)->whereDate('created_at', $today)->first();

        if($checkOut){
            Alert::success('Error', "Hari ini, kamu sudah melakukan absensi keluar!");

            return redirect()->route('student.home');
        }

        $request->validate([
            'check_in_id' => 'required',
            'imgBase64' => 'required|base64image',
            'latitude' => 'required',
            'longitude' => 'required'
        ]);

        $img = $request->imgBase64;
        $img = str_replace('data:image/png;base64,', '', $img);
        $img = str_replace(' ', '+', $img);
        $fileData = base64_decode($img);
        $imgName = Str::slug(auth()->user()->name).'-'.Carbon::now()->isoFormat('DD-MM-Y-HH-mm-ss').'.jpg';
        $img = Image::make($fileData)->encode('jpg');
        $img = $img->stream();

        Storage::disk('s3')->put($this->photoCheckOutStoragePath . $imgName, $img);

        CheckOut::create([
            'student_id' => auth()->user()->id,
            'check_in_id' => $request->check_in_id,
            'photo' => $imgName,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude
        ]);

        return response()->json(['status' => 'OK', 'code' => 200]);
    }
}
