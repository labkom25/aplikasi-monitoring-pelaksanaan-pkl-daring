<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CheckOut;
use Illuminate\Http\Request;

use App\Models\Student;

use Illuminate\Support\Facades\Storage;

use RealRashid\SweetAlert\Facades\Alert;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class CheckOutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $today = Carbon::now()->format('Y-m-d');

        if ($request->get('filter') == 'belum-absen') {
            if (auth()->user()->hasRole('Admin')) {
                $getCheckOut = CheckOut::whereDate('created_at', $today)->pluck('student_id')->all();
                $students = Student::with('CheckIn')->has('CheckIn')->whereNotIn('id', $getCheckOut)->get();
            } elseif (auth()->user()->hasRole('Mentor')) {
                // Ambil mentor yang sedang login
                $mentor = auth()->user()->mentor;

                // Ambil siswa yang dibimbing mentor dan belum Check-Out
                $getCheckOut = CheckOut::whereDate('created_at', $today)->pluck('student_id')->all();

                $students = Student::with('CheckIn')->has('CheckIn')->whereHas('mentors', function ($query) use ($mentor) {
                    $query->where('mentors.id', $mentor->id);
                })->whereNotIn('id', $getCheckOut)->get();
            } else {
                // Peran lain (Guru per Jurusan)
                $majorNames = [
                    'RPL' => 'Rekayasa Perangkat Lunak',
                    'TKRO' => 'Teknik Kendaraan Ringan Otomotif',
                    'TITL' => 'Teknik Instalasi Tenaga Listrik',
                    'TBSM' => 'Teknik Bisnis Dan Sepeda Motor',
                    'OTKP' => 'Otomatisasi Tata Kelola Dan Perkantoran',
                    'AKL' => 'Akuntansi Dan Keuangan Lembaga'
                ];

                $role = auth()->user()->getRoleNames()[0];
                if (isset($majorNames[$role])) {
                    $getCheckOut = CheckOut::whereRelation('Student.ClassRoom.Major', 'name', $majorNames[$role])
                        ->whereDate('created_at', $today)
                        ->pluck('student_id')
                        ->all();

                    $students = Student::with('CheckIn')->has('CheckIn')->whereRelation('ClassRoom.Major', 'name', $majorNames[$role])
                        ->whereNotIn('id', $getCheckOut)
                        ->get();
                } else {
                    $students = collect(); // Jika role tidak ditemukan, kembalikan koleksi kosong
                }
            }

            if ($request->ajax()) {
                return Datatables::of($students)
                    ->addIndexColumn()
                    ->editColumn('class', function ($row) {
                        return $row->ClassRoom->ClassMain->name . ' ' . $row->ClassRoom->Major->name . ' ' . $row->ClassRoom->Rombel->number;
                    })
                    ->make(true);
            }

            return view('admin.check-outs.filter');
        } else {
            if (auth()->user()->hasRole('Admin')) {
                $checkOuts = CheckOut::with('CheckIn')->has('CheckIn')->whereDate('created_at', $today)->latest()->get();
            } elseif (auth()->user()->hasRole('Mentor')) {
                // Ambil Check-Out siswa yang dibimbing mentor ini
                $mentor = auth()->user()->mentor;
                $checkOuts = CheckOut::with('CheckIn')->has('CheckIn')->whereHas('Student.mentors', function ($query) use ($mentor) {
                    $query->where('mentors.id', $mentor->id);
                })->whereDate('created_at', $today)->latest()->get();
            } else {
                // Peran lain (Guru per Jurusan)
                $majorNames = [
                    'RPL' => 'Rekayasa Perangkat Lunak',
                    'TKRO' => 'Teknik Kendaraan Ringan Otomotif',
                    'TITL' => 'Teknik Instalasi Tenaga Listrik',
                    'TBSM' => 'Teknik Bisnis Dan Sepeda Motor',
                    'OTKP' => 'Otomatisasi Tata Kelola Dan Perkantoran',
                    'AKL' => 'Akuntansi Dan Keuangan Lembaga'
                ];

                $role = auth()->user()->getRoleNames()[0];
                if (isset($majorNames[$role])) {
                    $checkOuts = CheckOut::with('CheckIn')->has('CheckIn')->whereRelation('Student.ClassRoom.Major', 'name', $majorNames[$role])
                        ->whereDate('created_at', $today)
                        ->latest()
                        ->get();
                } else {
                    $checkOuts = collect(); // Jika role tidak ditemukan, kembalikan koleksi kosong
                }
            }

            if ($request->ajax()) {
                return Datatables::of($checkOuts)
                    ->addIndexColumn()
                    ->editColumn('photo', function ($row) {
                        if ($row->CheckIn->description == "PRESENT") {
                            return '<a href="' . Storage::disk('s3')->url("pkl/attendances/check-outs/" . $row->photo) . '" data-lightbox="image-1" data-title="' . $row->Student->name . ' Check Out">
                                <img data-original="' . Storage::disk('s3')->url("pkl/attendances/check-outs/" . $row->photo) . '" alt="' . $row->Student->name . ' Check Out" class="lazyload img-fluid" width="100">
                            </a>';
                        } else {
                            return '<a href="' . Storage::disk('s3')->url("pkl/assets/images/" . $row->photo) . '" data-lightbox="image-1" data-title="' . $row->Student->name . ' Check Out">
                                <img data-original="' . Storage::disk('s3')->url("pkl/assets/images/" . $row->photo) . '" alt="' . $row->Student->name . ' Check Out" class="lazyload img-fluid" width="100">
                            </a>';
                        }
                    })
                    ->editColumn('nis', function ($row) {
                        return $row->Student->nis;
                    })
                    ->editColumn('name', function ($row) {
                        return $row->Student->name;
                    })
                    ->addColumn('absen_keluar', function ($row) {
                        return Carbon::parse($row->created_at)->isoFormat('HH:mm:ss, dddd, DD MMMM Y');
                    })
                    ->editColumn('aksi', function ($row) {
                        return '<button class="btn btn-danger delete-confirm" type="button" title="Hapus Data"
                        data-action="' . route('admin.check-outs.destroy', $row) . '"><i class="fa fa-trash"></i></button>';
                    })
                    ->rawColumns(['photo', 'aksi'])
                    ->make(true);
            }

            return view('admin.check-outs.index');
        }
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CheckOut  $checkOut
     * @return \Illuminate\Http\Response
     */
    public function show(CheckOut $checkOut)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CheckOut  $checkOut
     * @return \Illuminate\Http\Response
     */
    public function edit(CheckOut $checkOut)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CheckOut  $checkOut
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CheckOut $checkOut)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CheckOut  $checkOut
     * @return \Illuminate\Http\Response
     */
    public function destroy(CheckOut $checkOut)
    {
        Storage::disk('s3')->delete('pkl/attendances/check-outs/'.$checkOut->photo);

        $checkOut->delete();

        Alert::success('Berhasil', "Sukses menghapus data absen keluar");
        return redirect()->route('admin.check-outs.index');
    }
}
