<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurnal;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

use RealRashid\SweetAlert\Facades\Alert;

use Carbon\Carbon;

class JurnalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $today = Carbon::now()->format('Y-m-d');

        if (auth()->user()->hasRole('Admin')) {
            $jurnals = Jurnal::whereDate('created_at', $today)->latest()->lazy();
        } elseif (auth()->user()->hasRole('Mentor')) {
            // Ambil mentor yang sedang login
            $mentor = auth()->user()->mentor;

            // Ambil jurnal hanya dari siswa yang dibimbing oleh mentor ini
            $jurnals = Jurnal::whereHas('Student', function ($query) use ($mentor) {
                $query->whereHas('Mentors', function ($q) use ($mentor) {
                    $q->where('mentors.id', $mentor->id);
                });
            })->whereDate('created_at', $today)->latest()->lazy();
        } else {
            // Untuk role lain berdasarkan jurusan mereka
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
                $jurnals = Jurnal::whereRelation('Student.ClassRoom.Major', 'name', $majorNames[$role])
                    ->whereDate('created_at', $today)
                    ->latest()
                    ->lazy();
            } else {
                $jurnals = collect(); // Jika role tidak ditemukan, kembalikan koleksi kosong
            }
        }

        return view('admin.jurnals.index', compact('jurnals'));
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
     * @param  \App\Models\Jurnal  $jurnal
     * @return \Illuminate\Http\Response
     */
    public function show(Jurnal $jurnal)
    {
        return view('admin.jurnals.show', compact('jurnal'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Jurnal  $jurnal
     * @return \Illuminate\Http\Response
     */
    public function edit(Jurnal $jurnal)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Jurnal  $jurnal
     * @return \Illuminate\Http\Response
     */
    public function destroy(Jurnal $jurnal)
    {
        Storage::disk('s3')->delete('pkl/activities/'.$jurnal->photo);

        $jurnal->delete();

        Alert::success('Berhasil', "Sukses menghapus data jurnal harian");
        return redirect()->route('admin.jurnals.index');
    }

    public function approve(Jurnal $jurnal)
    {
        $jurnal->update([
            'status' => 'APPROVED',
            'reject_reason' => null
        ]);

        Alert::success('Berhasil', 'Jurnal telah disetujui.');
        return back();
    }

    public function reject(Request $request, Jurnal $jurnal)
    {
        $request->validate([
            'reject_reason' => 'required|string|max:255'
        ]);

        $jurnal->update([
            'status' => 'REJECTED',
            'reject_reason' => $request->reject_reason
        ]);

        Alert::error('Jurnal Ditolak', 'Jurnal telah ditolak dengan alasan: ' . $request->reject_reason);
        return back();
    }
}
