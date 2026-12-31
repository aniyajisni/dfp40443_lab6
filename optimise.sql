USE lab_loan;

-- Jalankan satu demi satu dan bandingkan lajur type, key dan rows
EXPLAIN SELECT id, name FROM equipment WHERE name = 'Arduino Uno';

CREATE INDEX idx_equipment_name ON equipment (name);

EXPLAIN SELECT id, name FROM equipment WHERE name = 'Arduino Uno';
EXPLAIN SELECT id, code, name FROM equipment WHERE name LIKE '%Uno%';