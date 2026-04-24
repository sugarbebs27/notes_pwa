<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #ffd6e8, #e6d6ff, #d6fff2);
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding-top: 30px;
        }

        .glass {
            width: 100%;
            max-width: 420px;
            margin: 16px;
            padding: 22px;
            border-radius: 22px;
            background: #ffffff;
            border: 2px solid #d8c8f5;
            box-shadow: 0 15px 30px rgba(150,120,200,0.35);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            gap: 10px;
        }

        .header h6 {
            margin: 0;
            font-weight: 700;
            color: #5a4b7a;
            flex: 1;
        }

        .add-note-card {
            background: #f8f3ff;
            border-radius: 16px;
            padding: 14px;
            margin-bottom: 14px;
        }

        .add-note-card input,
        .add-note-card textarea {
            background: #ffffff;
            border: 1px solid #d8c8f5;
            color: #333;
        }

        .add-note-card input::placeholder,
        .add-note-card textarea::placeholder {
            color: #9c8fb3;
        }

        .note-card {
            background: #fff5f9;
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px;
            border: 1px solid #e6d6ff;
            color: #333;
        }

        .note-title {
            font-size: 1rem;
            font-weight: 700;
            color: #8a6fb3;
        }

        .note-content {
            font-size: 0.85rem;
            margin-bottom: 8px;
        }

        .empty-message {
            color: #6b5c7a;
            text-align: center;
            margin-top: 20px;
        }

        .btn-primary {
            background-color: #b79ced;
            border: none;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #a688e5;
        }

        .btn-danger {
            background-color: #ff8f8f;
            border: none;
            font-weight: 600;
        }

        .btn-danger:hover {
            background-color: #ff7a7a;
        }

        .btn-secondary {
            background-color: #b8f2c8;
            border: none;
            font-weight: 600;
            color: #141514;
        }

        .btn-secondary:hover {
            background-color: #a5e7b7;
        }

        .author-text {
            font-size: 0.8rem;
            color: #5f5f5f;
            margin-bottom: 8px;
            display: block;
        }
    </style>
</head>
<body>

<div class="glass">

    <div class="header">
        <h6>
            @php $user = auth()->user(); @endphp
            @if($user->role == 1)
                Hello, {{ $user->name }}  <br>
                <small>These are all the notes and their authors</small>
            @else
                Hello, {{ $user->name }} 
            @endif
        </h6>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
        </form>
    </div>

    <div class="add-note-card">
        <form method="POST" action="/notes">
            @csrf
            <div class="mb-2">
                <input type="text" name="title" class="form-control" placeholder="Title" required>
            </div>
            <div class="mb-2">
                <textarea name="content" class="form-control" rows="3" placeholder="Content" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Add Note</button>
        </form>
    </div>

    @if(isset($notes) && count($notes) > 0)
        @foreach($notes as $note)
            <div class="note-card">
                <div class="note-title">{{ $note->title }}</div>
                <div class="note-content">{{ $note->content }}</div>

                @if(auth()->user()->role == 1)
                    <small class="author-text">
                        <strong>Author:</strong> {{ $note->user->name ?? 'Unknown' }}
                    </small>
                @endif

                <form method="POST" action="/notes/{{ $note->id }}" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger w-100">Delete</button>
                </form>
            </div>
        @endforeach
    @else
        <div class="empty-message">No notes yet. Add one above!</div>
    @endif

</div>

</body>
</html>