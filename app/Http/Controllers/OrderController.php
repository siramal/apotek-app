<?php

namespace App\Http\Controllers;
use App\Models\Medicine;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDO;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OrdersExport;

class OrderController extends Controller
{
   
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        
        $orders = Order::with('user')->where('user_id', auth()->user()->id);
        $searchInput=$request->input('search_receipt');
        // jika terdapat input pencarian, filter pesanan berdasarkan tanggal 'created_at'
        if($searchInput){
            $orders->whereDate('created_at', $searchInput);
        }
        $orders=$orders->get();
        return view('order.index', compact('orders'));
    }
    public function indexAdmin(Request $request)
    {
        
        $orders = Order::with('user');
        $searchInput=$request->input('search_receipt');
        // jika terdapat input pencarian, filter pesanan berdasarkan tanggal 'created_at'
        if($searchInput){
            $orders->whereDate('created_at', $searchInput);
        }
        $orders=$orders->get();
        return view('order.admin.index', compact('orders'));
    }
    public function exportExcel(){
        return Excel::download(new OrdersExport, 'rekap-pembelian.xlsx');
    }
   

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // karena di create blade memerlukan data obat untuk select nya, maka diambil terlebih dahulu datanya
        $medicines = Medicine::where('stock', '>', 0)->get();
        return view('order.create', compact('medicines'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request->all());
        $request->validate([
            "name_costumer" => "required",
            "medicines" => "required"
        ]);
        // akan menghitung nilai duplikat
        $arrayDuplikat = array_count_values($request->medicines);
        // array kosong yang menampung array format baru 
        $arrayEmptyFormatNew = [];
        // looping data duplikat yang nanti akan dimasukkan ke format array
        foreach($arrayDuplikat as $key => $value){
            // membuat variable 
            $medicine = Medicine::where('id', $key)->first();
            //menjumlahkan atau mengkalikan harga satuan obat dengan data duplikat
            $totalPrice = $medicine['price'] * $value;

            if ($medicine['stock'] < $value) {
                $msg = "Stock <b>" . $medicine['name'] .  "</b> tersisa :" . $medicine['stock'] . " stock tidak cukup";
                return redirect()->back()->withInput()->with('failed', $msg);
            }else{
                $medicine['stock'] -= $value;
                $medicine->save();
            }
              // array format baru
        $arrayNew = [
            "id" => $key,
            "name" => $medicine['name'],
            "qty" => $value,
            "price" => $medicine['price'],
            "total_price" => $totalPrice
        
             ];
             array_push($arrayEmptyFormatNew, $arrayNew);
        }
        $total = 0;
        // looping arrayEmptyFormatNew untuk mengetahui nilai total_price
        foreach($arrayEmptyFormatNew as $item){
            $total += $item['total_price'];
        }
        // create kedalam database untuk resulnya
        $order = Order::create([
            "user_id" => Auth::user()->id,
            "name_costumer" => $request->name_costumer,
            "medicines" => ($arrayEmptyFormatNew),
            "total_price" => $total,
            
        ]);
       
        if($order){
            $result = Order::where('user_id', Auth::user()->id)->orderBy('created_at', 'DESC')->first();
            return redirect()->route('orders.print', $result['id'])->with('success', 'Berhasil order!');
        }else{
            return redirect()->back()->with('failed', 'Gagal order!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $order = Order::find($id);
        return view ('order.print', compact('order'));
    }
    public function printPDF($id){
        // pdf hanya bisa membaca tipe data array, hasil dr eloquent ada beberapa yang bentuknya object, jadi dipastikan tipe datanya dengan toArray()
        $order = Order::find($id)->toArray();
        // alias/menamakan variable yang digunakan di view/bladenya
        view()->share('order', $order);
        // loadView : memanggil file blade yang akan digunakan di view / bladenya
        view()->share('order', $order);
        $pdf = PDF::loadView('order.print_pdf', $order);
        return $pdf->download('order.pdf');

    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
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
   
}
