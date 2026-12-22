<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:30'],
            'category' => ['required', 'string', 'max:30'],
            'priority' => ['required', 'in:high,medium,low'],
            'due_date' => ['nullable', 'date'],
        ], [
            'name.required' => 'O nome da tarefa é obrigatório.',
            'name.max' => 'O nome pode ter no máximo 30 caracteres.',
            'category.required' => 'A categoria é obrigatória.',
            'category.max' => 'A categoria pode ter no máximo 30 caracteres.',
            'priority.required' => 'Escolha uma prioridade.',
            'priority.in' => 'A prioridade selecionada é inválida.',
            'due_date.date' => 'Informe uma data válida.',
        ]);

        Task::create($validated);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Tarefa criada com sucesso!');
    }
}
