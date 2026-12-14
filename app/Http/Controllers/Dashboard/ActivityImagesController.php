<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActivitiesImageManageRequest;
use App\Models\Activities;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ActivityImagesController extends Controller
{
     public function images()
    {
        return view('pages.pages.activity.images.app', ['title' => 'Gambar Aktivitas']);
    }

    public function imagesDatatable()
    {
        return DataTables::of(Activities::query()->with('images')->withCount('images')->latest('id'))
            ->addIndexColumn()
            ->addColumn('image_paths', fn ($row) => $row->images->pluck('image')->values()->all())
            ->make(true);
    }

    public function imagesEdit($id)
    {
        return view('pages.pages.activity.images.edit', [
            'title' => 'Kelola Gambar Aktivitas',
            'activity' => Activities::with('images')->findOrFail($id),
        ]);
    }

    public function imagesUpdate(ActivitiesImageManageRequest $request, $id)
    {
        $activity = Activities::findOrFail($id);

        $deleted = $request->validated('deleted_images', []);
        if (!empty($deleted)) {
            $activity->images()->whereIn('id', $deleted)->get()->each(function ($img) {
                Storage::disk('public')->delete($img->image);
                $img->delete();
            });
        }

        foreach ($request->file('images', []) as $file) {
            $activity->images()->create(['image' => $file->store('activities', 'public')]);
        }

        return redirect()->route('dashboard.activity.images.index')->with('success', 'Gambar Aktivitas berhasil diperbarui.');
    }
}
