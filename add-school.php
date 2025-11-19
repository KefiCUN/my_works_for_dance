<?php
session_start();
require 'config/db.php';

// Защита — только залогиненные
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';
$message_type = '';

// Функция транслита (обязательно выше использования!)
function transliterate($string) {
    $trans = [
        'а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'yo','ж'=>'zh','з'=>'z','и'=>'i','й'=>'y','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'h','ц'=>'c','ч'=>'ch','ш'=>'sh','щ'=>'sch','ы'=>'y','э'=>'e','ю'=>'yu','я'=>'ya',
        'А'=>'A','Б'=>'B','В'=>'V','Г'=>'G','Д'=>'D','Е'=>'E','Ё'=>'Yo','Ж'=>'Zh','З'=>'Z','И'=>'I','Й'=>'Y','К'=>'K','Л'=>'L','М'=>'M','Н'=>'N','О'=>'O','П'=>'P','Р'=>'R','С'=>'S','Т'=>'T','У'=>'U','Ф'=>'F','Х'=>'H','Ц'=>'C','Ч'=>'Ch','Ш'=>'Sh','Щ'=>'Sch','Ы'=>'Y','Э'=>'E','Ю'=>'Yu','Я'=>'Ya',
        ' '=>'-','.'=>'',','=>'','('=>'',')'=>'','\''=>'','"'=>''
    ];
    return strtr(mb_strtolower($string), $trans);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $bdc_code = trim($_POST['bdc_code']);
        $name = trim($_POST['name']);
        $short_name = trim($_POST['short_name'] ?? '');
        $full_name = trim($_POST['full_name'] ?? '');
        $description = trim($_POST['description']);
        $city_name = trim($_POST['city']);
        $address = trim($_POST['address']);
        $contact_phone = trim($_POST['contact_phone'] ?? '');
        $contact_email = trim($_POST['contact_email'] ?? '');
        $rating = (float)($_POST['rating'] ?? 0);
        $verification_status = $_POST['verification_status'] ?? 'pending';
        $main_style = $_POST['main_style'] ?? '';
        $styles = $_POST['styles'] ?? [];
        $is_published = isset($_POST['is_published']) ? 1 : 0;

        // Генерация slug
        $slug_base = transliterate($name . '-' . $city_name);
        $slug = preg_replace('/[^a-z0-9\-]/', '-', strtolower($slug_base));
        $slug = preg_replace('/\-+/', '-', $slug);
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM schools WHERE slug LIKE ?");
        $stmt->execute([$slug . '%']);
        $count = $stmt->fetchColumn();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        // Город
        $stmt = $pdo->prepare("SELECT id FROM cities WHERE name = ?");
        $stmt->execute([$city_name]);
        if ($row = $stmt->fetch()) {
            $city_id = $row['id'];
        } else {
            $stmt = $pdo->prepare("INSERT INTO cities (name) VALUES (?)");
            $stmt->execute([$city_name]);
            $city_id = $pdo->lastInsertId();
        }

        // Стили
        $styles_str = implode(', ', $styles);

        // Соцсети (теперь работают!)
        $social_links = [];
        if (!empty($_POST['social_type'])) {
            foreach ($_POST['social_type'] as $i => $type) {
                if (!empty($_POST['social_url'][$i])) {
                    $social_links[] = [
                        'platform' => $type,
                        'url' => $_POST['social_url'][$i],
                        'description' => $_POST['social_description'][$i] ?? ''
                    ];
                }
            }
        }
        $social_json = json_encode($social_links, JSON_UNESCAPED_UNICODE);

        $verified = ($verification_status === 'verified') ? 1 : 0;

        // Сохранение
        $sql = "INSERT INTO schools 
            (bdc_code, user_id, name, short_name, full_name, slug, city_id, address, phone, contact_email, description, styles, main_style, rating, verified, is_published, social_links)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $bdc_code, $_SESSION['user_id'], $name, $short_name, $full_name, $slug, $city_id, $address, $contact_phone, $contact_email,
            $description, $styles_str, $main_style, $rating, $verified, $is_published, $social_json
        ]);

        $message = "Школа успешно добавлена!";
        $message_type = 'success';

    } catch (Exception $e) {
        $message = "Ошибка: " . $e->getMessage();
        $message_type = 'danger';
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить школу танцев</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; margin: 0; font-family: 'Segoe UI', sans-serif; color: #333; }
        .page-header {
            background: #1a2530;
            color: white;
            padding: 1.8rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        .page-header h1 { margin: 0; font-size: 600 2rem/1; }
        .btn-back {
            background: transparent;
            border: 2px solid rgba(255,255,255,0.5);
            color: white;
            padding: 0.6rem 1.8rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
        }
        .btn-back:hover { background: rgba(255,255,255,0.1); border-color: white; }

        .container { max-width: 1200px; margin: 30px auto; padding: 0 15px; }
        .section { background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin-bottom: 30px; overflow: hidden; }
        .section-title {
            background: #2c3e50;
            color: white;
            padding: 1.2rem 2rem;
            font-size: 1.5rem;
            font-weight: 600;
        }
        .section-body { padding: 2.5rem; }

        .info-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
        }
        @media (max-width: 992px) { .info-columns { grid-template-columns: 1fr; gap: 3rem; } }

        .column-title {
            font-size: 1.35rem;
            font-weight: 600;
            color: #2c3e50;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 1.8rem;
        }

        .form-label { font-weight: 600; color: #2c3e50; margin-bottom: 0.5rem; }
        .form-label.required::after { content: " *"; color: #e74c3c; }
        .form-control, .form-select {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 1.5px solid #ddd;
        }
        .form-text { color: #6c757d; font-size: 0.9rem; margin-top: 0.3rem; }

        .checkbox-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem; margin-top: 1rem; }
        .social-row { background: #f8f9fa; border-radius: 8px; padding: 1rem; margin-bottom: 1rem; display: grid; grid-template-columns: 200px 1fr 1fr auto; gap: 1rem; align-items: end; }
        @media (max-width: 768px) { .social-row { grid-template-columns: 1fr; } }
        .btn-add-social { background: #34495e; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; }
        .btn-remove-social { background: #e74c3c; color: white; width: 40px; height: 40px; border-radius: 8px; border: none; }
        .btn-save { background: #27ae60; color: white; padding: 0.9rem 3rem; border-radius: 8px; font-size: 1.1rem; font-weight: 600; }
    </style>
    <?php if ($message): ?>
<div class="container mt-4">
    <div class="alert alert-<?= $message_type ?> alert-dismissible fade show">
        <?= htmlspecialchars($message) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>
</head>
<body>
<form method="POST" class="w-100">
<div class="page-header">
    <h1>Добавить новую школу</h1>
    <a href="index.php" class="btn-back">На главную</a>
</div>

<div class="container">

    <!-- Основная информация + Контактная информация (две колонки) -->
    <div class="section">
        <div class="section-body">
            <div class="info-columns">

                <!-- Левая колонка — Основная информация -->
                <div>
                    <div class="column-title">Основная информация</div>

                    <div class="mb-4">
                        <label class="form-label required">BDC код</label>
                        <input type="text" class="form-control" placeholder="Например: BDC-0427" name="bdc_code" required>
                        <div class="form-text">Уникальный идентификатор школы в системе</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label required">Название школы</label>
                        <input type="text" class="form-control" placeholder="Например: TangoS" name="name" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Короткое название</label>
                        <input type="text" class="form-control" placeholder="Например: TangoS" name="short_name">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Полное название</label>
                        <input type="text" class="form-control" placeholder="Например: Школа Аргентинского танго в Самаре имени Александра Сухова - ТангоС" name="full_name">
                    </div>
                </div>

                <!-- Правая колонка — Контактная информация -->
                <div>
                    <div class="column-title">Контактная информация</div>

                    <div class="mb-4">
                        <label class="form-label required">Город</label>
                        <input type="text" class="form-control" placeholder="Например: Самара" name="city" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label required">Адрес</label>
                        <input type="text" class="form-control" placeholder="Например: ул. Ивана Булкина, 84" name="address" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Телефон</label>
                        <input type="text" class="form-control" placeholder="Например: +7 (927) 123-45-67" name="contact_phone">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" placeholder="Например: info@school.ru" name="contact_email">
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Дополнительная информация -->
    <div class="section">
        <div class="section-title">Дополнительная информация</div>
        <div class="section-body">
            <div class="mb-4">
                <label class="form-label required">Описание школы</label>
                <textarea class="form-control" rows="5" placeholder="Подробное описание школы, ее особенностей и преподавателей" name="description" required></textarea>
            </div>
            <div class="row-grid">
                <div>
                    <label class="form-label">Рейтинг</label>
                    <input type="number" step="0.1" min="0" max="10" class="form-control" value="0.00" name="rating">
                    <div class="form-text">Рейтинг от 0.00 до 10.00</div>
                </div>
                <div>
                    <label class="form-label">Статус верификации</label>
                    <select class="form-select" name="verification_status">
                        <option>На рассмотрении</option>
                        <option selected>Проверено</option>
                        <option>Отклонено</option>
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_published" name="is_published">
                    <label class="form-check-label" for="is_published">Опубликовать сразу</label>
                </div>
            </div>
        </div>
    </div>

    <!-- Направления танцев -->
    <div class="section">
        <div class="section-title">Направления танцев</div>
        <div class="section-body">

            <label class="form-label required">Выберите направления</label>
            <div class="checkbox-grid">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_tango" name="styles[]" value="Танго">
                    <label class="form-check-label" for="style_tango">Танго</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_salsa" name="styles[]" value="Сальса">
                    <label class="form-check-label" for="style_salsa">Сальса</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_bachata" name="styles[]" value="Бачата">
                    <label class="form-check-label" for="style_bachata">Бачата</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_merengue" name="styles[]" value="Меренге">
                    <label class="form-check-label" for="style_merengue">Меренге</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_kizomba" name="styles[]" value="Кизомба">
                    <label class="form-check-label" for="style_kizomba">Кизомба</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_hiphop" name="styles[]" value="Хип-хоп">
                    <label class="form-check-label" for="style_hiphop">Хип-хоп</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_breakdance" name="styles[]" value="Брейк-данс">
                    <label class="form-check-label" for="style_breakdance">Брейк-данс</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_jazzfunk" name="styles[]" value="Джаз-фанк">
                    <label class="form-check-label" for="style_jazzfunk">Джаз-фанк</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_contemporary" name="styles[]" value="Контемпорари">
                    <label class="form-check-label" for="style_contemporary">Контемпорари</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_waltz" name="styles[]" value="Вальс">
                    <label class="form-check-label" for="style_waltz">Вальс</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_foxtrot" name="styles[]" value="Фокстрот">
                    <label class="form-check-label" for="style_foxtrot">Фокстрот</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_quickstep" name="styles[]" value="Квикстеп">
                    <label class="form-check-label" for="style_quickstep">Квикстеп</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_samba" name="styles[]" value="Самба">
                    <label class="form-check-label" for="style_samba">Самба</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_rumba" name="styles[]" value="Румба">
                    <label class="form-check-label" for="style_rumba">Румба</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_chacha" name="styles[]" value="Ча-ча-ча">
                    <label class="form-check-label" for="style_chacha">Ча-ча-ча</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_paso" name="styles[]" value="Пасодобль">
                    <label class="form-check-label" for="style_paso">Пасодобль</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="style_jive" name="styles[]" value="Джайв">
                    <label class="form-check-label" for="style_jive">Джайв</label>
                </div>
            </div>

            <div class="mt-4">
                <label class="form-label">Основное направление</label>
                <select class="form-select" name="main_style">
                    <option value="">— Выберите основное направление —</option>
                    <option value="Танго">Танго</option>
                    <option value="Сальса">Сальса</option>
                    <option value="Бачата">Бачата</option>
                    <option value="Меренге">Меренге</option>
                    <option value="Кизомба">Кизомба</option>
                    <option value="Хип-хоп">Хип-хоп</option>
                    <option value="Брейк-данс">Брейк-данс</option>
                    <option value="Джаз-фанк">Джаз-фанк</option>
                    <option value="Контемпорари">Контемпорари</option>
                    <option value="Вальс">Вальс</option>
                    <option value="Фокстрот">Фокстрот</option>
                    <option value="Квикстеп">Квикстеп</option>
                    <option value="Самба">Самба</option>
                    <option value="Румба">Румба</option>
                    <option value="Ча-ча-ча">Ча-ча-ча</option>
                    <option value="Пасодобль">Пасодобль</option>
                    <option value="Джайв">Джайв</option>
                </select>
            </div>

        </div>
    </div>

    <!-- Социальные сети -->
    <div class="section">
        <div class="section-title">Социальные сети</div>
        <div class="section-body">
            <div id="social-container">
                <div class="social-row">
                    <div><label class="form-label">Платформа</label><select class="form-select" name="social_type[]"><option>TikTok</option><option>Instagram</option><option>ВКонтакте</option><option>Telegram</option><option>YouTube</option><option>Website</option></select></div>
                    <div><label class="form-label">URL</label><input type="url" class="form-control" name="social_url[]" placeholder="https://..."></div>
                    <div><label class="form-label">Описание</label><input type="text" class="form-control" name="social_description[]" placeholder="Например: Основная группа"></div>
                    <div><button type="button" class="btn btn-remove-social"><i class="fas fa-trash"></i></button></div>
                </div>
            </div>
            <button type="button" class="btn btn-add-social" id="add-social">+ Добавить социальную сеть</button>
        </div>
    </div>

    <!-- Кнопки -->
    <div class="text-end mt-4">
        <button type="submit" class="btn btn-save">Сохранить школу</button>
    </div>
</div>
</form>
<script>
// Добавление новой строки соцсетей
document.getElementById('add-social').addEventListener('click', function() {
    const container = document.getElementById('social-container');
    const template = container.querySelector('.social-row');
    const clone = template.cloneNode(true);
    
    // Очищаем все поля в новой строке
    clone.querySelectorAll('input, select').forEach(el => {
        el.value = '';
        if (el.tagName === 'SELECT') el.selectedIndex = 0;
    });
    
    container.appendChild(clone);
});

// Удаление строки (кроме первой)
document.addEventListener('click', function(e) {
    if (e.target.closest('.btn-remove-social')) {
        if (document.querySelectorAll('.social-row').length > 1) {
            e.target.closest('.social-row').remove();
        }
    }
});
</script>
</body>
</html>