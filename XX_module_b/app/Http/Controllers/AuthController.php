<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
    public function login(Request $request){
        if($request->passphrase === 'admin'){
            
            session(['is_admin' => true]);

            return redirect('/XX_module_b/products');
        }
        
        return redirect('/XX_module_b/login')
            ->withInput()
            ->withErrors(['passphrase' => 'Invalid passphrase']);
    }
}
