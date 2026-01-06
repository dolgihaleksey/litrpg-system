<h2>Текущие задачи</h2>

<?php if (empty($active_quests)): ?>
    <p>Нет активных заданий.</p>
<?php else: ?>
    <?php foreach ($active_quests as $quest): ?>
    <div class="quest-card">
        <h3><?= $quest['title'] ?></h3>
        <p class="quest-desc"><?= $quest['desc'] ?></p>
        <?php if(isset($quest['progress'])): ?>
            <div class="quest-progress">
                Прогресс: <?= $quest['progress'] ?>
            </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
<?php endif; ?>