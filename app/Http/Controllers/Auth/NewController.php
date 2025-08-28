<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Domain\Application\Usecases\Auth\Usecase;
use Illuminate\Support\Facades\Auth;

class NewController extends Controller
{
    public function index()
    {
        $form_data = [
            'route' => route('user.login'),
            'method' => 'post',
            'title' => 'Login',
            'button' => 'Login'
        ]; 

        return viewPath('pages.auth.login', $form_data);
    }

    public function login(LoginRequest $request)
    {
        $fieldType = filter_var($request['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'login_id';
        $remember = isset($params['remember']) ? true : false;
        
        if (auth()->attempt(array($fieldType => $request['username'], 'password' => $request['password']), $remember)) 
        {

            if(auth()->user()->status == 'inactive') {
                session()->flush();
                Auth::logout();
                return jsonResponse('error', 'Your account is inactive! Please contact admin!');
            }
            if(auth()->user()->user_type=='register'){
                session()->flush();
                Auth::logout();
                return redirect()->route('home')->with('error', 'Please wait for approved!');
            }

            

            if(auth()->user()->user_type=='student')
            {
                return  redirect()->route('home')->with('success', 'Successfully Login');
                
            }
            return  redirect()->route('dashboard')->with('success', 'Successfully Login');

        }
        else{
            return redirect()->route('home')->with('error', 'User Name or Password Incorrect!');
        }
    }

    public function logout()
    {
        session()->flush();
        Auth::logout();
   
        return redirect()->route('home')->with('success', 'Successfully Logout');
        
    }

    public function viewAsSelected()
    {
        if ( 1 === auth()->user()->id ) {
            session(['technical_user_id' => auth()->user()->id, 'is_technical_user' => true ]);
        }

        if ( $user = \App\Models\User\User::where('user_type','!=','register')->find(request('viewAs')) ) {
            auth()->loginUsingId($user->id, true);
            return redirect()->back()->with('success', 'You are logged in as ' . $user->name);
        }

        return back()->with('error', 'No User Found!');
    }
}
