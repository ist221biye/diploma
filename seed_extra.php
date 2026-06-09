<?php
/**
 * Extra seed: adds ~32 more products without wiping existing data.
 * Run: php seed_extra.php
 */

require_once __DIR__ . '/config/database.php';

$pdo = new PDO(
    'mysql:host=' . DATABASE_HOST . ';dbname=' . DATABASE_BASENAME . ';charset=utf8mb4',
    DATABASE_LOGIN,
    DATABASE_PASSWORD,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
);

// Fetch category mapping
$catMap = [];
foreach ($pdo->query("SELECT id, name FROM categories")->fetchAll(PDO::FETCH_ASSOC) as $r) {
    $catMap[$r['name']] = (int)$r['id'];
}

$products = [
    // ── Двигун ──
    ['name' => 'Прокладка ГБЦ', 'brand' => 'Elring', 'description' => 'Прокладка головки блоку циліндрів багатошарова металева (MLS). Витримує високий тиск і температуру.', 'price' => 1120.00, 'features' => 'Матеріал: MLS (3 шари), Товщина: 1.2 мм, Двигун: 1.8-2.0 TSI', 'category' => 'Двигун', 'stock' => 15, 'image' => 'https://placehold.co/400x400/0d47a1/white?text=Прокладка+ГБЦ'],
    ['name' => 'Термостат з корпусом', 'brand' => 'Wahler', 'description' => 'Термостат системи охолодження з пластиковим корпусом та ущільненням. Температура відкриття 87°C.', 'price' => 680.00, 'features' => 'Температура: 87°C, Корпус: пластик, Ущільнення: в комплекті', 'category' => 'Двигун', 'stock' => 30, 'image' => 'https://placehold.co/400x400/1565c0/white?text=Термостат'],
    ['name' => 'Ланцюг ГРМ комплект', 'brand' => 'INA', 'description' => 'Повний комплект ланцюга ГРМ: ланцюг, натяжитель, заспокоювач, шестерні. Для двигунів з ланцюговим приводом.', 'price' => 5200.00, 'features' => 'Тип: роликовий, Кількість ланок: 120, Комплект повний', 'category' => 'Двигун', 'stock' => 8, 'image' => 'https://placehold.co/400x400/1976d2/white?text=Ланцюг+ГРМ'],
    ['name' => 'Датчик температури охолоджуючої рідини', 'brand' => 'Hella', 'description' => 'Датчик температури ОЖ для блоку управління двигуном. Точність ±1°C.', 'price' => 340.00, 'features' => 'Тип: NTC, Різьба: M12x1.5, Роз\'єм: 2-pin', 'category' => 'Двигун', 'stock' => 55, 'image' => 'https://placehold.co/400x400/1e88e5/white?text=Датчик+темп.'],

    // ── Гальма та гальмівні колодки ──
    ['name' => 'Гальмівні колодки задні', 'brand' => 'ATE', 'description' => 'Задні гальмівні колодки напівметалічні. Стабільне гальмування у будь-яких умовах.', 'price' => 850.00, 'features' => 'Тип: напівметалічні, Товщина: 14 мм, Положення: задні', 'category' => 'Гальма та гальмівні колодки', 'stock' => 45, 'image' => 'https://placehold.co/400x400/c62828/white?text=Колодки+ATE'],
    ['name' => 'Гальмівний шланг передній', 'brand' => 'Febi', 'description' => 'Армований гальмівний шланг переднього суппорта. Стійкий до тиску до 180 бар.', 'price' => 290.00, 'features' => 'Довжина: 435 мм, Тиск: до 180 бар, Різьба: M10x1', 'category' => 'Гальма та гальмівні колодки', 'stock' => 35, 'image' => 'https://placehold.co/400x400/d32f2f/white?text=Шланг+гальм.'],
    ['name' => 'Гальмівний супорт передній лівий', 'brand' => 'TRW', 'description' => 'Відновлений гальмівний супорт переднього лівого колеса. Перевірений на стенді.', 'price' => 2400.00, 'features' => 'Тип: плаваючий, Поршень: 57 мм, Бік: лівий', 'category' => 'Гальма та гальмівні колодки', 'stock' => 6, 'image' => 'https://placehold.co/400x400/b71c1c/white?text=Супорт+TRW'],
    ['name' => 'Гальмівний барабан задній', 'brand' => 'Textar', 'description' => 'Задній гальмівний барабан. Точна геометрія, збалансований для безвібраційної роботи.', 'price' => 1100.00, 'features' => 'Діаметр: 230 мм, Матеріал: чавун, Положення: задній', 'category' => 'Гальма та гальмівні колодки', 'stock' => 14, 'image' => 'https://placehold.co/400x400/e53935/white?text=Барабан'],

    // ── Підвіска ──
    ['name' => 'Пружина задня', 'brand' => 'Lesjofors', 'description' => 'Пружина задньої підвіски. Точна відповідність характеристикам оригіналу.', 'price' => 920.00, 'features' => 'Тип: циліндрична, Довжина: 380 мм, Жорсткість: стандарт', 'category' => 'Підвіска', 'stock' => 20, 'image' => 'https://placehold.co/400x400/2e7d32/white?text=Пружина'],
    ['name' => 'Опора амортизатора передня', 'brand' => 'SNR', 'description' => 'Верхня опора переднього амортизатора з підшипником. Комплект.', 'price' => 750.00, 'features' => 'Тип: з підшипником, Положення: верхня передня', 'category' => 'Підвіска', 'stock' => 25, 'image' => 'https://placehold.co/400x400/388e3c/white?text=Опора+аморт.'],
    ['name' => 'Кульова опора нижня', 'brand' => 'TRW', 'description' => 'Кульова опора нижнього важеля передньої підвіски. Підвищена зносостійкість.', 'price' => 560.00, 'features' => 'Різьба: M14x1.5, Конус: 18 мм, Положення: нижня', 'category' => 'Підвіска', 'stock' => 38, 'image' => 'https://placehold.co/400x400/43a047/white?text=Кульова+опора'],
    ['name' => 'Рульова тяга', 'brand' => 'Lemforder', 'description' => 'Рульова тяга з наконечником. Точне рульове керування, оригінальна якість.', 'price' => 870.00, 'features' => 'Довжина: 340 мм, Різьба: M16, З наконечником: так', 'category' => 'Підвіска', 'stock' => 22, 'image' => 'https://placehold.co/400x400/66bb6a/white?text=Рульова+тяга'],

    // ── Електрика ──
    ['name' => 'Стартер 12V 1.4kW', 'brand' => 'Valeo', 'description' => 'Стартер електричний 12V потужністю 1.4 кВт. Сумісний із двигунами VAG 1.6-2.0.', 'price' => 4600.00, 'features' => 'Напруга: 12V, Потужність: 1.4 кВт, Зубців: 10', 'category' => 'Електрика', 'stock' => 7, 'image' => 'https://placehold.co/400x400/f57f17/white?text=Стартер'],
    ['name' => 'Котушка запалювання', 'brand' => 'Beru', 'description' => 'Індивідуальна котушка запалювання. Прямий монтаж на свічку, вбудований комутатор.', 'price' => 620.00, 'features' => 'Тип: індивідуальна, Напруга: 30 кВ, Роз\'єм: 4-pin', 'category' => 'Електрика', 'stock' => 40, 'image' => 'https://placehold.co/400x400/ff8f00/white?text=Котушка+запал.'],
    ['name' => 'Лямбда-зонд', 'brand' => 'Denso', 'description' => 'Кисневий датчик (лямбда-зонд) широкосмуговий. Швидкий відгук, точність ±0.01λ.', 'price' => 1450.00, 'features' => 'Тип: широкосмуговий, Провідників: 5, Довжина кабелю: 450 мм', 'category' => 'Електрика', 'stock' => 18, 'image' => 'https://placehold.co/400x400/ffa000/white?text=Лямбда-зонд'],
    ['name' => 'Датчик ABS задній', 'brand' => 'Bosch', 'description' => 'Датчик швидкості обертання заднього колеса для системи ABS/ESP.', 'price' => 780.00, 'features' => 'Тип: індуктивний, Довжина кабелю: 620 мм, Роз\'єм: 2-pin', 'category' => 'Електрика', 'stock' => 25, 'image' => 'https://placehold.co/400x400/ffb300/white?text=Датчик+ABS'],

    // ── Кузовні деталі ──
    ['name' => 'Крило переднє праве', 'brand' => 'Klokkerholm', 'description' => 'Крило переднє праве сталеве. Потребує ґрунтування та фарбування.', 'price' => 2200.00, 'features' => 'Матеріал: сталь, Бік: правий, Фарбування: потрібне', 'category' => 'Кузовні деталі', 'stock' => 4, 'image' => 'https://placehold.co/400x400/546e7a/white?text=Крило+праве'],
    ['name' => 'Ліхтар задній лівий', 'brand' => 'Hella', 'description' => 'Задній ліхтар лівий у зборі. Тип: LED, з лампочками в комплекті.', 'price' => 1800.00, 'features' => 'Тип: LED, Бік: лівий, Лампочки: в комплекті', 'category' => 'Кузовні деталі', 'stock' => 9, 'image' => 'https://placehold.co/400x400/455a64/white?text=Ліхтар+задній'],
    ['name' => 'Решітка радіатора', 'brand' => 'Van Wezel', 'description' => 'Решітка радіатора центральна з хромованою рамкою. Без емблеми.', 'price' => 1350.00, 'features' => 'Матеріал: ABS + хром, Емблема: без, Тип: центральна', 'category' => 'Кузовні деталі', 'stock' => 11, 'image' => 'https://placehold.co/400x400/37474f/white?text=Решітка+рад.'],
    ['name' => 'Капот', 'brand' => 'TYG', 'description' => 'Капот сталевий з підсиленням. Потребує фарбування. Кріплення в комплекті.', 'price' => 4800.00, 'features' => 'Матеріал: сталь, Підсилення: так, Фарбування: потрібне', 'category' => 'Кузовні деталі', 'stock' => 3, 'image' => 'https://placehold.co/400x400/263238/white?text=Капот'],

    // ── Фільтри ──
    ['name' => 'Паливний фільтр', 'brand' => 'Mann', 'description' => 'Паливний фільтр тонкого очищення для дизельних двигунів. З сепаратором води.', 'price' => 520.00, 'features' => 'Тип: з сепаратором, Паливо: дизель, Ефективність: 99.7%', 'category' => 'Фільтри', 'stock' => 60, 'image' => 'https://placehold.co/400x400/6a1b9a/white?text=Фільтр+палив.'],
    ['name' => 'Фільтр АКПП', 'brand' => 'Meyle', 'description' => 'Фільтр масла автоматичної коробки передач з прокладкою піддону.', 'price' => 780.00, 'features' => 'Тип: внутрішній, Прокладка: в комплекті, АКПП: 6HP/8HP', 'category' => 'Фільтри', 'stock' => 20, 'image' => 'https://placehold.co/400x400/7b1fa2/white?text=Фільтр+АКПП'],
    ['name' => 'Фільтр осушувач кондиціонера', 'brand' => 'Nissens', 'description' => 'Ресивер-осушувач системи кондиціонування. Видаляє вологу та забруднення з фреону.', 'price' => 650.00, 'features' => 'Фреон: R134a/R1234yf, Діаметр: 76 мм, Висота: 210 мм', 'category' => 'Фільтри', 'stock' => 15, 'image' => 'https://placehold.co/400x400/8e24aa/white?text=Осушувач+конд.'],

    // ── Трансмісія ──
    ['name' => 'Маховик двомасовий', 'brand' => 'LUK', 'description' => 'Двомасовий маховик для зменшення крутильних коливань. Оригінальна якість.', 'price' => 7200.00, 'features' => 'Тип: двомасовий, Зубців: 129, Діаметр: 240 мм', 'category' => 'Трансмісія', 'stock' => 5, 'image' => 'https://placehold.co/400x400/4527a0/white?text=Маховик+LUK'],
    ['name' => 'Піввісь ліва в зборі', 'brand' => 'GKN', 'description' => 'Привідна піввісь ліва в зборі з внутрішнім та зовнішнім ШРУСами.', 'price' => 3800.00, 'features' => 'Бік: лівий, ШРУСи: 2 шт, Довжина: 610 мм', 'category' => 'Трансмісія', 'stock' => 6, 'image' => 'https://placehold.co/400x400/311b92/white?text=Піввісь+ліва'],
    ['name' => 'Підшипник вижимний гідравлічний', 'brand' => 'Sachs', 'description' => 'Вижимний підшипник зчеплення з гідравлічним приводом. Центральний робочий циліндр.', 'price' => 2100.00, 'features' => 'Тип: гідравлічний, Діаметр: 30 мм, Хід: 25 мм', 'category' => 'Трансмісія', 'stock' => 12, 'image' => 'https://placehold.co/400x400/283593/white?text=Підшипник+виж.'],
    ['name' => 'Сальник півосі', 'brand' => 'Corteco', 'description' => 'Сальник привідної півосі зі сторони КПП. Матеріал: FPM (вітон) для високих температур.', 'price' => 180.00, 'features' => 'Розмір: 40×56×7 мм, Матеріал: FPM/вітон', 'category' => 'Трансмісія', 'stock' => 50, 'image' => 'https://placehold.co/400x400/1a237e/white?text=Сальник+півосі'],

    // ── Мастила та рідини ──
    ['name' => 'Моторна олива 5W-40 4L', 'brand' => 'Mobil', 'description' => 'Повністю синтетична моторна олива Mobil 1 FS 5W-40. Покращений захист при високих навантаженнях.', 'price' => 1890.00, 'features' => "Об'єм: 4 л, В'язкість: 5W-40, Тип: повна синтетика, API: SN/CF", 'category' => 'Мастила та рідини', 'stock' => 42, 'image' => 'https://placehold.co/400x400/e65100/white?text=Mobil+5W-40'],
    ['name' => 'Рідина ГПК (гідропідсилювач)', 'brand' => 'Febi', 'description' => 'Гідравлічна рідина для системи гідропідсилювача керма. Зелена, синтетична.', 'price' => 320.00, 'features' => "Об'єм: 1 л, Колір: зелений, Тип: синтетика, Стандарт: CHF 11S", 'category' => 'Мастила та рідини', 'stock' => 50, 'image' => 'https://placehold.co/400x400/bf360c/white?text=Рідина+ГПК'],
    ['name' => 'Очисник інжектора', 'brand' => 'Liqui Moly', 'description' => 'Присадка для очищення паливної системи бензинових двигунів. Видаляє відкладення.', 'price' => 280.00, 'features' => "Об'єм: 300 мл, Призначення: бензин, На бак: 60-80 л", 'category' => 'Мастила та рідини', 'stock' => 80, 'image' => 'https://placehold.co/400x400/d84315/white?text=Очисник+інж.'],
    ['name' => 'Змазка для супортів', 'brand' => 'Permatex', 'description' => 'Високотемпературна синтетична змазка для напрямних гальмівних супортів. Термостійкість до 200°C.', 'price' => 210.00, 'features' => 'Маса: 116 г, Темп. діапазон: -40...+200°C, Тип: синтетика', 'category' => 'Мастила та рідини', 'stock' => 65, 'image' => 'https://placehold.co/400x400/ff5722/white?text=Змазка+суп.'],
];

$stmtProd = $pdo->prepare(
    "INSERT INTO products (name, brand, description, price, features, image, category_id, stock)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);

$count = 0;
foreach ($products as $p) {
    $stmtProd->execute([
        $p['name'],
        $p['brand'],
        $p['description'],
        $p['price'],
        $p['features'],
        $p['image'],
        $catMap[$p['category']] ?? null,
        $p['stock'],
    ]);
    $count++;
}

echo "✓ Додано товарів: $count\n";
$total = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
echo "✓ Загалом товарів у базі: $total\n";
echo "Готово!\n";
