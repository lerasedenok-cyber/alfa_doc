-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Дек 01 2026 г., 18:21
-- Версия сервера: 10.11.19-MariaDB
-- Версия PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `alfa_docs_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `approvals`
--

CREATE TABLE `approvals` (
  `id_approval` int(11) NOT NULL,
  `stage_name` varchar(120) NOT NULL,
  `review_date` date NOT NULL,
  `decision` varchar(50) NOT NULL,
  `comment` varchar(255) DEFAULT NULL,
  `id_document` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `approvals`
--

INSERT INTO `approvals` (`id_approval`, `stage_name`, `review_date`, `decision`, `comment`, `id_document`) VALUES
(1, 'Первичная проверка менеджером', '2026-10-02', 'Согласовано', 'Пакет документов по автомобилю проверен полностью', 1),
(2, 'Юридическая экспертиза', '2026-10-06', 'Согласовано', 'Условия корпоративного страхования соответствуют регламенту', 2),
(3, 'Финансовый контроль', '2026-10-07', 'Согласовано', 'Лимит ответственности и график платежей утверждены', 2),
(4, 'Финальное визирование', '2026-10-13', 'Согласовано', 'Полис КАСКО активирован и передан в архив', 3),
(5, 'Регистрация убытка', '2026-10-19', 'Согласовано', 'Заявление принято в работу отделом урегулирования', 4),
(6, 'Экспертная оценка', '2026-10-25', 'На доработке', 'Необходимо приложить дополнительные фото повреждений', 5),
(7, 'Юридическая экспертиза', '2026-11-02', 'Согласовано', 'Реквизиты сторон сверены, допсоглашение утверждено', 6),
(8, 'Медицинский андеррайтинг', '2026-11-07', 'Согласовано', 'Программа ДМС одобрена без ограничений', 7),
(9, 'Юридическая экспертиза', '2026-11-21', 'Отклонено', 'Отсутствует мотивированное обоснование пересмотра суммы', 9),
(10, 'Проверка реквизитов', '2026-11-12', 'Согласовано', 'Список застрахованных сотрудников подтверждён', 8);

-- --------------------------------------------------------

--
-- Структура таблицы `counterparties`
--

CREATE TABLE `counterparties` (
  `id_counterparty` int(11) NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `registration_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `counterparties`
--

INSERT INTO `counterparties` (`id_counterparty`, `full_name`, `phone`, `email`, `address`, `registration_date`) VALUES
(1, 'Иванов Сергей Петрович', '+7 (916) 234-56-78', 'ivanov.sp@mail.ru', 'г. Москва, ул. Профсоюзная, д. 45, кв. 12', '2026-01-15'),
(2, 'ООО «ТрансЛогистик»', '+7 (495) 780-11-22', 'info@translogistic.ru', 'г. Москва, Варшавское ш., д. 118, корп. 1', '2026-02-03'),
(3, 'Смирнова Елена Викторовна', '+7 (926) 451-89-04', 'smirnova.ev@yandex.ru', 'г. Москва, ул. Тверская, д. 19, кв. 84', '2026-02-19'),
(4, 'ПАО «СтройИнвест»', '+7 (495) 990-45-10', 'docs@stroyinvest.ru', 'г. Химки, ул. Ленинградская, д. 29', '2026-03-11'),
(5, 'Козлов Андрей Николаевич', '+7 (903) 612-33-47', 'kozlov.an@gmail.com', 'г. Москва, пр-т Мира, д. 102, кв. 5', '2026-04-08'),
(6, 'АО «ТехноПром»', '+7 (499) 340-77-90', 'office@tekhnoprom.ru', 'г. Подольск, ул. Заводская, д. 14', '2026-05-21'),
(7, 'Морозова Анна Дмитриевна', '+7 (915) 884-12-30', 'morozova.ad@mail.ru', 'г. Москва, ул. Академика Королёва, д. 8, кв. 31', '2026-06-14'),
(8, 'ООО «МедикалГрупп»', '+7 (495) 512-60-05', 'hr@medicalgroup.ru', 'г. Москва, Кутузовский пр-т, д. 36, стр. 3', '2026-07-02'),
(9, 'Волков Дмитрий Олегович', '+7 (985) 301-74-19', 'volkov.do@inbox.ru', 'г. Балашиха, ул. Советская, д. 22, кв. 67', '2026-08-25'),
(10, 'ИП Белов Алексей Игоревич', '+7 (909) 775-41-88', 'belov.ai@bk.ru', 'г. Мытищи, Олимпийский пр-т, д. 10, оф. 4', '2026-09-10');

-- --------------------------------------------------------

--
-- Структура таблицы `documents`
--

CREATE TABLE `documents` (
  `id_document` int(11) NOT NULL,
  `reg_number` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `created_date` date NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'На проверке',
  `file_path` varchar(255) DEFAULT NULL,
  `id_counterparty` int(11) NOT NULL,
  `id_type` int(11) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `documents`
--

INSERT INTO `documents` (`id_document`, `reg_number`, `title`, `created_date`, `status`, `file_path`, `id_counterparty`, `id_type`, `id_user`) VALUES
(1, 'АС-2026/001', 'Договор ОСАГО на автомобиль Kia Rio', '2026-10-02', 'Согласован', 'uploads/docs/as_2026_001.pdf', 1, 1, 3),
(2, 'АС-2026/002', 'Корпоративный договор страхования автопарка', '2026-10-05', 'Согласован', 'uploads/docs/as_2026_002.pdf', 2, 7, 5),
(3, 'АС-2026/003', 'Полис КАСКО для Mercedes-Benz E-Class', '2026-10-12', 'В архиве', 'uploads/docs/as_2026_003.pdf', 3, 2, 4),
(4, 'АС-2026/004', 'Заявление о страховом случае по объекту №14', '2026-10-18', 'На проверке', 'uploads/docs/as_2026_004.pdf', 4, 4, 6),
(5, 'АС-2026/005', 'Акт осмотра транспортного средства после ДТП', '2026-10-24', 'На доработке', 'uploads/docs/as_2026_005.pdf', 5, 5, 7),
(6, 'АС-2026/006', 'Дополнительное соглашение об изменении лимита', '2026-11-01', 'Согласован', 'uploads/docs/as_2026_006.pdf', 6, 6, 5),
(7, 'АС-2026/007', 'Договор ДМС для физического лица (программа Премиум)', '2026-11-06', 'Согласован', 'uploads/docs/as_2026_007.pdf', 7, 3, 8),
(8, 'АС-2026/008', 'Договор ДМС для сотрудников ООО «МедикалГрупп»', '2026-11-11', 'На проверке', 'uploads/docs/as_2026_008.pdf', 8, 3, 8),
(9, 'АС-2026/009', 'Претензия по срокам выплаты страхового возмещения', '2026-11-19', 'Отклонён', 'uploads/docs/as_2026_009.pdf', 9, 9, 9),
(10, 'АС-2026/010', 'Счёт на оплату страховой премии по договору аренды', '2026-11-25', 'Черновик', 'uploads/docs/as_2026_010.pdf', 10, 8, 10);

-- --------------------------------------------------------

--
-- Структура таблицы `doc_types`
--

CREATE TABLE `doc_types` (
  `id_type` int(11) NOT NULL,
  `type_name` varchar(150) NOT NULL,
  `category_code` varchar(30) NOT NULL,
  `norm_days` int(11) NOT NULL DEFAULT 3,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `doc_types`
--

INSERT INTO `doc_types` (`id_type`, `type_name`, `category_code`, `norm_days`, `description`) VALUES
(1, 'Договор ОСАГО', 'OSAGO', 2, 'Обязательное страхование гражданской ответственности владельцев ТС'),
(2, 'Полис КАСКО', 'KASKO', 3, 'Добровольное имущественное страхование транспортного средства'),
(3, 'Договор ДМС', 'DMS', 5, 'Договор добровольного медицинского страхования сотрудников или граждан'),
(4, 'Заявление о страховом случае', 'CLAIM', 10, 'Обращение клиента на выплату страхового возмещения'),
(5, 'Акт осмотра имущества', 'INSPECT', 4, 'Документ фиксации повреждений или состояния объекта страхования'),
(6, 'Дополнительное соглашение', 'ADDENDUM', 3, 'Изменение условий или реквизитов действующего договора'),
(7, 'Договор корпоративного страхования', 'CORP', 14, 'Комплексный договор страхования имущества и ответственности юрлиц'),
(8, 'Платёжное поручение / Счёт', 'INVOICE', 2, 'Расчётный документ на оплату страховой премии или выплаты'),
(9, 'Претензия клиента', 'DISPUTE', 10, 'Официальная претензия по урегулированию убытков'),
(10, 'Внутреннее распоряжение', 'INTERNAL', 3, 'Внутренний нормативно-распорядительный документ подразделения');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `login` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Администратор','Сотрудник') NOT NULL DEFAULT 'Сотрудник',
  `full_name` varchar(150) NOT NULL,
  `department` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id_user`, `login`, `password`, `role`, `full_name`, `department`) VALUES
(1, 'admin_kuznetsov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Администратор', 'Кузнецов Илья Владимирович', 'ИТ-отдел'),
(2, 'admin_orlova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Администратор', 'Орлова Татьяна Сергеевна', 'Отдел администрирования СЭД'),
(3, 'sokolov_av', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Сотрудник', 'Соколов Артём Валерьевич', 'Отдел автострахования'),
(4, 'petrova_ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Сотрудник', 'Петрова Мария Александровна', 'Отдел автострахования'),
(5, 'lebedev_kn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Сотрудник', 'Лебедев Кирилл Николаевич', 'Корпоративный блок'),
(6, 'novikova_es', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Сотрудник', 'Новикова Екатерина Сергеевна', 'Отдел урегулирования убытков'),
(7, 'fedorov_da', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Сотрудник', 'Фёдоров Денис Андреевич', 'Отдел урегулирования убытков'),
(8, 'zaitseva_oi', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Сотрудник', 'Зайцева Ольга Игоревна', 'Отдел ДМС'),
(9, 'pavlov_rv', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Сотрудник', 'Павлов Роман Викторович', 'Юридический отдел'),
(10, 'egorova_nv', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Сотрудник', 'Егорова Наталья Владимировна', 'Бухгалтерия');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `approvals`
--
ALTER TABLE `approvals`
  ADD PRIMARY KEY (`id_approval`),
  ADD KEY `idx_approval_document` (`id_document`);

--
-- Индексы таблицы `counterparties`
--
ALTER TABLE `counterparties`
  ADD PRIMARY KEY (`id_counterparty`);

--
-- Индексы таблицы `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id_document`),
  ADD UNIQUE KEY `uq_documents_reg_number` (`reg_number`),
  ADD KEY `idx_doc_counterparty` (`id_counterparty`),
  ADD KEY `idx_doc_type` (`id_type`),
  ADD KEY `idx_doc_user` (`id_user`);

--
-- Индексы таблицы `doc_types`
--
ALTER TABLE `doc_types`
  ADD PRIMARY KEY (`id_type`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `uq_users_login` (`login`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `approvals`
--
ALTER TABLE `approvals`
  MODIFY `id_approval` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `counterparties`
--
ALTER TABLE `counterparties`
  MODIFY `id_counterparty` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `documents`
--
ALTER TABLE `documents`
  MODIFY `id_document` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `doc_types`
--
ALTER TABLE `doc_types`
  MODIFY `id_type` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `approvals`
--
ALTER TABLE `approvals`
  ADD CONSTRAINT `fk_approval_document` FOREIGN KEY (`id_document`) REFERENCES `documents` (`id_document`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `fk_doc_counterparty` FOREIGN KEY (`id_counterparty`) REFERENCES `counterparties` (`id_counterparty`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_doc_type` FOREIGN KEY (`id_type`) REFERENCES `doc_types` (`id_type`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_doc_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
