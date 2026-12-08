# Camagru — Subject (v4.1)

Build a small web app. Users take a photo with their webcam (or upload one),
add a sticker image on top, and share the result in a public gallery.
Everyone can see the photos. Logged-in users can like and comment.

---

## 1. General rules

- Humans grade the project. You can name and organize files as you want.
- **No errors, no warnings, no log lines** in any console (server and
  browser). Exception: `getUserMedia()` errors caused by no HTTPS.
- **Server:** any language, but every function you use must have an
  equivalent in the **PHP standard library**.
- **Client:** HTML, CSS and JavaScript only (browser native APIs).
- **Forbidden:** any framework, micro-framework or library you did not write
  and that has no equivalent in the PHP standard library.
  Exception: CSS frameworks are OK if they add no forbidden JavaScript.
- Use up-to-date containers.
- The app must have **no security holes**.
- Any web server is OK (Apache, Nginx, PHP built-in server...).
- Must work on **Firefox >= 41** and **Chrome >= 46**.
- **Secrets** (credentials, API keys, env vars) go in a local `.env` file
  that git ignores. Secrets pushed to git = project failed.

---

## 2. Mandatory part

### 2.1 Common features

- Try to structure the app (MVC for example). Not required.
- Page layout: at least a **header**, a **main section** and a **footer**.
- Must display well on **mobile** and small screens.
- All forms must have correct validation.
- The whole site must be secure. These are **NOT** secure:
  - Plain or unencrypted passwords in the database.
  - HTML or JavaScript injection through badly protected variables (XSS).
  - Upload of unwanted content to the server.
  - SQL queries that can be changed by the user (SQL injection).
  - Changing private data from an external form (CSRF).

### 2.2 User features

- **Sign up** with at least: a valid email, a username, and a password
  with a minimum level of complexity.
- **Confirm the account** with a unique link sent by email.
- **Log in** with username and password.
- **Forgot password:** send a reset email.
- **Log out** in one click, from any page, at any time.
- When logged in, the user can **change** their username, email and password.

### 2.3 Gallery features

- **Public** page. Shows all edited images from all users,
  **ordered by creation date**.
- Only **logged-in** users can **like** and **comment**.
- When an image gets a new comment, its **author gets an email**.
  This is ON by default and can be turned off in the user's preferences.
- The list is **paginated**, with **at least 5 images per page**.

### 2.4 Editing features

- Only for **logged-in** users. Other users are politely rejected.
- The page has 2 sections:
  - **Main section:** webcam preview, list of sticker images,
    and a capture button.
  - **Side section:** thumbnails of all the user's previous photos.
- Stickers must be **selectable**. The capture button is **disabled** until
  a sticker is selected.
- The final image (putting the sticker on the photo) is made on the
  **server side**.
- Not everyone has a webcam: the user can **upload an image** instead.
- A user can **delete their own** images, and only theirs.
- Stickers must have an **alpha channel** (transparency).

### 2.5 Technical constraints (summary)

| Part   | Allowed                                                  |
|--------|----------------------------------------------------------|
| Server | Any language, limited to PHP standard library equivalents |
| Client | HTML, CSS, JavaScript (browser native APIs only)          |
| CSS    | CSS frameworks OK if no forbidden JavaScript              |

- The project **must** deploy with **one command**
  (`docker compose` or equivalent).

---

## 3. Bonus part

Bonus is graded **only if the mandatory part is perfect**
(fully done, with no bugs).

A valid bonus must be useful, fully working, technically sound,
and fit the app. Up to about five medium-size bonus features count.
Small or broken features do not count.

Ideas:
- AJAX for exchanges with the server.
- Live preview of the result on the webcam preview.
- Infinite scroll in the gallery.
- Share images on social networks.
- Make an animated GIF.

---

## 4. Submission

- Push to your Git repository. Only what is in the repo is graded.
- Check your folder and file names.

---

## 5. Checklist

- [ ] One-command deploy with Docker
- [ ] `.env` for secrets, ignored by git
- [ ] Header / main / footer, responsive on mobile
- [ ] Sign up (email, username, strong password)
- [ ] Email confirmation link
- [ ] Log in / log out (one click, every page)
- [ ] Forgot password email
- [ ] Edit username, email, password
- [ ] Public gallery, sorted by date, 5+ per page
- [ ] Like and comment (logged-in only)
- [ ] Email on new comment (on by default, can turn off)
- [ ] Editing page only for logged-in users
- [ ] Webcam preview + sticker list + capture button (disabled until sticker chosen)
- [ ] Upload image instead of webcam
- [ ] Image merge done on the server
- [ ] Side list of the user's photos
- [ ] Delete own images only
- [ ] Hashed passwords, no XSS, no SQL injection, CSRF protection, safe upload
- [ ] No console errors or warnings (server and client)
- [ ] Works on Firefox and Chrome
