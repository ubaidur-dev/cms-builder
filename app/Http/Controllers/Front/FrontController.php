<?php

namespace App\Http\Controllers\Front;

use App\Helpers\CmsHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {

        $pageData = CmsHelper::getPageData('home-page');

        return view('front.test', compact('pageData'));
    }
    public function about()
    {
        return view('front.about');
    }
    public function contact()
    {
        return view('front.contact');
    }
    public function detail()
    {
        return view('front.detail');
    }
    public function howItWorks(){
        return view('front.how-it-works');
    }
    public function pricing(){
        return view('front.pricing');
    }
    public function vendors(){
        return view('front.vendors');
    }
}
