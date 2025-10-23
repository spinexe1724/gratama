<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori_Laporan;
use App\Models\Laporan;
use Illuminate\Support\Facades\Storage;


class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       $laporans = Laporan::with('kategoriLaporan')->orderBy('id', 'desc')->paginate(10);
        return view('laporan.index', compact('laporans'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
                $kategories = Kategori_Laporan::all();

        return view('laporan.create', compact('kategories'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'id_category' => 'required|exists:kategori__laporans,id',
            'isi' => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:5048', // Validasi file
        ]);

        // Handle File Upload
        $filePath = $request->file('isi')->store('pdf', 'public');

        Laporan::create([
            'judul' => $request->judul,
            'id_category' => $request->id_category,
            'isi' => $filePath,
        ]);

        return redirect('admin/laporans')->with('message', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Laporan $laporan)
    {
         $kategories = Kategori_Laporan::all();
        return view('laporan.edit', compact('laporan', 'kategories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,Laporan $laporan)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'id_category' => 'required|exists:kategori__laporans,id',
            'isi' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:5048', // File is optional on update
        ]);

        $filePath = $laporan->isi;

        if ($request->hasFile('isi')) {
            // Delete old file
            Storage::disk('public')->delete($laporan->isi);
            // Store new file in 'pdf' folder
            $filePath = $request->file('isi')->store('pdf', 'public');
        }

        $laporan->update([
            'judul' => $request->judul,
            'id_category' => $request->id_category,
            'isi' => $filePath,
        ]);

        return redirect('admin/laporans')->with('message', 'Data berhasil diedit');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Laporan $laporan)
    {
         Storage::disk('public')->delete($laporan->isi);
        
        // Delete the record from database
        $laporan->delete();

        return redirect('admin/laporans')->with('message', 'Data berhasil dihapus');    
    }
}
