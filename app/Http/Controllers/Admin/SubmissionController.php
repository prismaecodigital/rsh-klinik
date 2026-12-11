<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubmissionResource;
use App\Models\Submission;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;

class SubmissionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:submissions.view', only: ['index', 'show']),
        ];
    }

    public function index(): Response
    {
        return Inertia::render('Submission/Index', [
            'submissions' => SubmissionResource::collection(Submission::latest()->paginate(15)),
        ]);
    }

    public function show(Submission $submission): Response
    {
        return Inertia::render('Submission/Show', [
            'submission' => new SubmissionResource($submission),
        ]);
    }
}
