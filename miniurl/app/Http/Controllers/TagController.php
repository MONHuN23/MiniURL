<?php

namespace App\Http\Controllers;
use App\Http\Requests\CreateTagRequest;
use Illuminate\Support\Facades\Gate;

use App\Models\Tag;
use App\Http\Requests\UpdateTagRequest;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateTagRequest $request)
    {
        $request->user()->tags()->create($request->validated());
        return back()->with('success', "Tag successfully created: {$request->name}");
    }

    /**
     * Display the specified resource.
     */
    public function show(Tag $tag)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tag $tag)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTagRequest $request, Tag $tag)
    {
        Gate::authorize('update', $tag);
        $ogname = $tag->name;
        $tag->update($request->validated());
        return back()->with('success', "Tag name successfully updated from: {$ogname}, to: {$tag->name}");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tag)
    {
        Gate::authorize('delete', $tag);
        $name = $tag->name;
        $tag->delete();
        return back()->with('success', "{$name} Tag has been deleted");
    }
}
