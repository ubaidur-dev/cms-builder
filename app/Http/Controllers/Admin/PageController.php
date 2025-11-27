<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageSectionField;
use App\Models\FieldData;
use App\Models\PageSectionItem;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pages = Page::withCount('sections')->latest()->paginate(10);
        return view('admin.cms-builder.index', compact('pages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cms-builder.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $page = Page::create([
            'name' => $request->input('page.name'),
            'slug' => \Str::slug($request->input('page.name')),
        ]);

        foreach ($request->input('section', []) as $sectionKey => $sectionData) {
            $sectionInfo = $sectionData['data'] ?? [];
            $fieldsGroup = $sectionData['fields'] ?? [];

            $isListable = isset($sectionInfo['is_listable']) && $sectionInfo['is_listable'] == 1;

            $pageSection = PageSection::create([
                'page_id' => $page->id,
                'section_name' => $sectionInfo['name'] ?? $sectionKey,
                'order' => $sectionInfo['order'] ?? 0,
                'section_type' => $sectionInfo['section_type'] ?? '',
                'is_listable' => $isListable,
            ]);

            $fieldNames = $fieldsGroup['field_name'] ?? [];
            $fieldTypes = $fieldsGroup['field_type'] ?? [];
            $fieldValues = $fieldsGroup['value'] ?? [];
            $fieldMultiples = $fieldsGroup['is_multiple'] ?? [];

            $defaultItem = null;
            if ($isListable) {
                $defaultItem = PageSectionItem::create([
                    'page_section_id' => $pageSection->id,
                    'order' => 1,
                ]);
            }

            foreach ($fieldNames as $index => $fieldName) {
                if (empty($fieldName)) continue;

                $pageSectionField = PageSectionField::create([
                    'page_section_id' => $pageSection->id,
                    'field_name' => $fieldName,
                    'field_type' => $fieldTypes[$index] ?? 'input',
                    'is_multiple' => ($fieldMultiples[$index] ?? 'off') === 'on',
                    'default_value' => $fieldValues[$index] ?? null,
                ]);

                FieldData::create([
                    'page_section_field_id' => $pageSectionField->id,
                    'value' => $fieldValues[$index] ?? '',
                ]);
            }

        }

        return redirect()->route('admin.cms-builder.pages.index')->with('success', 'Page and its sections added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $page = Page::with(['sections.fields.fieldData'])->findOrFail($id);
        return view('admin.cms-builder.show', compact('page'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $page = Page::with([
            'sections' => function ($q) {
                $q->orderBy('order', 'asc');
            },
            'sections.fields.fieldData'
        ])->findOrFail($id);
        return view('admin.cms-builder.edit', compact('page'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($request->all());
        $page = Page::findOrFail($id);

        $page->update([
            'name' => $request->input('page.name'),
            'slug' => \Str::slug($request->input('page.name')),
        ]);

        $page->sections()->delete();

        foreach ($request->input('section', []) as $sectionKey => $sectionData) {
            $sectionInfo = $sectionData['data'] ?? [];
            $fieldsGroup = $sectionData['fields'] ?? [];

            $isListable = isset($sectionInfo['is_listable']) && $sectionInfo['is_listable'] == 1;

            $pageSection = PageSection::create([
                'page_id' => $page->id,
                'section_name' => $sectionInfo['name'] ?? $sectionKey,
                'order' => $sectionInfo['order'] ?? 0,
                'section_type' => $sectionInfo['section_type'] ?? '',
                'is_listable' => $isListable,
            ]);

            foreach ($fieldsGroup as $fieldIndex => $fieldData) {
                if (empty($fieldData['field_name'])) continue;

                $fieldValue = $fieldData['value'] ?? '';

                if ($fieldData['field_type'] === 'image' && $request->hasFile("section.{$sectionKey}.fields.{$fieldIndex}.value")) {
                    $file = $request->file("section.{$sectionKey}.fields.{$fieldIndex}.value");
                    $fieldValue = $file->store('page-images', 'public');
                } elseif ($fieldData['field_type'] === 'image' && empty($fieldValue)) {
                    $fieldValue = $fieldData['current_value'] ?? '';
                }

                $pageSectionField = PageSectionField::create([
                    'page_section_id' => $pageSection->id,
                    'field_name' => $fieldData['field_name'],
                    'field_type' => $fieldData['field_type'] ?? 'input',
                    // 'is_multiple' => ($fieldData['is_multiple'] ?? 'off') === 'on',
                    'is_multiple' => isset($fieldData['is_multiple']) ? 1 : 0,
                    'default_value' => null,
                ]);

                FieldData::create([
                    'page_section_field_id' => $pageSectionField->id,
                    'value' => $fieldValue,
                ]);
            }
        }

        return redirect()->route('admin.cms-builder.pages.index')->with('success', 'Page updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $page = Page::findOrFail($id);
        $page->delete();

        return redirect()->route('admin.cms-builder.pages.index')->with('success', 'Page deleted successfully!');
    }
}
