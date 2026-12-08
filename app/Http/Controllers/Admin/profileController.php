<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class profileController extends Controller
{
    //direct password page
    public function changePasswordPage(){
        return view('admin.profile.password');
    }
    //change password process
    public function changePassword(Request $request){
        $this->checkPasswordValidate($request);

        $getOldpassword = auth()->user()->password; //get current password
        if(Hash::check($request->oldPassword,$getOldpassword)){ //check condation current password and oldPassword(from form)
            User::where('id',auth()->user()->id)->update([
                "password" => Hash::make($request->newPassword)
            ]);
            Alert::success('Success Message', 'Change password successful');

            return to_route('adminHome');

            //before redirect to login page, logout first process//
            // Auth::logout();

            // $request->session()->invalidate();
            // $request->session()->regenerateToken();

            // return redirect('/');
        }else{
             Alert::error('error Message', 'Change password unsuccessful, Old password is not match! Please try agin...');

            return back();
        }
    }

        //direct profile page
    public function profilePage(){
        return view('admin.profile.profile');
    }

    //direct editprofile page
    public function editProfilePage(){
        return view('admin.profile.editProfile');
    }

    //edit profile
    public function editProfile(Request $request){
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

        return to_route('profile#Page');
    }

    // to add new admin page
    public function addNewAdminPage(){
        return view('admin.profile.newAdmin');
    }
    //add new admin
    public function addNewAdmin(Request $request){
        $this->checkNewAdminValidate($request);

        $data = $this->updateNewAdmin($request);

        User::create($data);

        Alert::success('Success Message','Add new admin successful');

        return to_route('profile#Page');

    }

    // show admin list
    public function adminListPage(Request $request){

        // if(request('searchKey')){
        //    $admin = User::select('id','name','email','address','provider','role','created_at')
        //                 ->whereIn('role',['superadmin','admin'])
        //                 // ->orWhere('role','superadmin')
        //                 // ->orWhere('role','admin')
        //                 ->whereAny(['name','email','address','phone'],'like','%'.request('searchKey').'%')
        //                 ->paginate('5');
        // }else{
        //     $admin = User::select('id','name','email','address','provider','role','created_at')
        //                 ->orWhere('role','superadmin')
        //                 ->orWhere('role','admin')
        //                 ->paginate('5');
        // } or

        $admin = User::select('id','name','email','address','provider','role','created_at')
                        ->whereIn('role',['superadmin','admin'])
                        ->when(request('searchKey'),function($query){
                            $query->whereAny(['name','email','address','phone'],'like','%'.request('searchKey').'%');
                        })
                        ->paginate('5');
        return view('admin.profile.adminList',compact('admin'));
    }

    //delete admin from list
    public function deleteAdmin($id){
        User::where('id',$id)->delete();

        Alert::success('Success Message','delete admin successful');

        return back();
    }

    //direct user list page
    public function userListPage(Request $request){
        $users = User::select('id','name','address','email','phone','provider','created_at')
                    ->where('role','user')
                    ->when(request('searchKey'),function($query){
                        $query->whereAny(['name','address','email'],'like','%'.request('searchKey').'%');
                    })
                    ->paginate('5');
        return view('admin.profile.userList',compact('users'));
    }
    //delete user from list
    public function deleteUser($id){
        User::where('id',$id)->delete();

        Alert::success('Success Message','delete admin successful');

        return back();
    }


    //add new admin
    private function updateNewAdmin($request){
        return [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'provider'=> 'simple'
        ];
    }
    //new admin validate
    private function checkNewAdminValidate($request){
        $request->validate([
            'name'=> 'required|min:6|max:30',
            'email'=> 'required|unique:users,email',
            'password' => 'required|min:6|max:16',
            'confirmPassword' => 'required|same:password',
        ]);
    }

    //password validate
    private function checkPasswordValidate($request){
        $request->validate([
            'oldPassword' => 'required',
            'newPassword' => 'required|min:6|max:12',
            'confirmPassword' => 'required|same:newPassword|min:6|max:12',
        ]);
    }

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
}
