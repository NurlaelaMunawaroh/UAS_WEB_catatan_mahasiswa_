<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class ProfileApiController extends Controller
{
    public function index()
    {
        return response()->json(
            auth()->user()
        );
    }
}