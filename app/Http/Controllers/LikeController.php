<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function store(Request $request, Post $post)
    {
        // Cek jika sudah di-like untuk mencegah duplikat
        if ($post->likes()->where('user_id', $request->user()->id)->exists()) {
            return back()->with('error', 'Anda sudah menyukai post ini.');
        }

        $post->likes()->create([
            'user_id' => $request->user()->id,
        ]);

        return back();
    }

    public function destroy(Request $request, Post $post)
    {
        $post->likes()->where('user_id', $request->user()->id)->delete();

        return back();
    }
}
