<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class usercontroler extends Controller
{
    function adduser(Request $request)
    {
        $user = User::create([
            'name' => 'test',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);
        return $user;
    }    //
}
