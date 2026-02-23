<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Post Statistics
        $totalPosts = Post::count();
        $publishedPosts = Post::published()->count();
        $draftPosts = Post::where('is_published', false)->count();
        $totalUsers = User::count();

        // Recent Posts (last 5)
        $recentPosts = Post::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Time-based statistics
        $postsThisMonth = Post::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $postsThisWeek = Post::whereBetween('created_at', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ])->count();

        // Calculate posts per user (average)
        $postsPerUser = $totalUsers > 0 ? round($totalPosts / $totalUsers, 1) : 0;

        // Calculate average posts per month
        $firstPost = Post::orderBy('created_at')->first();
        if ($firstPost) {
            $monthsSinceFirstPost = now()->diffInMonths($firstPost->created_at);
            $avgPostsPerMonth = $monthsSinceFirstPost > 0 ? round($totalPosts / max($monthsSinceFirstPost, 1), 1) : $totalPosts;
        } else {
            $avgPostsPerMonth = 0;
        }

        // Recent Activities (mock data - in real app, you'd use an activity log)
        $recentActivities = [
            [
                'icon' => 'plus-circle',
                'color' => 'success',
                'time' => '2 hours ago',
                'message' => 'New post created: "Fire Safety Standards 2024"'
            ],
            [
                'icon' => 'edit',
                'color' => 'primary',
                'time' => '5 hours ago',
                'message' => 'Post updated: "HVAC Systems Maintenance"'
            ],
            [
                'icon' => 'user',
                'color' => 'info',
                'time' => '1 day ago',
                'message' => 'New user registered: John Doe'
            ],
            [
                'icon' => 'check-circle',
                'color' => 'success',
                'time' => '2 days ago',
                'message' => 'Post published: "Electrical Safety Guidelines"'
            ],
        ];

        return view('admin.dashboard', compact(
            'totalPosts',
            'publishedPosts',
            'draftPosts',
            'totalUsers',
            'recentPosts',
            'postsThisMonth',
            'postsThisWeek',
            'postsPerUser',
            'avgPostsPerMonth',
            'recentActivities'
        ));
    }
}
