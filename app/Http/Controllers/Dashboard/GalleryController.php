<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\GalleryStoreRequest;
use App\Http\Requests\GalleryUpdateRequest;
use App\Models\Galleries;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class GalleryController extends Controller
{
    public function index()
    {
        return view('pages.pages.gallery.app', ['title' => 'Gallery']);
    }

    public function datatable()
    {
        return DataTables::of(Galleries::query()->latest('id'))
            ->addIndexColumn()
            ->make(true);
    }

    public function create()
    {
        return view('pages.pages.gallery.create', [
            'title' => 'Tambah Galeri',
        ]);
    }

    public function store(GalleryStoreRequest $request)
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('gallery', 'public');
        }

        Galleries::create($data);

        return redirect()->route('dashboard.gallery.index')->with('success', 'Data Gallery berhasil disimpan.');
    }

    public function edit($id)
    {
        return view('pages.pages.gallery.edit', [
            'title' => 'Edit Galeri',
            'gallery' => Galleries::findOrFail($id),
        ]);
    }

    public function update(GalleryUpdateRequest $request, $id)
    {
        $gallery = Galleries::findOrFail($id);
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            if ($gallery->image) {
                Storage::disk('public')->delete($gallery->image);
            }
            $data['image'] = $request->file('image')->store('gallery', 'public');
        }

        $gallery->update($data);

        return redirect()->route('dashboard.gallery.index')->with('success', 'Data Gallery berhasil diperbarui.');
    }

    public function delete(Request $request)
    {
        $gallery = Galleries::findOrFail($request->id);

        if ($gallery->image) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return response()->json(['status' => true, 'message' => 'Data berhasil dihapus.']);
    }
}
