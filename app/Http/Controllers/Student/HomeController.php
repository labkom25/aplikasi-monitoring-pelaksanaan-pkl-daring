<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Carbon\Carbon;

use App\Models\Student;
use App\Models\CheckIn;
use App\Models\CheckOut;
use App\Models\Jurnal;

use Spatie\Permission\Models\Role;
use PDF;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:student');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $description = null;
        $today = Carbon::now()->format('Y-m-d');
        $todayNormalFormat = Carbon::now()->isoFormat('DD MMMM Y');

        $checkInStatus = CheckIn::whereStudentId(auth()->user()->id)->whereDate('created_at', $today)->first();
        $checkOutStatus = CheckOut::whereStudentId(auth()->user()->id)->whereDate('created_at', $today)->first();
        $jurnalStatus = Jurnal::whereStudentId(auth()->user()->id)->whereDate('created_at', $today)->first();

        if($checkInStatus){
            $checkInTime = Carbon::parse($checkInStatus->created_at)->isoFormat('HH:mm:ss, DD MMMM Y');

            if($checkInStatus->description == "PRESENT"){
                $description = "Hadir";
            } else if($checkInStatus->description == "LATE"){
                $description = "Terlambat";
            } else if ($checkInStatus->description == "SICK"){
                $description = "Sakit";
            } else if($checkInStatus->description == "PERMISSION"){
                $description = "Izin";
            } else if($checkInStatus->description == "HOLIDAY"){
                $description = "Libur";
            } else if($checkInStatus->description == "ABSENT"){
                $description = "Tanpa Keterangan";
            }
        } else {
            $description = null;
            $checkInTime = '--:--';
        }

        if($checkOutStatus){
            $checkOutTime = Carbon::parse($checkOutStatus->created_at)->isoFormat('HH:mm:ss, DD MMMM Y');
        } else {
            $checkOutTime = '--:--';
        }

        return view('students.home.index', compact(
            'checkInStatus',
            'checkOutStatus',
            'jurnalStatus',
            'description',
            'checkInTime',
            'checkOutTime',
            'todayNormalFormat'
        ));
    }

    public function attendances()
    {
        $checkIns = CheckIn::whereStudentId(auth()->user()->id)->with('CheckOut')->get();

        return view('students.attendances.index', compact('checkIns'));
    }

    public function exportPdf()
    {
        $checkIns = CheckIn::get();

        $pdf = PDF::loadView('students.attendances.export', ['checkIns' => $checkIns]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream();
      }
}
