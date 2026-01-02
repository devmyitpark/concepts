<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotels; // Using the plural model name as requested
use App\Models\Items;  // Ensure this is also imported

class HotelController extends Controller
{

    public function index()
    {
        // Fetch all hotels and their items in just 2 queries
        $hotels = Hotels::with('items')->get();

        // $hotels = Hotels::select('*')->with([
        //     'items' => function ($q) {
        //         $q->select('id', 'name', 'hotel_id');
        //     }
        // ])->get()->toArray();

        // dd($hotels);

        return view('hotels.index', compact('hotels'));
    }


    public function create()
    {

        return view('hotels.create');
    }


    public function store(Request $request)
    {

        $hotel = Hotels::create($request->only('name', 'total_table', 'description', 'address'));
        //IF ITEM LINK HOTELID

        if ($request->has('items')) {
            foreach ($request->items as $itemData) {

                $hotel->items()->create($itemData);
            }
        }
        return redirect()->route('hotels.index');
    }


    public function edit(string $id)
    {

        $hotel = Hotels::with('items')->findOrFail($id);
        return view('hotels.edit', compact('hotel'));
    }


    public function update(Request $request, $id)
    {
        $hotel = Hotels::findOrFail($id);


        $hotel->update($request->only('name', 'total_table', 'description', 'address'));


        $hotel->items()->delete();

        if ($request->has('items')) {
            foreach ($request->items as $itemData) {
                $hotel->items()->create($itemData);
            }
        }
        return redirect()->route('hotels.index')->with('success', 'Hotel updated successfully!');
    }


    public function destroy(string $id)
    {
        $hotel = Hotels::findOrFail($id);


        $hotel->delete();

        return redirect()->route('hotels.index')->with('success', 'Hotel deleted!');
    }
}
