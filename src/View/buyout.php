<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Покупка билета - Tickets.ru</title>
    <link href="https://fonts.googleapis.com/css?family=Inter:400,500,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= getStylesPath() ?>">
    <style>
        .buyout-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .buyout-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .event-image {
            width: 100%;
            height: auto;
            max-height: 300px;
            object-fit: cover;
        }

        .buyout-content {
            padding: 30px 40px 40px;
        }

        .event-title {
            font-size: 28px;
            margin-bottom: 15px;
            color: #333;
        }

        .event-type {
            color: #666;
            margin-bottom: 15px;
        }

        .event-details {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 20px;
        }

        .detail-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .detail-label {
            color: #666;
        }

        .detail-value {
            color: #333;
        }

        .price {
            color: #4a90e2;
            font-size: 24px;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .age-rating {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            color: #666;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #666;
            font-size: 14px;
        }

        .form-input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        .submit-button {
            background: #4a90e2;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            min-width: 150px;
            display: block;
            margin-left: auto;
        }
        
        .error-message {
            color: #e74c3c;
            margin-bottom: 20px;
            padding: 20px;
            background-color: #fdf2f2;
            text-align: center;
        }
        
        .tickets-left {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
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
                <a href="main">Главная</a>
                <a href="events">События</a>
            </nav>
        </div>
    </header>

    <div class="buyout-container">
        <?php if (!empty($message)): ?>
            <div class="error-message">
                <h2><?= htmlspecialchars($message) ?></h2>
                <a href="events" class="btn btn-primary">Вернуться к списку событий</a>
            </div>

            <?php die();?>
        <?php endif; ?>

        <?php if (isset($e) && $e): ?>
            <div class="buyout-card">
                <img src="<?= htmlspecialchars('/' . $e['image_path']) ?>" alt="<?= htmlspecialchars($e['name']) ?>" class="event-image">
                
                <div class="buyout-content">
                    <h1 class="event-title"><?= htmlspecialchars($e['name']) ?></h1>
                    <div class="event-type"><?= htmlspecialchars($e['category_name']) ?></div>
                    
                    <div class="event-details">
                        <div class="detail-row">
                            <div class="detail-label">Дата:</div>
                            <div class="detail-value"><?= $e['date'] ?></div>
                        </div>
                        
                        <div class="detail-row">
                            <div class="detail-label"><?= htmlspecialchars($e['location_name']) ?></div>
                            <div class="detail-value"><?= htmlspecialchars($e['location_address'] ?? '') ?></div>
                        </div>
                    </div>
                    
                    <div class="price">
                        <span>₽ <?= number_format($e['price'], 0, '.', ' ') ?></span>
                        <span class="age-rating"><?= $e['age_rating'] > 0 ? $e['age_rating'] . '+' : '0+' ?></span>
                    </div>
                    
                    <div class="tickets-left">
                        Осталось билетов: <?= $e['ticket_current_count'] ?>
                    </div>
                    
                    <form method="POST" action="/buyout/<?=$e['id']?>/process/">
                        <div class="form-group">
                            <label for="email" class="form-label">Email для получения билета</label>
                            <input type="email" id="email" name="email" class="form-input" required>
                        </div>
                        
                        <button type="submit" class="submit-button">Подтвердить</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
