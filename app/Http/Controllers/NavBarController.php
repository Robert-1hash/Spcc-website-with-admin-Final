<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NavBarController extends Controller
{

    //ACADEMICS

    public function academicPreschool() {
        return view('navbar-dropdown.academics.preschool');
    }

    public function academicElementary() {
        return view('navbar-dropdown.academics.elementary');
    }

    public function academicHighschool(){
        return view('navbar-dropdown.academics.highschool');
    }

    public function academicICT(){
        return view('navbar-dropdown.academics.seniorhigh.ict');
    }
    public function academicABM(){
        return view('navbar-dropdown.academics.seniorhigh.abm');
    }
    public function academicHUMSS(){
        return view('navbar-dropdown.academics.seniorhigh.humss');
    }
    public function academicGAS(){
        return view('navbar-dropdown.academics.seniorhigh.gas');
    }
    public function academicHE(){
        return view('navbar-dropdown.academics.seniorhigh.he');
    }
    public function academicSTEM(){
        return view('navbar-dropdown.academics.seniorhigh.stem');
    }

    public function academicBSIT(){
        return view ('navbar-dropdown.academics.college.bsit');
    }

    public function academicBSHM(){
        return view ('navbar-dropdown.academics.college.bshm');
    }

    public function academicBSBA(){
        return view ('navbar-dropdown.academics.college.bsba');
    }

    public function academicBSTM(){
        return view ('navbar-dropdown.academics.college.bstm');
    }



    //ADMISSION
    public function admissionenrollment() {
        return view('navbar-dropdown.admission.enrollment-procedure');
    }

    public function admissionrequirements(){
        return view('navbar-dropdown.admission.requirements');
    }




    //ABOUT
        public function abouthistory(){
        return view('navbar-dropdown.about.history');
    }

        public function aboutmvp(){
        return view('navbar-dropdown.about.mvp');
    }

        public function aboutspcchymn(){
        return view('navbar-dropdown.about.spcchymn');
    }

    //     public function aboutadministrator(){
    //     return view('navbar-dropdown.about.administrator');
    // }


    //CONTACT

        public function contactSPCC(){
        return view('navbar-dropdown.contact.contactspcc');
    }
        public function contactINQUIRIES(){
        return view('navbar-dropdown.contact.inquiries');
    }


    //Campus Life
        public function campusCalendar(){
        return view('navbar-dropdown.campuslife.campuscalendar');
    }
    
    public function campusOrg(){
        return view('navbar-dropdown.campuslife.studentorg');
    }


    //orginfo
        public function infoitsa(){
        return view('navbar-dropdown.campuslife.studentorginfo.orginfo');
    }
}
