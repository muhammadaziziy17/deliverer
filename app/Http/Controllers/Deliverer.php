<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Market;
use App\Models\User;
use App\Models\Product;
use App\Models\Delivery;
use Auth;
use DB;
use Carbon;

class Deliverer extends Controller
{
    public function get_markets(Request $r)
    {
        $markets = Market::where('user_id', Auth::user()->id)->get();
        return response()->json([
            'response' => $markets
        ]);
    }
    // do'konni bazaga saqlash
    public function save_market(Request $r)
    {
        $market = new Market;
        $market->user_id = Auth::user()->id;
        $market->name = $r->name;
        $market->phone_number = $r->phone_number;
        $market->save();
        return response()->json([
            'response' => '1'
        ]);
    }
    // do'konni bazadan o'chirish
    public function delete_market(Request $r)
    {
        $market = Market::findOrFail($r->id);
        $market->delete();
        return '1';
    }
    // do'konni nomini tekshirish
    public function check_market_name(Request $r)
    {
        if (DB::table('markets')->where('name', $r->name)->exists()) {
            return '0';
        } else {
            return '1';
        }
    }
    // do'konni tel raqamini tekshirish
    public function check_market_number(Request $r)
    {
        if (DB::table('markets')->where('phone_number', $r->number)->exists()) {
            return '0';
        } else {
            return '1';
        }
    }
    // mahsulotlarni ba'zadan olib chiqish
    public function get_products(Request $r)
    {
        $products = Product::where('user_id', Auth::user()->id)->get();
        return response()->json([
            'response' => $products
        ]);
    }
    // mahsulotni nomini band yoki bo'shligini tekshirish
    public function check_product_name(Request $r)
    {
        if (DB::table('products')->where('product_name', $r->name)->exists()) {
            return '0';
        } else {
            return '1';
        }
    }
    // mahsulotni turini tekshirish
    public function check_product_type(Request $r)
    {
        $product = Product::where('turi', $r->type)->get();
        return response()->json([
            'product' => $product
        ]);
    }
    // mahsulotni saqlash
    public function save_product(Request $r)
    {
        $validated = $r->validate([
            'product_name' => ['required', 'min:3', 'max:50'],
            'product_cost' => ['required', 'min:4', 'max:15']
        ], [
            'product_name.required' => 'Mahsulot nomi to`ldirilmagan',
            'product_name.min' => 'Mahsulot nomi kamida :min ta belgidan iborat bo`lishi kerak',
            'product_name.max' => 'Mahsulot nomi ko`pida :max ta belgidan iborat bo`lishi kerak',
            'product_cost.required' => 'Mahsulot narxi to`ldirilmagan',
            'product_cost.min' => 'Mahsulot narxi kamida :min ta belgidan iborat bo`lishi kerak',
            'product_cost.max' => 'Mahsulot narxi ko`pida :max ta belgidan iborat bo`lishi kerak'
        ]);
        $product = new Product;
        $product->product_name = $validated['product_name'];
        $product->narx = $validated['product_cost'];
        $product->user_id = Auth::user()->id;
        $product->turi = $r->product_type;
        $product->save();
        return redirect()->route('products')->with('product_saved', 'Mahsulot saqlandi');
    }
    // mahsulotni o'chirish
    public function delete_product(Request $r)
    {
        $product = Product::findOrFail($r->id);
        $product->delete();
        return '1';
    }
    // mahsulotni o'zgartirish formasiga o'tish
    public function update_product_form(Request $r)
    {
        return view('update_product', ['product' => Product::findOrFail($r->product_id)]);
    }
    // mahsulotni o'zgartirish
    public function update_product(Request $r)
    {
        $validated = $r->validate([
            'product_name' => ['required', 'min:3', 'max:50'],
            'narx' => ['required', 'min:4', 'max:15'],
            'turi' => ['min:0']
        ], [
            'product_name.required' => 'Mahsulot nomi to`ldirilmagan',
            'product_name.min' => 'Mahsulot nomi kamida :min ta belgidan iborat bo`lishi kerak',
            'product_name.max' => 'Mahsulot nomi ko`pida :max ta belgidan iborat bo`lishi kerak',
            'narx.required' => 'Mahsulot narxi to`ldirilmagan',
            'narx.min' => 'Mahsulot narxi kamida :min ta belgidan iborat bo`lishi kerak',
            'narx.max' => 'Mahsulot narxi ko`pida :max ta belgidan iborat bo`lishi kerak'
        ]);
        $product = Product::findOrFail($r->token2);
        $product->update($validated);
        return redirect()->route('products')->with('product_updated', 'Mahsulot o`zgartirildi');
    }
    // yetkazish asosiy oynasi
    public function deliveries()
    {
        return view('deliveries', ['product' => Product::where('user_id', Auth::user()->id)->get(), 'market' => Market::where('user_id', Auth::user()->id)->get()]);
    }
    // yetkazmani saqlash
    public function save_delivery(Request $r)
    {
        $delivery = new Delivery;
        $delivery->user_id = Auth::user()->id;
        $delivery->market_name = $r->market_name;
        $delivery->market_phone_number = $r->market_phone;
        $delivery->product_name = $r->product_name;
        $delivery->product_type = $r->product_type;
        $delivery->all_cost = $r->all_cost;
        $delivery->qarz = $r->qarz;
        $delivery->amount = $r->miqdor;
        $delivery->date = date('Y-m');
        $delivery->save();
        return redirect()->route('deliveries')->with('delivery_saved', 'Yetkazma saqlandi');
    }
    // yetkazmalar home page
    public function deliveriesHome()
    {
        return view('alldeliveries', ['delivery' => Delivery::all()->where('user_id', Auth::user()->id)]);
    }
    // yetkazmani qarzini to'lash
    public function pay_delivery(Request $r)
    {
        $validated = $r->validate([
            'qarz' => ['required']
        ]);
        $delivery = Delivery::findOrFail($r->id);
        $delivery->update($validated);
        return '1';
    }
    // yetkazmani o'chirish
    public function delete_delivery(Request $r)
    {
        $delivery = Delivery::findOrFail($r->id);
        $delivery->delete();
        return '1';
    }
    // monitoring oynasiga o'tish
    public function monitoring()
    {
        $deliveries_cash = Delivery::where('user_id', Auth::user()->id)->where('date', date('Y-m'))->where('qarz', 1)->get();
        $count_cash = $deliveries_cash->count();
        $deliveries_debt = Delivery::where('user_id', Auth::user()->id)->where('date', date('Y-m'))->where('qarz', 0)->get();
        $count_debt = $deliveries_debt->count();
        $deliveries = Delivery::where('user_id', Auth::user()->id)->where('date', date('Y-m'))->get();
        $count_deliveries = $deliveries->count();
        return view('monitoring', [
            'deliveries_cash' => $deliveries_cash,
            'deliveries_debt' => $deliveries_debt,
            'count_cash' => $count_cash,
            'count_debt' => $count_debt,
            'count_deliveries' => $count_deliveries,
            'sum_cash' => $deliveries_cash->sum('all_cost'),
            'sum_debt' => $deliveries_debt->sum('all_cost'),
            'date' => date('Y-m')
        ]);
    }
    // monitoring oynasida oy bo'yicha datani olib chiqish
    public function monitoring_month(Request $r)
    {
        $deliveries_cash = Delivery::where('user_id', Auth::user()->id)->where('date', $r->date)->where('qarz', 1)->get();
        $count_cash = $deliveries_cash->count();
        $deliveries_debt = Delivery::where('user_id', Auth::user()->id)->where('date', $r->date)->where('qarz', 0)->get();
        $count_debt = $deliveries_debt->count();
        $deliveries = Delivery::where('user_id', Auth::user()->id)->where('date', $r->date)->get();
        $count_deliveries = $deliveries->count();
        return response()->json(
            [
                'deliveries_cash' => $deliveries_cash,
                'deliveries_debt' => $deliveries_debt,
                'count_cash' => $count_cash,
                'count_debt' => $count_debt,
                'count_deliveries' => $count_deliveries,
                'sum_cash' => number_format($deliveries_cash->sum('all_cost')),
                'sum_debt' => number_format($deliveries_debt->sum('all_cost'))
            ]
        );
    }
}
