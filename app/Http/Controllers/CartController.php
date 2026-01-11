<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kuce;
use App\Models\CartItem;
use Illuminate\Support\Collection;

class CartController extends Controller
{
    // Show cart page
public function index()
{
    $isGuest = !auth()->check();

    if ($isGuest) {
        $cartItems = collect([]); // prazna Collection
        $total = 0;
    } else {
        $userId = auth()->id();
        $cartItems = CartItem::where('user_id', $userId)
            ->with('kuce')
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->kuce->price * $item->quantity;
        });
    }

    return view('cart.index', compact('cartItems', 'total', 'isGuest'));
}


    // Add dog to cart (supports AJAX)
    public function add(Request $request, $kuceId)
    {
        $kuce = Kuce::find($kuceId);

        // Only save to database for authenticated users
        if (auth()->check()) {
            $userId = auth()->id();
            $item = CartItem::where('user_id', $userId)
                ->where('kuce_id', $kuceId)
                ->first();

            if ($item) {
                $item->quantity += 1;
                $item->save();
            } else {
                CartItem::create([
                    'user_id' => $userId,
                    'kuce_id' => $kuceId,
                    'quantity' => 1
                ]);
            }
        }
        // For guests, it will be handled by JavaScript in localStorage

        // If AJAX request, return JSON
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'isGuest' => !auth()->check(),
                'dog' => [
                    'name' => $kuce->name,
                    'image' => $kuce->image,
                    'price' => $kuce->price,
                ],
            ]);
        }

        // Otherwise, fallback for normal request
        return back()->with('cart_success', [
            'name' => $kuce->name,
            'image' => $kuce->image
        ]);
    }

    // Remove item from cart
    public function remove($id)
    {
        // Only authenticated users can remove from database
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $userId = auth()->id();
        $item = CartItem::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        $item->delete();

        // recalculating total
        $cartItems = CartItem::where('user_id', $userId)->with('kuce')->get();

        $total = $cartItems->sum(function ($i) {
            return $i->kuce->price * $i->quantity;
        });

        return response()->json([
            'success' => true,
            'total' => $total
        ]);
    }

    public function update(Request $request, $id)
    {
        // Only authenticated users can update database cart
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $userId = auth()->id();
        $item = CartItem::where('id', $id)
            ->where('user_id', $userId)
            ->with('kuce')
            ->firstOrFail();

        $quantity = max(1, (int) $request->quantity);

        $item->quantity = $quantity;
        $item->save();

        // Recalculate total
        $cartItems = CartItem::where('user_id', $userId)->with('kuce')->get();

        $total = $cartItems->sum(function ($i) {
            return $i->kuce->price * $i->quantity;
        });

        return response()->json([
            'success' => true,
            'subtotal' => $item->kuce->price * $item->quantity,
            'total' => $total
        ]);
    }



}
