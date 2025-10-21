-- Backup rows that contain the upload/ prefix
SELECT id, photo FROM ticketing WHERE photo LIKE 'upload/%';

-- Preview the update (do not run this in production without backup):
SELECT id, photo, REPLACE(photo, 'upload/', '') AS new_photo FROM ticketing WHERE photo LIKE 'upload/%';

-- To perform the migration, run the UPDATE below. Make sure you have a full DB backup first.
-- This will replace values like 'upload/filename.jpg' with 'filename.jpg'
START TRANSACTION;
UPDATE ticketing SET photo = REPLACE(photo, 'upload/', '') WHERE photo LIKE 'upload/%';
COMMIT;

-- Optional: verify the update
SELECT id, photo FROM ticketing WHERE photo NOT LIKE 'upload/%' AND photo <> '' LIMIT 50;