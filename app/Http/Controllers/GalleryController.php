<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Setting;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $galleries = Gallery::query()
            ->with([
                'projects' => fn ($query) => $query
                    ->where('projects.status', 1)
                    ->with('member'),
            ])
            ->where('status', 1)
            ->orderBy('sort_order', 'desc')
            ->orderByDesc('created_at')
            ->get();

        $site_title = Setting::where('name', 'site-title')->value('value')
            ?? 'سمفونی رنگ';

        $site_describe = Setting::where('name', 'site-describe')->value('value')
            ?? 'گالری تابلوهای ایران و جهان';

        $title = 'گالری‌های ' . $site_title . ' (' . $site_describe . ')';

        return view('ui.gallery.index', compact(
            'galleries',
            'title'
        ));
    }

    public function info(Request $request, string $slug)
    {
        $gallery = Gallery::query()
            ->with([
                'projects' => fn ($query) => $query
                    ->where('projects.status', 1)
                    ->with('member'),
            ])
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $site_title = Setting::where('name', 'site-title')->value('value')
            ?? 'سمفونی رنگ';

        $title = $gallery->title . ' (' . $site_title . ')';

        return view('ui.gallery.show', compact(
            'gallery',
            'title'
        ));
    }
}
