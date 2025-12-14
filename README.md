# 🏸 CourtMaster

**A smart pickleball court reservation system for Family Court — City of Mati, Davao Oriental.**

CourtMaster makes booking, scheduling, and running tournaments easy — less paperwork, more play.

---

## 🔖 Table of contents
- [About](#about)  
- [Features](#features)  
- [Demo Screenshots](#demo-screenshots)  
- [Tech stack](#tech-stack)  
- [Installation](#installation)  
- [Usage](#usage)  
- [Database schema (quick)](#database-schema-quick)  
- [How to contribute](#how-to-contribute)  
- [Team](#team)  
- [Roadmap](#roadmap)  
- [License](#license)

---

## 📘 About
CourtMaster is a web-based system to manage pickleball court reservations and tournaments for the Family Court in City of Mati. It handles court scheduling, player registration, bracket generation, and match result tracking — built to be simple, reliable, and easy to operate within an XAMPP (PHP + MySQL) environment.

---

## ✨ Features
- Quick court reservations (admin & user flows)  
- Tournament creation and player registration  
- Dynamic bracket generation and management  
- Round/match scheduling and results tracking  
- Simple admin dashboard for managing courts and tournaments

---

## 🧰 Tech stack
- **Frontend**: HTML, CSS, JavaScript  
- **Backend**: PHP (designed for XAMPP)  
- **Database**: MySQL / MariaDB  
- **Version control**: Git / GitHub

---

## ⚙️ Installation (local — XAMPP)
1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.  
2. Copy the project folder into `C:\xampp\htdocs\CourtMaster` (Windows) or your web root.  
3. Create a database:
   - Open `http://localhost/phpmyadmin`
   - Create database `courtmaster` (or a name of your choice).
4. Import the SQL schema (example file: `db/courtmaster.sql`) via phpMyAdmin → Import.
5. Configure the database connection:
   - Edit `config/db.php` (or `config.php`) and set DB name, username (`root`), password (`''`), host (`localhost`).
6. Open the app: `http://localhost/CourtMaster/`

> Tip: If push/pull conflicts occur when using Git (e.g., `! [rejected] main -> main (fetch first)`), run `git pull --rebase origin main` then `git push origin main`.

---

## ▶️ Usage
- Admins can create courts and tournaments, set match types (singles/doubles), and manage schedules.  
- Players can register, reserve court time, and view tournament brackets and match results.  
- Use the admin panel to generate brackets automatically and mark match outcomes.

---

## 🗂 Database schema (quick)
Example tables included in the project:
- `users` — admin and player accounts  
- `courts` — court records & availability  
- `tournaments` — tournament metadata (name, date, prize, max players)  
- `brackets` — bracket entries / rounds / matches  
- `reservations` — court bookings

If you need the exact SQL `CREATE TABLE` statements copied into `db/schema.sql`, tell me and I’ll paste them here.

---

## 🤝 How to contribute
1. Fork the repo  
2. Create a feature branch: `git checkout -b feature/your-feature`  
3. Commit your changes: `git commit -m "Add: feature description"`  
4. Push: `git push origin feature/your-feature`  
5. Open a Pull Request and describe your changes

Please include tests for new behavior and keep UI changes responsive.

---

## 👥 Team
- Jeffrey Antopuesto — Project Lead / Developer  
- Edzrael Lamaran — Backend Developer  
- Christian Ibarra — Frontend Developer  
- Rex Jun Redoble — Database Architect  
- Michael Benito — UI/UX Designer  
- A.J. Brine Gonzales — QA / Tester  
- Jim Xerex Santos — Documentation & Support  
- Reynaldo Diaz — Systems Analyst  
- Hydie Lou Senon — Research & Development  
- Jenny Bolos — Data & Content Manager

---

## 🛣 Roadmap
Planned enhancements:
- Online payments & booking fees  
- Mobile-responsive UI / PWA  
- Player ranking & statistics dashboard  
- Email/SMS notifications & reminders  
- OAuth social sign-in (Google / Facebook)

---

## 📄 License
This project is open source. Replace with your chosen license (e.g., MIT) or add a `LICENSE` file.

---

## 📬 Contact / Support
For questions, issues, or feature requests, please open an issue in this repository or contact the project lead: **Jeffrey Antopuesto**.

---

> Built with community and play in mind — enjoy the game! 🏅

