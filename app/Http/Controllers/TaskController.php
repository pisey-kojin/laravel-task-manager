<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;

class TaskController extends Controller
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * タスク保存（プロジェクトに紐付け）
     */

    public function store(StoreTaskRequest $request, project $project)
    {
        // プロジェクトの所有者か確認
        $this->authorize('view', $project);

        $project->tasks()->create([
            'name' => $request->validated()['name'],
            'status' => 0 //　デフォルトは未着手
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'タスクを追加しました');
    }

    /**
     * タスク更新（名前変更）
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        // タスクのプロジェクト所有者か確認
        $this->authorize('view', $task->project);

        $task->update($request->validated());

        return redirect()
            ->route('projects.show', $task->project)
            ->with('success', 'タスクを更新しました');
    }

    /**
     * 　タスクのステータス更新
     */
    public function updateStatus(Request $request, Task $task)
    {
        $this->authorize('view', $task->project);

        $validated = $request->validate([
            'status' => 'required|integer|in:0,1,2'
        ]);

        $task->update($validated);

        return redirect()
            ->route('projects.show', $task->project)
            ->with('success', 'ステータスを更新しました');
    }

    public function destroy(Task $task)
    {
        $this->authorize('view', $task->project);

        $projectId = $task->project_id;
        $task->delete();

        return redirect()
            ->route('projects.show', $projectId)
            ->with('success', 'タスクを削除しました');
    }
}
