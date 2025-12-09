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
        return view('front.index', compact('pageData'));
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

    public function detail()
    {
        return view('front.glamour-studio');
    }

    public function howItWorks()
    {
        $pageData = CmsHelper::getPageData('how-it-works');
        return view('front.how-it-works', compact('pageData'));
    }


    public function pricing()
    {
        $pageData = CmsHelper::getPageData('pricing');
        return view('front.pricing', compact('pageData')); 
    }

    public function vendors()
    {
        $pageData = CmsHelper::getPageData('vendor');
        $homePage = CmsHelper::getPageData('home-page');
        return view('front.vendors', compact('pageData', 'homePage'));
    }

    public function vendorListing()
    {
        $pageData = CmsHelper::getPageData('vendor-listing');
        return view('front.vendor-listing', compact('pageData'));
    }

    public function vendorSign()
    {
        return view('front.vendor-sign');
    }

}
