<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Routing\Controller as BaseController;

class AlumniController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $alumni = Alumni::all();
        return view('admin.alumni.index', compact('alumni'));
    }

    public function create()
    {
        return view('admin.alumni.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'graduation_year' => 'required|integer|min:2000|max:2030',
            'university' => 'required|string|max:255',
            'major' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoName = time() . '.' . $photo->getClientOriginalExtension();
            $photo->storeAs('public/alumni', $photoName);
            $data['photo'] = 'alumni/' . $photoName;
        }

        Alumni::create($data);

        return redirect()->route('admin.alumni.index')
            ->with('success', 'Data alumni berhasil ditambahkan');
    }

    public function show(Alumni $alumnus)
    {
        return view('admin.alumni.show', compact('alumnus'));
    }

    public function edit(Alumni $alumnus)
    {
        return view('admin.alumni.edit', compact('alumnus'));
    }

    public function update(Request $request, Alumni $alumnus)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'graduation_year' => 'required|integer|min:2000|max:2030',
            'university' => 'required|string|max:255',
            'major' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($alumnus->photo) {
                Storage::delete('public/' . $alumnus->photo);
            }

            $photo = $request->file('photo');
            $photoName = time() . '.' . $photo->getClientOriginalExtension();
            $photo->storeAs('public/alumni', $photoName);
            $data['photo'] = 'alumni/' . $photoName;
        }

        $alumnus->update($data);

        return redirect()->route('admin.alumni.index')
            ->with('success', 'Data alumni berhasil diperbarui');
    }

    public function destroy(Alumni $alumnus)
    {
        // Hapus foto jika ada
        if ($alumnus->photo) {
            Storage::delete('public/' . $alumnus->photo);
        }

        $alumnus->delete();

        return redirect()->route('admin.alumni.index')
            ->with('success', 'Data alumni berhasil dihapus');
    }
}
