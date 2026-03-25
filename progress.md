Original prompt: весь интерфейс сьехал. исправь его и просматривай сам за этим. мне нужно чтобы всё было гарманично отображенно и влезало в рамки, а не так площмя

- 2026-03-25: investigating broken layout after moving game into Laravel public/game.
- 2026-03-25: identified broken relative asset paths when opening `/game` without trailing slash; this also broke sprites, css, and custom font loading.
- 2026-03-25: next step is to restore stable `/game/` asset resolution, re-enable the UI font, and tighten menu/upgrade/layout coordinates so all scenes fit inside the frame.

- 2026-03-25: restored /game base path, re-enabled the UI font, tightened menu/acts/upgrades/leaderboard layout, and synced public_html/game.

- 2026-03-25: tightened the main menu further by shrinking its buttons and collapsing the extra status lines so the footer stays inside the frame.

- 2026-03-25: verified the menu and acts scenes visually with Playwright screenshots; asset URLs under /game now return HTTP 200.

- 2026-03-25: replaced the procedural background loop with real scene music from sounds/main.mp3 and sounds/bossfight.mp3; boss music now starts on boss fight and main resumes elsewhere.

- 2026-03-25: fixed boss-end score clamping so the real run score is preserved; reduced phase-two bomb scale and adjusted its hit counter offset.

- 2026-03-25: added a real landing page on route / via resources/views/landing.blade.php; public index.php should remain the Laravel bootstrap file.

- 2026-03-25: removed the temporary landing page and restored the original root redirect to /game/.
- 2026-03-26: added Laravel auth endpoints for register/login/logout and linked players to users.
- 2026-03-26: player_saves now persist tutorial_seen so hints open only once per account.
- 2026-03-26: frontend now starts on auth when there is no cached token, supports login/register/logout, and syncs seenTutorials with the backend.
- 2026-03-26: verified POST /api/auth/register, POST /api/auth/login, and POST /api/progress/{token}/tutorial-seen locally against artisan serve.
- 2026-03-26: replaced the placeholder feature test with route/auth/tutorial feature coverage.
- 2026-03-26: php artisan test now passes with 6 tests and 34 assertions.
- 2026-03-26: browser smoke-check of /game/ still shows the auth scene correctly after the latest text fixes.