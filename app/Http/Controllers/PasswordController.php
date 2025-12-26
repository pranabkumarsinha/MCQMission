<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class PasswordController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.password.password');
        
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password'    => 'required',
            'retype_password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)
                ->withInput();
        }

        $password = $request->password;
        $retype_password = $request->retype_password;

        if ($password == $retype_password) {
            $user = User::where('name', 'Admin')->first();

            $user->password = bcrypt($password);
            $user->save();
            
            session()->flash('success', 'Password updated successfully.');
            return redirect()->route('password.index')
                ->with('success', 'Password updated successfully.');
        }
        else
        {
            session()->flash('error', 'Password and Retype Password are not same.');
            return redirect()->route('password.index')
            ->with('error', 'Password and Retype Password are not same.');
        }
    }    
}
