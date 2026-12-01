<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WishlistController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $wishlists = $request->user()
            ->wishlists()
            ->withCount('items')
            ->latest()
            ->get();

        return response()->json(['wishlists' => $wishlists]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'is_public' => ['sometimes', 'boolean'],
        ]);

        $isPublic = $validated['is_public'] ?? false;

        $wishlist = $request->user()->wishlists()->create([
            'name' => $validated['name'],
            'is_public' => $isPublic,
            'share_token' => $isPublic ? Str::random(64) : null,
        ]);

        return response()->json(['wishlist' => $wishlist->load('items')], 201);
    }

    public function show(Request $request, Wishlist $wishlist): JsonResponse
    {
        $request->user()->can('view', $wishlist)
            ? null
            : abort(403);

        return response()->json([
            'wishlist' => $wishlist->load(['items' => fn ($query) => $query->latest()]),
        ]);
    }

    public function update(Request $request, Wishlist $wishlist): JsonResponse
    {
        $request->user()->can('update', $wishlist)
            ? null
            : abort(403);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'is_public' => ['sometimes', 'boolean'],
        ]);

        if (array_key_exists('is_public', $validated)) {
            if ($validated['is_public'] && ! $wishlist->share_token) {
                $validated['share_token'] = Str::random(64);
            }

            if (! $validated['is_public']) {
                $validated['share_token'] = null;
            }
        }

        $wishlist->update($validated);

        return response()->json([
            'wishlist' => $wishlist->fresh()->load('items'),
        ]);
    }

    public function destroy(Request $request, Wishlist $wishlist): JsonResponse
    {
        $request->user()->can('delete', $wishlist)
            ? null
            : abort(403);

        $wishlist->delete();

        return response()->json(['message' => 'Wishlist deleted']);
    }

    public function publicByToken(string $shareToken): JsonResponse
    {
        $wishlist = Wishlist::query()
            ->where('share_token', $shareToken)
            ->where('is_public', true)
            ->with('items')
            ->firstOrFail();

        return response()->json(['wishlist' => $wishlist]);
    }
}
