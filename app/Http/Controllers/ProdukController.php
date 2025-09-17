<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\produtc;
use App\Models\category;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use PhpParser\Node\Expr\Cast\String_;

class ProdukController extends Controller
{
    //
    public function index() {
        $category = category::all();
        return view('produk',compact('category'));
    }

    public function detail(String $id){
        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect()->back();
        }

        $data['product'] = produtc::find($id);
        return view('detail', $data);
    }

    public function create(){
        $data['category'] = category::all();
        return view('admin.product-create', $data);
    }

    public function store(Request $request){
        $validation = $request->validate([
            'name' => 'required|max:50|string',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'required|image|mimes:png,jpg,jpeg|max:5120',
            'categories_id' => 'required'
        ]);

        $image = $request->file('image');
        $filename = time() .".". $image->getClientOriginalExtension();
        $image->storeAs('product', $filename);

        $validation['image']=$filename;

        produtc::create($validation);

        return redirect('/administrator/product/')->with('succes','Data product Berhasil Disimpan !!');
    }

    public function delete(string $id){
        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect()->back()->with('danger', $e->getMessage());
        }

        $product = produtc::find($id);

        if(Storage::exists('product/'.$product->image)){
            Storage::delete('product/'.$product->image);
        }

        $product->delete();

        return redirect()->back()->with('success', 'Data product berhasil dihapus');
    }

    public function edit(String $id) {

        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect()->back()->with('danger', $e->getMessage());
        }

        $data['product'] = produtc::find($id);
        $data['category'] = category::all();
        return view('admin.product-edit', $data);
    }

    public function update(Request $request, String $id){
        try{
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect()->back()->with('danger', $e->getMessage());
        }

        $validation = $request->validate([
            'name' => 'required|max:50|string',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'image|mimes:png,jpg,jpeg|max:5096',
            'categories_id' => 'required'
        ]);

        $product = produtc::find($id);

        if($request->hasFile('image')){
            if(Storage::exists('product/'.$product->image)){
                Storage::delete('product/'.$product->image);
            }

            $image = $request->file('image');
            $filename = time() .".". $image->getClientOriginalExtension();
            $image->storeAs('product', $filename);

            $validation['image'] = $filename;
        }

        $product->update($validation);

        // produtc::find($id)->update($validation);
        return redirect('/administrator/product')->with('succes','Data produk berhasil Diubah !!');
    }

}
