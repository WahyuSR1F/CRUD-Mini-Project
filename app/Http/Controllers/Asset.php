<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssetCreateRequest;
use App\Models\Asset as AssetModel;
use Illuminate\Http\Request;

class Asset extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $assets = AssetModel::when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString(); // biar search tetap saat pindah page

        return view('page.asset.index-asset', compact('assets', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('page.asset.create-asset');
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AssetCreateRequest $request)
    {
          try {
            $data = $request->validated();

            \App\Models\Asset::create($data);

            return redirect()
                ->route('asset.index')
                ->with('toast', [
                    'icon' => 'success',
                    'title' => 'Data asset berhasil ditambahkan'
                ]);

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('toast', [
                    'icon' => 'error',
                    'title' => 'Gagal menambahkan data'
                ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $asset = AssetModel::findOrFail($id);

        return view('page.asset.view-asset', compact('asset'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
          $asset = AssetModel::findOrFail($id);

         return view('page.asset.edit-asset', compact('asset'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AssetCreateRequest $request, string $id)
    {
        $asset = AssetModel::findOrFail($id);

        $data = $request->validated();

        $asset->update($data);

        return redirect()
                ->route('asset.index')
                ->with('toast', [
                    'icon' => 'success',
                    'title' => 'Data asset berhasil diupdate'
                ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $asset = AssetModel::findOrFail($id);
        $asset->delete();

        return redirect()
                ->route('asset.index')
                ->with('toast', [
                    'icon' => 'success',
                    'title' => 'Data asset berhasil hapus'
                ]);
    }
}
