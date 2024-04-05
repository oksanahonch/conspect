<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;


class TagController extends Controller
{
    public function index()
    {

        $tags = Tag::query()->get();
        
        return view('user.tag.index', compact('tags'));
    }

    public function create()
    {
        return view('user.tag.create');
    }

    
    public function store(Request $request)
    {
        $validated = validate($request->all(), [
            'name' => ['required', 'string', 'max:200'],
        ]);

        Tag::query()->create([
            'name' => $validated['name'],
        ]);

        alert(__('It is saved!'));

        return redirect()->route('user.tags');
    }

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
