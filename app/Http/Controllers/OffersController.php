<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offer;
use App\Models\Product;

class OffersController extends Controller
{
    public function index()
    {
        $offers = Offer::with('product')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.offers.index', compact('offers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'discount_type' => 'required|string',
            'discount_value' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        Offer::where('product_id', $request->input('product_id'))->update(['is_active' => false]);

        Offer::create([
            'product_id' => $request->input('product_id'),
            'discount_type' => $request->input('discount_type'),
            'discount_value' => $request->input('discount_value'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'is_active' => true,
        ]);

        return back()->with('success', 'تم إضافة العرض.');
    }

    public function update(Request $request, $id)
    {
        $offer = Offer::findOrFail($id);

        $request->validate([
            'discount_type' => 'required|string',
            'discount_value' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'is_active' => 'sometimes|boolean',
        ]);

        $offer->update($request->only(['discount_type','discount_value','start_date','end_date','is_active']));

        return back()->with('success', 'تم تحديث العرض.');
    }

    public function deactivate($id)
    {
        $offer = Offer::findOrFail($id);
        $offer->is_active = false;
        $offer->save();

        return back()->with('success', 'تم إيقاف العرض.');
    }
}
