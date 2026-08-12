<?php

namespace App\Http\Controllers;

use App\Http\Requests\PositionRequest;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index(Request $request)
    {
        $query = Position::with('department');
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        $positions = $query->paginate(10);
        $departments = Department::all();
        return view('positions.index', compact('positions', 'departments'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('positions.create', compact('departments'));
    }

    public function store(PositionRequest $request)
    {
        Position::create($request->validated());
        return redirect()->route($this->getRoutePrefix() . 'positions.index')->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function edit(Position $position)
    {
        $departments = Department::all();
        return view('positions.edit', compact('position', 'departments'));
    }

    public function update(PositionRequest $request, Position $position)
    {
        $position->update($request->validated());
        return redirect()->route($this->getRoutePrefix() . 'positions.index')->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroy(Position $position)
    {
        $position->delete();
        return redirect()->route($this->getRoutePrefix() . 'positions.index')->with('success', 'Jabatan berhasil dihapus.');
    }
}
