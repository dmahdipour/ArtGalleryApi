<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Project;
use App\Models\ProjectLike;
use App\Models\User;
use App\Notifications\ProjectActivityNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProjectInteractionController extends Controller
{
    public function storeComment(Request $request, string $uuid): RedirectResponse
    {
        $project = Project::query()->where('uuid', $uuid)->where('status', 1)->firstOrFail();

        $validated = $request->validate([
            'content' => ['required', 'string', 'min:2', 'max:3000'],
            'parent_id' => ['nullable', 'integer', Rule::exists('comments', 'id')->where('project_id', $project->id)],
            'mentions' => ['nullable', 'array'],
            'mentions.*' => ['integer', 'distinct', 'exists:users,id'],
        ], [
            'content.required' => 'متن نظر را وارد کنید.',
            'content.min' => 'متن نظر باید حداقل دو کاراکتر باشد.',
            'content.max' => 'متن نظر نباید بیشتر از ۳۰۰۰ کاراکتر باشد.',
        ]);

        $user = $request->user();
        $parent = !empty($validated['parent_id'])
            ? Comment::query()->where('project_id', $project->id)->findOrFail($validated['parent_id'])
            : null;

        $mentions = collect($validated['mentions'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->reject(fn ($id) => $id === $user->id)
            ->values();

        $comment = DB::transaction(function () use ($project, $user, $parent, $validated, $mentions) {
            return Comment::create([
                'project_id' => $project->id,
                'user_id' => $user->id,
                'parent_id' => $parent?->id,
                // این دو فیلد برای سازگاری با رکوردهای قدیمی نگه داشته شده‌اند.
                'name' => $user->member?->name_fa ?: $user->name,
                'contact' => $user->email,
                'content' => trim($validated['content']),
                'mention_ids' => $mentions->all(),
                'is_published' => true,
                'is_read' => false,
            ]);
        });

        $actorName = $user->member?->name_fa ?: $user->name;
        $projectUrl = route('projectInfo', $project->uuid) . '#comment-' . $comment->id;
        $payloadBase = [
            'actor_id' => $user->id,
            'actor_name' => $actorName,
            'project_id' => $project->id,
            'project_uuid' => $project->uuid,
            'project_title' => $project->name_fa,
            'comment_id' => $comment->id,
            'url' => $projectUrl,
        ];

        $recipients = collect();
        $owner = $project->member?->user;
        if ($owner && $owner->id !== $user->id) {
            $recipients->put($owner->id, [
                ...$payloadBase,
                'type' => 'comment',
                'message' => "کاربر {$actorName} برای تابلوی {$project->name_fa} شما نظر ثبت کرد.",
            ]);
        }

        if ($parent?->user && $parent->user->id !== $user->id) {
            $recipients->put($parent->user->id, [
                ...$payloadBase,
                'type' => 'reply',
                'message' => "کاربر {$actorName} به نظر شما درباره تابلوی {$project->name_fa} پاسخ داد.",
            ]);
        }

        foreach ($mentions as $mentionedUserId) {
            $mentionedUser = User::find($mentionedUserId);
            if (!$mentionedUser || $mentionedUser->id === $user->id) {
                continue;
            }

            $recipients->put($mentionedUser->id, [
                ...$payloadBase,
                'type' => 'mention',
                'message' => "کاربر {$actorName} شما را در گفتگوی تابلوی {$project->name_fa} نام برد.",
            ]);
        }

        foreach ($recipients as $recipientId => $payload) {
            User::find($recipientId)?->notify(new ProjectActivityNotification($payload));
        }

        return redirect()->to($projectUrl)->with('success', 'نظر شما ثبت شد.');
    }

    public function toggleLike(Request $request, string $uuid): RedirectResponse
    {
        $project = Project::query()->where('uuid', $uuid)->where('status', 1)->firstOrFail();
        $user = $request->user();

        $existing = ProjectLike::query()
            ->where('project_id', $project->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'پسندیدن شما برداشته شد.');
        }

        ProjectLike::firstOrCreate([
            'project_id' => $project->id,
            'user_id' => $user->id,
        ]);

        $owner = $project->member?->user;
        if ($owner && $owner->id !== $user->id) {
            $actorName = $user->member?->name_fa ?: $user->name;
            $owner->notify(new ProjectActivityNotification([
                'type' => 'like',
                'actor_id' => $user->id,
                'actor_name' => $actorName,
                'project_id' => $project->id,
                'project_uuid' => $project->uuid,
                'project_title' => $project->name_fa,
                'message' => "کاربر {$actorName} تابلوی {$project->name_fa} شما را پسندید.",
                'url' => route('projectInfo', $project->uuid) . '#artwork-interactions',
            ]));
        }

        return back()->with('success', 'این تابلو را پسندیدید.');
    }

    public function searchMentions(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        if (mb_strlen($term) < 2) {
            return response()->json([]);
        }

        $users = User::query()
            ->with('member:id,user_id,name_fa')
            ->where('is_active', true)
            ->where(function ($query) use ($term) {
                $query->where('name', 'like', "%{$term}%")
                    ->orWhereHas('member', fn ($memberQuery) => $memberQuery->where('name_fa', 'like', "%{$term}%"));
            })
            ->limit(8)
            ->get(['id', 'name'])
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->member?->name_fa ?: $user->name,
            ]);

        return response()->json($users);
    }
}
