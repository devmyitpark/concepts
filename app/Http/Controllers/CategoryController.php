<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
class CategoryController extends Controller
{
    public function index()
    {
        $data = Category::select('id', 'name', 'rank', 'status')->get();
        return view('categories.index', compact('data'));
        // return view('categories.index', ['result'=>$data]);

    }
    function create()
    {
        return view('categories.create');
    }
    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'rank' => 'required']);
        if (Category::create($request->all())) {
            return redirect()->route('category.index')->with('success', 'Data successfully added!');
        } else {

            return redirect()->route('category.create')->with('error', 'Opps something went wrong');
        }


    }
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }
    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required']);

        $category = Category::findOrFail($id);
        $category->update($request->all());

        return redirect()->route('category.index');
    }
    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        return redirect()->route('category.index');
    }


}
