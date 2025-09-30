<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class CommentController extends Controller {
    public function store(Request $request, Task $task) {
        $task->comments()->create([
            'message' => $request->message,
            'user_id' => auth()->id()
        ]);

        return back();
    }
}
