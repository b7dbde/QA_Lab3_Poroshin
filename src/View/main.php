<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Tickets.ru</title>
    <link href="https://fonts.googleapis.com/css?family=Inter:400,500,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= getStylesPath() ?>">
    <style>
        .hero {
            background-image: url(../static/concert-hall.png);
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            padding: 0 20px;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .hero p {
            font-size: 20px;
            line-height: 1.4;
        }

        .events-section {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .events-title {
            text-align: center;
            font-size: 36px;
            color: #333;
            margin-bottom: 40px;
        }.hero {
            background-image: url(../static/concert-hall.png);
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            padding: 0 20px;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .hero p {
            font-size: 20px;
            line-height: 1.4;
        }

        .events-section {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .events-title {
            text-align: center;
            font-size: 36px;
            color: #333;
            margin-bottom: 40px;
        }

        .view-all {
            text-align: center;
            margin-top: 40px;
        }

        .view-all a {
            color: #4a90e2;
            font-size: 19px;
        }

        .view-all a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="hero">
        <div class="hero-content">
            <h1>Добро пожаловать на Tickets.ru!</h1>
            <p>Покупайте билеты на концерты, театральные постановки и выставки вашего города – быстро и удобно.</p>
        </div>
    </div>

    <div class="events-section">
        <h2 class="events-title">Ближайшие события</h2>
        
        <div class="events-grid">
            <div class="main-card">
                <img class="card-image" src="<?= htmlspecialchars('../' . $mainEvent['image_path']) ?>">
                <div class="card-content">
                    <h3 class="card-title">
                        <a href="events/<?= $mainEvent['id'] ?>" style="color: inherit;">
                            <?= htmlspecialchars($mainEvent['name']) ?>
                        </a>
                    </h3>
                    <div class="card-details">
                        <?= $mainEvent['category_name'] ?>
                         • <?= $mainEvent['date'] ?>
                         • <?= htmlspecialchars($mainEvent['location_name']) ?>
                    </div>
                    <div class="card-price-row">
                        <span class="card-price">₽ <?= number_format($mainEvent['price'], 0, '.', ' ') ?></span>
                        <span class="card-age"><?= $mainEvent['age_rating'] ?></span>
                        <span style="color: #666; font-size: 14px;">Осталось: <?= $mainEvent['ticket_current_count'] ?></span>
                    </div>
                    <div class="card-buttons">
                        <a href="buyout/<?= $mainEvent['id'] ?>" class="btn btn-primary">Купить</a>
                        <a href="events/<?= $mainEvent['id'] ?>" class="btn btn-secondary">Подробнее</a>
                    </div>
                </div>
            </div>

            <div class="side-cards">
                <?php
                foreach ($e as $event):
                    $formattedDate = $event['date'];
                    $ageRating = $event['age_rating'] . '+';
                ?>
                <div class="card">
                    <div class="card-content">
                        <h3 class="card-title">
                            <a href="events/<?= $event['id'] ?>" style="color: inherit;">
                                <?= htmlspecialchars($event['name']) ?>
                            </a>
                        </h3>
                        <div class="card-details">
                            <?= $event['category_name'] ?> 
                            • <?= $formattedDate ?> 
                            • <?= htmlspecialchars($event['location_name']) ?>
                        </div>
                        <div class="card-price-row">
                            <span class="card-price">₽ <?= number_format($event['price'], 0, '.', ' ') ?></span>
                            <span class="card-age"><?= $ageRating ?></span>
                            <span class="tickets-left">Осталось: <?= $event['ticket_current_count'] ?></span>
                        </div>
                        <div class="card-buttons">
                            <a href="buyout/<?= $event['id'] ?>" class="btn btn-primary">Купить</a>
                            <a href="events/<?= $event['id'] ?>" class="btn btn-secondary">Подробнее</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="view-all">
            <a href="events">Посмотреть все предстоящие мероприятия</a>
        </div>
    </div>
</body>
</html>
