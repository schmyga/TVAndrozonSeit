<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_GET['lang']) && in_array($_GET['lang'], ['ru','de'])) $_SESSION['lang'] = $_GET['lang'];
$lang = $_SESSION['lang'] ?? 'ru';

$T = [
  'ru' => [
    'home'=>'Главная','services'=>'Услуги','contacts'=>'Контакты',
    'watch_more'=>'Подробнее','read_more'=>'Читать','all_posts'=>'Все инструкции',
    'no_posts'=>'Пока нет инструкций в этой категории.','back'=>'← Назад',
    'hero_title'=>'IPTV и настройка ТВ — быстро, просто, надёжно',
    'hero_sub'=>'Настроим Samsung, LG, Fire TV Stick, Android TV. Подключим IPTV за 10 минут.',
    'hero_btn'=>'Оставить заявку',
    'why_title'=>'Почему выбирают нас',
    'why_1_t'=>'Быстрая настройка','why_1_d'=>'Удалённо или с выездом — сегодня же.',
    'why_2_t'=>'Все устройства','why_2_d'=>'Samsung, LG, Fire TV, Android TV, приставки.',
    'why_3_t'=>'Стабильный IPTV','why_3_d'=>'Тысячи каналов в HD/4K без зависаний.',
    'why_4_t'=>'Поддержка 24/7','why_4_d'=>'Поможем в любой момент.',
    'brands_title'=>'Выберите своё устройство',
    // Контакт
    'form_name'=>'Ваше имя (необязательно)',
    'form_phone'=>'Телефон (необязательно)',
    'form_email'=>'Email для связи *',
    'form_msg'=>'Сообщение *',
    'form_send'=>'Отправить',
    'form_ok'=>'Спасибо! Мы свяжемся с вами.',
    'form_err'=>'Заполните обязательные поля',
    // Помощь
    'help_intro'=>'Опишите проблему. Укажите MAC-адрес устройства или прикрепите фото наклейки.',
    'form_mac'=>'MAC-адрес устройства',
    'form_mac_hint'=>'Формат: A1:B2:C3:D4:E5:F6 (двоеточия добавляются автоматически)',
    'form_mac_or_photo'=>'Укажите MAC-адрес ИЛИ загрузите фото/файл наклейки *',
    'form_mac_photo'=>'Фото наклейки с MAC (или файл)',
    'form_mac_photo_hint'=>'Сделать снимок камерой или загрузить из галереи',
    'form_mac_required'=>'Нужно указать MAC-адрес или загрузить фото',
    'form_mac_invalid'=>'Неверный формат MAC. Пример: A1:B2:C3:D4:E5:F6',
  ],
  'de' => [
    'home'=>'Startseite','services'=>'Dienste','contacts'=>'Kontakt',
    'watch_more'=>'Mehr erfahren','read_more'=>'Lesen','all_posts'=>'Alle Anleitungen',
    'no_posts'=>'Noch keine Anleitungen in dieser Kategorie.','back'=>'← Zurück',
    'hero_title'=>'IPTV & TV-Einrichtung — schnell, einfach, zuverlässig',
    'hero_sub'=>'Wir richten Samsung, LG, Fire TV Stick, Android TV ein. IPTV in 10 Minuten.',
    'hero_btn'=>'Anfrage senden',
    'why_title'=>'Warum wir',
    'why_1_t'=>'Schnelle Einrichtung','why_1_d'=>'Fern oder vor Ort — noch heute.',
    'why_2_t'=>'Alle Geräte','why_2_d'=>'Samsung, LG, Fire TV, Android TV, Boxen.',
    'why_3_t'=>'Stabiles IPTV','why_3_d'=>'Tausende Sender in HD/4K ohne Ruckeln.',
    'why_4_t'=>'Support 24/7','why_4_d'=>'Wir helfen jederzeit.',
    'brands_title'=>'Wählen Sie Ihr Gerät',
    'form_name'=>'Ihr Name (optional)',
    'form_phone'=>'Telefon (optional)',
    'form_email'=>'E-Mail zur Kontaktaufnahme *',
    'form_msg'=>'Nachricht *',
    'form_send'=>'Senden',
    'form_ok'=>'Danke! Wir melden uns.',
    'form_err'=>'Bitte Pflichtfelder ausfüllen',
    'help_intro'=>'Beschreiben Sie das Problem. Geben Sie die MAC-Adresse an oder fügen Sie ein Foto bei.',
    'form_mac'=>'MAC-Adresse des Geräts',
    'form_mac_hint'=>'Format: A1:B2:C3:D4:E5:F6 (Doppelpunkte automatisch)',
    'form_mac_or_photo'=>'MAC-Adresse angeben ODER Foto/Datei hochladen *',
    'form_mac_photo'=>'Foto des MAC-Aufklebers (oder Datei)',
    'form_mac_photo_hint'=>'Mit Kamera aufnehmen oder aus Galerie wählen',
    'form_mac_required'=>'Bitte MAC-Adresse angeben oder Foto hochladen',
    'form_mac_invalid'=>'Ungültiges MAC-Format. Beispiel: A1:B2:C3:D4:E5:F6',
  ],
];
function t($k){ global $T,$lang; return $T[$lang][$k] ?? $k; }
function tf($ru,$de){ global $lang; return $lang==='de' ? $de : $ru; }