<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;
use App\Models\Medicine;
use Symfony\Contracts\Service\Attribute\Required;
use  Barryvdh\DomPDF\Facade\PDF as Dompdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OrderExport;


class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $date = $request->input('date');
    
        // Query untuk mengambil orders dan filter berdasarkan tanggal jika ada input pencarian
        $orders = Order::query();
    
        if ($date) {
            // Ubah format dari dd/mm/yyyy ke yyyy-mm-dd
            $formattedDate = \Carbon\Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d');
            $orders = $orders->whereDate('created_at', $formattedDate);
        }
    
        $orders = $orders->with('user')->get();
    
        return view('order.index', compact('orders'));
    }
    

    // public function print($id){
    //     return view('order.print');
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $medicines = Medicine::all();
        return view('order.create', compact('medicines'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_customer' => 'required',
            'medicines' => 'required',
        ]);
        $hitungJumlahDuplikat = array_count_values($request->medicines);
        $array_format = [];
        foreach ($hitungJumlahDuplikat as $key => $value) {
            $detailObat = Medicine::find($key);

            if ($detailObat['stock'] < $value) {
                $msg = 'Tidak dapat membeli obat ' . $detailObat['name'] . ' sisa stock ' . $detailObat['stock'];
                return redirect()->back()->withInput()->with('failed', $msg);
            }

            $formatObat = [
                "id" => $key,
                "name_medicines" => $detailObat['name'],
                "qty" => $value,
                "price" => $detailObat['price'],
                "sub_price" => $detailObat['price'],
            ];
            array_push($array_format, $formatObat);
        }
        $totalHarga = 0;
        foreach ($array_format as $key => $value) {
            $totalHarga += $value['sub_price'];

            $tambahOrder = Order::create([
                'user_id' => Auth::user()->id,
                'medicines' => $array_format,
                'name_customer' => $request->name_customer,
                'total_price' => $totalHarga,
            ]);

            if ($tambahOrder) {

                foreach ($array_format as $key => $value) {
                    $obatSebelumnya = Medicine::find($value['id']);
                    Medicine::where('id', $value['id'])->update(['stock' => ($obatSebelumnya['stock'] - $value['qty'])]);
                }
                return redirect()->route('orders.show', $tambahOrder['id'])->with('success', 'berhasil membuat pembelian!');
            }
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order, $id)
    {
        //
        $order = Order::find($id);
        return view('order.print', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        $medicines = Medicine::all();
        return view('order.create', compact('orders'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }

    public function downloadPDF($id)
    {
            $order = Order::find($id)->toArray();
            view()->share('order', $order);
            $pdf = Dompdf::loadView('order.download-pdf',$order);
            return $pdf->download('invoice.pdf');
    }

    public function indexAdmin()
    {
        $orders = Order::with('user')->simplePaginate(10);
        return view("order.rekap_data", compact("orders"));
    }
    public function exportExcel(){
        return Excel::download(New OrderExport,'rekap_pembelian.xlsx');
    }
}
