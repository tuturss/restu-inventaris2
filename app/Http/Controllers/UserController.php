<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class Usercontroller extends Controller
{
    //
    public function index() {
        $users = User::all();
        return view('users.admin.index', compact('users'));
    }

    public function staffIndex() {
        $users = User::all();
        return view ('users.staff.index', compact('users'));
    }

    public function store(Request $r) 
    {
        $r->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required',
        ]);

        // buat password default: 4 huruf pertama email + nomor urut user
        $pwd = substr($r->email,0,4) . (User::count() + 1);

        $user = User::create([
            'name' => $r->name,
            'email' => $r->email, 
            'role' => $r->role,
            'password' => bcrypt($pwd),
        ]);

        return back()->with('success', 'Password: '.$pwd);
    }

    public function update(Request $r, $id) 
    {
        $r->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required',
        ]);

        $user = User::find($id);

        $user->name = $r->name;
        $user->email = $r->email;
        $user->role = $r->role;

        if ($r->new_password) {
            $user->password = bcrypt($r->new_password);
        }
        $user->save();
        return back()->with('success', 'updated');
    }

    public function delete($id) {
        $user = User::find($id);
        $user->delete();

        return back()->with('success', 'deleted');
    }

    public function reset($id) {
        $user = User::findOrFail($id);

        $pwd = substr($user->email,0,4) . (User::count() + 1);
        $user->password = bcrypt($pwd);
        $user->save();

        return back()->with('success', 'Password Reset: ' .$pwd );
     }

    public function login(Request $request) 
    {
        $credential = $request->only('email', 'password');

        if (auth()->attempt($credential)) {
            return redirect()->route('dashboard')->with('success', 'Berhasil Login');
        } else {
            return redirect()->back()->with('failed', 'Gagal Login');
        }
    }

    public function logout() 
    {
        Auth::logout();
        return redirect()->route('layout')->with('success', 'Berhasil Logout');
    }
}
