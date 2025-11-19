<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Все предстоящие мероприятия - Tickets.ru</title>
    <link href="https://fonts.googleapis.com/css?family=Inter:400,500,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= getStylesPath() ?>">
    <style>
        .events-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .events-list-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            padding: 30px 40px;
        }

        .events-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .events-title {
            font-size: 28px;
            color: #333;
            margin: 0;
        }

        .close-button {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: #666;
        }
        
        .date-input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        
        .date-input:hover {
            border-color: #4a90e2;
        }

        .events-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            height: 240px;
        }

        .card-content {
            padding: 20px;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .card-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .card-details {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        
        .no-events {
            grid-column: span 3;
            text-align: center;
            padding: 50px 0;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <div class="logo-text">T</div>
            </div>
            <nav class="nav-menu">
                <a href="/">Главная</a>
                <a href="#">События</a>
            </nav>
        </div>
    </header>

    <div class="events-container">
        <div class="events-list-card">
            <div class="events-header">
                <h1 class="events-title">Все предстоящие мероприятия</h1>
                <div class="date-filter">
                    <input type="date" id="date-filter" name="date" class="date-input" value="<?= htmlspecialchars($dateFilter ?? '') ?>">
                    <?php if ($dateFilter): ?>
                        <a href="events" class="close-button" style="margin-left: 10px;">✕</a>
                    <?php endif; ?>
                </div>
                
                <script>
                    document.getElementById('date-filter').addEventListener('change', function() {
                        const selectedDate = this.value;
                        if (selectedDate) {
                            window.location.href = 'events?date=' + selectedDate;
                        } else {
                            window.location.href = 'events';
                        }
                    });
                </script>
            </div>
        </div>

        <div class="events-grid">
            <?php if (!empty($e)): ?>
                <?php foreach ($e as $event):
                    $ageRating = $event['age_rating'] > 0 ? $event['age_rating'] . '+' : '0+';
                ?>
                <div class="card">
                    <div class="card-content">
                        <h3 class="card-title"><a href="events/<?= $event['id'] ?>" style="color: inherit;"><?= htmlspecialchars($event['name']) ?></a></h3>
                        <div class="card-details">
                            <?= $event['category_name'] ?> • <?= $event['date'] ?> • <?= htmlspecialchars($event['location_name']) ?>
                        </div>
                        <div class="card-price-row">
                            <span class="card-price">₽ <?= number_format($event['price'], 0, '.', ' ') ?></span>
                            <span class="card-age"><?= $ageRating ?></span>
                            <span class="tickets-left">Осталось: <?= $event['ticket_current_count'] ?></span>
                        </div>
                        <div class="card-buttons">
                            <a href="buyout/<?= $event['id'] ?>/" class="btn btn-primary">Купить</a>
                            <a href="/events/<?= $event['id'] ?>/" class="btn btn-secondary">Подробнее</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-events">
                    <h3>Нет предстоящих событий</h3>
                    <p>
                        <?php if ($dateFilter): ?>
                            На выбранную дату нет событий. <a href="events">Показать все события</a>
                        <?php else: ?>
                            Скоро здесь появятся новые мероприятия
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
