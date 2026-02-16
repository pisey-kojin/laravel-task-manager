<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $project->name }}
                </h2>
                @if($project->description)
                    <p class="text-sm text-gray-600 mt-1">{{ $project->description }}</p>
                @endif
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('projects.edit', $project) }}" class="text-indigo-600 hover:text-indigo-900">
                    プロジェクト編集
                </a>
                <a href="{{ route('projects.index') }}" class="text-gray-600 hover:text-gray-900">
                    ← 一覧に戻る
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- 成功メッセージ --}}
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            {{-- タスク追加フォーム --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">タスクを追加</h3>
                    <form action="{{ route('projects.tasks.store', $project) }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="text" 
                               name="name" 
                               placeholder="タスク名を入力" 
                               value="{{ old('name') }}"
                               class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               required>
                        <button type="submit" 
                                class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded whitespace-nowrap">
                            ＋ 追加
                        </button>
                    </form>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- タスク一覧 --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">タスク一覧</h3>
                    
                    @if($project->tasks->isEmpty())
                        <p class="text-gray-500 text-center py-8">タスクはありません。上のフォームから追加してください。</p>
                    @else
                        <div class="space-y-3">
                            @foreach($project->tasks as $task)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
                                    
                                    {{-- 左側：ステータス + タスク名 --}}
                                    <div class="flex items-center gap-4 flex-1">
                                        {{-- ステータス選択 --}}
                                        <form action="{{ route('tasks.updateStatus', $task) }}" method="POST" class="flex items-center">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" 
                                                    onchange="this.form.submit()" 
                                                    class="rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                <option value="0" {{ $task->status == 0 ? 'selected' : '' }}>⚪ 未着手</option>
                                                <option value="1" {{ $task->status == 1 ? 'selected' : '' }}>🔵 着手中</option>
                                                <option value="2" {{ $task->status == 2 ? 'selected' : '' }}>✅ 完了</option>
                                            </select>
                                        </form>
                                        
                                        {{-- タスク名（インライン編集） --}}
                                        <form action="{{ route('tasks.update', $task) }}" method="POST" class="flex-1">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" 
                                                   name="name" 
                                                   value="{{ $task->name }}" 
                                                   class="w-full rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                   onchange="this.form.submit()"
                                                   onblur="this.form.submit()">
                                        </form>
                                    </div>

                                    {{-- 右側：削除ボタン --}}
                                    <div class="ml-4">
                                        <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-600 hover:text-red-900 text-sm"
                                                    onclick="return confirm('このタスクを削除しますか？')">
                                                削除
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- 進捗サマリー --}}
                        <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                            @php
                                $total = $project->tasks->count();
                                $completed = $project->tasks->where('status', 2)->count();
                                $inProgress = $project->tasks->where('status', 1)->count();
                                $pending = $project->tasks->where('status', 0)->count();
                            @endphp
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <div class="text-2xl font-bold text-gray-700">{{ $pending }}</div>
                                    <div class="text-sm text-gray-500">未着手</div>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-blue-600">{{ $inProgress }}</div>
                                    <div class="text-sm text-gray-500">着手中</div>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-green-600">{{ $completed }}</div>
                                    <div class="text-sm text-gray-500">完了</div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>