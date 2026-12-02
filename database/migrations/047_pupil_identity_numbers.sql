-- NISDAS SMS - pupil identity numbers (30 Nov 2026)
-- GES/EMIS admission registers and BECE entries often ask for the learner's
-- birth-certificate number and Ghana Card (NIA) number. Keep them as structured
-- fields on the applicant and pupil records instead of only in uploaded documents.

ALTER TABLE pupils
    ADD COLUMN birth_cert_no VARCHAR(30) NULL AFTER date_of_birth,
    ADD COLUMN ghana_card_no VARCHAR(20) NULL AFTER birth_cert_no;

ALTER TABLE applications
    ADD COLUMN birth_cert_no VARCHAR(30) NULL AFTER date_of_birth,
    ADD COLUMN ghana_card_no VARCHAR(20) NULL AFTER birth_cert_no;
