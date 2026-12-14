<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\UmkmStoreRequest;
use App\Http\Requests\UmkmUpdateRequest;
use App\Models\Umkm;
use App\Models\UmkmCategories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class UMKMController extends Controller
{

    public function index()
    {
        return view('pages.pages.umkm.app', ['title' => 'UMKM']);
    }

    public function datatable()
    {
        return DataTables::of(Umkm::query()->with(['category', 'images'])->latest('id'))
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
        return view('pages.pages.umkm.create', [
            'title' => 'Tambah UMKM',
            'categories' => UmkmCategories::orderBy('name')->get(),
        ]);
    }

    public function store(UmkmStoreRequest $request)
    {
        $umkm = Umkm::create($request->safe()->except('images'));
        $this->saveImages($request, $umkm);

        return redirect()->route('dashboard.umkm.index')->with('success', 'Data UMKM berhasil disimpan.');
    }

    public function edit($id)
    {
        return view('pages.pages.umkm.edit', [
            'title' => 'Edit UMKM',
            'umkm' => Umkm::with('images')->findOrFail($id),
            'categories' => UmkmCategories::orderBy('name')->get(),
        ]);
    }

    public function update(UmkmUpdateRequest $request, $id)
    {
        $umkm = Umkm::findOrFail($id);
        $umkm->update($request->safe()->except(['images', 'deleted_images']));

        $deleted = $request->validated('deleted_images', []);
        if (!empty($deleted)) {
            $umkm->images()->whereIn('id', $deleted)->get()->each(function ($img) {
                Storage::disk('public')->delete($img->image);
                $img->delete();
            });
        }

        $this->saveImages($request, $umkm);

        return redirect()->route('dashboard.umkm.index')->with('success', 'Data UMKM berhasil diperbarui.');
    }

    public function delete(Request $request)
    {
        $umkm = Umkm::with('images')->findOrFail($request->id);

        foreach ($umkm->images as $img) {
            Storage::disk('public')->delete($img->image);
        }
        $umkm->images()->delete();
        $umkm->delete();

        return response()->json(['status' => true, 'message' => 'Data berhasil dihapus.']);
    }

    private function saveImages(Request $request, Umkm $umkm): void
    {
        if (!$request->hasFile('images')) {
            return;
        }
        foreach ($request->file('images') as $file) {
            $umkm->images()->create(['image' => $file->store('umkm', 'public')]);
        }
    }
}
