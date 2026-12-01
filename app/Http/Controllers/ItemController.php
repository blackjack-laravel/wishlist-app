<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function store(Request $request, Wishlist $wishlist): JsonResponse
    {
        $request->user()->can('update', $wishlist)
            ? null
            : abort(403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'link' => ['nullable', 'url:http,https', 'max:2048'],
        ]);

        $item = $wishlist->items()->create($validated);

        return response()->json(['item' => $item], 201);
    }

    public function update(
        Request $request,
        Wishlist $wishlist,
        Item $item,
    ): JsonResponse {
        $request->user()->can('update', $wishlist)
            ? null
            : abort(403);

        abort_unless($item->wishlist_id === $wishlist->id, 404);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'price' => [
                'sometimes',
                'required',
                'decimal:0,2',
                'min:0',
                'max:99999999.99',
            ],
            'link' => ['sometimes', 'nullable', 'url:http,https', 'max:2048'],
        ]);

        $item->update($validated);

        return response()->json(['item' => $item->fresh()]);
    }

    public function destroy(
        Request $request,
        Wishlist $wishlist,
        Item $item,
    ): JsonResponse {
        $request->user()->can('update', $wishlist)
            ? null
            : abort(403);

        abort_unless($item->wishlist_id === $wishlist->id, 404);

        $item->delete();

        return response()->json(['message' => 'Item deleted']);
    }
}
