CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE المبيعات (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE المحركات (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE المشاريع (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE user_permissions (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  permission VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  UNIQUE KEY (user_id, permission)
);

CREATE TABLE المبيعات_user_permissions (
  id INT AUTO_INCREMENT,
  المبيعات_id INT NOT NULL,
  user_permission_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (المبيعات_id) REFERENCES المبيعات(id),
  FOREIGN KEY (user_permission_id) REFERENCES user_permissions(id)
);

CREATE TABLE المحركات_user_permissions (
  id INT AUTO_INCREMENT,
  المحركات_id INT NOT NULL,
  user_permission_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (المحركات_id) REFERENCES المحركات(id),
  FOREIGN KEY (user_permission_id) REFERENCES user_permissions(id)
);

CREATE TABLE المشاريع_user_permissions (
  id INT AUTO_INCREMENT,
  المشاريع_id INT NOT NULL,
  user_permission_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (مشاريع_id) REFERENCES المشاريع(id),
  FOREIGN KEY (user_permission_id) REFERENCES user_permissions(id)
);

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO المبيعات (name, description) VALUES
('Product 1', 'This is a product'),
('Product 2', 'This is another product');

INSERT INTO المحركات (name, description) VALUES
('Engine 1', 'This is an engine'),
('Engine 2', 'This is another engine');

INSERT INTO المشاريع (name, description) VALUES
('Project 1', 'This is a project'),
('Project 2', 'This is another project');

INSERT INTO user_permissions (user_id, permission) VALUES
(1, 'index'),
(1, 'list_المبيعات'),
(1, 'list_المحركات'),
(1, 'list_مشاريع'),
(1, 'create_المبيعات'),
(1, 'create_المحركات'),
(1, 'create_مشاريع');

INSERT INTO المبيعات_user_permissions (المبيعات_id, user_permission_id) VALUES
(1, 1),
(2, 1);

INSERT INTO المحركات_user_permissions (المحركات_id, user_permission_id) VALUES
(1, 1),
(2, 1);

INSERT INTO المشاريع_user_permissions (مشاريع_id, user_permission_id) VALUES
(1, 1),
(2, 1);