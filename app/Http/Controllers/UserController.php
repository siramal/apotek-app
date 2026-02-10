<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Medicine;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users = User::where('name', 'LIKE', '%'.$request->search_user. '%')
        ->orderBy('name', 'asc')
        ->simplePaginate(5);
        return view('account.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('account.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required',
            'role' => 'required|min:2',
            
        ], [
            'name.required' => 'Nama pengguna harus diisi!',
            'email.required' => 'Email pengguna harus diisi!',
            'role.required' => 'Tipe pengguna harus diisi!',
            
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->back()->with('success', 'Berhasil menambahkan data pengguna!');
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
        $user = User::where('id', $id)->first();
        return view('account.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required',
            'role' => 'required',
            'password' => 'nullable|min:8',
        ], [
            'name.required' => 'Nama pengguna harus diisi!',
            'email.required' => 'Email pengguna harus diisi!',
            'role.required' => 'Tipe pengguna harus diisi!',
        ]);

        $userBefore = User::where('id', $id)->first();

        $dataUpdate = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $dataUpdate['password'] = bcrypt($request->password);
        }

        $proses = $userBefore->update($dataUpdate);

        if ($proses) {
            return redirect()->route('manage-account.index')->with('success', 'Berhasil mengubah data pengguna!');
        } else {
            return redirect()->back()->with('failed', 'Gagal mengubah data pengguna!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $proses = User::where('id', $id)->delete();

        if ($proses) {
            return redirect()->back()->with('success', 'Berhasil menghapus data pengguna');
        } else {
            return redirect()->back()->with('failed', 'Gagal menghapus data pengguna!');
        }
    }

    public function showLogin() {
        return view('pages.login');
    }

    public function login(Request $request) {
        $credential = $request->only('email', 'password');  // meminta email dan password

        if (Auth::attempt($credential)) {
            return redirect()->route('home')->with('success', 'Berhasil login!');
        } else {
            return redirect()->back()->with('failed', 'Gagal login!');
        }
    }

    public function logout() {
        Auth::logout(); // menghapus semua session login
        return redirect()->route('login')->with('success', 'Berhasil logout!');
    }
}
