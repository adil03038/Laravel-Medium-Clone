<x-app-layout>

    <div class="py-4">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 dark:text-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <h1 class="text-2xl mb-4">{{$post->title}}</h1>

                {{-- User Avatar --}}
                <div class="flex gap-4">
                    @if ($post->user->imageUrl())
                        <img src="{{$post->user->imageUrl()}}" alt="{{$post->user->name}}'s Avatar" class="w-12 h-12 rounded-full">
                    @else 
                        <img src="{{Storage::url("avatars/dummy_avatar.png")}}" alt="Dummy Avatar" class="w-12 h-12 rounded-full">
                    @endif
                    <div>
                        <div class="flex gap-2">
                            <h3>{{$post->user->name}}</h3>
                            &middot;
                            <a href="#" class="text-emerald-600">Follow</a>
                        </div>
                        <div class="flex gap-2 text-sm text-gray-500">
                            {{$post->readTime()}} min read
                            &middot;
                            {{$post->created_at->format("M d, Y")}}
                        </div>
                    </div>

                </div>
                {{-- User Avatar --}}

                {{-- Clap Section --}}
                <x-clap-button />
                {{-- Clap Section --}}

                {{-- Content Section --}}
                <div class="mt-8">
                    <img src="{{$post->imageUrl()}}" alt="{{$post->title}}" class="rounded-lg w-full h-64 object-cover">
                    <div class="mt-4">
                        {{ $post->content }}
                    </div>
                </div>
                {{-- Content Section --}}

                <div class="mt-8">
                    <span class="px-4 py-2 bg-gray-400 rounded-2xl">{{$post->category->name}}</span>
                </div>

                {{-- Clap Section --}}
                <x-clap-button />
                {{-- Clap Section --}}
            </div>
        </div>
    </div>

</x-app-layout>
