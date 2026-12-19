<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Project;
use App\Models\User;
use App\Models\Technique;
use App\Models\Style;
use App\Models\Subject;
use App\Models\Setting;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $projectQuery = Project::query()
            ->with([
                'member',
                'technique',
                'style',
                'subject',
            ])
            ->withCount(['likes', 'comments'])
            ->when(
                auth('web')->check(),
                fn ($query) => $query->withExists([
                    'likes as liked_by_viewer' => fn ($likesQuery) =>
                        $likesQuery->where('user_id', auth('web')->id()),
                ])
            )
            ->when(
                $request->filled('technique'),
                fn ($query) => $query->where(
                    'technique_id',
                    $request->technique
                )
            )
            ->when(
                $request->filled('style'),
                fn ($query) => $query->where(
                    'style_id',
                    $request->style
                )
            )
            ->when(
                $request->filled('subject'),
                fn ($query) => $query->where(
                    'subject_id',
                    $request->subject
                )
            )
            ->where('projects.status', 1)
            ->addSelect(DB::raw("
                (
                    60 * POWER(
                        0.5,
                        GREATEST(
                            TIMESTAMPDIFF(
                                SECOND,
                                projects.created_at,
                                CURRENT_TIMESTAMP
                            ),
                            0
                        ) / 604800
                    )
                    +
                    40 * (
                        1 - EXP(
                            -(
                                (
                                    SELECT COUNT(*)
                                    FROM project_likes
                                    WHERE project_likes.project_id = projects.id
                                )
                                +
                                1.5 * (
                                    SELECT COUNT(*)
                                    FROM comments
                                    WHERE comments.project_id = projects.id
                                )
                            ) / 10
                        )
                    )
                ) AS ranking_score
            "));

        // مرتب‌سازی تابلوها
        if ($request->get('sort') === 'oldest') {

            // قدیمی‌ترین تابلوها
            $projectQuery
                ->orderBy('projects.created_at', 'asc')
                ->orderBy('projects.id', 'asc');

        } elseif ($request->get('sort') === 'newest') {

            // جدیدترین تابلوها
            $projectQuery
                ->orderBy('projects.created_at', 'desc')
                ->orderBy('projects.id', 'desc');

        } else {

            // مرتب‌سازی پیش‌فرض بر اساس امتیاز
            $projectQuery
                ->orderByDesc('ranking_score')
                ->orderByDesc('projects.created_at')
                ->orderByDesc('projects.id');
        }

        // صفحه‌بندی استاندارد برای پشتیبانی از Load More
        $projects = $projectQuery
            ->paginate(20)
            ->withQueryString();

        // تعداد کل تابلوها با اعمال فیلترها
        $allProjects = $projects->total();

        // تکنیک‌ها
        $techniques = Technique::query()
            ->whereIn(
                'id',
                Project::query()
                    ->whereNotNull('technique_id')
                    ->where('projects.status', 1)
                    ->select('technique_id')
            )
            ->orderBy('name_fa')
            ->get();

        // سبک‌ها
        $styles = Style::query()
            ->whereIn(
                'id',
                Project::query()
                    ->whereNotNull('style_id')
                    ->where('projects.status', 1)
                    ->select('style_id')
            )
            ->orderBy('name_fa')
            ->get();

        // موضوعات
        $subjects = Subject::query()
            ->whereIn(
                'id',
                Project::query()
                    ->whereNotNull('subject_id')
                    ->where('projects.status', 1)
                    ->select('subject_id')
            )
            ->orderBy('name_fa')
            ->get();

        // اسلایدرها
        $sliders = Page::where('name', 'like', 'slider%')
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->get();

        // تعداد کاربران فعال
        $allUsers = User::where('is_active', 1)
            ->whereNotNull('email_verified_at')
            ->count();

        // تنظیمات سایت
        $siteTitleSetting = Setting::where('name', 'site-title')->first();
        $siteDescribeSetting = Setting::where('name', 'site-describe')->first();

        $site_title = $siteTitleSetting?->value ?? 'سمفونی رنگ';
        $site_describe = $siteDescribeSetting?->value ?? 'گالری تابلوهای ایران و جهان';

        $title = $site_title . ' (' . $site_describe . ')';

        // استوری‌ها برای همه بازدیدکنندگان، بدون محدودیت زمانی
        $stories = Story::query()
            ->with('member.user')
            ->where('is_active', true)
            ->whereHas('member')
            ->latest()
            ->get()
            ->groupBy('member_id')
            ->map(fn ($items) => $items->values())
            ->values();

        // Ajax for Load More
        if ($request->ajax()) {
            return response()->json([
                'html' => view('ui.components.project-list', [
                    'projects' => $projects,
                ])->render(),

                'next_page_url' => $projects->nextPageUrl(),
            ]);
        }

        return view('ui.index', compact(
            'allProjects',
            'allUsers',
            'projects',
            'sliders',
            'techniques',
            'styles',
            'subjects',
            'title',
            'stories'
        ));
    }
}
