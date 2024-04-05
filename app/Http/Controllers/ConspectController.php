<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Conspect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConspectController extends Controller
{
    public function index(Request $request)
    {
        $search_title = $request->input('search_title');
        $search_content = $request->input('search_content');
        $category_id = $request->input('category_id');

        $page = $validated['page'] ?? 1;
        $limit = $validated['limit'] ?? 12;
        $offset = $limit * ($page - 1);

        $user = auth()->user();

        $conspects = Conspect::query()
        ->where('user_id', $user->id)
        ->latest('created_at')
        ->with('category');

        // Применяем фильтры
        if ($search_title) {
            $conspects->where('title', 'like', '%' . $search_title . '%');
        }
        if ($search_content) {
            $conspects->where('content', 'like', '%' . $search_content . '%');
        }
        if ($category_id) {
            $conspects->where('category_id', $category_id);
        }

        // Получаем пагинированную коллекцию
        $conspects = $conspects->paginate($limit);

        return view('user.conspect.index', compact('conspects'));
    }

    public function create()
    {
        $user = auth()->user();
        /* $categories = Category::query()
        ->where('user_id', $user->id); */
        $categories = $user->categories;
        //dd($categories);

        return view('user.conspect.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = validate($request->all(), [
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'published_at' => ['nullable', 'string', 'date'],
            'category_id' => ['required', 'integer'],
        ]);
    
        $user = auth()->user();
        
        $conspect = Conspect::create([
            'user_id' => $user->id,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'category_id'=> $validated['category_id'],
            'published_at' => $validated['published_at'] ?? null,
        ]);
    
        if ($conspect) {
            alert(__('It is saved!'));
            return redirect()->route('user.conspects');
        } else {
            alert(__('Failed to save.'));
            return redirect()->back()->withInput();
        }
    }
    

    public function show(Conspect $conspect)
    {
        return view('user.conspect.show', compact('conspect'));
    }

    public function edit(Conspect $conspect)
    {
        $user = auth()->user();
        $categories = $user->categories;
        return view('user.conspect.edit', compact('conspect', 'categories'));
    }

    public function update(Request $request, $conspect)
    {
        $validated = validate($request->all(), [
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'category_id' => ['required', 'integer'],
        ]);

        $conspect = Conspect::findOrFail($conspect);

        $conspect->title = $validated['title'];
        $conspect->content = $validated['content'];
        $conspect->category_id = $validated['category_id'];
        $conspect->save();

        alert(__('It is saved!'));
        return redirect()->back();
    }

    public function delete(Conspect $conspect)
    {
        $conspect->delete();
        alert(__('Conspect') . ' "' . $conspect->title . '" ' . __('deleted!'));
        return redirect()->route('user.conspects');
    }
}
