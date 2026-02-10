<div class="p-10">
    <h1 class="text-3xl font-bold text-indigo-600 mb-6">Hexa Task Manager</h1>

    <ul class="space-y-4">
        <?php foreach ($tasks as $task): ?>
            <li class="p-4 bg-white shadow rounded-lg border-l-4 border-indigo-500 flex justify-between">
                <span><?= $task['title'] ?></span>
                <span class="text-sm font-bold uppercase"><?= $task['status'] ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</div>