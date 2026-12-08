<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\category;
use App\Models\product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    //redirect to home page
    public function userhome($id = "default") {
        $category =category::get();
        $product = product::select('products.id','products.name','products.price','products.photo','products.description','products.category_id','categories.name as category_name')
                    ->leftJoin('categories','products.category_id','categories.id')
                    ->when(request('searchKey') , function($query){ //search by name
                        $query->where('products.name','like','%'.request('searchKey').'%');
                    })
                    ->when(request('sortBy') , function($query){ //Sort by
                        $createArray = explode(",",request('sortBy'));
                        $getname = 'products.'.$createArray[0]; // name, price, created at
                        $getsortBy = $createArray[1]; // asc, desc
                        $query= $query->orderBy($getname,$getsortBy);
                    })
                    ->when($id != 'default' && $id != 'allpro',function($query) use($id){ //search by category
                        $query->where('products.category_id', $id);
                     })
                    ->when(request('minPrice')!=null && request('maxPrice') !=null , function($query){ // min = ထည့်တယ် , max = ထည့်တယ်
                        $query = $query->whereBetween('products.price',[request('minPrice'), request('maxPrice')]);
                    } )
                    ->when(request('minPrice')!=null && request('maxPrice') ==null , function($query){ // min = ထည့်တယ် , max = မထည့်
                        $query->where('products.price','>=',request('minPrice'));
                    } )
                    ->when(request('minPrice')==null && request('maxPrice') !=null , function($query){ // min = မထည့် , max = ထည့်တယ်
                        $query->where('products.price','<=',request('maxPrice'));
                    } )

                    // ->orderBy('products.created_at','desc')
                    ->paginate('8');
        return view('user.home.list',compact('category','product'));

    }

    //profile page
    public function userProfilePage(){
        return view('user.profile.profilePage');
    }

    //edit profile page
    public function profileEditPage(){

        return view('user.profile.editProfile');
    }

    //edit profile
    public function profileEditProcess(Request $request){
        $this->checkprofile($request);
        $data = $this->updateProfile($request);

        //store new image
        if($request->hasfile('image')){
            //delete image at public_path
            if(Auth::user()->profile != null){
                if(file_exists(public_path('profile/'.Auth::user()->profile))){
                    unlink(public_path('profile/'.Auth::user()->profile));
                };
            };
            $img = uniqid().$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path().'/profile/',$img);
            $data['profile']=$img;
        }else{
            $data['profile']=Auth::user()->profile;
        };

        User::where('id',auth()->user()->id)->update($data);

        Alert::success('Success Message','Edit profile successful');

        return to_route('userProfile#Page');
    }

    //password
    public function passwordPage(){
        return view('user.profile.password');
    }

    //change password
    public function passwordProcess(Request $request){
        $this->checkPasswordValidate($request);

        $getOldpassword = auth()->user()->password; //get current password
        if(Hash::check($request->oldPassword,$getOldpassword)){ //check condation current password and oldPassword(from form)
            User::where('id',auth()->user()->id)->update([
                "password" => Hash::make($request->newPassword)
            ]);
            Alert::success('Success Message', 'Change password successful');

            return to_route('userProfile#Page');

        }else{
             Alert::error('error Message', 'Change password unsuccessful, Old password is not match! Please try agin...');

            return back();}
    }

    //profile
    private function checkprofile($request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|unique:users,email,'.Auth::user()->id,
            'phone'=>'required',
            'address'=>'required',
            'image'=>'mimes:png,jpg,jpeg,svg|file'
        ]);
    }

    //update profile
    private function updateProfile($request){
        return [
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'address'=>$request->address,
        ];
    }
    //password validate
    private function checkPasswordValidate($request){
        $request->validate([
            'oldPassword' => 'required',
            'newPassword' => 'required|min:6|max:12',
            'confirmPassword' => 'required|same:newPassword|min:6|max:12',
        ]);
    }
}
