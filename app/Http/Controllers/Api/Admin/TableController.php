<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        return DiningTable::orderBy('id')->get();
    }

    public function store(Request $request)
    {
        return response()->json(DiningTable::create($request->validate(['name' => 'required|string|max:40'])), 201);
    }

    public function update(Request $request, DiningTable $table)
    {
        $table->update($request->validate(['name' => 'required|string|max:40']));

        return $table;
    }

    public function destroy(DiningTable $table)
    {
        $table->delete();

        return response()->noContent();
    }
}
