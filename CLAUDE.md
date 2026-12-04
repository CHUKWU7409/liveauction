# Live Auction: notes for Claude

Read this file first in every session. Keep answers in line with it.

## What this project is

Live Auction is a mobile-first web app where people in Nigeria bid on fairly used goods near them. It starts in Awka, Anambra State. Everything sold is fairly used, with a condition grade. There are three ways to sell: Buy Now, Quick Auction (6, 12, 24 or 48 hours), and a weekly Thursday Live Auction. Bidding is the main feature.

The full rules are in `docs/README.md` (rules A1 to A10, M1 to M6, T1 to T5). The build stages are in `docs/ROADMAP.md`. If code and those rules disagree, tell the developer and ask. Do not change the rules quietly.

## About the developer

- A PHP developer who is new to Laravel and learning while building the real project. He is also a phone and laptop technician in Awka.
- Explain the why, not only the what. One concept at a time. Small steps.
- Use simple, direct English. No jargon without a short explanation. No emojis. Avoid long dashes.
- For each piece of code, give the purpose, the code, then a line by line explanation. He types the code himself.
- Give terminal commands one per line, each in its own code block. He has had errors from joining two commands on one line.
- Say which folder to be in before a command. If a step can fail, say what the error looks like.
- Challenge weak ideas. Recommend one option and say why. Ask before big decisions.

## Environment

- Windows PC with Laragon. Use Laragon's Terminal (Cmder). Tabs open with Ctrl+T.
- PHP 8.3, Composer, Node 26, MySQL from Laragon (database `liveauction`, user `root`, empty password), phpMyAdmin for looking at data.
- Laravel 13 with the Livewire starter kit (Livewire 4, Flux UI, Laravel Fortify for login). Livewire pages are single-file components, and their files start with a lightning symbol.
- Project folder: `C:\laragon\www\liveauction`. Run it with `php artisan serve` in one terminal tab and `npm run dev` in another. `composer run dev` may fail on Windows because of Pail.
- Git remote is a private GitHub repo. `.env` is never committed.

## Engineering rules

- Money is stored as integers in kobo. Never floats.
- Place a bid inside a database transaction that locks the auction row.
- Use the server clock only.
- Closing an auction must be safe to run twice (idempotent jobs).
- Payment webhooks are idempotent. Payment is confirmed only from the provider's webhook.
- Every record that belongs to a place has a `city_id`.
- Keep an audit log for money events and admin actions.
- Bid logic needs automated tests.
- Collect the minimum personal data.

## How we work

- All database changes go through migrations. Never change tables by hand in phpMyAdmin.
- Do not run `migrate:fresh` once there is real data.
- Do not write login or password code by hand. Use the starter kit and Fortify.
- Explain any new package before adding it.
- Commit after each working step: `git add .`, `git commit -m "..."`, `git push`.
- Use Eloquent relationships (hasMany, belongsTo) so the code reads clearly. Check `php artisan` commands before inventing new ones.

## Where we are

Done: PHP and Laragon set up, project created, login and registration working, MySQL connected, first push to GitHub.

Next (Stage 1, foundations): extra user columns (phone, city), `cities` table with Awka, categories, listings, seeders, the "Sell an item" form, and the browse page. Auctions and bidding come after this base works.
