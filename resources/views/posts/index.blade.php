<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-900 min-h-screen text-white p-10">

    <div class="max-w-4xl mx-auto">

        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold">
                My Posts
            </h1>

            <a href="/posts/create"
               class="bg-cyan-400 text-black px-5 py-3 rounded-xl font-bold">
                + Add Post
            </a>
        </div>

        @foreach ($posts as $post)

        <div class="bg-slate-800 p-6 rounded-2xl mb-5 shadow-lg">

            <h2 class="text-2xl font-bold mb-3">
                {{ $post->title }}
            </h2>

            <p class="text-gray-300 mb-5">
                {{ $post->content }}
            </p>

            <div class="flex gap-3">

                <a href="/posts/{{ $post->id }}/edit"
                   class="bg-yellow-400 text-black px-4 py-2 rounded-lg">
                    Edit
                </a>

                <form action="/posts/{{ $post->id }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button
                        class="bg-red-500 px-4 py-2 rounded-lg">
                        Delete
                    </button>
                </form>

            </div>

        </div>

        @endforeach

    </div>

</body>
</html>