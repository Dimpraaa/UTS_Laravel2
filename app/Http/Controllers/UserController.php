<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Tampil daftar staf
    public function index()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/dashboard')->with('error','Akses ditolak');
        }

        $users = User::where('role','staf')->get();
        return view('user.index', compact('users'));
    }

    // Form tambah staf
    public function create()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/dashboard');
        return view('user.form')->with(['user' => new User()]);
    }

    // Simpan staf baru
    public function store(Request $r)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/dashboard');

        $r->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6'
        ]);

        User::create([
            'name'=>$r->name,
            'email'=>$r->email,
            'password'=>Hash::make($r->password),
            'role'=>'staf'
        ]);

        return redirect()->route('user.index')->with('success','Staff berhasil dibuat');
    }

    public function edit($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/dashboard')->with('error','Akses ditolak');
        }

        $user = User::findOrFail($id);
        // Admin tidak boleh edit admin lain atau diri sendiri via menu ini
        if ($user->role === 'admin') {
            return redirect()->route('user.index')->with('error', 'Tidak bisa mengedit admin.');
        }

        return view('user.form', compact('user'));
    }

    public function update(Request $r, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/dashboard')->with('error','Akses ditolak');
        }

        $user = User::findOrFail($id);
        if ($user->role === 'admin') {
            return redirect()->route('user.index')->with('error', 'Tidak bisa mengedit admin.');
        }

        $r->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                // Pastikan email unik, KECUALI untuk user ini sendiri
                Rule::unique('users')->ignore($user->id),
            ],
            // Password bersifat opsional saat update
            'password' => 'nullable|min:6'
        ]);

        // Kumpulkan data yang akan diupdate
        $data = [
            'name' => $r->name,
            'email' => $r->email,
        ];

        // Jika password diisi, hash dan update
        if ($r->filled('password')) {
            $data['password'] = Hash::make($r->password);
        }

        $user->update($data);

        return redirect()->route('user.index')->with('success', 'Data staff berhasil diperbarui');
    }

    // Hapus staf
    public function destroy($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/dashboard');
        $user = User::findOrFail($id);
        if ($user->role === 'admin') return back()->with('error','Tidak bisa hapus admin');
        $user->delete();
        return back()->with('success','Staff dihapus');
    }
}
