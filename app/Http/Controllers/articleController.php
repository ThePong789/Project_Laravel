<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Menu;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $rows = Article::all();
        return view('articles.index', compact('rows'));
    }

    public function create()
    {
        $menu = Menu::pluck('title', 'id');
        return view('articles.create', compact('menu'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|max:255',
            'menu_id' => 'required',
            'image'   => 'nullable|image|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if (!file_exists(public_path('article_images'))) {
                mkdir(public_path('article_images'), 0755, true);
            }
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('article_images'), $filename);
            $data['image'] = '/article_images/' . $filename;
        }

        if (isset($data['title']) && !empty($data['title'])) {
            $slug = strtolower(str_replace(' ', '-', $data['title']));
            if (Article::where('slug', $slug)->exists()) {
                $slug = $slug . '-' . time();
            }
            $data['slug'] = $slug;
        }

        Article::create($data);
        return redirect()->route('articles.index')->with('success', 'Article created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $row   = Article::findOrFail($id);
        $menus = Menu::pluck('title', 'id');
        return view('articles.edit', compact('row', 'menus'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([

            'title'   => 'required|unique:articles,title,'.$id,
            'menu_id' => 'required',
            'image'   => 'nullable|image|max:2048'
        ]);

        $row  = Article::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($row->image && file_exists(public_path($row->image))) {
                unlink(public_path($row->image));
            }
            if (!file_exists(public_path('article_images'))) {
                mkdir(public_path('article_images'), 0755, true);
            }
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('article_images'), $filename);
            $data['image'] = '/article_images/' . $filename;
        }

        if (isset($data['title']) && !empty($data['title'])) {
            $slug = strtolower(str_replace(' ', '-', $data['title']));
            if (Article::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $slug . '-' . time();
            }
            $data['slug'] = $slug;
        }
        $row->update($data);
        return redirect()->route('articles.index')->with('success', 'Article updated successfully.');
    }

    public function destroy(string $id)
    {
        $row = Article::findOrFail($id);

        // Fixed: was missing public_path()
        if ($row->image && file_exists(public_path($row->image))) {
            unlink(public_path($row->image));
        }

        $row->delete();
        return redirect()->route('articles.index')->with('success', 'Article deleted successfully.');
    }
}
