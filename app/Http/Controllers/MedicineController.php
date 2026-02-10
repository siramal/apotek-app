<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    //  Request $request : mengambil isian dari inputan form
    public function index(Request $request)
    {
        // orderBy : mengurutkan : orderBy('field_migration', 'tipe)
        // a-z/0-9 : ascending (asc)
        // z-a/9-0 : descending (desc)
        // all() dan get() : mengambil semua data
        // all() : mengambil semua data tanpa difilter
        // get() : ada proses filter dulu, harus disimpan paling akhir karena diurutkan dulu baru diambil datanya
        // simplePaginate(angka) : mengambil data dengan pagination per halaman jumlah data sesuai angka
        // where('field_migration', 'operator', 'dataygdicari') : mencari daata
        // operator where : <, >, <=, >=, <>, =, LIKE, NOT LIKE

        $medicines = Medicine::where('name', 'LIKE', '%'.$request->search_medicine. '%')
        ->orderBy('name', 'asc')
        ->simplePaginate(5);  // diambil dari model karena ingin mengambil data
        return view('medicine.index', compact('medicines'));  // mengirim data ke controller agar bisa digunakan
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('medicine.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'type' => 'required|min:3',
            'price' => 'required|numeric',
            'stock' => 'required|numeric'
        ], [
            'name.required' => 'Nama obat harus diisi!',
            'type.required' => 'Tipe obat harus diisi!',
            'price.required' => 'Harga obat harus diisi!',
            'stock.required' => 'Stok obat harus diisi!',
            'name.max' => 'Nama obat maksimal 100 karakter!',
            'type.min' => 'Tipe obat minimal 3 karakter!',
            'price.numeric' => 'Harga obat harus berupa angka!',
            'stock.numeric' => 'Stok obat harus berupa angka!',
        ]);

        Medicine::create([
            'name' => $request->name,
            'type' => $request->type,
            'price' => $request->price,
            'stock' => $request->stock
        ]);

        return redirect()->back()->with('success', 'Berhasil Menambah Data Obat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Medicine $medicine)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // ambil data lama
        // cari berdasarkan id pada path /{id}
        // first() : mengambil data pertama (hanya satu data)
        $medicine = Medicine::where('id', $id)->first();
        // compact kirim data ke view ($)
        return view('medicine.edit', compact('medicine'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:100',
            'type' => 'required|min:3',
            'price' => 'required|numeric',
            'stock' => 'required|numeric'
        ], [
            'name.required' => 'Nama obat harus diisi!',
            'type.required' => 'Tipe obat harus diisi!',
            'price.required' => 'Harga obat harus diisi!',
            'stock.required' => 'Stok obat harus diisi!',
            'name.max' => 'Nama obat maksimal 100 karakter!',
            'type.min' => 'Tipe obat minimal 3 karakter!',
            'price.numeric' => 'Harga obat harus berupa angka!',
            'stock.numeric' => 'Stok obat harus berupa angka!',
        ]);

        // ambil data sebelumnya
        $medicineBefore = Medicine::where('id', $id)->first();

        // cek jika stok yg dimasukan oleh input lebih kecil dari stok sebelumnya, maka tidak bisa ubah data
        if ($request->stock < $medicineBefore->stock) {
            return redirect()->back()->with('failed', 'Stok baru tidak boleh lebih kecil dari stok sebelumnya');
        } 

        // jika stok input >= stok sebelumnya, maka data sebelumnya akan diubah
        $proses = $medicineBefore->update([
            'name' => $request->name,
            'type' => $request->type,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        if ($proses) {
            return redirect()->route('medicines.index')->with('success', 'Berhasil mengubah data obat!');
        } else {
            return redirect()->back()->with('failed', 'Gagal mengubah data obat!');
        }
    }

    public function updateStock(Request $request, $id) {
        // $request->validate([
        //     'stock' => 'required|numeric'
        // ], [
        //     'stock.required' => 'Stok obat harus diisi!',
        //     'stock.numerik' => 'Stok obat harus berupa angka!',
        // ]);

        // ambil data sebelumnya
        $medicineBefore = Medicine::where('id', $id)->first();

        // $stockBefore = Medicine::where('id', $id)->first();

        if (!isset($request->stock)) {
            return redirect()->back()->with([
                'failed' => 'Isi dari stok tidak boleh kosong',
                'stock_id' => $id,
                'stock' => $medicineBefore->stock
            ]);
        }

        // cek jika stok yg dimasukan oleh input lebih kecil dari stok sebelumnya, maka tidak bisa ubah data
        if ($request->stock < $medicineBefore->stock) {
            return redirect()->back()->with('failed', 'Stok baru tidak boleh lebih kecil dari stok sebelumnya');
        } 

        // jika stok input >= stok sebelumnya, maka data sebelumnya akan diubah
        $proses = $medicineBefore->update([
            'stock' => $request->stock,
        ]);

        if ($proses) {
            return redirect()->route('medicines.index')->with('success', 'Berhasil mengubah stok obat!');
        } else {
            return redirect()->back()->with('failed', 'Gagal mengubah stok obat!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) // $id untuk mengambil 
    {
        // dicari (where) berdasarkan id, lalu hapus
        $proses = Medicine::where('id', $id)->delete();

        if ($proses) {
            return redirect()->back()->with('success', 'Berhasil menghapus data obat!');
        } else {
            return redirect()->back()->with('failed', 'Gagal menghapus data obat!');
        }
    }
}
