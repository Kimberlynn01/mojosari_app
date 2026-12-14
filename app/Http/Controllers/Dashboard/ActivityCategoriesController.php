<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActivityCategoryStoreRequest;
use App\Http\Requests\ActivityCategoryUpdateRequest;
use App\Models\Activities;
use App\Models\ActivityCategories;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ActivityCategoriesController extends Controller
{
    public function categories()
    {
        return view('pages.pages.activity.categories.app', ['title' => 'Kategori Aktifitas']);
    }

    public function categoriesDatatable()
    {
        return DataTables::of(ActivityCategories::query()->latest('id'))
            ->addIndexColumn()
            ->make(true);
    }

    public function categoriesCreate()
    {
        return view('pages.pages.activity.categories.create', ['title' => 'Tambah Kategori Aktifitas']);
    }

    public function categoriesStore(ActivityCategoryStoreRequest $request)
    {
        ActivityCategories::create($request->validated());

        return redirect()->route('dashboard.activity.categories.index')->with('success', 'Kategori berhasil disimpan.');
    }

    public function categoriesEdit($id)
    {
        return view('pages.pages.activity.categories.edit', [
            'title' => 'Edit Kategori Aktifitas',
            'category' => ActivityCategories::findOrFail($id),
        ]);
    }

    public function categoriesUpdate(ActivityCategoryUpdateRequest $request, $id)
    {
        ActivityCategories::findOrFail($id)->update($request->validated());

        return redirect()->route('dashboard.activity.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function categoriesDelete(Request $request)
    {
        $category = ActivityCategories::findOrFail($request->id);

        if (Activities::where('activity_category_id', $category->id)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Kategori masih dipakai oleh data Aktifitas.',
            ], 422);
        }

        $category->delete();

        return response()->json(['status' => true, 'message' => 'Kategori berhasil dihapus.']);
    }

}
