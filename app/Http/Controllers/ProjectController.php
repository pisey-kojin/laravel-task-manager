<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
// use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;

class ProjectController extends Controller
{
    // use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    use AuthorizesRequests, ValidatesRequests;

    // public function index()
    // {
    //     /** @var App\Models\User() */
    //     $user = Auth::user();
    //     $projects = $user->projects()->latest()->paginate(5);

    //     return view('projects.index', compact('projects'));
    // }

    public function index()
    {
        $projects = request()->user()
            ->projects()
            ->with('tasks') // N+1問題対策
            ->latest()
            ->paginate(5);

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(StoreProjectRequest $request)
    {
        $project = $request->user()->projects()->create(
            $request->validated()
        );

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'プロジェクトを作成しました');
    }

    /**
     * プロジェクト詳細表示（タスク一覧含む）
     */
    public function show(Project $project)
    {
        $this->authorize('view', $project);

        // タスクをステータス順に並び替え
        $project->load(['tasks' => function ($query) {
            $query->orderBy('status')->latest();
        }]);

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);
        return view('projects.edit', compact('project'));
    }

    public function update(Project $project, UpdateProjectRequest $request)
    {
        $this->authorize('update', $project);
        $project->update($request->validated());

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'プロジェクトを更新しました');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'プロジェクトを削除しました');
    }
}
