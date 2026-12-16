<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;

class AnnouncementController extends PostController
{
    protected string $type = Post::TYPE_ANNOUNCEMENT;

    protected string $routePrefix = 'admin.pengumuman';

    protected string $label = 'Pengumuman';

    protected string $defaultCategory = 'Pengumuman';
}
