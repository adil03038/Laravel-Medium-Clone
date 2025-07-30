<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostCreateRequest;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // \DB::listen(function ($query) {
        //    \Log::info($query->sql);
        // });

        $user = auth()->user();
        $query = Post::with(["user","media"])->withCount("claps")->latest();

        if ($user) {
            $ids = $user->following()->pluck("users.id");
            $query->whereIn("user_id", $ids);
        }

        $posts = $query->paginate(10);
        return view("post.index", compact("posts"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::get();
        return view("post.create", compact("categories"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostCreateRequest $request)
    {
        $data = $request->validated();

        // return dd($data);

        // $image = $data["image"];
        $data["user_id"] = Auth::id();
        $data["slug"] = Str::slug($data['title']);

        // Save image to disk
        // $imagePath = $image->store("posts", "public");
        // $data["image"] = $imagePath;

        // Create post
        $post = Post::create($data);

        // Add media from full path
        $post->addMediaFromRequest("image")->toMediaCollection();

        return redirect()->route("dashboard");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $username, Post $post)
    {
        return view("post.show", compact("post"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
    }

    /**
     * Display posts by category.
     */
    public function category(Category $category){
        $posts = $category->posts()
        ->with(["user","media"])
        ->withCount("claps")
        ->latest()
        ->paginate(10);
        return view("post.index", compact("posts"));
    }
}
