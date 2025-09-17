<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    //
    public function create(){
        return view('admin.member.create');
    }

    public function store(Request $request){
        $validate = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'no_hp' => 'required|max:13',
            'address' => 'required|string',
            'password' => 'required'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password)
        ]);

        Member::create([
            'name' => $request->name,
            'no_hp' => $request->no_hp,
            'address' => $request->address,
            'foto' => '-',
            'users_id' => $user->id
        ]);

        return redirect()->route('admin.member')->with('success', 'Member berhasil disimpan');
    }
}
