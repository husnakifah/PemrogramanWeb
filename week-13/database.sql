CREATE DATABASE IF NOT EXISTS pweb13;
USE pweb13;
CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE NOT NULL, password VARCHAR(255) NOT NULL, level ENUM('admin','guru','siswa') NOT NULL);
INSERT INTO users (username,password,level) VALUES ('admin','$2y$12$K2f8xmhQ2ocHuGp3ZXU4dOMj4VMwqRW5HFGPgFB4hm76dhGWszstm','admin'), ('guru','$2y$12$5lSPZXNqaqABjvVWa2gRUO3W8Bn.Sf30nANNWRLkZ7VV/VAcYva5.','guru'), ('siswa','$2y$12$PjJUfsZ04HbnSqub198ahu1FCImx4oQkHGjuUbWoc0CRMAxDz54Wy','siswa');
