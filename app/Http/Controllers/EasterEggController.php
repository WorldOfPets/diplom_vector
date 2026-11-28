<?php

namespace App\Http\Controllers;

use App\Services\ContentProgressService;
use App\Support\EasterEggs;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EasterEggController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(EasterEggs::isEligible($request->user()), 404);

        $summary = app(ContentProgressService::class)->sync($request->user());

        return view('easter-eggs.index', [
            'eggs' => EasterEggs::collection($request->user(), $summary),
            'summary' => $summary,
            'found' => EasterEggs::foundCount($request->user(), $summary),
        ]);
    }

    public function find(Request $request, int $egg): JsonResponse
    {
        abort_unless(EasterEggs::isEligible($request->user()), 404);
        abort_unless(EasterEggs::exists($egg) && EasterEggs::isHidden($egg), 404);

        $find = EasterEggs::unlockHidden($request->user(), $egg);
        $meta = EasterEggs::all()[$egg];

        return response()->json([
            'ok' => true,
            'egg' => $egg,
            'title' => $meta['title'],
            'subtitle' => $meta['subtitle'],
            'description' => $meta['description'],
            'image' => asset(EasterEggs::image($egg)),
            'download' => route('easter-eggs.download', $egg),
            'found_at' => $find->found_at?->translatedFormat('j F Y'),
            'found' => EasterEggs::foundCount($request->user(), app(ContentProgressService::class)->sync($request->user())),
            'total' => count(EasterEggs::all()),
        ]);
    }

    public function download(Request $request, int $egg): BinaryFileResponse
    {
        abort_unless(EasterEggs::isEligible($request->user()), 404);
        abort_unless(EasterEggs::exists($egg), 404);
        abort_unless(EasterEggs::find($request->user(), $egg) !== null, 404);

        $path = public_path(EasterEggs::image($egg));

        abort_unless(is_file($path), 404);

        return response()->download($path, EasterEggs::downloadName($egg));
    }
}
