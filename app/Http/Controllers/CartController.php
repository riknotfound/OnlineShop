<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\produtc;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Expr\Cast\String_;

class CartController extends Controller
{
    //
    public function show(){
        $data['cart'] = Cart::where('members_id', Auth::user()->member->id)->get();

        return view('cart', $data);
    }

    public function store(String $id){
        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect()->back();
        }

        $produk = produtc::find($id);
        $cart = Cart::where('product_id', $id)->first();

        Cart::updateOrCreate([
            'product_id' => $id,
            'members_id' => Auth::user()->member->id,
        ],[
            'price' => $produk->price,
            'qty' => ($cart->qty ?? 0) + 1
        ]);
        return redirect('/cart');
    }

    public function tambah(String $id){
        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect()->back();
        }

        $cart = Cart::find($id);

        Cart::updateOrCreate([
            'id' => $id,
        ],[
            'qty' => $cart->qty + 1
        ]);

        return redirect('/cart');

    }

    public function kurang(String $id){
        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect()->back();
        }

        $cart = Cart::find($id);


        Cart::updateOrCreate([
            'id' => $id,
         ],[
            'qty' => max($cart->qty - 1, 1)
        ]);

        return redirect('/cart');
    }

    public function hapus(String $id){
        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect()->back();
        }

        $hapus = Cart::find($id);

        $hapus->delete();

        return redirect()->back();
    }

    public function checkout(){
        $data['data'] = Auth::user();
        $data['cart'] = Cart::where('members_id', Auth::user()->member->id)->get();

        return view('checkout', $data);
    }

    public function backcart(){
        return redirect('/cart');
    }
    public function backhome(){
        return redirect('/');
    }
}

