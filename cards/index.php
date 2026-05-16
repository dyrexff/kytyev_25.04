<?php
$users = [
    [
        "name" => "Алексей Смирнов",
        "age" => 24,
        "email" => "alexey.smirnov@mail.ru",
        "city" => "Москва"
    ],
    [
        "name" => "Мария Иванова",
        "age" => 29,
        "email" => "maria.ivanova@mail.ru",
        "city" => "Санкт-Петербург"
    ],
    [
        "name" => "Дмитрий Кузнецов",
        "age" => 31,
        "email" => "dmitry.kuznetsov@mail.ru",
        "city" => "Казань"
    ],
    [
        "name" => "Анна Петрова",
        "age" => 22,
        "email" => "anna.petrova@mail.ru",
        "city" => "Новосибирск"
    ],
    [
        "name" => "Игорь Волков",
        "age" => 27,
        "email" => "igor.volkov@mail.ru",
        "city" => "Екатеринбург"
    ]
];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Карточки пользователей</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef3f8;
            color: #222;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #1f3c88;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .card {
            background: #ffffff;
            border: 2px solid #d7e2f0;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: #1f7ae0;
        }

        .user-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 12px;
            color: #1f3c88;
        }

        .email {
            margin-bottom: 10px;
        }

        .email a {
            color: #1f7ae0;
            text-decoration: none;
            font-weight: bold;
        }

        .email a:hover {
            text-decoration: underline;
        }

        .city {
            font-size: 16px;
            color: #444;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Список пользователей</h1>

    <div class="cards">
        <?php
        foreach ($users as $user) {
            echo '<div class="card">';
            echo '<div class="user-title">' . htmlspecialchars($user["name"]) . ', ' . htmlspecialchars($user["age"]) . ' лет</div>';
            echo '<div class="email">Email: <a href="mailto:' . htmlspecialchars($user["email"]) . '">' . htmlspecialchars($user["email"]) . '</a></div>';
            echo '<div class="city">Город: ' . htmlspecialchars($user["city"]) . '</div>';
            echo '</div>';
        }
        ?>
    </div>
</div>

</body>
</html>