<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session as FacadesSession;
use App\Models\Item;
use Symfony\Component\HttpFoundation\Session\Session;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $tableNumber = $request->query('meja');

        if ($tableNumber) {
            FacadesSession::put('tableNumber', $tableNumber);
        }

        $Items = Item::where('is_active', 1)->orderBy('name', 'asc')->get();

        return view('customer.menu', compact('Items', 'tableNumber'));
    }

    public function cart()
    {
        $cart = FacadesSession::get('cart');
        return view('customer.cart', compact('cart'));
    }

    public function addToCart(Request $request)
    {
        $menuId = $request->input('id');
        $menu = Item::find($menuId);

        if (!$menu) {
            return response()->json([
                'status' => 'error',
                'message' => 'Menu tidak ditemukan'
            ]);
        }
        $cart = FacadesSession::get('cart');

        if(isset($cart[$menuId])){
            $cart[$menuId]['qty'] += 1;
        } else {
            $cart[$menuId] = [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'image' => $menu->img,
                'qty' => 1
            ];
        }

        FacadesSession::put('cart', $cart);

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil ditambahkan ke keranjang',
            'cart' => $cart
        ]);
    }
}
