<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Anggota;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AnggotaController extends Controller
{
    // =========================
    // LIST DATA
    // =========================
    public function index()
    {
        $anggotas = Anggota::with('user')->latest()->get();
        return view('admin.anggota.index', compact('anggotas'));
    }

    // =========================
    // FORM CREATE
    // =========================
    public function create()
    {
        return view('admin.anggota.create');
    }

    // =========================
    // STORE DATA + AUTO PASSWORD
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'nis' => 'required|unique:anggotas',
            'kelas' => 'required'
        ]);

        // 🔥 AUTO GENERATE PASSWORD
        $password = strtoupper(Str::random(3)) . rand(100,999);

        // simpan user login
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($password),
            'role' => 'anggota'
        ]);

        // simpan data anggota
        Anggota::create([
            'user_id' => $user->id,
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp
        ]);

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan')
            ->with('password', $password);
    }

    // =========================
    // FORM EDIT
    // =========================
    public function edit($id)
    {
        $anggota = Anggota::with('user')->findOrFail($id);
        return view('admin.anggota.edit', compact('anggota'));
    }

    // =========================
    // UPDATE DATA
    // =========================
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $anggota->user_id,
            'nis' => 'required|unique:anggotas,nis,' . $id,
            'kelas' => 'required'
        ]);

        // update user
        $anggota->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // update anggota
        $anggota->update([
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp
        ]);

        return redirect()->route('anggota.index')
            ->with('success','Anggota berhasil diupdate');
    }

    // =========================
    // DELETE DATA
    // =========================
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);

        if ($anggota->user) {
            $anggota->user->delete();
        }

        $anggota->delete();

        return back()->with('success','Anggota dihapus');
    }

    // =========================
    // 🔥 RESET PASSWORD
    // =========================
    public function resetPassword($id)
    {
        $anggota = Anggota::findOrFail($id);

        // generate password baru
        $passwordBaru = strtoupper(Str::random(3)) . rand(100,999);

        // update password
        $anggota->user->update([
            'password' => Hash::make($passwordBaru)
        ]);

        return redirect()->route('anggota.index')
            ->with('success','Password berhasil direset')
            ->with('password', $passwordBaru);
    }
}
