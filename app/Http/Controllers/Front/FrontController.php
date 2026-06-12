<?php

namespace App\Http\Controllers\Front;

use App\Helpers\CmsHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $homePageData = CmsHelper::getPageData('home');
        return view('front.index', compact('homePageData'));
    }

    public function about()
    {
        $pageData = CmsHelper::getPageData('about');
        $homePage = CmsHelper::getPageData('home-page');
        return view('front.about', compact('pageData', 'homePage'));
    }

    public function contact()
    {
        $pageData = CmsHelper::getPageData('contact');
        $homePage = CmsHelper::getPageData('home-page');
        return view('front.contact', compact('pageData', 'homePage'));
    }

    public function antistatic()
    {
        return view('front.anti-static');
    }

     public function cart()
    {
        return view('front.cart');
    }

    public function categories()
    {
        return view('front.categories');
    }

    public function product()
    {
        return view('front.product');
    }

    

  



}
