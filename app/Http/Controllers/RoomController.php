<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // Menampilkan daftar kamar (Admin)
    public function index()
    {
        $rooms = Room::all();
        // PERBAIKAN: Ganti 'laravel.admin.rooms.index' jadi 'admin.rooms.index'
        return view('admin.rooms.index', compact('rooms'));
    }

    // Menampilkan form tambah kamar
    public function create()
    {
        // PERBAIKAN
        return view('admin.rooms.create');
    }

    // MENYIMPAN DATA KAMAR BARU
    public function store(Request $request)
    {
        $request->validate([
            'number' => 'required|unique:rooms,number',
            'building' => 'required',
            'floor' => 'required|integer',
            'type' => 'required',
            'price' => 'required|numeric',
            'capacity' => 'required|integer|min:1',
            'status' => 'required',
            'img' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $imageName = null;
        if ($request->hasFile('img')) {
            $imageName = time().'.'.$request->img->extension();  
            $request->img->move(public_path('images/rooms'), $imageName);
        }

        Room::create([
            'number' => $request->number,
            'building' => $request->building,
            'floor' => $request->floor,
            'type' => $request->type,
            'price' => $request->price,
            'capacity' => $request->capacity,
            'status' => $request->status,
            'img' => $imageName
        ]);

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil ditambahkan');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $room = Room::findOrFail($id);
        // PERBAIKAN
        return view('admin.rooms.edit', compact('room'));
    }

    // UPDATE DATA KAMAR
    public function update(Request $request, $id)
    {
        $request->validate([
            'number' => 'required|unique:rooms,number,'.$id,
            'building' => 'required',
            'floor' => 'required|integer',
            'type' => 'required',
            'price' => 'required|numeric',
            'capacity' => 'required|integer|min:1',
            'status' => 'required',
            'img' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $room = Room::findOrFail($id);
        
        if ($request->hasFile('img')) {
            $imageName = time().'.'.$request->img->extension();  
            $request->img->move(public_path('images/rooms'), $imageName);
            $room->img = $imageName;
        }

        $room->update([
            'number' => $request->number,
            'building' => $request->building,
            'floor' => $request->floor,
            'type' => $request->type,
            'price' => $request->price,
            'capacity' => $request->capacity,
            'status' => $request->status,
        ]);
        
        $room->save(); 

        return redirect()->route('rooms.index')->with('success', 'Data kamar berhasil diperbarui');
    }

    // Hapus Kamar
    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil dihapus');
    }
}