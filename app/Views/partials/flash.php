<?php foreach (get_flash() as $message): ?>
    <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
<?php endforeach; ?>
