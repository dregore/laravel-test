<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VideoPost;
use App\Http\Resources\ContentResource;
use App\Http\Resources\ContentDetailResource;

class VideoPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = VideoPost::latest()->cursorPaginate(10);
        return ContentResource::collection($posts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate(['title' => 'required', 'description' => 'required']);
        return VideoPost::create($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $videopost = VideoPost::findOrFail($id);

        // Получаем комментарии с курсорной пагинацией
        $comments = $videopost->comments()
            ->with(['replies'])
            ->orderBy('id', 'desc')
            ->cursorPaginate(10);

        return response()->json([
            'item' => $videopost,
            'comments' => $comments
        ]);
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
