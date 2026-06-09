<?php
/**
 * One-time seed script — run via: php seed.php
 * Populates categories + 24 sample auto parts with placeholder images.
 */

require_once __DIR__ . '/config/database.php';

$pdo = new PDO(
    'mysql:host=' . DATABASE_HOST . ';dbname=' . DATABASE_BASENAME . ';charset=utf8mb4',
    DATABASE_LOGIN,
    DATABASE_PASSWORD,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
);

// ── 1. Re-seed categories ──────────────────────────────────
$pdo->exec("DELETE FROM categories");
$pdo->exec("ALTER TABLE categories AUTO_INCREMENT = 1");

$categories = [
    'Двигун',
    'Гальма та гальмівні колодки',
    'Підвіска',
    'Електрика',
    'Кузовні деталі',
    'Фільтри',
    'Трансмісія',
    'Мастила та рідини',
];

$stmtCat = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
foreach ($categories as $cat) {
    $stmtCat->execute([$cat]);
}
echo "✓ Categories seeded: " . count($categories) . "\n";

// Category ID mapping
$catMap = [];
foreach ($pdo->query("SELECT id, name FROM categories")->fetchAll(PDO::FETCH_ASSOC) as $r) {
    $catMap[$r['name']] = (int)$r['id'];
}

// ── 2. Seed products ────────────────────────────────────────
// Using placeholder images from placehold.co (no copyright)
$products = [
    // Двигун
    ['name' => 'Поршневі кільця комплект', 'brand' => 'Mahle', 'description' => 'Комплект поршневих кілець для двигунів 1.6-2.0L. Виготовлено з високоякісного чавуну з хромовим покриттям.', 'price' => 1450.00, 'features' => 'Діаметр: 82 мм, Кількість: 4 комплекти, Матеріал: чавун/хром', 'category' => 'Двигун', 'stock' => 25, 'image' => 'https://placehold.co/400x400/1565c0/white?text=Поршневі+кільця'],
    ['name' => 'Ремінь ГРМ', 'brand' => 'Gates', 'description' => 'Зубчастий ремінь газорозподільного механізму. Підходить для більшості двигунів VAG 1.6/1.8 TSI.', 'price' => 890.00, 'features' => 'Довжина: 1340 мм, Зубців: 150, Ширина: 25 мм', 'category' => 'Двигун', 'stock' => 40, 'image' => 'https://placehold.co/400x400/0d47a1/white?text=Ремінь+ГРМ'],
    ['name' => 'Водяна помпа', 'brand' => 'SKF', 'description' => 'Водяний насос системи охолодження. Металева крильчатка, подовжений ресурс.', 'price' => 1780.00, 'features' => 'Тип: механічна, Матеріал крильчатки: алюміній', 'category' => 'Двигун', 'stock' => 18, 'image' => 'https://placehold.co/400x400/1976d2/white?text=Водяна+помпа'],

    // Гальма
    ['name' => 'Гальмівні колодки передні', 'brand' => 'Brembo', 'description' => 'Передні гальмівні колодки з керамічним покриттям. Низький рівень шуму та пилу.', 'price' => 1250.00, 'features' => 'Тип: керамічні, Товщина: 18 мм, Знос: до 50 000 км', 'category' => 'Гальма та гальмівні колодки', 'stock' => 50, 'image' => 'https://placehold.co/400x400/c62828/white?text=Колодки+Brembo'],
    ['name' => 'Гальмівний диск', 'brand' => 'TRW', 'description' => 'Вентильований гальмівний диск передній. Точне балансування, мінімальне биття.', 'price' => 980.00, 'features' => 'Діаметр: 288 мм, Товщина: 25 мм, Вентильований: так', 'category' => 'Гальма та гальмівні колодки', 'stock' => 30, 'image' => 'https://placehold.co/400x400/b71c1c/white?text=Диск+TRW'],
    ['name' => 'Гальмівна рідина DOT-4', 'brand' => 'Bosch', 'description' => 'Синтетична гальмівна рідина DOT-4. Температура кипіння 260°C.', 'price' => 320.00, 'features' => "Об'єм: 1 л, Стандарт: DOT-4, Колір: жовтий", 'category' => 'Гальма та гальмівні колодки', 'stock' => 100, 'image' => 'https://placehold.co/400x400/e53935/white?text=DOT-4+Bosch'],

    // Підвіска
    ['name' => 'Амортизатор передній', 'brand' => 'Kayaba', 'description' => 'Газомасляний амортизатор передній. Серія Excel-G для комфортної їзди.', 'price' => 2100.00, 'features' => 'Тип: газомасляний, Серія: Excel-G, Положення: передній', 'category' => 'Підвіска', 'stock' => 20, 'image' => 'https://placehold.co/400x400/2e7d32/white?text=Амортизатор'],
    ['name' => 'Сайлентблок важеля', 'brand' => 'Lemforder', 'description' => 'Сайлентблок переднього нижнього важеля. Оригінальна якість OEM.', 'price' => 450.00, 'features' => 'Матеріал: гума/метал, Діаметр: 65 мм', 'category' => 'Підвіска', 'stock' => 60, 'image' => 'https://placehold.co/400x400/388e3c/white?text=Сайлентблок'],
    ['name' => 'Стійка стабілізатора', 'brand' => 'Meyle', 'description' => 'Стійка переднього стабілізатора поперечної стійкості.', 'price' => 380.00, 'features' => "Довжина: 320 мм, З'єднання: кульове, Різьба: M10", 'category' => 'Підвіска', 'stock' => 45, 'image' => 'https://placehold.co/400x400/43a047/white?text=Стійка+стаб.'],

    // Електрика
    ['name' => 'Акумулятор 60Ah', 'brand' => 'Varta', 'description' => 'Автомобільний акумулятор 60Ah 540A. Серія Blue Dynamic для легкових авто.', 'price' => 3200.00, 'features' => 'Ємність: 60 Ah, Пусковий струм: 540 A, Полярність: пряма', 'category' => 'Електрика', 'stock' => 15, 'image' => 'https://placehold.co/400x400/f57f17/white?text=Акумулятор+Varta'],
    ['name' => 'Свічки запалювання (к-т 4шт)', 'brand' => 'NGK', 'description' => 'Іридієві свічки запалювання. Подовжений ресурс до 100 000 км.', 'price' => 780.00, 'features' => 'Тип: іридієві, Різьба: M14, Зазор: 1.1 мм', 'category' => 'Електрика', 'stock' => 70, 'image' => 'https://placehold.co/400x400/ff8f00/white?text=Свічки+NGK'],
    ['name' => 'Генератор 14V 120A', 'brand' => 'Bosch', 'description' => 'Генератор змінного струму з вбудованим регулятором напруги.', 'price' => 5400.00, 'features' => 'Напруга: 14V, Струм: 120A, Тип: з регулятором', 'category' => 'Електрика', 'stock' => 8, 'image' => 'https://placehold.co/400x400/ffa000/white?text=Генератор'],

    // Кузовні деталі
    ['name' => 'Фара передня ліва', 'brand' => 'Depo', 'description' => 'Блок-фара передня ліва. Тип: галогенна, з коректором.', 'price' => 2800.00, 'features' => 'Тип: галогенна, Коректор: так, Бік: лівий', 'category' => 'Кузовні деталі', 'stock' => 10, 'image' => 'https://placehold.co/400x400/546e7a/white?text=Фара+Depo'],
    ['name' => 'Бампер передній', 'brand' => 'TYG', 'description' => 'Бампер передній некрашений. Пластик ABS, готовий під фарбування.', 'price' => 3500.00, 'features' => 'Матеріал: ABS-пластик, Колір: чорний (під фарбу)', 'category' => 'Кузовні деталі', 'stock' => 5, 'image' => 'https://placehold.co/400x400/455a64/white?text=Бампер'],
    ['name' => 'Дзеркало бокове праве', 'brand' => 'Alkar', 'description' => 'Зовнішнє дзеркало заднього виду з підігрівом та електроприводом.', 'price' => 1900.00, 'features' => 'Підігрів: так, Електропривод: так, Бік: правий', 'category' => 'Кузовні деталі', 'stock' => 12, 'image' => 'https://placehold.co/400x400/37474f/white?text=Дзеркало'],

    // Фільтри
    ['name' => 'Масляний фільтр', 'brand' => 'Mann', 'description' => 'Масляний фільтр з перепускним клапаном. Висока ефективність фільтрації.', 'price' => 280.00, 'features' => 'Тип: картриджний, Висота: 79 мм, Діаметр: 72 мм', 'category' => 'Фільтри', 'stock' => 120, 'image' => 'https://placehold.co/400x400/6a1b9a/white?text=Фільтр+масл.'],
    ['name' => 'Повітряний фільтр', 'brand' => 'Knecht', 'description' => 'Повітряний фільтр двигуна. Синтетичне волокно, ефективність 99.5%.', 'price' => 350.00, 'features' => 'Тип: панельний, Матеріал: синтетика', 'category' => 'Фільтри', 'stock' => 90, 'image' => 'https://placehold.co/400x400/7b1fa2/white?text=Фільтр+повітр.'],
    ['name' => 'Салонний фільтр вугільний', 'brand' => 'Bosch', 'description' => 'Вугільний фільтр салону. Поглинає запахи та шкідливі гази.', 'price' => 420.00, 'features' => 'Тип: вугільний, Розмір: 280×200×30 мм', 'category' => 'Фільтри', 'stock' => 75, 'image' => 'https://placehold.co/400x400/8e24aa/white?text=Фільтр+салону'],

    // Трансмісія
    ['name' => 'Комплект зчеплення', 'brand' => 'LUK', 'description' => 'Повний комплект зчеплення: диск, корзина, вижимний підшипник.', 'price' => 4800.00, 'features' => 'Діаметр: 228 мм, Комплект: 3-в-1', 'category' => 'Трансмісія', 'stock' => 10, 'image' => 'https://placehold.co/400x400/4527a0/white?text=Зчеплення+LUK'],
    ['name' => 'ШРУС зовнішній', 'brand' => 'GSP', 'description' => 'Шарнір рівних кутових швидкостей зовнішній з пилозахисником.', 'price' => 1350.00, 'features' => 'Кількість зубців: 27, Тип: кульковий', 'category' => 'Трансмісія', 'stock' => 22, 'image' => 'https://placehold.co/400x400/311b92/white?text=ШРУС+GSP'],
    ['name' => 'Підшипник маточини', 'brand' => 'FAG', 'description' => 'Підшипник передньої маточини з ABS-кільцем.', 'price' => 1100.00, 'features' => "Діаметр зовн.: 72 мм, Тип: кульковий дворядний", 'category' => 'Трансмісія', 'stock' => 28, 'image' => 'https://placehold.co/400x400/283593/white?text=Підшипник'],

    // Мастила та рідини
    ['name' => 'Моторна олива 5W-30 5L', 'brand' => 'Castrol', 'description' => 'Синтетична моторна олива Castrol Edge 5W-30 LL. Технологія Titanium FST.', 'price' => 1650.00, 'features' => "Об'єм: 5 л, В'язкість: 5W-30, Тип: синтетика", 'category' => 'Мастила та рідини', 'stock' => 55, 'image' => 'https://placehold.co/400x400/e65100/white?text=Castrol+5W-30'],
    ['name' => 'Антифриз G12+ 5L', 'brand' => 'Febi', 'description' => 'Концентрат антифризу G12+ червоний. Захист до -40°C при розбавленні 1:1.', 'price' => 580.00, 'features' => "Об'єм: 5 л, Тип: G12+, Колір: червоний", 'category' => 'Мастила та рідини', 'stock' => 40, 'image' => 'https://placehold.co/400x400/bf360c/white?text=Антифриз+G12'],
    ['name' => 'Олива трансмісійна 75W-90', 'brand' => 'Liqui Moly', 'description' => 'Синтетична трансмісійна олива для МКПП та диференціалів. API GL-5.', 'price' => 890.00, 'features' => "Об'єм: 1 л, В'язкість: 75W-90, Стандарт: GL-5", 'category' => 'Мастила та рідини', 'stock' => 35, 'image' => 'https://placehold.co/400x400/d84315/white?text=75W-90+LM'],
];

$stmtProd = $pdo->prepare(
    "INSERT INTO products (name, brand, description, price, features, image, category_id, stock)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);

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
}

echo "✓ Products seeded: " . count($products) . "\n";
echo "Done! Refresh the site.\n";
