<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F5F8FF] text-slate-800">
    <div class="max-w-3xl mx-auto h-screen border-x border-slate-200">
        @include('chat.panel', ['sebagai' => 'user'])
    </div>
</body>
</html>