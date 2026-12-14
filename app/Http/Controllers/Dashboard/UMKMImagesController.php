<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\UmkmImageManageRequest;
use App\Models\Umkm;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class UMKMImagesController extends Controller
{
    public function images()
    {
        return view('pages.pages.umkm.images.app', ['title' => 'Gambar UMKM']);
    }

    public function imagesDatatable()
    {
        return DataTables::of(Umkm::query()->with('images')->withCount('images')->latest('id'))
            ->addIndexColumn()
            ->addColumn('image_paths', fn ($row) => $row->images->pluck('image')->values()->all())
            ->make(true);
    }

    public function imagesEdit($id)
    {
        return view('pages.pages.umkm.images.edit', [
            'title' => 'Kelola Gambar UMKM',
            'umkm' => Umkm::with('images')->findOrFail($id),
        ]);
    }

    public function imagesUpdate(UmkmImageManageRequest $request, $id)
    {
        $umkm = Umkm::findOrFail($id);

        $deleted = $request->validated('deleted_images', []);
        if (!empty($deleted)) {
            $umkm->images()->whereIn('id', $deleted)->get()->each(function ($img) {
                Storage::disk('public')->delete($img->image);
                $img->delete();
            });
        }

        foreach ($request->file('images', []) as $file) {
            $umkm->images()->create(['image' => $file->store('umkm', 'public')]);
        }

        return redirect()->route('dashboard.umkm.images.index')->with('success', 'Gambar UMKM berhasil diperbarui.');
    }
}
