<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    private const CITIES = [
        'Surabaya',
        'Malang',
        'Kediri',
        'Madiun',
        'Jember',
        'Banyuwangi',
        'Probolinggo',
        'Pasuruan',
    ];

    public function store(Request $request)
    {
        $data = $request->validate([
            'city' => ['required', 'string', Rule::in(self::CITIES)],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        Comment::create([
            'user_id' => $request->user()->id,
            'city' => $data['city'],
            'body' => $data['body'],
        ]);

        return back()->with('success', 'Komentar kritik untuk '.$data['city'].' berhasil dikirim.');
    }

    public function destroy(Request $request, Comment $comment)
    {
        abort_unless($comment->user_id === $request->user()->id, 403);

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
