<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) //request untuk mengambil data dari form yang dikirm ke action terhubung dengan func ini
    {

        //mengambil data medicines
        // $medicines = Medicine::all();
        //were(namafield_migration,operator,'value) : mencari
        $medicines = Medicine::where('name', 'LIKE', '%' . $request->search . '%')->orderBy('name', 'ASC')->simplePaginate(5);

        //compact : mengirim data ke blade
        return view('medicine.index', data: compact('medicines'));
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
        //validasi data agar pengguna mengisi input tidak asal asalan
        //required wajib diisi input yang namenya itu :
        $request->validate(
            [
                'type' => 'required',
                'price' => 'required|numeric',
                'stock' => 'required',
            ],
            [
                'type.required' => 'Jenis obat harus diisi',
                'name.required' => 'Nama obat harus diisi',
                'name.min' => 'Nama obat minimal 5 karakter',
                'name.max' => 'Nama obat maksimal 5 karakter',
                'price.required' => 'Harga obat harus diisi',
                'price.numeric' => 'Harga obat harus berupa angka',
                'stock.required' => 'Jumlah stok harus diisi',
            ]
        );
        $proses = Medicine::create([
            'type' => $request->type,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock
        ]);

        if ($proses) {
            return redirect()->route('medicines')->with('success', 'data obat berhasil ditambahkan');
        } else {
            return redirect()->route('medicines.add')->with('failed', 'gagal mengambil data');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //ambil data yang mau di edit sesuai dengan id{id}
        //where():mencari berdasarkan id{id}
        //first(): mengambil data pertama
        $medicine = Medicine::where('id', $id)->first();
        return view('medicine.edit', compact('medicine'));



    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //validasi data agar pengguna mengisi input tidak asal asalan
        //required wajib diisi input yang namenya itu :
        $request->validate(
            [
                'type' => 'required',
                'name' => 'required|min:5|max:5',
                'price' => 'required|numeric',
                'stock' => 'required',
            ],
            [
                'type.required' => 'Jenis obat harus diisi',
                'name.required' => 'Nama obat harus diisi',
                'name.min' => 'Nama obat minimal 5 karakter',
                'name.max' => 'Nama obat maksimal 5 karakter',
                'price.required' => 'Harga obat harus diisi',
                'price.numeric' => 'Harga obat harus berupa angka',
                'stock.required' => 'Jumlah stok harus diisi',
            ]
        );
        $proses = Medicine::create([
            'type' => $request->type,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock
        ]);

        $medicineBefore = Medicine::where('id', $id)->first();

        if ((int) $request->stock < (int) $medicineBefore->stock) {
            return redirect()->back()->with('failed', 'stock baru tidak boleh kurang dari stock sebelumnya');
        }

        $proses = $medicineBefore->update([
            'type' => $request->type,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock
        ]);

        if ($proses) {
            return redirect()->route('medicines')->with('success', 'data obat berhasil diubah');
        } else {
            return redirect()->route('medicines.edit', $id)->with('failed', 'gagal mengubah data');
        }
    }


    public function stockEdit(Request $request, $id)
    {
        if (!isset($request->stock)) {
            return response()->json(['failed' => 'Stok tidak boleh kosong'], 400);
        }
        $medicine = Medicine::findOrFail($id);
        $medicine->stock = $request->input('stock');
        $medicine->save();
        // $medicine->update(['stock' => $request->stock]);

        return response()->json(['success' => 'Stok Berhasil di Update']);

    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $proses = Medicine::where('id', $id)->delete();
        if ($proses) {
            return redirect()->back()->with('success', 'data obat berhasil dihapus');
        } else {
            return redirect()->back()->with('failed', 'gagal menghapus data');
        }

    }
}
