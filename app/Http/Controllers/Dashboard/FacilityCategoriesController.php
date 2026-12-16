<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityCategoryStoreRequest;
use App\Http\Requests\FacilityCategoryUpdateRequest;
use App\Http\Requests\FacilityUpdateRequest;
use App\Models\Facilities;
use App\Models\FacilityCategories;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class FacilityCategoriesController extends Controller
{
    public function categories()
    {
        return view('pages.pages.facility.categories.app', ['title' => 'Kategori Fasilitas']);
    }

    public function categoriesDatatable()
    {
        return DataTables::of(FacilityCategories::query()->latest('id'))
            ->addIndexColumn()
            ->make(true);
    }

    public function categoriesCreate()
    {
        return view('pages.pages.facility.categories.create', ['title' => 'Tambah Kategori Fasilitas']);
    }

    public function categoriesStore(FacilityCategoryStoreRequest $request)
    {
        FacilityCategories::create($request->validated());

        return redirect()->route('dashboard.facility.categories.index')->with('success', 'Kategori berhasil disimpan.');
    }

    public function categoriesEdit($id)
    {
        return view('pages.pages.facility.categories.edit', [
            'title' => 'Edit Kategori Fasilitas',
            'category' => FacilityCategories::findOrFail($id),
        ]);
    }

    public function categoriesUpdate(FacilityCategoryUpdateRequest $request, $id)
    {
        FacilityCategories::findOrFail($id)->update($request->validated());

        return redirect()->route('dashboard.facility.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function categoriesDelete(Request $request)
    {
        $category = FacilityCategories::findOrFail($request->id);

        if (Facilities::where('facility_category_id', $category->id)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Kategori masih dipakai oleh data Fasilitas.',
            ], 422);
        }

        $category->delete();

        return response()->json(['status' => true, 'message' => 'Kategori berhasil dihapus.']);
    }
}
