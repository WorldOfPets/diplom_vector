<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\Feedback;
use App\Models\Module;
use App\Models\Trainer;
use App\Models\TrainerAttempt;
use App\Models\TrainerFeedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'trainer' => $request->integer('trainer') ?: null,
            'module' => $request->integer('module') ?: null,
            'rating' => $request->integer('rating') ?: null,
            'only_comments' => $request->boolean('comments'),
        ];

        $base = TrainerFeedback::query();

        $total = (clone $base)->count();
        $average = $total > 0 ? round((float) (clone $base)->avg('rating'), 2) : null;
        $low = (clone $base)->where('rating', '<', 3)->count();
        $withComment = (clone $base)->whereNotNull('comment')->where('comment', '!=', '')->count();

        $distribution = (clone $base)
            ->selectRaw('rating, count(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        $completedAttempts = TrainerAttempt::query()->where('status', 'completed')->count();
        $responseRate = $completedAttempts > 0 ? round($total / $completedAttempts * 100, 1) : 0.0;

        $feedback = TrainerFeedback::query()
            ->with(['user.group', 'trainer.module'])
            ->when($filters['trainer'], fn ($query, int $trainer) => $query->where('trainer_id', $trainer))
            ->when($filters['module'], fn ($query, int $module) => $query->whereHas(
                'trainer',
                fn ($inner) => $inner->where('module_id', $module),
            ))
            ->when($filters['rating'], fn ($query, int $rating) => $query->where('rating', $rating))
            ->when($filters['only_comments'], fn ($query) => $query->whereNotNull('comment')->where('comment', '!=', ''))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        $trainerStats = $this->trainerStats();

        return view('admin.feedback.index', [
            'feedback' => $feedback,
            'trainers' => Trainer::query()->orderBy('title')->get(['id', 'title']),
            'modules' => Module::query()->orderBy('sort')->get(['id', 'title']),
            'filters' => $filters,
            'total' => $total,
            'average' => $average,
            'low' => $low,
            'withComment' => $withComment,
            'distribution' => $distribution,
            'responseRate' => $responseRate,
            'completedAttempts' => $completedAttempts,
            'trainerStats' => $trainerStats,
        ]);
    }

    public function course(Request $request): View
    {
        $base = Feedback::query();
        $total = (clone $base)->count();
        $average = $total > 0 ? round((float) (clone $base)->avg('rating'), 2) : null;
        $low = (clone $base)->where('rating', '<', 3)->count();

        $distribution = (clone $base)
            ->selectRaw('rating, count(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        $useful = (clone $base)
            ->selectRaw('useful, count(*) as total')
            ->whereNotNull('useful')
            ->groupBy('useful')
            ->pluck('total', 'useful');

        return view('admin.feedback.course', [
            'feedback' => Feedback::query()
                ->with('user.group')
                ->latest()
                ->paginate(30)
                ->withQueryString(),
            'total' => $total,
            'average' => $average,
            'low' => $low,
            'distribution' => $distribution,
            'useful' => $useful,
            'certificates' => Certificate::query()->count(),
        ]);
    }

    public function updateTrainer(Request $request, TrainerFeedback $trainerFeedback): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000', 'required_if:rating,1,2'],
        ], [
            'comment.required_if' => 'Для оценки ниже 3 звёзд нужен комментарий.',
        ]);

        $trainerFeedback->update([
            'rating' => (int) $data['rating'],
            'comment' => filled($data['comment'] ?? null) ? trim((string) $data['comment']) : null,
        ]);

        AuditLog::record('trainer_feedback.updated', $trainerFeedback, ['rating' => $trainerFeedback->rating]);

        return back()->with('status', 'Отзыв о тренажёре обновлён.');
    }

    public function updateCourse(Request $request, Feedback $courseFeedback): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'useful' => ['nullable', 'string', 'in:trainers,theory,shorts,diagnostics'],
            'liked' => ['required', 'string', 'max:1500'],
            'improve' => ['nullable', 'string', 'max:1500'],
        ]);

        $courseFeedback->update([
            'rating' => (int) $data['rating'],
            'useful' => $data['useful'] ?? null,
            'liked' => trim((string) $data['liked']),
            'improve' => filled($data['improve'] ?? null) ? trim((string) $data['improve']) : null,
        ]);

        AuditLog::record('course_feedback.updated', $courseFeedback, ['rating' => $courseFeedback->rating]);

        return back()->with('status', 'Обратная связь курса обновлена.');
    }

    /**
     * @return Collection<int, array{trainer: Trainer, count: int, average: float, low: int}>
     */
    private function trainerStats(): Collection
    {
        $rows = TrainerFeedback::query()
            ->selectRaw('trainer_id, count(*) as total, avg(rating) as average, sum(case when rating < 3 then 1 else 0 end) as low')
            ->groupBy('trainer_id')
            ->orderByDesc('total')
            ->get();

        $trainers = Trainer::query()
            ->with('module')
            ->whereIn('id', $rows->pluck('trainer_id'))
            ->get()
            ->keyBy('id');

        return $rows
            ->map(function (TrainerFeedback $row) use ($trainers): ?array {
                $trainer = $trainers->get($row->trainer_id);

                if ($trainer === null) {
                    return null;
                }

                return [
                    'trainer' => $trainer,
                    'count' => (int) $row->total,
                    'average' => round((float) $row->average, 2),
                    'low' => (int) $row->low,
                ];
            })
            ->filter()
            ->values();
    }
}
