#!/usr/bin/env python3
"""
Remote Database Initialization Script
Connects to AwardSpace MySQL and creates tables
"""

import mysql.connector
from mysql.connector import errorcode
import sys

config = {
    'user': '4694704_myguests',
    'password': 'L(%1fb)E0NYwZ6aN',
    'host': 'fdb1034.awardspace.net',
    'database': '4694704_myguests',
    'raise_on_warnings': True
}

try:
    print("Connecting to database...")
    cnx = mysql.connector.connect(**config)
    cursor = cnx.cursor()
    print("Connected successfully!")

    # Table 1: Monthly Sales Data
    print("Creating table monthly_sales...")
    cursor.execute("DROP TABLE IF EXISTS monthly_sales")
    cursor.execute("""
        CREATE TABLE monthly_sales (
            id INT AUTO_INCREMENT PRIMARY KEY,
            month VARCHAR(20) NOT NULL,
            product VARCHAR(50) NOT NULL,
            sales_amount DECIMAL(10, 2) NOT NULL,
            year INT NOT NULL
        )
    """)

    # Table 2: Product Categories
    print("Creating table product_categories...")
    cursor.execute("DROP TABLE IF EXISTS product_categories")
    cursor.execute("""
        CREATE TABLE product_categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            category VARCHAR(50) NOT NULL,
            product_count INT NOT NULL,
            percentage DECIMAL(5, 2) NOT NULL
        )
    """)

    # Table 3: Employee Performance
    print("Creating table employee_performance...")
    cursor.execute("DROP TABLE IF EXISTS employee_performance")
    cursor.execute("""
        CREATE TABLE employee_performance (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_name VARCHAR(100) NOT NULL,
            department VARCHAR(50) NOT NULL,
            sales_target DECIMAL(10, 2) NOT NULL,
            sales_achieved DECIMAL(10, 2) NOT NULL,
            performance_percentage DECIMAL(5, 2) NOT NULL
        )
    """)

    # Table 4: Market Share
    print("Creating table market_share...")
    cursor.execute("DROP TABLE IF EXISTS market_share")
    cursor.execute("""
        CREATE TABLE market_share (
            id INT AUTO_INCREMENT PRIMARY KEY,
            region VARCHAR(50) NOT NULL,
            company_name VARCHAR(50) NOT NULL,
            market_percentage DECIMAL(5, 2) NOT NULL,
            revenue DECIMAL(15, 2) NOT NULL
        )
    """)

    print("Tables created. Populating data...")

    # Populate Monthly Sales
    months = ['Styczeń', 'Luty', 'Marzec', 'Kwiecień', 'Maj', 'Czerwiec', 
              'Lipiec', 'Sierpień', 'Wrzesień', 'Październik', 'Listopad', 'Grudzień']
    products = ['Laptop', 'Smartfon', 'Tablet']
    
    import random
    random.seed(42)
    
    sql = "INSERT INTO monthly_sales (month, product, sales_amount, year) VALUES (%s, %s, %s, %s)"
    val = []
    for product in products:
        for month in months:
            sales = random.randint(50000, 200000)
            val.append((month, product, sales, 2024))
    cursor.executemany(sql, val)

    # Populate Product Categories
    sql = "INSERT INTO product_categories (category, product_count, percentage) VALUES (%s, %s, %s)"
    val = [
        ('Elektronika', 450, 35.5),
        ('Odzież', 320, 25.2),
        ('Książki', 180, 14.2),
        ('Sport', 150, 11.8),
        ('Dom i Ogród', 170, 13.3)
    ]
    cursor.executemany(sql, val)

    # Populate Employee Performance
    sql = "INSERT INTO employee_performance (employee_name, department, sales_target, sales_achieved, performance_percentage) VALUES (%s, %s, %s, %s, %s)"
    val = [
        ('Anna Kowalska', 'Sprzedaż', 100000, 125000, 125.0),
        ('Jan Nowak', 'Sprzedaż', 100000, 98000, 98.0),
        ('Maria Wiśniewska', 'Marketing', 80000, 92000, 115.0),
        ('Piotr Kamiński', 'Sprzedaż', 120000, 135000, 112.5),
        ('Katarzyna Lewandowska', 'Marketing', 80000, 75000, 93.75),
        ('Tomasz Zieliński', 'Sprzedaż', 100000, 110000, 110.0),
        ('Magdalena Szymańska', 'IT', 90000, 95000, 105.56),
        ('Andrzej Woźniak', 'Sprzedaż', 100000, 88000, 88.0)
    ]
    cursor.executemany(sql, val)

    # Populate Market Share
    sql = "INSERT INTO market_share (region, company_name, market_percentage, revenue) VALUES (%s, %s, %s, %s)"
    val = [
        ('Europa', 'TechCorp', 28.5, 450000000),
        ('Europa', 'InnoSoft', 22.3, 350000000),
        ('Europa', 'DataSystems', 18.7, 295000000),
        ('Europa', 'CloudNet', 15.2, 240000000),
        ('Europa', 'Inni', 15.3, 241000000),
        ('Ameryka Północna', 'TechCorp', 32.1, 580000000),
        ('Ameryka Północna', 'InnoSoft', 25.4, 460000000),
        ('Ameryka Północna', 'DataSystems', 20.2, 365000000),
        ('Ameryka Północna', 'CloudNet', 12.8, 232000000),
        ('Ameryka Północna', 'Inni', 9.5, 172000000)
    ]
    cursor.executemany(sql, val)

    cnx.commit()
    print("Database initialized successfully!")
    
    cursor.close()
    cnx.close()

except mysql.connector.Error as err:
    print(f"Error: {err}")
    sys.exit(1)
