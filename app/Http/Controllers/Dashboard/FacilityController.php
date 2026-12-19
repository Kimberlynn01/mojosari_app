<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityStoreRequest;
use App\Http\Requests\FacilityUpdateRequest;
use App\Models\Facilities;
use App\Models\FacilityCategories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class FacilityController extends Controller
{
    public function index()
    {
        return view('pages.pages.facility.app', ['title' => 'Fasilitas']);
    }

    public function datatable()
    {
        return DataTables::of(Facilities::query()->with(['category', 'images'])->latest('id'))
            ->addIndexColumn()
            ->addColumn('category', fn ($row) => $row->category?->name ?? '-')
            ->addColumn('image_paths', fn ($row) => $row->images->pluck('image')->values()->all())
            ->filterColumn('category', function ($query, $keyword) {
                $query->whereHas('category', fn ($q) => $q->where('name', 'like', "%{$keyword}%"));
            })
            ->make(true);
    }

    public function create()
    {
        return view('pages.pages.facility.create', [
            'title' => 'Tambah Fasilitas',
            'categories' => FacilityCategories::orderBy('name')->get(),
        ]);
    }

    public function store(FacilityStoreRequest $request)
    {
        $facilities = Facilities::create($request->safe()->except('images'));
        $this->saveImages($request, $facilities);

        return redirect()->route('dashboard.facility.index')->with('success', 'Data Fasilitas berhasil disimpan.');
    }

    public function edit($id)
    {
        return view('pages.pages.facility.edit', [
            'title' => 'Edit Fasilitas',
            'facility' => Facilities::with('images')->findOrFail($id),
            'categories' => FacilityCategories::orderBy('name')->get(),
        ]);
    }

    public function update(FacilityUpdateRequest $request, $id)
    {
        $facilities = Facilities::findOrFail($id);
        $facilities->update($request->safe()->except(['images', 'deleted_images']));

        $deleted = $request->validated('deleted_images', []);
        if (!empty($deleted)) {
            $facilities->images()->whereIn('id', $deleted)->get()->each(function ($img) {
                Storage::disk('public')->delete($img->image);
                $img->delete();
            });
        }

        $this->saveImages($request, $facilities);

        return redirect()->route('dashboard.facility.index')->with('success', 'Data Fasilitas berhasil diperbarui.');
    }

    public function delete(Request $request)
    {
        $facilities = Facilities::with('images')->findOrFail($request->id);

        foreach ($facilities->images as $img) {
            Storage::disk('public')->delete($img->image);
        }
        $facilities->images()->delete();
        $facilities->delete();

        return response()->json(['status' => true, 'message' => 'Data berhasil dihapus.']);
    }

    private function saveImages(Request $request, Facilities $facilities): void
    {
        if (!$request->hasFile('images')) {
            return;
        }
        foreach ($request->file('images') as $file) {
            $facilities->images()->create(['image' => $file->store('facility', 'public')]);
        }
    }
}
