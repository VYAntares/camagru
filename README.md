# Camagru

A small web app to take a photo with your webcam (or upload one),
add a sticker on top, and share it in a public gallery.
Users can like and comment pictures.

42 school project. Subject: [subject.md](subject.md).

## Stack

- **Server:** PHP 8.3 (no framework), Apache
- **Database:** MySQL 8.4
- **Client:** HTML, CSS, plain JavaScript (no library)
- **Mail:** small SMTP client written in PHP, sends to Mailpit (fake mail server)
- **Deploy:** Docker Compose

## Start

```sh
make          # creates .env from .env.example if needed, then starts everything
```

Or by hand:

```sh
cp .env.example .env    # then change the passwords
docker compose up --build -d
```

- App: http://localhost:8000
- Emails (Mailpit): http://localhost:8025

Other commands: `make down`, `make logs`, `make clean` (deletes the database
and pictures), `make re`.

## Project structure

```
app/
  public/          Web root (only this folder is served)
    index.php      Front controller: all pages start here
    css/ js/       Style and editor script
    stickers/      Sticker PNG files (transparent)
    uploads/       Final pictures (Docker volume)
  src/
    Core/          Router, Database, Session, CSRF, Auth, View, Validator, Mailer
    Models/        User, Token, Image, Comment, Like
    Controllers/   Gallery, Image, Auth, Account, Editor
    Services/      ImageMaker (puts the sticker on the photo with GD)
  views/           HTML templates
docker/            Dockerfile, Apache and PHP config, database tables
tools/             Script that drew the stickers
```

## Security

- Passwords hashed with `password_hash()` (bcrypt).
- All SQL uses prepared statements (PDO).
- All user data is escaped with `htmlspecialchars()` before display.
- CSRF token on every POST form.
- Uploads: size limit, real content check, picture decoded and saved again by GD.
  PHP cannot run in the uploads folder.
- Email and reset links: random one-time tokens, stored as a hash, with an expiry time.
- "Forgot password" gives the same answer for all emails.
- Session id changes on login. Cookies are HttpOnly and SameSite.
- Security headers: Content-Security-Policy, X-Frame-Options, nosniff.
- Secrets are only in `.env`, which git ignores.
