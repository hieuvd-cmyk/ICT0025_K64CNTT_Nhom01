-- Chay mot lan tren database TaskFlow hien tai.
-- Gioi han toi da 5 lan nhap OTP cho moi ma.
ALTER TABLE password_resets
  ADD COLUMN attempts TINYINT UNSIGNED NOT NULL DEFAULT 0;
