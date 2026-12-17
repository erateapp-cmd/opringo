# Opringo standalone frontend

A mobile-first, standalone HTML/Tailwind/vanilla-JS frontend for the supplied Laravel project. It is not a Blade view and can be hosted independently.

## Setup

1. Upload this folder to your static host.
2. Open `app.js` and change `API_BASE` to the origin of the Laravel backend (for example `https://api.example.com`). Do not include a trailing slash.
3. Serve over HTTPS. Open `index.html`.

## Authentication behavior

- Calls the existing `POST /login` endpoint.
- Reads `response.user.id` (the controller returns a `user` object, not a top-level `user_id`).
- Stores that ID in `localStorage` as `opringo_user_id` and sends `user_id` in subsequent JSON requests.
- Also uses `credentials: 'include'` so Laravel's existing session cookie can be retained for endpoints protected by Laravel's `auth` middleware.
- No Sanctum or bearer token is used.

## Important backend integration findings

The existing `/login` controller uses `Auth::attempt()` and returns `user`, whose `id` is the user ID. It also establishes a Laravel session. However, the existing `auth` middleware does **not** authenticate a request from a submitted `user_id`. In `routes/web.php`, `/new/message`, `/chat/access`, and `/chat/upload-image` use `auth`; the ID in localStorage alone will not pass those checks. Keep the Laravel session cookie working cross-site or add a secure server-side device authentication mechanism before relying on those protected endpoints. Do not simply trust a raw `user_id` in middleware: a client can change it and impersonate another account.

The current custom `Cors` middleware returns `Access-Control-Allow-Origin: *`. That is incompatible with credentialed cross-origin requests. For a separate frontend origin, configure Laravel CORS to return the exact frontend origin and `Access-Control-Allow-Credentials: true`; allow `Content-Type`, `Accept`, and required methods. Configure the session cookie for HTTPS cross-site use (`SameSite=None; Secure`) if your hosting/browser setup supports third-party cookies. Modern browsers may block third-party cookies regardless, so a secure device-token flow or same-site subdomain arrangement is more reliable.

Several endpoints in the existing project return JSON only when called without the `web` parameter; this frontend intentionally avoids Blade-rendered HTML fragments. Some existing features need backend-specific fields or media upload-provider integration before they can be fully wired (e.g. image/video story upload, chat image upload, bank/payment proof, identity upload, and profile gallery upload). The screens and endpoint map are in `app.js` and `API_ENDPOINTS.md`.

## API coverage (non-admin)

See `API_ENDPOINTS.md` for the route inventory extracted from the supplied `routes/web.php`. The app currently wires login, registration, profile, member discovery, friend toggle, conversations, messages, stories fetch, wallet history/fund/withdraw, gallery, groups, VIP plans, profile update, password change and account deletion. Routes with unknown request payloads are listed but not guessed.
