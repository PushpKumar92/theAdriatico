<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

 use App\Models\Page;
use Illuminate\Http\Request;


class PageController extends Controller
{
    
public function showPage($slug)
{
    $page = Page::where('slug', $slug)->firstOrFail();

    return view('frontend.page', compact('page'));
}
    
    public function index()
    {
        $pages = Page::all();
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }


public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'identifier' => 'required',
        'template' => 'required',
        // remove slug validation because we generate it
    ]);

    // Auto-generate slug from title
    $slug = Str::slug($request->title);

    // Ensure slug is unique
    $count = Page::where('slug', 'LIKE', "{$slug}%")->count();
    if ($count > 0) {
        $slug .= '-' . ($count + 1);
    }

    Page::create([
        'title'             => $request->title,
        'identifier'        => $request->identifier,
        'template'          => $request->template,
        'slug'              => $slug,
        'meta_title'        => $request->meta_title,
        'meta_description'  => $request->meta_description,
        'meta_keywords'     => $request->meta_keywords,
        'meta_tag'         => $request->meta_tag,
    ]);

    return redirect()->route('pages.index')->with('success', 'Page created successfully.');
}


    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }


public function update(Request $request, Page $page)
{
    $request->validate([
        'title'       => 'required|string|max:255',
        'identifier'  => 'required',
        'template'    => 'required',
        // slug is optional because we auto-generate if empty
        'slug'        => 'nullable|string|max:255|unique:pages,slug,' . $page->id,
    ]);

    // Auto-generate slug if empty
    $slug = $request->slug ?: Str::slug($request->title);

    // Ensure slug is unique
    $originalSlug = $slug;
    $count = 1;

    while (Page::where('slug', $slug)->where('id', '!=', $page->id)->exists()) {
        $slug = $originalSlug . '-' . $count++;
    }

    $page->update([
        'title'             => $request->title,
        'identifier'        => $request->identifier,
        'template'          => $request->template,
        'slug'              => $slug,
        'meta_title'        => $request->meta_title,
        'meta_description'  => $request->meta_description,
        'meta_keywords'     => $request->meta_keywords,
        'meta_tag'         => $request->meta_tag,
    ]);

    return redirect()->route('pages.index')->with('success', 'Page updated successfully.');
}

public function destroy($id)
{
    $page = Page::findOrFail($id);
    $page->delete();

    return redirect()->back()->with('success', 'Page deleted successfully.');
}

}