<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function dashboard()
    {
        $registration = Auth::user()->registration;

        if ($registration) {
            $registration->load('documents');
        }

        return view('student.dashboard', compact('registration'));
    }
}
