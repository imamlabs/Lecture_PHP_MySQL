
-- Skema relasi Mahasiswa (students), Matakuliah (courses), KRS (enrollments)
CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY, -- PK courses
  kode VARCHAR(20) UNIQUE NOT NULL,  -- Kode mata kuliah
  nama VARCHAR(100) NOT NULL         -- Nama mata kuliah
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS enrollments (
  id INT AUTO_INCREMENT PRIMARY KEY, -- PK enrollments
  student_id INT NOT NULL,           -- FK ke students.id
  course_id INT NOT NULL,            -- FK ke courses.id
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Waktu daftar
  CONSTRAINT fk_enr_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE, -- FK student
  CONSTRAINT fk_enr_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE     -- FK course
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
