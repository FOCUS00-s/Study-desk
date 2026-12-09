# StudyDeck Laravel және MySQL

Студенттің тапсырмаларын жоспарлауға арналған Laravel 13 жобасы. PHP 8.3 немесе одан жаңа нұсқа және MySQL 8.0 немесе 8.4 қажет. Интерфейс Blade, CSS және JavaScript арқылы жасалған.

## Мүмкіндіктер

- Басты бетте «Кіру» және «Тіркелу» мәзірі бар.
- Тіркелгенде аты-жөн, email, құпиясөз және құпиясөзді растау енгізіледі.
- Кіру, аккаунттан шығу және «Мені есте сақтау» мүмкіндігі бар.
- Әр қолданушы өз тапсырмаларын ғана көреді және өзгертеді.
- Тапсырма қосу, іздеу, сүзу, өңдеу, аяқталғанын белгілеу және жою бар.
- Күнтізбе дедлайндарды күндер бойынша көрсетеді.
- Pomodoro таймерінде 25 минут фокус және 5 минут үзіліс бар.

## VS Code арқылы іске қосу

1. Архивті толық шығарып, `StudyDeck_Laravel` бумасын VS Code ішінде ашыңыз.
2. Компьютерге PHP 8.3+ және MySQL орнатыңыз. PHP ішінде `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `tokenizer`, `dom` және `xml` кеңейтімдері қосулы болуы керек. Архивте Laravel кітапханалары бар.
3. MySQL қызметін іске қосыңыз. MySQL Workbench немесе MySQL консолінде `database/create_database.sql` файлын орындаңыз. Оның командасы төмендегідей.

```sql
CREATE DATABASE IF NOT EXISTS studydeck
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

4. `.env.example` файлының көшірмесін `.env` атауымен сақтаңыз. PowerShell ішінде келесі команда орындалады.

```powershell
Copy-Item .env.example .env
```

5. `.env` ішінде өз MySQL деректеріңізді енгізіңіз. `DB_PASSWORD` жолына MySQL орнатқан кезде берілген құпиясөзді жазыңыз.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=studydeck
DB_USERNAME=root
DB_PASSWORD="your_mysql_password"
```

6. VS Code терминалында келесі командаларды орындаңыз.

```powershell
php artisan key:generate
php artisan migrate
php artisan serve
```

7. Браузерде `http://127.0.0.1:8000` ашып, «Тіркелу» батырмасы арқылы өз аккаунтыңызды жасаңыз. Алғашында тапсырмалар тізімі бос болады.

### PHP командасы табылмаса

PHP бумасы `C:\php` ішінде болса, толық жолды пайдаланыңыз.

```powershell
& "C:\php\php.exe" artisan key:generate
& "C:\php\php.exe" artisan migrate
& "C:\php\php.exe" artisan serve
```

### Windows батырмасы арқылы

MySQL базасын жасап, `.env` ішіндегі деректерді толтырғаннан кейін `setup-windows.bat` файлын іске қосыңыз. Ол кілтті жасап, миграцияларды орындайды. Келесі жолы сайтты ашу үшін `start-windows.bat` файлын іске қосыңыз. Батырмалар PHP-ді PATH, `C:\php` және `C:\xampp\php` ішінен іздейді.

### Тәуелділіктерді қайта орнату

Laravel кітапханалары `vendor` бумасында берілген. Оларды қайта орнату қажет болса, Composer орнатып, жоба бумасында төмендегі команданы орындаңыз.

```powershell
composer install
```

## Жоба құрылымы

| Жол | Қызметі |
| --- | --- |
| `routes/web.php` | Беттер мен POST әрекеттерінің маршруттары |
| `app/Http/Controllers/AuthController.php` | Тіркелу, кіру және шығу |
| `app/Http/Controllers/PlannerController.php` | Жеке жоспарлағыштың беттері |
| `app/Http/Controllers/TaskController.php` | Тапсырмаларды өзгерту және қолжетімділікті тексеру |
| `app/Models/User.php` және `Task.php` | Eloquent модельдері және user_id байланысы |
| `database/migrations` | MySQL кестелерін құру |
| `resources/views` | Blade шаблондары |
| `public/assets` | Стильдер, таймер және суреттер |
| `StudyDeck_Laravel_MySQL_Esep.docx` | Скриншоттары бар қазақша есеп |

## Тексеру

Тіркелу, email қайталануы, қате құпиясөз, шығу, қонақтарға қолжетімділік, тапсырмалардың CRUD әрекеттері, күнтізбе және басқа аккаунттың деректерін өзгертуге тыйым салу тексерілген. Автоматты тексеру PHP 8.4 және MySQL 8.4.11 ортасында орындалды.

Қайта тексеру үшін Composer арқылы әзірлеу тәуелділіктерін орнатып, `php artisan test` командасын қолданыңыз. Әдепкі тест ортасы SQLite жады базасын қолданады. MySQL арқылы тексергенде бөлек бос `studydeck_test` базасын қолданыңыз, себебі тесттер оның кестелерін қайта жасайды.

## Кездесетін қателер

- `php не распознано` — PHP толық жолын қолданыңыз немесе PHP бумасын PATH ішіне қосыңыз.
- `could not find driver` — PHP ішінде `pdo_mysql` кеңейтімін қосып, терминалды қайта ашыңыз.
- `Access denied` — `.env` ішіндегі MySQL логині мен құпиясөзін тексеріңіз.
- `Unknown database` — `database/create_database.sql` файлын орындаңыз.
- `No application encryption key` — `php artisan key:generate` командасын орындаңыз.
- `.env` өзгергені қолданылмаса — `php artisan config:clear` командасын орындаңыз.
