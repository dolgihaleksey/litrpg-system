<h2>Журнал задач</h2>

<!-- Форма добавления новой задачи -->
<div class="panel" style="margin-bottom: 20px; border-color: var(--system-green);">
    <h3 style="margin-top: 0; color: var(--system-green);">+ Добавить новую задачу</h3>
    <form method="POST">
        <input type="hidden" name="action" value="add_quest">
        
        <div style="margin-bottom: 10px;">
            <label>Название задачи:</label>
            <input type="text" name="title" required placeholder="Например: Изучить PHP Arrays" style="width: 100%; padding: 8px; background: #111; border: 1px solid #444; color: #fff;">
        </div>
        
        <div style="margin-bottom: 10px;">
            <label>Описание (опционально):</label>
            <input type="text" name="desc" placeholder="Детали задачи..." style="width: 100%; padding: 8px; background: #111; border: 1px solid #444; color: #fff;">
        </div>

        <div style="margin-bottom: 10px;">
            <label>Награда (XP):</label>
            <input type="number" name="reward" value="50" min="10" max="500" style="width: 100px; padding: 8px; background: #111; border: 1px solid #444; color: #fff;">
        </div>

        <button type="submit" class="btn" style="border-color: var(--system-green); color: var(--system-green);">Создать задачу</button>
    </form>
</div>

<hr style="border-color: #333; margin: 20px 0;">

<!-- Список задач -->
<?php if (empty($active_quests)): ?>
    <p style="text-align: center; color: #777;">Активных задач нет. Самое время поставить новую цель!</p>
<?php else: ?>
    <div style="display: grid; gap: 15px;">
        <?php foreach ($active_quests as $index => $quest): ?>
        <div class="quest-card" style="position: relative;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <h3 style="margin: 0 0 5px 0; color: var(--system-blue);"><?= htmlspecialchars($quest['title']) ?></h3>
                    <p class="quest-desc" style="margin: 0; color: #aaa;"><?= htmlspecialchars($quest['desc']) ?></p>
                </div>
                <div style="text-align: right;">
                    <span style="color: var(--system-green); font-weight: bold;">+<?= $quest['reward'] ?? 10 ?> XP</span>
                </div>
            </div>
            
            <?php if(isset($quest['progress'])): ?>
                <div class="quest-progress" style="margin-top: 10px; font-size: 0.9em; color: #888;">
                    Прогресс: <?= $quest['progress'] ?>
                </div>
            <?php endif; ?>

            <div style="margin-top: 15px; text-align: right;">
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="complete_quest">
                    <input type="hidden" name="quest_index" value="<?= $index ?>">
                    <button type="submit" class="btn">✅ Выполнить</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
