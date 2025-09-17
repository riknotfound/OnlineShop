<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\produtc;
class BerandaController extends Controller
{
    //
    public function index(){
        // $nama = "Fawwaz Zaidan";
        // $produk = [
        //     ['nama' => 'JanSport X Disney Mickey Mouse','harga'=>1200000,'gambar'=>'js1.jpg'],
        //     ['nama' => 'JanSport Superbreak Blue Smoke','harga'=>999000,'gambar'=>'js9.jpg'],
        //     ['nama' => 'JanSport Superbreak Burger','harga'=>999000,'gambar'=>'js5.jpg'],
        // ];
        $produk = produtc::orderBy('created_at','desc')->limit(3)->get();
        return view('beranda', compact('produk'));
    }
}
