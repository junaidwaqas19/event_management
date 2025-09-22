<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    public function index(){
        
         return view('user.index')->with('users',User::orderBy('created_at','desc')->get());
          
    }
    public function addUser(Request $request){
                 
        $validator = \Validator::make($request->all(),[
            'username' => 'required',
            'email'    => 'required|unique:users,email',
            'password' => 'required',
            'status'   => 'required',
            
        ]);
         
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }else{
                        // insert invoice amount
              Auth::user()->create([
                            'name'      => $request->username,
                            'email'     => $request->email,
                            'password'  => Hash::Make($request->password),
                            'role'      => 'Manager',
                            'Status'    => $request->status,
                        ]);
        
                // return invoice amount
                return response()->json([
                    'success'=>' New User Added Successfully',                   
                ]);
            }        
             
               
        }
    public function editUser($id){

         $user= User::find($id);

        return response()->json([
            'name'      => $user->name,
            'email'     => $user->email,
            'password'  => $user->password,
            'status'    => $user->Status,
        ]);
    }
    public function update(Request $request, $id){
         
        $validator = \Validator::make($request->all(),[
            
            'username' => 'required',
            'email'    => 'required',
            'status'   => 'required',            
        ]);
         
        
        if ($validator->fails()) {

            return response()->json(['errors' => $validator->errors()->all()]);

        }else{
            
            $user = User::find($id);               
            
              $user->update([
                            'id'        =>  $request->id,
                            'name'      =>  $request->username,
                            'email'     =>  $request->email,
                            'password'  =>  isset($request->password)? Hash::Make($request->password): $user->password,
                            'role'      => 'Manager',
                            'Status'    =>  $request->status,
                        ]);
        
                // return invoice amount
                return response()->json([
                    'success'=>' User updated Successfully',                   
                ]);
            
        }        
        
    } 
    
    public function loginIn(Request $request){
       
        // create validation rule for inputs
         $credentials= $request->validate([
             'email'=> ['required','email'],
             'password'=>'required|min:5,max:25',
         ]);

         
         
         if(Auth::attempt($credentials) && Auth::user()->Status ==='Active'){
             //
               $request->session()->regenerate();

               return redirect()->intended('dashboard');
                             
                   

         }
         else{
            //session()->flash();
            return redirect('/')->with('Fails','The Emails or Password Cannot Match');
            
         }       

    }
    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
       
        
    }

    public function changePassword(Request $request,$id){
             
        $user = User::find($id);
        $user->password = Hash::make($request->newPassword);
        $user->save();
        return response()->json(['success'=>'Password change successfully!']);
    }
    

    
}

