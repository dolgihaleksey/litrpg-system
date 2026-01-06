<h2>Дерево Навыков</h2>

<div class="skills-container">
    <?php foreach ($skills as $key => $skill): ?>
    <div class="skill-card <?= $skill['level'] > 0 ? 'unlocked' : 'locked' ?>">
        <div class="skill-header">
            <h3><?= $skill['name'] ?> <small>(Lv. <?= $skill['level'] ?>/<?= $skill['max_level'] ?>)</small></h3>
            <?php if ($skill['level'] > 0): ?>
                <span class="skill-badge active">Изучено</span>
            <?php endif; ?>
        </div>
        
        <p class="skill-desc"><?= $skill['desc'] ?></p>
        
        <?php if (isset($skill['parent'])): ?>
            <p class="skill-req">Требуется: <?= $skills[$skill['parent']]['name'] ?> (Lv. <?= $skill['req_level'] ?>)</p>
        <?php endif; ?>

        <div class="skill-progress">
            <div class="skill-bar" style="width: <?= ($skill['level'] / $skill['max_level']) * 100 ?>%"></div>
        </div>

        <form method="post" action="index.php">
            <input type="hidden" name="action" value="upgrade_skill">
            <input type="hidden" name="skill_key" value="<?= $key ?>">
            
            <?php 
                $canUpgrade = false;
                // Проверка условий прокачки
                if ($hero['free_points'] > 0 && $skill['level'] < $skill['max_level']) {
                    if (!isset($skill['parent'])) {
                        $canUpgrade = true;
                    } else {
                        // Проверяем уровень родителя
                        $parentKey = $skill['parent'];
                        if ($skills[$parentKey]['level'] >= $skill['req_level']) {
                            $canUpgrade = true;
                        }
                    }
                }
            ?>

            <button type="submit" <?= $canUpgrade ? '' : 'disabled' ?>>
                <?= $skill['level'] == 0 ? 'Изучить' : 'Улучшить' ?> (+1 SP)
            </button>
        </form>
    </div>
    <?php endforeach; ?>
</div>

<style>
.skills-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
    padding: 20px 0;
}

.skill-card {
    border: 1px solid var(--system-blue);
    background: rgba(0, 20, 40, 0.6);
    padding: 15px;
    border-radius: 5px;
    position: relative;
    transition: all 0.3s;
}

.skill-card.locked {
    opacity: 0.7;
    border-color: #555;
}

.skill-card.unlocked {
    box-shadow: 0 0 10px rgba(0, 240, 255, 0.1);
}

.skill-header h3 {
    font-size: 1.1em;
    margin-bottom: 5px;
    border-bottom: none;
}

.skill-desc {
    font-size: 0.9em;
    color: #aaa;
    min-height: 40px;
}

.skill-req {
    font-size: 0.8em;
    color: #e74c3c;
    margin-bottom: 10px;
}

.skill-progress {
    background: #333;
    height: 5px;
    border-radius: 3px;
    margin-bottom: 15px;
    overflow: hidden;
}

.skill-bar {
    background: var(--system-blue);
    height: 100%;
    box-shadow: 0 0 5px var(--system-blue);
}
</style>