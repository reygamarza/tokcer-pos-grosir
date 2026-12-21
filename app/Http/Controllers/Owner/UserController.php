<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        // Tampilkan staf internal toko (Owner, Finance, Gudang, Kasir)
        $users = User::with('roles')
            ->whereHas('roles', fn($q) =>$q->whereIn('name', ['Owner', 'Finance', 'Gudang', 'Kasir']))
            ->latest('id')
            ->get();

        $roles = Role::whereIn('name', ['Owner', 'Finance', 'Gudang', 'Kasir'])->get();

        return view('owner.users.index', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:150',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username',
            'email'    => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6',
            'roles'    => 'required|array|min:1',
            'roles.*'  => 'in:Owner,Finance,Gudang,Kasir',
        ]);

        $user = User::create([
            'name'        => $request->name,
            'username'    => strtolower($request->username),
            'email'       => strtolower($request->email),
            'password'    => Hash::make($request->password),
            'status_akun' => 'aktif',
        ]);

        $user->syncRoles($request->roles);
        $daftarRole = implode(', ',$request->roles);

        return back()->with('success', "Akun {$user->name} dengan peran [{$daftarRole}] berhasil dibuat!");
    }

    public function updateRole(Request $request, User$user)
    {
        $request->validate([
            'roles'   => 'required|array|min:1',
            'roles.*' => 'in:Owner,Finance,Gudang,Kasir',
        ]);

        if ($user->id === Auth::id() && !in_array('Owner',$request->roles)) {
            return back()->withErrors(['Anda tidak dapat mencabut peran Owner dari akun Anda sendiri.']);
        }

        $user->syncRoles($request->roles);
        $daftarRole = implode(', ',$request->roles);

        return back()->with('success', "Hak akses {$user->name} berhasil diubah menjadi [{$daftarRole}].");
    }

    public function toggleStatus(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['Anda tidak dapat menonaktifkan akun Anda sendiri yang sedang digunakan.']);
        }

        $statusBaru =$user->status_akun === 'aktif' ? 'nonaktif' : 'aktif';
        $user->update(['status_akun' =>$statusBaru]);

        return back()->with('success', "Status akun {$user->name} kini: " . strtoupper($statusBaru));
    }
}
