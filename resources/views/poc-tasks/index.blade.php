<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Queue POC</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 32px;
            background: #f5f6f8;
            color: #1b1b1f;
        }
        .card {
            background: #ffffff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
            margin-bottom: 24px;
        }
        h1 {
            margin-top: 0;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #d0d4dc;
            border-radius: 6px;
            margin-bottom: 12px;
        }
        button {
            background: #1f2937;
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        th, td {
            text-align: left;
            padding: 10px 8px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }
        .status {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
        }
        .flash {
            padding: 10px 12px;
            background: #ecfdf3;
            border: 1px solid #b9f4c7;
            border-radius: 6px;
            margin-bottom: 12px;
            color: #0f5132;
        }
        .error {
            color: #b42318;
            margin: 4px 0 12px;
        }
        .muted {
            color: #6b7280;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <h1>Laravel Queue + Worker POC</h1>
    <p class="muted">Submit a task, then run the worker. Watch status and attempts update in TablePlus.</p>

    <div class="card">
        <h2>Queue a Task</h2>
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('poc-tasks.store') }}">
            @csrf
            <label for="title">Task title</label>
            <input id="title" name="title" type="text" value="{{ old('title') }}" placeholder="e.g. Import customers">
            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="sleep">Simulated processing time (seconds)</label>
            <input id="sleep" name="sleep" type="number" min="0" max="10" value="{{ old('sleep', 2) }}">
            @error('sleep')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>
                <input type="checkbox" name="fail" value="1" {{ old('fail') ? 'checked' : '' }}>
                Force failure (to see failed_jobs)
            </label>

            <div style="margin-top: 12px;">
                <button type="submit">Dispatch Job</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Queued Tasks</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Attempts</th>
                    <th>Processed At</th>
                    <th>Created At</th>
                    <th>Payload</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $task)
                    <tr>
                        <td>{{ $task->id }}</td>
                        <td>{{ $task->title }}</td>
                        <td class="status">{{ $task->status }}</td>
                        <td>{{ $task->attempts }}</td>
                        <td>{{ optional($task->processed_at)->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $task->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $task->payload ? json_encode($task->payload) : '' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="muted">No tasks yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
