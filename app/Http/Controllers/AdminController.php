<?php

namespace App\Http\Controllers;

use Dflydev\DotAccessData\Data;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Date;
use Symfony\Component\HttpKernel\Attribute\WithHttpStatus;

class AdminController extends Controller
{
    public function dashboard()
    {
        $title = "Admin Dashboard";
        $message = "You are inside Dashboard";
        $date = date('h:i:s', time());
        // 1)
        return view('admin.dashboard', compact('title', 'message', 'date'));
        // 2)
        // return view(
        //     'admin.dashboard',
        //     [
        //         'title' => $title,
        //         'message' => $message,
        //         'date' => $date
        //     ]
        // );
        //     3)
        //      return view('admin.dashboard')
        //      ->with('title', $title)
        //      ->with('message', $message)
        //      ->with('date', $date);
    }

    public function create()
    {
        $title = "Contact Us";
        return view('contact', compact('title'));
    }

    public function store(Request $request)
    {
        return $request->all();
    }
}
