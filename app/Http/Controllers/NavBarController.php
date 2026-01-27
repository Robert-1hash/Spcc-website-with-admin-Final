<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NavBarController extends Controller
{
    public function academicsbasic() {
        return view('navbar-dropdown.academics.basiceducation');
    }

    public function admissionenrollment() {
        return view('navbar-dropdown.admission.enrollment-procedure');
    }

    public function admissionrequirements(){
        return view('navbar-dropdown.admission.requirements');
    }

        public function abouthistory(){
        return view('navbar-dropdown.about.history');
    }

        public function aboutmvp(){
        return view('navbar-dropdown.about.mvp');
    }

        public function aboutspcchymn(){
        return view('navbar-dropdown.about.spcchymn');
    }
}
