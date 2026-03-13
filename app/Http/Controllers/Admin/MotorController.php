<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MotorController extends Controller
{
    public function index(Request $request)
    {
        $query = Motor::query();

        if ($request->has('search')) {
            $query->where('nama_motor', 'like', '%' . $request->search . '%')
                  ->orWhere('merk', 'like', '%' . $request->search . '%');
        }

        $motors = $query->paginate(10);
        return view('admin.motors.index', compact('motors'));
    }

    public function create()
    {
        return view('admin.motors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_motor' => 'required',
            'merk' => 'required',
            'tahun' => 'required|numeric',
            'plat_nomor' => 'required|unique:motors',
            'harga_sewa_per_hari' => 'required|numeric',
            'foto_motor' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi' => 'nullable',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto_motor')) {
            $data['foto_motor'] = $request->file('foto_motor')->store('motors', 'public');
        }

        Motor::create($data);

        return redirect()->route('admin.motors.index')->with('success', 'Motor berhasil ditambahkan.');
    }

    public function edit(Motor $motor)
    {
        return view('admin.motors.edit', compact('motor'));
    }

    public function update(Request $request, Motor $motor)
    {
        $request->validate([
            'nama_motor' => 'required',
            'merk' => 'required',
            'tahun' => 'required|numeric',
            'plat_nomor' => 'required|unique:motors,plat_nomor,' . $motor->id,
            'harga_sewa_per_hari' => 'required|numeric',
            'foto_motor' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi' => 'nullable',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto_motor')) {
            if ($motor->foto_motor) {
                Storage::disk('public')->delete($motor->foto_motor);
            }
            $data['foto_motor'] = $request->file('foto_motor')->store('motors', 'public');
        }

        $motor->update($data);

        return redirect()->route('admin.motors.index')->with('success', 'Motor berhasil diperbarui.');
    }

    public function destroy(Motor $motor)
    {
        if ($motor->foto_motor) {
            Storage::disk('public')->delete($motor->foto_motor);
        }
        $motor->delete();

        return redirect()->route('admin.motors.index')->with('success', 'Motor berhasil dihapus.');
    }
}
