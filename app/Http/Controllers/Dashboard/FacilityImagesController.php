<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityImageManageRequest;
use App\Models\Facilities;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class FacilityImagesController extends Controller
{
    public function images()
    {
        return view('pages.pages.facility.images.app', ['title' => 'Gambar Fasilitas']);
    }

    public function imagesDatatable()
    {
        return DataTables::of(Facilities::query()->with('images')->withCount('images')->latest('id'))
            ->addIndexColumn()
            ->addColumn('image_paths', fn ($row) => $row->images->pluck('image')->values()->all())
            ->make(true);
    }

    public function imagesEdit($id)
    {
        return view('pages.pages.facility.images.edit', [
            'title' => 'Kelola Gambar Fasilitas',
            'facility' => Facilities::with('images')->findOrFail($id),
        ]);
    }

    public function imagesUpdate(FacilityImageManageRequest $request, $id)
    {
        $facility = Facilities::findOrFail($id);

        $deleted = $request->validated('deleted_images', []);
        if (!empty($deleted)) {
            $facility->images()->whereIn('id', $deleted)->get()->each(function ($img) {
                Storage::disk('public')->delete($img->image);
                $img->delete();
            });
        }

        foreach ($request->file('images', []) as $file) {
            $facility->images()->create(['image' => $file->store('facility', 'public')]);
        }

        return redirect()->route('dashboard.facility.images.index')->with('success', 'Gambar Fasilitas berhasil diperbarui.');
    }
}
