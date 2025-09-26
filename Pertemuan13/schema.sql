
-- Tabel files untuk upload
CREATE TABLE IF NOT EXISTS files (
  id INT AUTO_INCREMENT PRIMARY KEY, -- PK
  name VARCHAR(200) NOT NULL,        -- Nama file original
  path VARCHAR(255) NOT NULL,        -- Path simpan
  mime VARCHAR(100) NOT NULL,        -- MIME type
  size INT NOT NULL,                 -- Ukuran byte
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- Timestamp
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
