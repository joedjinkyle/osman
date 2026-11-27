# Office Supplies Manager

A simple web app for keeping track of office supplies. Users can add a supply, view all supplies, edit a supply and delete a supply (full CRUD). Supplies with a quantity of 5 or less are flagged as low stock.

Built with plain PHP and MySQL (MariaDB) on XAMPP.

## Requirements

- [XAMPP](https://www.apachefriends.org/) with Apache and MySQL running
- PHP 8.1 or later

## Setup

1. Copy the `OSMan` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin` and create a database named `osman_db`.
4. Select `osman_db`, open the **SQL** tab, paste the contents of `db_query.txt` and click **Go**.
5. Open `http://localhost/OSMan/` in your browser.

The connection settings are in `db.php` (host `localhost`, user `root`, no password, database `osman_db`). Change them there if your setup is different.
