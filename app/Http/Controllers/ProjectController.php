<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Project;
use App\Models\Technique;
use App\Models\Style;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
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
                $request->filled('member'),
                fn ($query) => $query->whereHas(
                    'member',
                    fn ($q) => $q->where('uuid', $request->member)
                )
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

        // مرتب‌سازی بر اساس انتخاب کاربر
        if ($request->get('sort') === 'oldest') {

            $projectQuery
                ->orderBy('projects.created_at', 'asc')
                ->orderBy('projects.id', 'asc');

        } elseif ($request->get('sort') === 'newest') {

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

        // تنظیمات سایت
        $siteTitleSetting = Setting::where('name', 'site-title')->first();
        $siteDescribeSetting = Setting::where('name', 'site-describe')->first();

        $site_title = $siteTitleSetting?->value ?? 'سمفونی رنگ';
        $site_describe = $siteDescribeSetting?->value ?? 'گالری تابلوهای ایران و جهان';

        $title = 'تابلوهای ' . $site_title . ' (' . $site_describe . ')';

        // Ajax for Load More
        if ($request->ajax()) {
            return response()->json([
                'html' => view('ui.components.project-list', [
                    'projects' => $projects,
                ])->render(),

                'next_page_url' => $projects->nextPageUrl(),
            ]);
        }

        return view('ui.project.index', compact(
            'projects',
            'allProjects',
            'techniques',
            'styles',
            'subjects',
            'title'
        ));
    }


    public function info(Request $request)
    {
        if (!$request->uuid) {
            return redirect()
                ->route('projectIndex')
                ->with('error', 'هیچ آی دی برای پروژه وارد نشده است.');
        }

        $item = Project::query()
            ->with(['member.user'])
            ->where('uuid', $request->uuid)
            ->where('status', 1)
            ->first();

        if (!$item) {
            return redirect()
                ->route('projectIndex')
                ->with('error', 'چنین پروژه ای وجود ندارد.');
        }

        $member = $item->member;

        // دریافت نظرات اصلی به همراه نویسنده و پاسخ‌های تو در تو
        $comments = $item->comments()
            ->whereNull('parent_id')
            ->with(['user.member', 'replies'])
            ->latest()
            ->get();

        if ($member?->signature) {
            $item->signature = $member->signature;
        }

        // تنظیمات سایت
        $siteTitleSetting = Setting::where('name', 'site-title')->first();
        $siteDescribeSetting = Setting::where('name', 'site-describe')->first();

        $site_title = $siteTitleSetting?->value ?? 'سمفونی رنگ';
        $site_describe = $siteDescribeSetting?->value ?? 'گالری تابلوهای ایران و جهان';

        $title = 'تابلوی ' . $item->name_fa . ' (' . $site_title . ')';

        return view('ui.project.info', compact(
            'item',
            'title',
            'comments'
        ));
    }


    public function qr(Request $request)
    {
        if (!$request->uuid) {
            return redirect()
                ->route('projectIndex')
                ->with('error', 'هیچ آی دی برای پروژه وارد نشده است.');
        }

        $item = Project::where('uuid', $request->uuid)
            ->where('status', 1)
            ->first();

        if ($item) {
            $siteTitleSetting = Setting::where('name', 'site-title')->first();
            $siteDescribeSetting = Setting::where('name', 'site-describe')->first();

            $site_title = $siteTitleSetting?->value ?? 'سمفونی رنگ';
            $site_describe = $siteDescribeSetting?->value ?? 'گالری تابلوهای ایران و جهان';

            $title = 'qr code تابلوی ' . $item->name_fa . ' (' . $site_title . ')';

            return view('ui.project.qr', compact(
                'item',
                'title'
            ));
        }

        return redirect()
            ->route('projectIndex')
            ->with('error', 'چنین پروژه ای وجود ندارد.');
    }


    public function tag(Request $request)
    {
        if (!$request->tag) {
            return redirect()
                ->route('projectIndex')
                ->with('error', 'هیچ برچسبی برای پروژه وارد نشده است.');
        }

        if (!$request->id) {
            return redirect()
                ->route('projectIndex')
                ->with('error', 'هیچ ای دی برای تگ وارد نشده است.');
        }

        if (!in_array($request->tag, ['technique', 'style', 'subject'])) {
            return redirect()
                ->route('projectIndex')
                ->with('error', 'نوع برچسب نامعتبر است.');
        }

        $column = match ($request->tag) {
            'technique' => 'technique_id',
            'style'     => 'style_id',
            'subject'   => 'subject_id',
        };

        $projectsQuery = Project::query()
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
            ->where($column, $request->id)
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

        // مرتب‌سازی
        if ($request->get('sort') === 'oldest') {

            $projectsQuery
                ->orderBy('projects.created_at', 'asc')
                ->orderBy('projects.id', 'asc');

        } elseif ($request->get('sort') === 'newest') {

            $projectsQuery
                ->orderBy('projects.created_at', 'desc')
                ->orderBy('projects.id', 'desc');

        } else {

            $projectsQuery
                ->orderByDesc('ranking_score')
                ->orderByDesc('projects.created_at')
                ->orderByDesc('projects.id');
        }

        // صفحه‌بندی استاندارد برای پشتیبانی از Load More
        $projects = $projectsQuery
            ->paginate(16)
            ->withQueryString();

        // تعداد کل تابلوهای این برچسب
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

        $tag = $request->tag;

        $tagName = match ($tag) {
            'technique' => 'تکنیک',
            'style'     => 'سبک',
            'subject'   => 'موضوع',
        };

        $table = match ($tag) {
            'technique' => 'techniques',
            'style'     => 'styles',
            'subject'   => 'subjects',
        };

        $tagValue = DB::table($table)
            ->where('id', $request->id)
            ->value('name_fa');

        // تنظیمات سایت
        $siteTitleSetting = Setting::where('name', 'site-title')->first();
        $siteDescribeSetting = Setting::where('name', 'site-describe')->first();

        $site_title = $siteTitleSetting?->value ?? 'سمفونی رنگ';
        $site_describe = $siteDescribeSetting?->value ?? 'گالری تابلوهای ایران و جهان';

        $title = $tagValue . ' (' . $site_title . ')';

        // Ajax for Load More
        if ($request->ajax()) {
            return response()->json([
                'html' => view('ui.components.project-list', [
                    'projects' => $projects,
                ])->render(),

                'next_page_url' => $projects->nextPageUrl(),
            ]);
        }

        return view('ui.project.tag', compact(
            'tagName',
            'tagValue',
            'title',
            'projects',
            'allProjects',
            'techniques',
            'styles',
            'subjects'
        ));
    }
}
