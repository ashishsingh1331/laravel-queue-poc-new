<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessPocTask;
use App\Models\PocTask;
use Illuminate\Http\Request;

class PocTaskController extends Controller
{
    public function index()
    {
        $tasks = PocTask::orderByDesc('id')->get();

        return view('poc-tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'sleep' => ['nullable', 'integer', 'min:0', 'max:10'],
            'fail' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'sleep' => $data['sleep'] ?? 2,
            'fail' => $request->boolean('fail'),
        ];

        $task = PocTask::create([
            'title' => $data['title'],
            'payload' => $payload,
            'status' => 'queued',
        ]);

        ProcessPocTask::dispatch($task->id);

        return redirect()
            ->route('poc-tasks.index')
            ->with('status', 'Task queued. Check the worker + DB updates.');
    }
}
