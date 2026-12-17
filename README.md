# business-themes

Theme packages for [business-starter](https://github.com/usarabiul/business-starter). Every theme lives in its own branch:

| Theme | Stable branch | Work branch |
|---|---|---|
| Travel Agency | `travel` | `travel-dev-rabiul` |
| School / College | `school` | `school-dev-rabiul` |
| News / Magazine | `news` | `news-dev-rabiul` |

## New client site (one-time copy, no git link)

```bash
git clone -b master https://github.com/usarabiul/business-starter.git client-site
rm -rf client-site/.git
git clone -b travel --depth 1 https://github.com/usarabiul/business-themes.git client-site/packages/travel
rm -rf client-site/packages/travel/.git

cd client-site
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate
php artisan package:install travel
```

## Theme development

Inside a business-starter checkout (`packages/*` is git-ignored there):

```bash
git clone -b travel-dev-rabiul https://github.com/usarabiul/business-themes.git packages/travel
```

Commit and push from `packages/travel`, then merge `travel-dev-rabiul` into `travel`.
Theme tests live in `tests/` of each branch and run with the starter: `php artisan test`.
