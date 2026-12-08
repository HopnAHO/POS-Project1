<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\product;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    //direct add product page
    public function addProductpage(){
        $categories = category::get();
        return view('admin.product.addProduct',compact('categories'));
    }

    //add product
    public function addProduct(Request $request){
        $this->checkValidationProduct($request,'create');
        $product = $this->getProductData($request);

        if($request->hasfile('image')){
            $fileName = uniqid().$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path().'/product/',$fileName);
            $product['photo'] = $fileName;
        }

        product::create($product);
        Alert::success('Success Message','Add products successful');
        return to_route('product#List#Page');


    }

    // direct product list page
    public function productListPage($amt = 'default'){
        $productList = product::select('categories.name as category_name','products.id','products.name','products.price','products.stock','products.category_id','products.photo','products.created_at')
                                ->leftJoin('categories','products.category_id','categories.id')
                                ->when(request('searchKey'),function($query){
                                    $query -> whereAny(['categories.name','products.name'],'like','%'.request('searchKey').'%');});

        if($amt != 'default'){
            $productList = $productList->where('stock',"<=",3);
        }

        $productList = $productList->orderBy('products.created_at','desc')->paginate('5');
        return view('admin.product.productList',compact('productList'));


    }

    //delete product
    public function deleteProduct($id){

        //   if(Auth::user()->profile != null){
        //     if(file_exists(public_path('profile/'.Auth::user()->profile))){
        //         unlink(public_path('profile/'.Auth::user()->profile));
        //     };
        // };
        $product = product::where('id',$id)->first();
        if($product->photo != null){
            if(file_exists('product/'.$product->photo)){
                unlink('product/'.$product->photo);
            };
        };
        $product->delete();
        return back();

    }

    //show product detail
    public function productDetail($id){
        $product = product::where('id',$id)->first();
        return view('admin.product.productDetail',compact('product'));
    }

    //update page
    public function productUpdatePage($id){
        $categories = category::get();
        $product = product::where('id',$id)->first();
        return view('admin.product.updateProduct',compact('product','categories'));
    }

    //update product
    public function productUpdate(Request $request){
        $this->checkValidationProduct($request,'update');
        $product = $this->getProductData($request);

        if($request->hasFile('image')){
            if(file_exists(public_path('product/'.$request->oldPhoto))){
                unlink(public_path('product/'.$request->oldPhoto));
            };
            $imgfile= uniqid().$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path().'/product/',$imgfile);
            $product['photo'] = $imgfile;
        }else{
            $product['photo'] = $request->oldPhoto;
        }

        product::where('id',$request->oldId)->update($product);

        Alert::success('Success Message','update products successful');
        return to_route('product#List#Page');

    }


    //product validation
    private function checkValidationProduct($request,$action){
        $rules = [
            'name'=>'required|unique:products,name,' . $request->oldId,
            'categoryId'=>'required',
            'price'=>'required|numeric|min:3',
            'stock'=>'required|max:999',
            'description'=>'required',
        ];

        $rules['image'] = $action == 'update' ? 'mimes:png,jpg,jpeg,webp,svg|file' : 'required|mimes:png,jpg,jpeg,webp,svg|file';
        $message = [];
        $request->validate($rules,$message);
    }



    //set product data
    private function getProductData($request){
        return [
            'name'=>$request->name,
            'price'=>$request->price,
            'stock'=>$request->stock,
            'description'=>$request->description,
            'category_id'=>$request->categoryId
        ];
    }
}
