<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('
            CREATE TABLE IF NOT EXISTS update_users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT,
                action VARCHAR(50),
                logged_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ');

        DB::unprepared('DROP PROCEDURE IF EXISTS GetUsersByRole');
        DB::unprepared('
            CREATE PROCEDURE GetUsersByRole(IN userRole VARCHAR(50) CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci)
            BEGIN
                SELECT * FROM users WHERE rol = userRole;
            END
        ');

        DB::unprepared('DROP PROCEDURE IF EXISTS ChangeUserRole');
        DB::unprepared('
            CREATE PROCEDURE ChangeUserRole(IN userId INT, IN newRole VARCHAR(50) CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci)
            BEGIN
                UPDATE users SET rol = newRole WHERE id = userId;
            END
        ');

        DB::unprepared('DROP PROCEDURE IF EXISTS DeleteUser');
        DB::unprepared('
            CREATE PROCEDURE DeleteUser(IN userId INT)
            BEGIN
                DELETE FROM users WHERE id = userId;
            END
        ');

        DB::unprepared('DROP TRIGGER IF EXISTS after_user_insert');
        DB::unprepared('
            CREATE TRIGGER after_user_insert
            AFTER INSERT ON users
            FOR EACH ROW
            BEGIN
                INSERT INTO update_users (user_id, action, logged_at)
                VALUES (NEW.id, "inserted", NOW());
            END
        ');

        DB::unprepared('DROP TRIGGER IF EXISTS after_user_update');
        DB::unprepared('
            CREATE TRIGGER after_user_update
            AFTER UPDATE ON users
            FOR EACH ROW
            BEGIN
                INSERT INTO update_users (user_id, action, logged_at)
                VALUES (NEW.id, "updated", NOW());
            END
        ');

        DB::unprepared('DROP TRIGGER IF EXISTS after_user_delete');
        DB::unprepared('
            CREATE TRIGGER after_user_delete
            AFTER DELETE ON users
            FOR EACH ROW
            BEGIN
                INSERT INTO update_users (user_id, action, logged_at)
                VALUES (OLD.id, "deleted", NOW());
            END
        ');
    }

    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS GetUsersByRole');
        DB::unprepared('DROP PROCEDURE IF EXISTS ChangeUserRole');
        DB::unprepared('DROP PROCEDURE IF EXISTS DeleteUser');
        DB::unprepared('DROP TRIGGER IF EXISTS after_user_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS after_user_update');
        DB::unprepared('DROP TRIGGER IF EXISTS after_user_delete');
        DB::unprepared('DROP TABLE IF EXISTS update_users');
    }
};