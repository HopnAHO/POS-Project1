<?php

namespace App\Http\Controllers;


use App\Models\category;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryController extends Controller
{
    // category list
    public function list() {
        $categories = category::orderBy('created_at','desc')->paginate(5);
        return view('admin.category.categoryList',compact('categories'));
    }

        // create
    public function createCategory(Request $request){
        $this->checkValidate($request);

        // this category came from Models
        category::create([
            'name'=>$request->categoryList,
            'created_up' => Carbon::now(),
            'updated_up' => Carbon::now(),

        ]);
        Alert::success('Success Title', 'Success Message');

        return back();

    }

    //delete process
    public function deleteCategory($id){
        category::find($id)->delete();

        Alert::success('Success delete', 'delete Message');

        return back();

    }

    //update page
    public function UpdatePage($id){
       $category=category::where('id',$id)->first();
        return view('admin.category.update',compact('category'));


    }
    //update process
    public function update($id,Request $request){
        $this->checkValidate($request);

        category::where('id',$id)->update([
            'name'=> $request->categoryList,
            'updated_at' => Carbon::now(),
        ]);
        Alert::success('Success update', 'Update Message');

        return to_route('category#list');

    }

    private function checkValidate($request){
        $request->validate([
            'categoryList'=> 'required'
        ],['categoryList.required' => 'Please fill category']);
        }

};
