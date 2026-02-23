<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;
use App\Models\Brand;


class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('user')->latest();

        // Apply filters
        if ($request->has('status')) {
            if ($request->status === 'published') {
                $query->where('is_published', true)
                      ->where('published_at', '<=', now());
            } elseif ($request->status === 'draft') {
                $query->where('is_published', false);
            } elseif ($request->status === 'scheduled') {
                $query->where('is_published', true)
                      ->where('published_at', '>', now());
            }
        }

        if ($request->has('author')) {
            $query->where('user_id', $request->author);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $posts = $query->paginate(10);
        $users = User::all();

        return view('admin.posts.index', compact('posts', 'users'));
    }


public function create()
{
    $categories = Category::where('is_active', true)->orderBy('order')->get();

    // Get brands for categories that have brands
    $brandsByCategory = [];

    $fireProtection = Category::where('slug', 'fire-protection')->first();
    if ($fireProtection) {
        $fireBrands = Brand::whereIn('slug', [
            'Viking','hd-fire', 'kidde', 'buckeye', 'lehavot', 'nittan',
            'honeywell', 'protectowire', 'bristol', 'eaton',
            'pentair', 'ansul', 'amerex', 'tyco', 'rotarex'
        ])->where('is_active', true)->get();

        $brandsByCategory['fire_protection'] = $fireBrands;
    }

    $mechanical = Category::where('slug', 'mechanical')->first();
    if ($mechanical) {
        $mechBrands = Brand::whereIn('slug', [
            'carrier', 'trane', 'daikin', 'mitsubishi', 'johnson-controls'
        ])->where('is_active', true)->get();

        $brandsByCategory['mechanical'] = $mechBrands;
    }

    $electrical = Category::where('slug', 'electrical')->first();
    if ($electrical) {
        $elecBrands = Brand::whereIn('slug', [
            'schneider-electric', 'abb', 'siemens', 'eaton', 'legrand'
        ])->where('is_active', true)->get();

        $brandsByCategory['electrical'] = $elecBrands;
    }

    return view('admin.posts.create', compact('categories', 'brandsByCategory'));
}

  public function store(Request $request)
{
        $validated = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'product_name' => 'required|string|max:255', // Changed from excerpt
        'featured_image' => 'nullable|image|max:2048',
        'is_published' => 'boolean',
        'published_at' => 'nullable|date',
        'category' => 'required|string',
        'brand' => 'required|string', // Made required
        'tags' => 'required|string', // Made required
    ]);


    // Handle featured image upload
    if ($request->hasFile('featured_image')) {
        $validated['featured_image'] = $request->file('featured_image')->store('posts', 'public');
    }

    // Generate slug from title
    $validated['slug'] = Str::slug($validated['title']);

    // Ensure unique slug
    $slugCount = Post::where('slug', $validated['slug'])->count();
    if ($slugCount > 0) {
        $validated['slug'] = $validated['slug'] . '-' . time();
    }

    // Set user_id
    $validated['user_id'] = auth()->id();

    // Handle draft vs publish
    if ($request->has('draft')) {
        $validated['is_published'] = false;
    }

    // Convert category name to category_id
    $category = Category::where('name', $validated['category'])->first();
    if (!$category) {
        return back()->withErrors(['category' => 'Selected category does not exist.']);
    }
    $validated['category_id'] = $category->id;

    // Convert brand name to brand_id (if provided)
    if (!empty($validated['brand'])) {
        $brand = Brand::where('name', $validated['brand'])->first();

        if (!$brand) {
            // If brand doesn't exist, you might want to create it automatically
            // Or return an error. Let's create it if it doesn't exist:
            $brand = Brand::create([
                'name' => $validated['brand'],
                'slug' => Str::slug($validated['brand']),
                'is_active' => true,
            ]);
        }

        $validated['brand_id'] = $brand->id;
    } else {
        $validated['brand_id'] = null;
    }

    // Remove the string fields that don't exist in database
    unset($validated['category']);
    unset($validated['brand']);

    Post::create($validated);

    $message = $validated['is_published'] ? 'Post published successfully!' : 'Post saved as draft!';

    return redirect()->route('admin.posts.index')
        ->with('success', $message);
}
    public function show(Post $post)
    {
        return view('admin.posts.show', compact('post'));
    }

 public function edit(Post $post)
{
    $categories = Category::where('is_active', true)->orderBy('order')->get();

    // Get brands for categories that have brands
    $brandsByCategory = [];

    $fireProtection = Category::where('slug', 'fire-protection')->first();
    if ($fireProtection) {
        $fireBrands = Brand::whereIn('slug', [
            'Viking','hd-fire', 'kidde', 'buckeye', 'lehavot', 'nittan',
            'honeywell', 'protectowire', 'bristol', 'eaton',
            'pentair', 'ansul', 'amerex', 'tyco', 'rotarex'
        ])->where('is_active', true)->get();

        $brandsByCategory['fire_protection'] = $fireBrands;
    }

    $mechanical = Category::where('slug', 'mechanical')->first();
    if ($mechanical) {
        $mechBrands = Brand::whereIn('slug', [
            'carrier', 'trane', 'daikin', 'mitsubishi', 'johnson-controls'
        ])->where('is_active', true)->get();

        $brandsByCategory['mechanical'] = $mechBrands;
    }

    $electrical = Category::where('slug', 'electrical')->first();
    if ($electrical) {
        $elecBrands = Brand::whereIn('slug', [
            'schneider-electric', 'abb', 'siemens', 'eaton', 'legrand'
        ])->where('is_active', true)->get();

        $brandsByCategory['electrical'] = $elecBrands;
    }

    return view('admin.posts.edit', compact('post', 'categories', 'brandsByCategory'));
}

  public function update(Request $request, Post $post)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
       'product_name' => 'nullable|string|max:255',
        'featured_image' => 'nullable|image|max:2048',
        'is_published' => 'boolean',
        'published_at' => 'nullable|date',
        'category' => 'required|string',
        'brand' => 'nullable|string',
        'tags' => 'nullable|string',
    ]);

    // Handle featured image upload
    if ($request->hasFile('featured_image')) {
        // Delete old image if exists
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }
        $validated['featured_image'] = $request->file('featured_image')->store('posts', 'public');
    }

    // Update slug if title changed
    if ($post->title !== $validated['title']) {
        $validated['slug'] = Str::slug($validated['title']);

        // Ensure unique slug
        $slugCount = Post::where('slug', $validated['slug'])
            ->where('id', '!=', $post->id)
            ->count();

        if ($slugCount > 0) {
            $validated['slug'] = $validated['slug'] . '-' . time();
        }
    }

    // Convert category name to category_id
    $category = Category::where('name', $validated['category'])->first();
    if (!$category) {
        return back()->withErrors(['category' => 'Selected category does not exist.']);
    }
    $validated['category_id'] = $category->id;

    // Convert brand name to brand_id (if provided)
    if (!empty($validated['brand'])) {
        $brand = Brand::where('name', $validated['brand'])->first();

        if (!$brand) {
            // Create the brand if it doesn't exist
            $brand = Brand::create([
                'name' => $validated['brand'],
                'slug' => Str::slug($validated['brand']),
                'is_active' => true,
            ]);
        }

        $validated['brand_id'] = $brand->id;
    } else {
        $validated['brand_id'] = null;
    }

    // Remove the string fields that don't exist in database
    unset($validated['category']);
    unset($validated['brand']);

    $post->update($validated);

    $message = $validated['is_published'] ? 'Post updated and published!' : 'Post updated!';

    return redirect()->route('admin.posts.index')
        ->with('success', $message);
}
    public function destroy(Post $post)
    {
        // Delete featured image if exists
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }

        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post deleted successfully.');
    }
}
