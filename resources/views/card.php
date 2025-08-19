<div class="model-card">
    <div class="model-image">
        <img src="<?= htmlspecialchars($model->getPhotoUrl()) ?>" 
             alt="<?= htmlspecialchars($model->getName()) ?>"
             onerror="this.src='https://konti.ua/download/golden-lily-trufie_1.jpg'">
    </div>
    <div class="model-info">
        <h3><?= htmlspecialchars($model->getName()) ?></h3>
        <p class="age"><?= $model->getAge() ?> лет</p>
        <p class="description"><?= htmlspecialchars($model->getDescription()) ?></p>
        <div class="services">
            <?php foreach ($model->getServices() as $service): ?>
                <span class="service"><?= htmlspecialchars($service) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</div>
