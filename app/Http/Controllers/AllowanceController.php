<?php

namespace App\Http\Controllers;

use App\Http\Requests\AllowanceRequest;
use App\Models\Allowance;
use Illuminate\Http\Request;

class AllowanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Allowance::query();
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $allowances = $query->paginate(10);
        return view('allowances.index', compact('allowances'));
    }

    public function create()
    {
        return view('allowances.create');
    }

    public function store(AllowanceRequest $request)
    {
        Allowance::create($request->validated());
        return redirect()->route($this->getRoutePrefix() . 'allowances.index')->with('success', 'Tunjangan berhasil ditambahkan.');
    }

    public function edit(Allowance $allowance)
    {
        return view('allowances.edit', compact('allowance'));
    }

    public function update(AllowanceRequest $request, Allowance $allowance)
    {
        $allowance->update($request->validated());
        return redirect()->route($this->getRoutePrefix() . 'allowances.index')->with('success', 'Tunjangan berhasil diperbarui.');
    }

    public function destroy(Allowance $allowance)
    {
        $allowance->delete();
        return redirect()->route($this->getRoutePrefix() . 'allowances.index')->with('success', 'Tunjangan berhasil dihapus.');
    }
}
