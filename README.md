# DailySteps for Group 20

This is the team test version of the CKS221 interactive learning system. Laravel serves the screens, Express checks the user and grades attempts, and MySQL stores lessons and results.

[Download the two-page Word handoff](docs/DailySteps-Integration.docx) or [see the test walkthrough and API notes](INTEGRATION.md).

## 1. Get a separate copy

In Windows PowerShell, open the folder **where you keep projects**. A separate copy keeps any work on your own branch safe. In GitHub Desktop you can also clone the repository and select **integration/dailysteps-team-test**.

```powershell
git clone --branch integration/dailysteps-team-test --single-branch https://github.com/NHHusnaUSM/SArcDes_G20_DailySteps.git DailySteps-Team
Set-Location -LiteralPath .\DailySteps-Team
git branch --show-current
```

If you already have this branch checked out and your working tree is clean, use `git pull --ff-only` instead. Use the folders **DailySteps_Backend** and **DailySteps_Frontend**. The latter contains Husna's updated modular app.

## 2. Prepare the apps once

Use Node.js 24, npm, MySQL 8, PHP 8.4.1 or later and Composer 2. Check that these tools are available in PowerShell. The Composer lockfile requires a newer PHP version than some XAMPP packages include. Enable PHP curl, fileinfo, mbstring, openssl and zip. Keep an internet connection for the existing Bootstrap, icon, font and Lottie libraries.

From the project root, run the block below. The external npm folder keeps Git's existing backend dependency files intact. The two private environment files are created only if missing.

```powershell
node -v
php -v
composer -V
mysql.exe --version

$root = (Get-Location).Path
$packages = "$root-tools\backend"
foreach ($folder in 'DailySteps_Backend','DailySteps_Frontend') {
    $file = Join-Path $root "$folder\.env"
    if (!(Test-Path -LiteralPath $file)) {
        Copy-Item -LiteralPath "$file.example" -Destination $file
    }
}
Set-Location -LiteralPath "$root\DailySteps_Backend"
if (!(Test-Path -LiteralPath $packages)) {
    New-Item -ItemType Directory -Path $packages | Out-Null
    Copy-Item -LiteralPath 'package.json','package-lock.json' -Destination $packages
    npm.cmd ci --prefix $packages --ignore-scripts --no-audit --no-fund
}
$env:NODE_PATH = Join-Path $packages 'node_modules'

Set-Location -LiteralPath "$root\DailySteps_Frontend"
composer install --prefer-dist --no-interaction --no-plugins --no-scripts
composer check-platform-reqs
if (!(Select-String -LiteralPath '.env' -Pattern '^APP_KEY=.+$' -Quiet)) {
    php artisan key:generate
}
Set-Location -LiteralPath $root
```

The Blade pages load the existing files in `public/assets` directly. No Vite server or Laravel database migrations are needed for this walkthrough.

## 3. Set up your own local database

1. Start MySQL. Use a fresh local instance for this demo. The shared schema selects a database named `dailystep`. If you already have unrelated data under that name, use a different instance. For an existing matching staging database, skip the first import.
2. Edit `DailySteps_Backend/.env`. Set `DB_HOST`, `DB_PORT`, `DB_USER` and `DB_PASSWORD` to your local MySQL settings. Keep `DB_NAME=dailystep` and `PORT=3000`. The account needs permission to create tables and foreign keys and to read and write the demo data. If MySQL reports `PUBLIC_KEY_RETRIEVAL_NOT_ALLOWED`, set `DB_SERVER_PUBLIC_KEY` to the trusted MySQL server's **public_key.pem** file path using forward slashes.
3. Set `TEACHER_REGISTRATION_CODE` in the backend file to a **private code you choose**. An empty value disables teacher registration. Use the same code when signing up a teacher on this machine. Existing demo accounts and codes are local to each computer. Keep both real `.env` files out of Git.
4. Keep the Laravel template defaults for `DAILYSTEPS_API_URL=http://127.0.0.1:3000`, file sessions and file cache. Run these commands in the same PowerShell window. Change the MySQL port or administrator username to match your instance.

```powershell
Set-Location -LiteralPath "$root\DailySteps_Backend"
# Only for a fresh database. Enter the MySQL password when prompted.
mysql.exe --host=127.0.0.1 --port=3306 --user=root --password --execute="source dailystep.sql"
npm.cmd run seed
Set-Location -LiteralPath $root
```

Expect **9 routines, 25 objects and 80 steps**. Seeding again keeps existing results and media paths. The four original five-picture quizzes remain available through the API.

## 4. Start both servers

Keep MySQL running. Open two PowerShell windows **at the project root**. Repeat these steps each time you restart the demo.

**Window 1 runs Express**

```powershell
$root = (Get-Location).Path
$env:NODE_PATH = "$root-tools\backend\node_modules"
Set-Location -LiteralPath .\DailySteps_Backend
npm.cmd start
```

**Window 2 runs Laravel**

```powershell
Set-Location -LiteralPath .\DailySteps_Frontend
php artisan serve --host=127.0.0.1 --port=8000 --no-reload
```

Open [DailySteps](http://127.0.0.1:8000/). Check [Express health](http://127.0.0.1:3000/health) for `{"status":"ok"}`. The [teacher list](http://127.0.0.1:3000/auth/teachers) checks MySQL as well. An empty list is expected before the first teacher registers. Stop each server with Ctrl+C.

## 5. Test one learner and one teacher

1. Choose **Register here → Teacher**. Enter your private invitation code, classroom and a password of 12 to 128 characters. Register a **Learner** with another email and select that teacher.
2. Sign in as the learner. Open **Morning → Brush Your Teeth → Toothbrush**. Finish recognition and the tutorial. In the assessment, deliberately tap the brushing picture first. Now tap the toothpaste-on-brush picture, brushing, then clean teeth. Expect **67%**. Wait for confirmation before moving on.
3. Open **Afternoon → Wash Your Hands → Water**. Tap turn on, wet hands, rinse, then turn off. Expect **100%**.
4. Sign in as the teacher. Open the learner's report and refresh. For just those two attempts, expect **84% average**, **6 of 7 first-try steps**, **one wrong tap** and **two objects completed**. An entire routine counts only after every object is complete.

For the retry and access checks, read [INTEGRATION.md](INTEGRATION.md). Report the screen, action, expected result and actual result to the group. Leave passwords and invitation codes out of screenshots.
