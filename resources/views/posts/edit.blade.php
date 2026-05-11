<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-900 min-h-screen flex items-center justify-center text-white">

    <div class="bg-slate-800 p-10 rounded-3xl w-full max-w-xl">

        <h1 class="text-4xl font-bold mb-8 text-center">
            Edit Post
        </h1>

        <form action="/posts/{{ $post->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block mb-2">
                    Title
                </label>

                <input type="text"
                    name="title"
                    value="{{ $post->title }}"
                    class="w-full p-3 rounded-xl bg-slate-700 border border-slate-600">
            </div>

            <div class="mb-6">
                <label class="block mb-2">
                    Content
                </label>

                <textarea
                    name="content"
                    rows="5"
                    class="w-full p-3 rounded-xl bg-slate-700 border border-slate-600">{{ $post->content }}</textarea>
            </div>

            <button
                class="w-full bg-yellow-400 text-black py-3 rounded-xl font-bold">
                Update Post
            </button>

        </form>

    </div>

</body>
</html>