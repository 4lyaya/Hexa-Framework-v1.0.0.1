<?php

namespace Hexa\App\Transport\Controllers;

use Hexa\Core\Controller;
use Hexa\App\Models\Task;

class TaskController extends Controller
{
    protected Task $task;

    public function __construct()
    {
        $this->task = new Task();
    }

    // 1. READ: Tampilkan semua task
    public function index()
    {
        $tasks = (new Task())->all(); // Langsung tarik semua data
        return $this->render('tasks.index', compact('tasks'));
    }

    public function store($request)
    {
        $data = $this->validate($request, ['title' => 'required']);

        (new Task())->create([
            'title' => $data['title'],
            'status' => 'pending'
        ]);

        return redirect('tasks');
    }
}