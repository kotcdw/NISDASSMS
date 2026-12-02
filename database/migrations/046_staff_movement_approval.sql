-- NISDAS SMS — Staff movement approval (30 Nov 2026)
-- A staff member now requests to go out; the Head Teacher approves before they leave.
-- Existing rows default to 'approved' so past movements are unaffected.
ALTER TABLE staff_movements ADD COLUMN status ENUM('pending','approved','declined') NOT NULL DEFAULT 'approved' AFTER user_id;
ALTER TABLE staff_movements ADD COLUMN requested_at DATETIME NULL AFTER status;
ALTER TABLE staff_movements ADD COLUMN decided_by INT UNSIGNED NULL AFTER back_at;
ALTER TABLE staff_movements ADD COLUMN decided_at DATETIME NULL AFTER decided_by;
ALTER TABLE staff_movements ADD COLUMN decline_note VARCHAR(255) NULL AFTER decided_at;
ALTER TABLE staff_movements MODIFY COLUMN out_at DATETIME NULL;
