<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.cms-builder.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        dd($request->all());

        // Validate the incoming data
        $request->validate([
            'page.name' => 'required|string|max:255',
            'section.name' => 'required|string|max:255',
            'section.order' => 'required|integer',
            'field.name' => 'required|string|max:255',
            'field.type' => 'required|string|in:input,image,textarea',
        ]);

        // Here, you can store the data in the database
        // For demonstration, we will just dump the data
        dd($request->all());

        // Example: Saving the page and sections to the database (uncomment this part if you have models):
        // $page = new Page;
        // $page->name = $request->input('page.name');
        // $page->save();

        // Example: Saving sections (similarly):
        // foreach ($request->input('sections') as $section) {
        //     $sectionModel = new Section;
        //     $sectionModel->name = $section['name'];
        //     $sectionModel->order = $section['order'];
        //     $sectionModel->page_id = $page->id;
        //     $sectionModel->save();
        // }

        return redirect()->route('pages.index')->with('success', 'Page added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
