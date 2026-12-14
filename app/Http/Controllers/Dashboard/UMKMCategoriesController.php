<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\UmkmCategoryStoreRequest;
use App\Http\Requests\UmkmCategoryUpdateRequest;
use App\Models\Umkm;
use App\Models\UmkmCategories;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class UMKMCategoriesController extends Controller
{
    public function categories()
    {
        return view('pages.pages.umkm.categories.app', ['title' => 'Kategori UMKM']);
    }

    public function categoriesDatatable()
    {
        return DataTables::of(UmkmCategories::query()->latest('id'))
            ->addIndexColumn()
            ->make(true);
    }

    public function categoriesCreate()
    {
        return view('pages.pages.umkm.categories.create', ['title' => 'Tambah Kategori UMKM']);
    }

    public function categoriesStore(UmkmCategoryStoreRequest $request)
    {
        UmkmCategories::create($request->validated());

        return redirect()->route('dashboard.umkm.categories.index')->with('success', 'Kategori berhasil disimpan.');
    }

    public function categoriesEdit($id)
    {
        return view('pages.pages.umkm.categories.edit', [
            'title' => 'Edit Kategori UMKM',
            'category' => UmkmCategories::findOrFail($id),
        ]);
    }

    public function categoriesUpdate(UmkmCategoryUpdateRequest $request, $id)
    {
        UmkmCategories::findOrFail($id)->update($request->validated());

        return redirect()->route('dashboard.umkm.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function categoriesDelete(Request $request)
    {
        $category = UmkmCategories::findOrFail($request->id);

        if (Umkm::where('umkm_category_id', $category->id)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Kategori masih dipakai oleh data UMKM.',
            ], 422);
        }

        $category->delete();

        return response()->json(['status' => true, 'message' => 'Kategori berhasil dihapus.']);
    }
}
