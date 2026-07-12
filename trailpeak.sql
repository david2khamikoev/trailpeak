-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.0
-- Время создания: Июл 12 2026 г., 22:37
-- Версия сервера: 8.0.44
-- Версия PHP: 8.5.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `trailpeak`
--

-- --------------------------------------------------------

--
-- Структура таблицы `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password_hash`) VALUES
(1, 'admin', '$2y$10$b8Fzjiiq2hcQ8uflt0dTSusMpN6ytVd3DuvlBSoH/iBfaTrHGHuXm');

-- --------------------------------------------------------

--
-- Структура таблицы `comments`
--

CREATE TABLE `comments` (
  `id` int NOT NULL,
  `route_id` int NOT NULL,
  `author_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` int NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ;

--
-- Дамп данных таблицы `comments`
--

INSERT INTO `comments` (`id`, `route_id`, `author_name`, `rating`, `comment`, `created_at`) VALUES
(12, 9, 'Толян', 5, 'мне понравилось было очень классно итд', '2026-07-10 20:16:16'),
(13, 9, 'Давид', 4, 'нормально, пойдет', '2026-07-12 18:46:55');

-- --------------------------------------------------------

--
-- Структура таблицы `places`
--

CREATE TABLE `places` (
  `id` int NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `region` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `places`
--

INSERT INTO `places` (`id`, `name`, `country`, `region`, `category`, `short_description`, `description`, `image_url`, `created_at`) VALUES
(7, '«Этот волшебный Цей» — тур в мини-группе: ущелья и Сказский ледник', 'Россия', 'Республика Северная Осетия-Алания', 'Ущелье', 'цей', 'На высоте около 2000 метров находится одно из удивительных мест Северной Осетии — Цейское ущелье. Оно поразит любого своими видами, близостью ледников и таинственностью святилищ. Более 100 лет ущелье осваивается как курорт, с 30-х годов как альпинистский, а с 70-х горнолыжный центр. Заснеженные вершины гор свыше 4000 метров завораживают и навсегда остаются в памяти.\r\n\r\nВ Священное ущелье\r\nНаш путь пройдет через Алагирское ущелье. Мы увидим скульптуру Ныхасы Уастырджи — скульптура покровителя путников, воинов и мужчин. Он закреплен прямо на скале и возвышается над дорогой.\r\nДалее мы отправимся к Сказскому леднику к нему возможно подняться на канатной дороге(оплачивается дополнительно). Раньше подойти к языку ледника можно было без специальной подготовки. Сейчас ледник отступает, чтобы добраться до него нужны специальная обувь и подготовка.\r\n\r\nТакже вы увидите знаменитые арт-объекты Осетии — «Рог изобилия», «Берегите природу». А на обратном пути посетим термальные источники «Ганах», где вы сможете расслабиться после нашего насыщенного путешествия.', 'https://7d9e88a8-f178-4098-bea5-48d960920605.selcdn.net/97fb6ad7-354c-4a60-9105-d18991e5ffc2/-/format/webp/-/resize/480x/', '2026-07-12 18:53:14'),
(8, 'Згидский перевал', 'Россия', 'Республика Северная Осетия-Алания', 'Перевал', 'Высокогорный маршрут через старые шахтерские поселки с панорамами Главного Кавказского хребта.', 'Высокогорный маршрут через старые шахтерские поселки с панорамами Главного Кавказского хребта.', 'https://avatars.mds.yandex.net/i?id=191e47f5425fad267f7cc34123c5dd00_l-4407700-images-thumbs&n=13', '2026-07-12 19:04:31');

-- --------------------------------------------------------

--
-- Структура таблицы `routes`
--

CREATE TABLE `routes` (
  `id` int NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `region` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `difficulty` enum('Лёгкий','Средний','Сложный','Экстремальный') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Средний',
  `length_km` decimal(6,1) NOT NULL,
  `duration` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `season` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_new` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `routes`
--

INSERT INTO `routes` (`id`, `name`, `country`, `region`, `difficulty`, `length_km`, `duration`, `season`, `short_description`, `description`, `image_url`, `is_new`, `created_at`) VALUES
(9, 'Восхождение на г.Казбек', 'Россия', 'Республика Северная Осетия Алния', 'Сложный', 12.0, '7-9ч', 'Лето', 'сложное восхождение', 'горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы горы', 'https://avatars.mds.yandex.net/i?id=1a863d01f5279f63839817daf3745d65_l-10414208-images-thumbs&n=13', 0, '2026-07-10 20:09:50'),
(10, 'Мидаграбинские водопады', 'Россия', 'Республика Северная Осетия-Алания', 'Средний', 15.0, '3ч', 'Лето', 'бульбульбуль', 'бульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбульбуль', 'https://avatars.mds.yandex.net/i?id=dd62c095e690be2face204be0c274cb3_l-12516072-images-thumbs&n=13', 1, '2026-07-12 18:44:05'),
(11, 'Кармадонское ущелье', 'Россия', 'Республика Северная Осетия-Алания', 'Сложный', 13.0, '5ч', 'Весна', 'Ущелье поражает суровой красотой. Здесь находятся памятные места, связанные со сходом ледника Колка в 2002 году', 'Ущелье поражает суровой красотой. Здесь находятся памятные места, связанные со сходом ледника Колка в 2002 году.', 'https://7d9e88a8-f178-4098-bea5-48d960920605.selcdn.net/bfd68c75-fd87-4aa3-82cb-462714f07a7b/-/format/webp/-/resize/1300x/', 1, '2026-07-12 18:58:41'),
(12, 'Мамисонское ущелье', 'Россия', 'Республика Северная Осетия-Алания', 'Лёгкий', 4.0, '2ч', 'Зима', 'Прекрасное ущелье удивляющее своей красотой', 'Высокогорная долина с панорамными видами, минеральными источниками и старинными селениями.', 'https://avatars.mds.yandex.net/i?id=3c41696a767d1be3aa9ef2b10c15fb240cb81512-5249548-images-thumbs&n=13', 1, '2026-07-12 19:00:09');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Индексы таблицы `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_route` (`route_id`);

--
-- Индексы таблицы `places`
--
ALTER TABLE `places`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `places`
--
ALTER TABLE `places`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `routes`
--
ALTER TABLE `routes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `fk_route` FOREIGN KEY (`route_id`) REFERENCES `routes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
