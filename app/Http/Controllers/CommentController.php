<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'text' => 'required|string',
            'target_id' => 'required|integer',
            'target_type' => 'required|in:news,video,comment',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        // Мапим короткое имя типа на имя класса
        $map = [
            'news' => \App\Models\News::class,
            'video' => \App\Models\VideoPost::class,
            'comment' => \App\Models\Comment::class,
        ];

        $comment = Comment::create([
            'text' => $request->text,
            'user_id' => $request->user()?->id ?? 1, // Для теста ставим 1, если нет аутентификации
            'commentable_id' => $request->target_id,
            'commentable_type' => $map[$request->target_type],
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        return response()->json($comment, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        $$comment->update($request->validate([
            'content' => 'required|string',
        ]));

        return $comment;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();

        return response()->noContent();
    }
}
