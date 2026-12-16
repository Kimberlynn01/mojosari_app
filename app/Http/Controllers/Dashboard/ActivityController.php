<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActivityStoreRequest;
use App\Http\Requests\ActivityUpdateRequest;
use App\Models\Activities;
use App\Models\ActivityCategories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ActivityController extends Controller
{
    public function index()
    {
        return view('pages.pages.activity.app', [
            'title' => 'Aktifitas',
            'description' => 'Halaman untuk mengelola Aktifitas',
        ]);
    }

    public function datatable()
    {
        return DataTables::of(Activities::query()->with(['category', 'images'])->latest('id'))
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
        return view('pages.pages.activity.create', [
            'title' => 'Tambah Aktifitas',
            'categories' => ActivityCategories::orderBy('name')->get(),
        ]);
    }

    public function store(ActivityStoreRequest $request)
    {
        $activity = Activities::create($request->safe()->except('images'));
        $this->saveImages($request, $activity);

        return redirect()->route('dashboard.activity.index')->with('success', 'Data Aktifitas berhasil disimpan.');
    }

     public function edit($id)
    {
        return view('pages.pages.activity.edit', [
            'title' => 'Edit Aktifitas',
            'activity' => Activities::with('images')->findOrFail($id),
            'categories' => ActivityCategories::orderBy('name')->get(),
        ]);
    }

    public function update(ActivityUpdateRequest $request, $id)
    {
        $activity = Activities::findOrFail($id);
        $activity->update($request->safe()->except(['images', 'deleted_images']));

        $deleted = $request->validated('deleted_images', []);
        if (!empty($deleted)) {
            $activity->images()->whereIn('id', $deleted)->get()->each(function ($img) {
                Storage::disk('public')->delete($img->image);
                $img->delete();
            });
        }

        $this->saveImages($request, $activity);

        return redirect()->route('dashboard.activity.index')->with('success', 'Data Aktifitas berhasil diperbarui.');
    }

    public function delete(Request $request)
    {
        $activity = Activities::with('images')->findOrFail($request->id);

        foreach ($activity->images as $img) {
            Storage::disk('public')->delete($img->image);
        }
        $activity->images()->delete();
        $activity->delete();

        return response()->json(['status' => true, 'message' => 'Data berhasil dihapus.']);
    }

    private function saveImages(Request $request, Activities $activity): void
    {
        if (!$request->hasFile('images')) {
            return;
        }
        foreach ($request->file('images') as $file) {
            $activity->images()->create(['image' => $file->store('activity', 'public')]);
        }
    }
}
