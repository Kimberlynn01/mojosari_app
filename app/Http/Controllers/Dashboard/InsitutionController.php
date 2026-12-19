<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\InsitutionStoreRequest;
use App\Http\Requests\InsitutionUpdateRequest;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class InsitutionController extends Controller
{
    public function index()
    {
        return view('pages.pages.institution.app', ['title' => 'Struktural']);
    }

    public function datatable()
    {
        return DataTables::of(Institution::query()->latest('id'))
            ->addIndexColumn()
            ->make(true);
    }

    public function create()
    {
        return view('pages.pages.institution.create', [
            'title' => 'Tambah Struktural',
        ]);
    }

    public function store(InsitutionStoreRequest $request)
    {
        $data = $request->safe()->except('photo');

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('institution', 'public');
        }

        Institution::create($data);

        return redirect()->route('dashboard.structural.index')->with('success', 'Data Struktural berhasil disimpan.');
    }

    public function edit($id)
    {
        return view('pages.pages.institution.edit', [
            'title' => 'Edit Struktural',
            'institution' => Institution::findOrFail($id),
        ]);
    }

    public function update(InsitutionUpdateRequest $request, $id)
    {
        $institution = Institution::findOrFail($id);
        $data = $request->safe()->except('photo');

        if ($request->hasFile('photo')) {
            if ($institution->photo) {
                Storage::disk('public')->delete($institution->photo);
            }
            $data['photo'] = $request->file('photo')->store('institution', 'public');
        }

        $institution->update($data);

        return redirect()->route('dashboard.structural.index')->with('success', 'Data Struktural berhasil diperbarui.');
    }

    public function delete(Request $request)
    {
        $institution = Institution::findOrFail($request->id);

        if ($institution->photo) {
            Storage::disk('public')->delete($institution->photo);
        }

        $institution->delete();

        return response()->json(['status' => true, 'message' => 'Data berhasil dihapus.']);
    }
}
