<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard
     */
    public function index()
    {
        $this->authorize('is-admin');

        return view('admin.dashboard', [
            'userCount' => User::count(),
            'postCount' => Post::count(),
            'adminCount' => User::role('admin')->count(),
            'editorCount' => User::role('editor')->count(),
            'viewerCount' => User::role('viewer')->count(),
        ]);
    }
}
