<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateStoredProcedure extends Migration
{
    public function up(): void
    {
        // Stored procedures are MySQL/MariaDB only (the test suite runs on SQLite).
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            return;
        }

        DB::unprepared('
            CREATE PROCEDURE `allBooks`()
            BEGIN
                SELECT * FROM books;
            END
        ');

        DB::unprepared('
            CREATE PROCEDURE `bookDetail`(IN p_book_id INT)
            BEGIN
                SELECT * FROM books WHERE id = p_book_id;
            END
        ');

        DB::unprepared('
            CREATE PROCEDURE `bookSale`()
            BEGIN
                DECLARE sales DOUBLE;
                SET sales = (SELECT MIN(price) FROM books);
                SELECT * FROM books WHERE price = sales;
            END
        ');

        DB::unprepared('
            CREATE PROCEDURE `brandNewBook`()
            BEGIN
                SELECT * FROM books WHERE bookType = "BN";
            END
        ');

        DB::unprepared('
            CREATE PROCEDURE `cart`(IN p_users_id INT)
            BEGIN
                SELECT * FROM cart c
                JOIN books b ON c.book_id = b.id
                WHERE c.users_id = p_users_id;
            END
        ');

        DB::unprepared('
            CREATE PROCEDURE `latestBooks`()
            BEGIN
                SELECT * FROM books ORDER BY id DESC LIMIT 3;
            END
        ');

        DB::unprepared('
            CREATE PROCEDURE `publisher`()
            BEGIN
                SELECT DISTINCT publisher FROM books;
            END
        ');

        DB::unprepared('
            CREATE PROCEDURE `secondHandBook`()
            BEGIN
                SELECT * FROM books WHERE bookType = "SH";
            END
        ');

        DB::unprepared('
            CREATE PROCEDURE `totalOrder`(IN p_users_id INT)
            BEGIN
                SELECT SUM(b.price) - COUNT(c.users_id) * 30 AS Total, SUM(c.qty) AS Qty
                FROM cart c
                JOIN books b ON c.book_id = b.id
                WHERE c.users_id = p_users_id;
            END
        ');
    }

    public function down(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            return;
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS `allBooks`');
        DB::unprepared('DROP PROCEDURE IF EXISTS `bookDetail`');
        DB::unprepared('DROP PROCEDURE IF EXISTS `bookSale`');
        DB::unprepared('DROP PROCEDURE IF EXISTS `brandNewBook`');
        DB::unprepared('DROP PROCEDURE IF EXISTS `cart`');
        DB::unprepared('DROP PROCEDURE IF EXISTS `latestBooks`');
        DB::unprepared('DROP PROCEDURE IF EXISTS `publisher`');
        DB::unprepared('DROP PROCEDURE IF EXISTS `secondHandBook`');
        DB::unprepared('DROP PROCEDURE IF EXISTS `totalOrder`');
    }
}
