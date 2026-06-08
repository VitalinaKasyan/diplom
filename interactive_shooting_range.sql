-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Июн 08 2026 г., 23:27
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `interactive_shooting_range`
--

-- --------------------------------------------------------

--
-- Структура таблицы `admin_logs`
--

CREATE TABLE `admin_logs` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `target_table` varchar(50) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `admin_logs`
--

INSERT INTO `admin_logs` (`id`, `admin_id`, `action`, `target_table`, `record_id`, `ip_address`, `created_at`) VALUES
(1, 1, 'UPDATE', 'users', 3, '127.0.0.1', '2026-06-03 16:09:11'),
(2, 1, 'APPROVE', 'reviews', 1, '127.0.0.1', '2026-06-02 16:09:11'),
(3, 2, 'UPDATE', 'events', 2, '127.0.0.1', '2026-06-01 16:09:11');

-- --------------------------------------------------------

--
-- Структура таблицы `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `date` date NOT NULL,
  `time_slot` varchar(30) NOT NULL,
  `status` enum('active','completed','cancelled') DEFAULT 'active',
  `booking_code` varchar(10) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_status` varchar(20) DEFAULT 'paid',
  `total_price` decimal(10,2) DEFAULT 0.00,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `event_id`, `date`, `time_slot`, `status`, `booking_code`, `created_at`, `payment_status`, `total_price`, `quantity`) VALUES
(17, 8, 2, '2026-06-09', '14:00:00', 'active', 'BKDCA86189', '2026-06-08 17:43:11', 'paid', 2500.00, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `event_id`, `quantity`, `status`, `created_at`) VALUES
(23, 8, 3, 1, 'pending', '2026-06-08 17:43:22');

-- --------------------------------------------------------

--
-- Структура таблицы `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `image_path` varchar(255) DEFAULT NULL,
  `max_tickets` int(11) DEFAULT 50,
  `sold_tickets` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `event_date`, `event_time`, `price`, `image_path`, `max_tickets`, `sold_tickets`, `created_at`) VALUES
(1, 'Меткий стрелок', 'Уникальное соревнование по лазерной стрельбе. Атмосфера, драйв и адреналин гарантированы!', '2026-06-07', '20:00:00', 1500.00, 'event1.jpg', 30, 2, '2026-06-04 16:09:11'),
(2, 'Мастер-класс \"Снайпер\"', 'Обучение точной стрельбе от профессиональных инструкторов. Научитесь попадать в цель с первого раза!', '2026-06-09', '14:00:00', 2500.00, 'event2.jpg', 20, 11, '2026-06-04 16:09:11'),
(3, 'Командный тимбилдинг', 'Корпоративное мероприятие для команд. Идеально для сплочения коллектива и отличного настроения.', '2026-06-11', '10:00:00', 3000.00, 'event3.jpg', 50, 0, '2026-06-04 16:09:11'),
(4, 'Лекция о снаряжении', 'Наши инструктора расскажут вам и вашим детям о снаряжении, оружии и о всём, что есть у нас в тире.', '2026-06-14', '12:00:00', 1000.00, 'event4.jpg', 40, 0, '2026-06-04 16:09:11'),
(5, 'Сборка и разборка', 'Программа для тех, кто хочет научиться сборке и разборке любого оружия.', '2026-06-18', '11:00:00', 2000.00, 'event5.jpg', 60, 0, '2026-06-04 16:09:11'),
(6, 'Детский турнир', 'Крутое мероприятие с аниматорми для ваших детей.', '2026-06-25', '19:00:00', 1500.00, 'event6.jpg', 15, 0, '2026-06-04 16:09:11'),
(7, 'Лекция о снаряжении', 'Наши инструктора расскажут вам и вашим детям о снаряжении, оружии и о всём, что есть у нас в тире.', '2026-06-10', '15:00:00', 1000.00, 'event4.jpg', 40, 0, '2026-06-08 19:41:57'),
(8, 'Детский турнир', 'Крутое мероприятие с аниматорми для ваших детей.', '2026-06-09', '11:00:00', 1500.00, 'event6.jpg', 15, 0, '2026-06-08 19:42:26'),
(9, 'Меткий стрелок', 'Уникальное соревнование по лазерной стрельбе. Атмосфера, драйв и адреналин гарантированы!', '2026-06-11', '15:30:00', 1500.00, 'event1.jpg', 30, 0, '2026-06-08 19:43:29'),
(10, 'Сборка и разборка', 'Мастер-класс по сборке и разборке оружия от профессиональных инструкторов.', '2026-06-12', '18:00:00', 1500.00, 'event5.jpg', 15, 0, '2026-06-08 19:44:02');

-- --------------------------------------------------------

--
-- Структура таблицы `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(200) DEFAULT NULL,
  `category` varchar(50) DEFAULT 'general',
  `views` int(11) DEFAULT 0,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `gallery`
--

INSERT INTO `gallery` (`id`, `image_path`, `caption`, `category`, `views`, `uploaded_at`) VALUES
(1, 'gallery1.jpg', 'Основной зал с лазерными мишенями', 'interior', 0, '2026-06-04 16:09:11'),
(2, 'gallery2.jpg', 'Соревнования среди профессионалов', 'events', 0, '2026-06-04 16:09:11'),
(3, 'gallery3.jpg', 'Детская зона с безопасным оборудованием', 'kids', 0, '2026-06-04 16:09:11'),
(4, 'gallery4.jpg', 'Мастер-класс \"Снайпер\"', 'events', 0, '2026-06-04 16:09:11'),
(5, 'gallery5.jpg', 'Современное оборудование', 'equipment', 0, '2026-06-04 16:09:11'),
(6, 'gallery6.jpg', 'Новинки нашего тира', 'events', 0, '2026-06-04 16:09:11');

-- --------------------------------------------------------

--
-- Структура таблицы `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `published_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `image_path`, `published_at`) VALUES
(1, 'Открытие нового зала', 'Мы рады сообщить об открытии нового интерактивного зала с улучшенной лазерной системой. Приходите тестировать первыми!', 'news1.jpg', '2026-06-04 16:09:11'),
(2, 'Скидка 20% для студентов', 'В честь Дня студента мы дарим скидку 20% на все сеансы до конца июня. Предъявите студенческий билет на кассе и наслаждайтесь стрельбой по специальной цене.', 'new2.jpg', '2026-06-01 16:09:11'),
(3, 'Новые сценарии', 'Мы добавили 5 новых сценариев: \"Зомби-апокалипсис\", \"Спецназ\", \"Ковбойский дуэль\", \"Киберпанк\" и \"Вторая мировая\". Каждый сценарий — это уникальная история и атмосфера.', 'news3.jpg', '2026-05-28 16:09:11'),
(4, 'Подарочные сертификаты', 'Теперь вы можете приобрести подарочные сертификаты на любое количество сеансов. Отличный подарок для друзей и коллег! Подробности уточняйте на кассе.', 'news4.jpg', '2026-05-21 16:09:11');

-- --------------------------------------------------------

--
-- Структура таблицы `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` between 1 and 5),
  `comment` text NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `username`, `rating`, `comment`, `status`, `created_at`) VALUES
(1, 3, 'ivan_petrov', 5, 'Отличный тир! Был с друзьями, всем очень понравилось. Инструкторы профессиональные, оборудование современное. Обязательно придём ещё!', 'approved', '2026-06-02 16:09:11'),
(2, 4, 'maria_s', 4, 'Хорошее место для активного отдыха. Немного дороговато, но впечатления того стоят. В следующий раз возьму больше друзей.', 'approved', '2026-05-30 16:09:11'),
(4, NULL, 'Дмитрий', 5, 'Впервые был в лазерном тире, очень понравилось. Инструктор всё подробно объяснил, помог выбрать оружие. 10 из 10!', 'approved', '2026-05-20 16:09:11'),
(7, 8, 'Паша', 5, 'Ходили с сыном, все понравилось!', 'pending', '2026-06-06 14:33:44'),
(8, 6, 'вася', 5, 'Прикольно)', 'approved', '2026-06-08 16:37:24');

-- --------------------------------------------------------

--
-- Структура таблицы `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'hero_background', 'hero-bg.jpg', '2026-06-04 16:09:11'),
(2, 'about_image', 'about.jpg', '2026-06-04 16:09:11'),
(3, 'phone', '+7 (999) 123-45-67', '2026-06-04 16:09:11'),
(4, 'email', 'info@tir.ru', '2026-06-04 16:09:11'),
(5, 'address', 'г. Москва, ул. Примерная, 1', '2026-06-04 16:09:11'),
(6, 'working_hours', 'Ежедневно 10:00 - 22:00', '2026-06-04 16:09:11'),
(7, 'instagram', 'https://instagram.com/tir', '2026-06-04 16:09:11'),
(8, 'telegram', 'https://t.me/tir', '2026-06-04 16:09:11'),
(9, 'youtube', 'https://youtube.com/tir', '2026-06-04 16:09:11');

-- --------------------------------------------------------

--
-- Структура таблицы `tickets`
--

CREATE TABLE `tickets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('paid','cancelled') DEFAULT 'paid',
  `purchase_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `ticket_code` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `tickets`
--

INSERT INTO `tickets` (`id`, `user_id`, `event_id`, `quantity`, `total_price`, `status`, `purchase_date`, `ticket_code`) VALUES
(1, 3, 1, 2, 3000.00, 'paid', '2026-06-03 16:09:11', 'TKT001');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role_id` int(11) DEFAULT 1 COMMENT '1=user, 2=moderator, 3=admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `phone`, `role_id`, `created_at`) VALUES
(1, 'admin', 'admin@tir.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+7 (999) 111-11-11', 3, '2026-06-04 16:09:11'),
(2, 'moderator', 'moderator@tir.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+7 (999) 222-22-22', 2, '2026-06-04 16:09:11'),
(3, 'ivan_petrov', 'ivan@mail.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+7 (999) 333-33-33', 1, '2026-06-04 16:09:11'),
(4, 'maria_s', 'maria@mail.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+7 (999) 444-44-44', 1, '2026-06-04 16:09:11'),
(5, 'alex_k', 'alex@mail.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+7 (999) 555-55-55', 1, '2026-06-04 16:09:11'),
(6, 'вася', 'vasya@mail.ru', '$2y$10$z/xziEi.MUXvPLZc/bRin./GpDQPwivYlU.GMAkJ0W2CuCNbaUovC', '88005553535', 1, '2026-06-04 17:26:46'),
(8, 'Паша', '123@gmail.com', '$2y$10$6d8499PXBclF/uZPsyFrm.owbJkq9hPdM/B5VZ.9BwGE/pb9PjSGq', '88001001010', 3, '2026-06-06 14:18:14');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_admin` (`admin_id`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_created` (`created_at`);

--
-- Индексы таблицы `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_code` (`booking_code`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_date` (`date`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_code` (`booking_code`);

--
-- Индексы таблицы `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Индексы таблицы `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_date` (`event_date`),
  ADD KEY `idx_price` (`price`);

--
-- Индексы таблицы `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category`);

--
-- Индексы таблицы `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_published` (`published_at`);

--
-- Индексы таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_rating` (`rating`),
  ADD KEY `idx_created` (`created_at`);

--
-- Индексы таблицы `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Индексы таблицы `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_code` (`ticket_code`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_event` (`event_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `admin_logs`
--
ALTER TABLE `admin_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT для таблицы `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT для таблицы `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD CONSTRAINT `admin_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tickets_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
