USE sparepart_motor_eas;

ALTER TABLE spareparts
ADD COLUMN gambar VARCHAR(255) NULL AFTER harga;
