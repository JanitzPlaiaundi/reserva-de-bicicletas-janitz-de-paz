<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EdadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'edad' => 'required|integer|min:0',
        ]);

        $user = $request->user();
        $user->edad = $request->input('edad');
        $user->save();

        return redirect()->route('dashboard');
    }
}
