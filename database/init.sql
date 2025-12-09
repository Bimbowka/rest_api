-- Database Initialization Script (init.sql)

-- Table 1: Monthly Sales Data
CREATE TABLE IF NOT EXISTS monthly_sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    month VARCHAR(20) NOT NULL,
    product VARCHAR(50) NOT NULL,
    sales_amount DECIMAL(10, 2) NOT NULL,
    year INT NOT NULL
);

-- Table 2: Product Categories
CREATE TABLE IF NOT EXISTS product_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL,
    product_count INT NOT NULL,
    percentage DECIMAL(5, 2) NOT NULL
);

-- Table 3: Employee Performance
CREATE TABLE IF NOT EXISTS employee_performance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_name VARCHAR(100) NOT NULL,
    department VARCHAR(50) NOT NULL,
    sales_target DECIMAL(10, 2) NOT NULL,
    sales_achieved DECIMAL(10, 2) NOT NULL,
    performance_percentage DECIMAL(5, 2) NOT NULL
);

-- Table 4: Market Share
CREATE TABLE IF NOT EXISTS market_share (
    id INT AUTO_INCREMENT PRIMARY KEY,
    region VARCHAR(50) NOT NULL,
    company_name VARCHAR(50) NOT NULL,
    market_percentage DECIMAL(5, 2) NOT NULL,
    revenue DECIMAL(15, 2) NOT NULL
);

-- Insert Sample Data
INSERT INTO product_categories (category, product_count, percentage) VALUES 
('Elektronika', 450, 35.5),
('Odzież', 320, 25.2),
('Książki', 180, 14.2),
('Sport', 150, 11.8),
('Dom i Ogród', 170, 13.3);

INSERT INTO employee_performance (employee_name, department, sales_target, sales_achieved, performance_percentage) VALUES 
('Anna Kowalska', 'Sprzedaż', 100000, 125000, 125.0),
('Jan Nowak', 'Sprzedaż', 100000, 98000, 98.0),
('Maria Wiśniewska', 'Marketing', 80000, 92000, 115.0),
('Piotr Kamiński', 'Sprzedaż', 120000, 135000, 112.5),
('Katarzyna Lewandowska', 'Marketing', 80000, 75000, 93.75),
('Tomasz Zieliński', 'Sprzedaż', 100000, 110000, 110.0),
('Magdalena Szymańska', 'IT', 90000, 95000, 105.56),
('Andrzej Woźniak', 'Sprzedaż', 100000, 88000, 88.0);

INSERT INTO market_share (region, company_name, market_percentage, revenue) VALUES 
('Europa', 'TechCorp', 28.5, 450000000),
('Europa', 'InnoSoft', 22.3, 350000000),
('Europa', 'DataSystems', 18.7, 295000000),
('Europa', 'CloudNet', 15.2, 240000000),
('Europa', 'Inni', 15.3, 241000000),
('Ameryka Północna', 'TechCorp', 32.1, 580000000),
('Ameryka Północna', 'InnoSoft', 25.4, 460000000),
('Ameryka Północna', 'DataSystems', 20.2, 365000000),
('Ameryka Północna', 'CloudNet', 12.8, 232000000),
('Ameryka Północna', 'Inni', 9.5, 172000000);

-- Note: monthly_sales data is generated dynamically in Python, but here is a sample
INSERT INTO monthly_sales (month, product, sales_amount, year) VALUES 
('Styczeń', 'Laptop', 150000, 2024),
('Luty', 'Laptop', 160000, 2024),
('Marzec', 'Laptop', 140000, 2024);
