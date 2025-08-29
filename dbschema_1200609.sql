CREATE TABLE users
(
    id              INT AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(255) NOT NULL,
    address_flat_no VARCHAR(255) NOT NULL,
    address_street  VARCHAR(255) NOT NULL,
    address_city    VARCHAR(255) NOT NULL,
    address_country VARCHAR(255) NOT NULL,
    dob             DATE         NOT NULL,
    id_number       VARCHAR(255) NOT NULL UNIQUE,
    email           VARCHAR(255) NOT NULL UNIQUE,
    telephone       VARCHAR(255) NOT NULL,
    role            ENUM('Manager', 'Project Leader', 'Team Member') NOT NULL,
    qualification   VARCHAR(255) NOT NULL,
    skills          TEXT         NOT NULL,
    username        VARCHAR(255)  NOT NULL UNIQUE,
    password        VARCHAR(255) NOT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE projects
(
    id            INT AUTO_INCREMENT PRIMARY KEY,
    project_id    VARCHAR(255)   NOT NULL UNIQUE,
    title         VARCHAR(255)   NOT NULL,
    description   TEXT           NOT NULL,
    customer_name VARCHAR(255)   NOT NULL,
    budget        DECIMAL(10, 2) NOT NULL CHECK (budget > 0),
    start_date    DATE           NOT NULL,
    end_date      DATE           NOT NULL,
    created_by    INT            NOT NULL,
    FOREIGN KEY (created_by) REFERENCES users (id)
);

CREATE TABLE tasks
(
    task_id     INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255)   NOT NULL,
    description TEXT           NOT NULL,
    project_id  INT            NOT NULL,
    start_date  DATE           NOT NULL,
    end_date    DATE           NOT NULL,
    effort      DECIMAL(10, 2) NOT NULL,
    status      ENUM('Pending', 'In Progress', 'Completed') DEFAULT 'Pending',
    priority    ENUM('Low', 'Medium', 'High') NOT NULL,
    created_by  INT            NOT NULL,
    FOREIGN KEY (project_id) REFERENCES projects (id),
    FOREIGN KEY (created_by) REFERENCES users (id)
);


CREATE TABLE team_members
(
    id                      INT AUTO_INCREMENT PRIMARY KEY,
    task_id                 INT           NOT NULL,
    user_id                 INT           NOT NULL,
    role                    ENUM('Developer', 'Designer', 'Tester', 'Analyst', 'Support') NOT NULL,
    contribution_percentage DECIMAL(5, 2) NOT NULL CHECK (contribution_percentage > 0 AND contribution_percentage <= 100),
    start_date              DATE          NOT NULL,
    FOREIGN KEY (task_id) REFERENCES tasks (task_id),
    FOREIGN KEY (user_id) REFERENCES users (id)
);

CREATE TABLE task_progress
(
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    task_id             INT           NOT NULL,
    user_id             INT           NOT NULL,
    progress_percentage DECIMAL(5, 2) NOT NULL CHECK (progress_percentage >= 0 AND progress_percentage <= 100),
    status              ENUM('Pending', 'In Progress', 'Completed') NOT NULL,
    updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (task_id) REFERENCES tasks (task_id),
    FOREIGN KEY (user_id) REFERENCES users (id)
);

CREATE TABLE team_leaders
(
    id          INT AUTO_INCREMENT PRIMARY KEY,
    project_id  INT NOT NULL,
    user_id     INT NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects (id),
    FOREIGN KEY (user_id) REFERENCES users (id)
);

CREATE TABLE files
(
    id          INT AUTO_INCREMENT PRIMARY KEY,
    project_id  INT          NOT NULL,
    file_name   VARCHAR(255) NOT NULL,
    file_path   VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects (id)
);

INSERT INTO users (name, address_flat_no, address_street, address_city, address_country, dob, id_number, email, telephone, role, qualification, skills, username, password)
VALUES
    ('Manager One', '101', 'Main St', 'City A', 'Country A', '1980-01-01', 'ID001', 'manager1@example.com', '1234567890', 'Manager', 'MBA', 'Leadership, Management', 'manager1', 'pass123'),
    ('Project Leader One', '102', 'Main St', 'City A', 'Country A', '1985-02-02', 'ID002', 'project_leader1@example.com', '1234567891', 'Project Leader', 'MSc IT', 'Project Management, Development', 'project_leader1', 'pass123'),
    ('Team Member One', '201', 'Elm St', 'City B', 'Country B', '1990-03-03', 'ID003', 'teammember1@example.com', '1234567892', 'Team Member', 'BSc Computer Science', 'Development, Programming', 'teammember1', 'pass123'),
    ('Team Member Two', '202', 'Oak St', 'City C', 'Country C', '1995-04-04', 'ID004', 'teammember2@example.com', '1234567893', 'Team Member', 'BEng Electrical Engineering', 'Testing, Automation', 'teammember2', 'pass123'),
    ('Team Member Three', '203', 'Pine St', 'City D', 'Country D', '1998-05-05', 'ID005', 'teammember3@example.com', '1234567894', 'Team Member', 'BSc Design', 'UI/UX, Design', 'teammember3', 'pass123');

INSERT INTO projects (project_id, title, description, customer_name, budget, start_date, end_date, created_by)
VALUES
    ('P001', 'Project Alpha', 'A project about system development', 'Client A', 50000.00, '2025-01-01', '2025-12-31', 2),
    ('P002', 'Project Beta', 'A project for UI/UX design', 'Client B', 30000.00, '2025-03-01', '2025-08-31', 2);

INSERT INTO tasks (name, description, project_id, start_date, end_date, effort, status, priority, created_by)
VALUES
    ('Task A1', 'Develop the backend system', 1, '2025-01-01', '2025-03-31', 200.00, 'Pending', 'High', 2),
    ('Task B1', 'Design the homepage', 2, '2025-03-01', '2025-05-31', 150.00, 'Pending', 'Medium', 2);

INSERT INTO team_members (task_id, user_id, role, contribution_percentage, start_date)
VALUES
    (1, 3, 'Developer', 50.00, '2025-01-01'),
    (1, 4, 'Tester', 30.00, '2025-01-01'),
    (2, 5, 'Designer', 100.00, '2025-03-01');

INSERT INTO task_progress (task_id, user_id, progress_percentage, status)
VALUES
    (1, 3, 40.00, 'In Progress'),
    (1, 4, 20.00, 'In Progress'),
    (2, 5, 10.00, 'In Progress');

INSERT INTO team_leaders (project_id, user_id)
VALUES
    (1, 2),
    (2, 2);