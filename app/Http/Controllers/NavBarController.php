<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NavBarController extends Controller
{
    public function academicsbasic() {
        return view('layouts.inner');
    }

    public function admissionenrollment() {
        return view('navbar-dropdown.admission.enrollment-procedure');
    }
}
