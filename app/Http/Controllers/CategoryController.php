<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category as CategoryModel;
use App\Models\Concert as ConcertModel;

class CategoryController extends Controller
{
    public function index(){
        $categories = CategoryModel::all();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(){
        return view('admin.categories.create');
    }

    public function process(Request $request){
        $request->validate([
            'category_name' => 'required|max:255|unique:categories,name'
        ]);

        CategoryModel::create([
            'name' => $request->category_name
        ]);

        return redirect('/admin/category')->with('success', __('messages.data_created'));
    }

    public function edit($id){
        $category = CategoryModel::findOrFail($id);

        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request){
        $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'category_name' => 'required|max:255|unique:categories,name,'.$request->category_id
        ]);

        CategoryModel::where('id',$request->category_id)
        ->update([
            'name' => $request->category_name
        ]);

        return redirect('/admin/category')->with('success', __('messages.data_updated'));
    }

    public function delete($id){
        if(ConcertModel::where('category_id',$id)->exists()){
            return redirect('/admin/category')->with('error', __('messages.data_in_use'));
        }

        CategoryModel::where('id',$id)->delete();

        return redirect('/admin/category')->with('success', __('messages.data_deleted'));
    }
}