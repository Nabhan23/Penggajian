<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeductionRequest;
use App\Models\Deduction;
use Illuminate\Http\Request;

class DeductionController extends Controller
{
    public function index(Request $request)
    {
        $query = Deduction::query();
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $deductions = $query->paginate(10);
        return view('deductions.index', compact('deductions'));
    }

    public function create()
    {
        return view('deductions.create');
    }

    public function store(DeductionRequest $request)
    {
        Deduction::create($request->validated());
        return redirect()->route($this->getRoutePrefix() . 'deductions.index')->with('success', 'Potongan berhasil ditambahkan.');
    }

    public function edit(Deduction $deduction)
    {
        return view('deductions.edit', compact('deduction'));
    }

    public function update(DeductionRequest $request, Deduction $deduction)
    {
        $deduction->update($request->validated());
        return redirect()->route($this->getRoutePrefix() . 'deductions.index')->with('success', 'Potongan berhasil diperbarui.');
    }

    public function destroy(Deduction $deduction)
    {
        $deduction->delete();
        return redirect()->route($this->getRoutePrefix() . 'deductions.index')->with('success', 'Potongan berhasil dihapus.');
    }
}
