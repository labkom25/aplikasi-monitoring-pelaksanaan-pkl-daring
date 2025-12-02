<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CheckIn;
use App\Models\Jurnal;
use App\Models\Student;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

use RealRashid\SweetAlert\Facades\Alert;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

use Barryvdh\DomPDF\Facade\Pdf;

class CheckInController extends Controller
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
                $getCheckIns = CheckIn::whereDate('created_at', $today)->pluck('student_id')->all();
                $students = Student::whereNotIn('id', $getCheckIns)->get();
            } elseif (auth()->user()->hasRole('Mentor')) {
                // Ambil mentor yang sedang login
                $mentor = auth()->user()->mentor;

                // Ambil daftar siswa yang belum melakukan check-in dan dibimbing oleh mentor ini
                $getCheckIns = CheckIn::whereDate('created_at', $today)->pluck('student_id')->all();

                $students = Student::whereHas('mentors', function ($query) use ($mentor) {
                    $query->where('mentors.id', $mentor->id);
                })->whereNotIn('id', $getCheckIns)->get();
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
                    $getCheckIns = CheckIn::whereRelation('Student.ClassRoom.Major', 'name', $majorNames[$role])
                        ->whereDate('created_at', $today)
                        ->pluck('student_id')
                        ->all();

                    $students = Student::whereRelation('ClassRoom.Major', 'name', $majorNames[$role])
                        ->whereNotIn('id', $getCheckIns)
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

            return view('admin.check-ins.filter');
        } else {
            if (auth()->user()->hasRole('Admin')) {
                $checkIns = CheckIn::whereDate('created_at', $today)->latest()->get();
            } elseif (auth()->user()->hasRole('Mentor')) {
                // Ambil check-in siswa yang dibimbing oleh mentor ini
                $mentor = auth()->user()->mentor;
                $checkIns = CheckIn::whereHas('Student.Mentors', function ($query) use ($mentor) {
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
                    $checkIns = CheckIn::whereRelation('Student.ClassRoom.Major', 'name', $majorNames[$role])
                        ->whereDate('created_at', $today)
                        ->latest()
                        ->get();
                } else {
                    $checkIns = collect(); // Jika role tidak ditemukan, kembalikan koleksi kosong
                }
            }

            if ($request->ajax()) {
                return Datatables::of($checkIns)
                    ->addIndexColumn()
                    ->editColumn('photo', function ($row) {
                        if ($row->description == "PRESENT" || $row->description == "SICK") {
                            return '<a href="' . Storage::disk('s3')->url("pkl/attendances/check-ins/" . $row->photo) . '" data-lightbox="image-1" data-title="' . $row->Student->name . ' Check In">
                                <img data-original="' . Storage::disk('s3')->url("pkl/attendances/check-ins/" . $row->photo) . '" alt="' . $row->Student->name . ' Check In" class="lazyload img-fluid" width="100">
                            </a>';
                        } else {
                            return '<a href="' . Storage::disk('s3')->url("pkl/assets/images/" . $row->photo) . '" data-lightbox="image-1" data-title="' . $row->Student->name . ' Check In">
                                <img data-original="' . Storage::disk('s3')->url("pkl/assets/images/" . $row->photo) . '" alt="' . $row->Student->name . ' Check In" class="lazyload img-fluid" width="100">
                            </a>';
                        }
                    })
                    ->editColumn('nis', function ($row) {
                        return $row->Student->nis;
                    })
                    ->editColumn('name', function ($row) {
                        return $row->Student->name;
                    })
                    ->editColumn('description', function ($row) {
                        $descriptions = [
                            'PRESENT' => 'Hadir',
                            'LATE' => 'Terlambat',
                            'SICK' => 'Sakit',
                            'PERMISSION' => 'Izin',
                            'HOLIDAY' => 'Libur',
                        ];
                        return $descriptions[$row->description] ?? 'Tidak Ada Keterangan';
                    })
                    ->editColumn('absen_masuk', function ($row) {
                        return Carbon::parse($row->created_at)->isoFormat('HH:mm:ss, dddd, DD MMMM Y');
                    })
                    ->editColumn('aksi', function ($row) {
                        return '
                        <a href="https://maps.google.com/?q=' . $row->latitude . ',' . $row->longitude . '"  title="Lihat Lokasi" target="blank" class="btn btn-warning"><i class="fa fa-map"></i></a>

                        <button class="btn btn-danger delete-confirm" type="button" title="Hapus Data"
                        data-action="' . route('admin.check-ins.destroy', $row) . '"><i class="fa fa-trash"></i></button>';
                    })
                    ->rawColumns(['photo', 'aksi'])
                    ->make(true);
            }

            return view('admin.check-ins.index');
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
     * @param  \App\Models\CheckIn  $checkIn
     * @return \Illuminate\Http\Response
     */
    public function show(CheckIn $checkIn)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CheckIn  $checkIn
     * @return \Illuminate\Http\Response
     */
    public function edit(CheckIn $checkIn)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CheckIn  $checkIn
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CheckIn $checkIn)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CheckIn  $checkIn
     * @return \Illuminate\Http\Response
     */
    public function destroy(CheckIn $checkIn)
    {
        if($checkIn->CheckOut){
            Storage::disk('s3')->delete('pkl/attendances/check-outs/'.$checkIn->CheckOut->photo);

            $jurnal = Jurnal::whereStudentId($checkIn->Student->id)->whereDate('created_at', date('Y-m-d'))->first();

            Storage::disk('s3')->delete('pkl/activities/'.$jurnal->photo);

            $jurnal->delete();
        }

        Storage::disk('s3')->delete('pkl/attendances/check-ins/'.$checkIn->photo);

        $checkIn->delete();

        Alert::success('Berhasil', "Sukses menghapus data absen masuk dan absen keluar");
        return redirect()->route('admin.check-ins.index');
    }

    public function recap(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $students = Student::with(['CheckIns' => fn($query) => $query->whereDate('created_at', '>=', $startDate)->whereDate('created_at', '<=', $endDate)])->get();

        // $pdf = Pdf::loadView('admin.check-ins.recap', ['students' => $students]);

        // return $pdf->stream();

        return view('admin.check-ins.recap', compact('students'));
    }
}
