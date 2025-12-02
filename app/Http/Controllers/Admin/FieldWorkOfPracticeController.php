<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FieldWorkOfPractice;
use Illuminate\Http\Request;

use App\Models\Mentor;

use App\Imports\FieldWorkOfPracticesImport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelExcel;

use RealRashid\SweetAlert\Facades\Alert;

class FieldWorkOfPracticeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $fieldWorkOfPractices = FieldWorkOfPractice::get();

        $mentors = Mentor::get();

        return view('admin.field-work-or-practices.index', compact('fieldWorkOfPractices', 'mentors'));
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
        FieldWorkOfPractice::create($request->all());

        Alert::success('Berhasil', "Sukses menambahkan data tempat PKL");
        return redirect()->route('admin.field-work-of-practices.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\FieldWorkOfPractice  $fieldWorkOfPractice
     * @return \Illuminate\Http\Response
     */
    public function show(FieldWorkOfPractice $fieldWorkOfPractice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\FieldWorkOfPractice  $fieldWorkOfPractice
     * @return \Illuminate\Http\Response
     */
    public function edit(FieldWorkOfPractice $fieldWorkOfPractice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\FieldWorkOfPractice  $fieldWorkOfPractice
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, FieldWorkOfPractice $fieldWorkOfPractice)
    {
        $fieldWorkOfPractice->update($request->all());

        Alert::success('Berhasil', "Sukses mengedit data tempat PKL");
        return redirect()->route('admin.field-work-of-practices.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\FieldWorkOfPractice  $fieldWorkOfPractice
     * @return \Illuminate\Http\Response
     */
    public function destroy(FieldWorkOfPractice $fieldWorkOfPractice)
    {
        $fieldWorkOfPractice->delete();

        Alert::success('Berhasil', "Sukses menghapus data tempat PKL");
        return redirect()->route('admin.field-work-of-practices.index');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ]);

        Excel::import(new FieldWorkOfPracticesImport, $request->file('file'));

        Alert::success('Berhasil', "Sukses mengimpor data tempat PKL");
        return redirect()->route('admin.field-work-of-practices.index');
    }
}
