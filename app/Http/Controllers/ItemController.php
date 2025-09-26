<?php

namespace App\Http\Controllers;

use App\Models\Item; // Asegúrate de importar tu modelo Item
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Item::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $item = Item::create($request->all());
        return response()->json($item, 201); // 201 Created
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $item->update($request->all());
        return response()->json($item, 200); // 200 OK
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item = null)
    {
        if (!$item) {
            return response()->json(['message' => 'Item no encontrado'], 404);
        }
        $item->delete();
        return response()->json(null, 204); // 204 No Content
    }
}