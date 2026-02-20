# CSV Import CLI Application

A high-performance CLI application built with Symfony Console for importing CSV data into a MySQL database using PDO and raw SQL.

---

## Features

* Symfony Console CLI application
* CSV parsing using `league/csv`
* MySQL database with optimized schema
* PDO (no ORM)
* Raw SQL queries
* Batch processing
* Transaction support (atomic inserts)
* Duplicate handling using `INSERT IGNORE`
* Execution time measurement
* Database export using `mysqldump`
* Transfer via `scp`

---

## Architecture

The application follows a clean separation of concerns:

* **ImportCsvCommand** → CLI entry point
* **CsvReader** → Reads CSV file
* **CsvValidator** → Validates row data
* **CsvImporter** → Handles batch insertion
* **Database** → Manages PDO connection

---

## Database Design

### Customers Table

* Proper data types (VARCHAR, DATE, TIMESTAMP)
* UNIQUE constraints on:

  * `customer_id`
  * `email`
* Indexes for optimized filtering:

  * `customer_id`
  * `email`
  * `country`
  * `subscription_date`

---

## How It Works

### Batch Processing

Instead of inserting one row at a time, the importer:

* Groups rows into batches (default: 100)
* Performs a bulk insert per batch

This significantly improves performance.

---

### Transactions (Atomicity)

Each batch runs inside a transaction:

```php
$pdo->beginTransaction();
// insert batch
$pdo->commit();
```

If an error occurs:

```php
$pdo->rollback();
```

This guarantees **atomicity** (all-or-nothing execution).

---

### Duplicate Handling

The application uses:

```sql
INSERT IGNORE
```

If a duplicate `customer_id` or `email` is found:

* The row is skipped
* The import continues
* No crash occurs

---

##  Performance

Performance improvements achieved by:

* Bulk inserts
* Indexed columns
* Transactions
* Prepared statements

---

## Setup

### Install Dependencies

```bash
composer install
```

---

### Create Database

```bash
sudo mysql < database/schema.sql
```

---

### Run Import

```bash
./bin/console csv:import data/file.csv customers
```

---

## Export Database

```bash
mysqldump -u root -p csv_import > export.sql
```

Compress:

```bash
gzip export.sql
```

Transfer:

```bash
scp export.sql.gz user@server:/path
```

---

##  Concepts Used

* PDO prepared statements
* Transactions
* ACID properties
* Atomicity
* Batch processing
* Bulk insert optimization
* Indexing strategy
* Data integrity via constraints



