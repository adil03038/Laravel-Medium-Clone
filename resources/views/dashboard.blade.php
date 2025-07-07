<x-app-layout>

    <div class="py-4">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 text-gray-900 dark:text-gray-100">
                    <x-category-tabs>
                        No Categories Found
                    </x-category-tabs>
                </div>
            </div>
            
            <div class="text-gray-900 mt-8">
                @forelse ($posts as $post)
                    <x-post-item :post="$post" />
                @empty
                    <div>
                        <p class="text-white text-center py-16">No posts found</p>
                    </div>
                @endforelse
            </div>
            {{$posts->onEachSide(1)->links()}}
        </div>
    </div>

</x-app-layout>
