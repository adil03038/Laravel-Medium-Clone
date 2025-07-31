<x-app-layout>

    <div class="py-4">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 dark:text-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <h1 class="text-2xl mb-4">{{$post->title}}</h1>

                {{-- User Avatar --}}
                <div class="flex gap-4">
                    <x-user-avatar :user="$post->user" />

                    <div>
                        <x-follow-ctr :user="$post->user" class="flex gap-2">
                            <a class="hover:underline" href="{{route("profile.show",$post->user)}}">{{$post->user->name}}</a>
                            
                            @auth  
                                &middot;
                                <button @click="follow()" class="" x-text="following ? 'Unfollow' : 'Follow'":class="following ? 'text-red-600' : 'text-emerald-600'">
                                    <span x-text="followersCount"></span> followers
                                </button>
                            @endauth
                        </x-follow-ctr>
                        <div class="flex gap-2 text-sm text-gray-500">
                            {{$post->readTime()}} min read
                            &middot;
                            {{$post->created_at->format("M d, Y")}}
                        </div>
                    </div>

                </div>
                {{-- User Avatar --}}

                @if ($post->user->id === auth()->id())              
                    <div class="py-4 mt-8 border-t border-b border-gray-200 dark:border-gray-700">
                        <x-primary-button class="" href="{{route('post.edit', $post->slug)}}">Edit Post</x-primary-button>
                        <form action="{{route("post.destroy", $post)}}" method="post" class="inline-block">
                            @csrf
                            @method("delete")
                            <x-danger-button class="">Delete Post</x-danger-button>
                        </form>
                    </div>
                @endif

                {{-- Clap Section --}}
                <x-clap-button :post="$post" />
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
                <x-clap-button :post="$post" />
                {{-- Clap Section --}}
            </div>
        </div>
    </div>

</x-app-layout>
