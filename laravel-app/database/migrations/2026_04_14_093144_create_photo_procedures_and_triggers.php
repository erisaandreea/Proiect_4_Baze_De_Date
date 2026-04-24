<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('
            CREATE TABLE IF NOT EXISTS photo_update (
                id INT AUTO_INCREMENT PRIMARY KEY,
                photo_id INT,
                action VARCHAR(50),
                logged_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ');

        DB::unprepared('DROP PROCEDURE IF EXISTS GetAllPhotos');
        DB::unprepared('
            CREATE PROCEDURE GetAllPhotos()
            BEGIN
                SELECT id, title, description, image_mime FROM photos;
            END
        ');

        DB::unprepared('DROP PROCEDURE IF EXISTS SearchPhotosByTitle');
        DB::unprepared('
            CREATE PROCEDURE SearchPhotosByTitle(IN searchTitle VARCHAR(255) CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci)
            BEGIN
                SELECT id, title, description, image_mime
                FROM photos
                WHERE title LIKE CONCAT("%", searchTitle, "%");
            END
        ');

        DB::unprepared('DROP PROCEDURE IF EXISTS DeletePhoto');
        DB::unprepared('
            CREATE PROCEDURE DeletePhoto(IN photoId INT)
            BEGIN
                DELETE FROM photos WHERE id = photoId;
            END
        ');

        DB::unprepared('DROP TRIGGER IF EXISTS after_photo_insert');
        DB::unprepared('
            CREATE TRIGGER after_photo_insert
            AFTER INSERT ON photos
            FOR EACH ROW
            BEGIN
                INSERT INTO photo_update (photo_id, action, logged_at)
                VALUES (NEW.id, "inserted", NOW());
            END
        ');

        DB::unprepared('DROP TRIGGER IF EXISTS after_photo_update');
        DB::unprepared('
            CREATE TRIGGER after_photo_update
            AFTER UPDATE ON photos
            FOR EACH ROW
            BEGIN
                INSERT INTO photo_update (photo_id, action, logged_at)
                VALUES (NEW.id, "updated", NOW());
            END
        ');

        DB::unprepared('DROP TRIGGER IF EXISTS after_photo_delete');
        DB::unprepared('
            CREATE TRIGGER after_photo_delete
            AFTER DELETE ON photos
            FOR EACH ROW
            BEGIN
                INSERT INTO photo_update (photo_id, action, logged_at)
                VALUES (OLD.id, "deleted", NOW());
            END
        ');
    }

    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS GetAllPhotos');
        DB::unprepared('DROP PROCEDURE IF EXISTS SearchPhotosByTitle');
        DB::unprepared('DROP PROCEDURE IF EXISTS DeletePhoto');
        DB::unprepared('DROP TRIGGER IF EXISTS after_photo_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS after_photo_update');
        DB::unprepared('DROP TRIGGER IF EXISTS after_photo_delete');
        DB::unprepared('DROP TABLE IF EXISTS photo_update');
    }
};