<?php

namespace App\Http\Controllers\Front;

use App\Helpers\CmsHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
{
    $pageData = CmsHelper::getPageData('home');
    return view('front.index', compact('pageData'));
}

    public function about()
    {
        $pageData = CmsHelper::getPageData('about-us');
        $homePage = CmsHelper::getPageData('home');
        return view('front.about', compact('pageData', 'homePage'));
    }

    public function contact()
    {
        $pageData = CmsHelper::getPageData('contact-us');
        $homePage = CmsHelper::getPageData('home');
        return view('front.contact', compact('pageData', 'homePage'));
    }

    public function antistatic()
    {
    return view('front.antistatic');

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
    $pageData = CmsHelper::getPageData('product');
    return view('front.product', compact('pageData'));
    }
        
}
    