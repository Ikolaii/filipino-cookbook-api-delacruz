# Filipino Cookbook API

A RESTful API developed using PHP, Slim Framework, and MySQL for managing and retrieving information about Filipino foods, categories, origins, and ingredients.

The API provides endpoints for retrieving food information, searching for foods, filtering foods, retrieving categories and ingredients, and adding new Filipino food records.

---

# Features

The Filipino Cookbook API provides the following features:

- Get all Filipino foods
- Get a specific food by ID
- Search foods by name
- Get foods by category
- Get foods by origin
- Get foods by ingredient
- Get all categories
- Get all ingredients
- Add a new food
- Retrieve food ingredients
- Bearer token authentication
- JSON responses
- Prepared SQL statements
- Input validation
- Error handling
- HTTP status codes
- SQL database integration

---

# Technologies Used

- PHP
- Slim Framework
- MySQL
- SQLyog
- XAMPP
- Composer
- Thunder Client
- Apache

---

# Requirements

Before installing the API, make sure the following are installed:

- XAMPP
- PHP
- Composer
- MySQL
- SQLyog
- Visual Studio Code
- Thunder Client extension for Visual Studio Code

---

# Project Structure

The project is organized as follows:

```text
filipino-cookbook-api/
│
├── database/
│   └── filipino_cookbook_api.sql
│
├── public/
│   ├── .htaccess
│   └── index.php
│
├── screenshots/
│   ├── get-foods-by-category.png
│   ├── get-foods-by-origin.png
│   └── get-foods-by-ingredient.png
│
├── .gitignore
├── composer.json
├── composer.lock
├── config.example.php
└── README.md
```


---

# PART 1 — Installation

# Installation

## Step 1: Download or Clone the Project

Clone the repository using Git:

```bash
git clone https://github.com/Ikolaii/filipino-cookbook-api-dela-cruz.git
```

---

# PART 2 — Database Setup

## Database Setup

This project uses MySQL and SQLyog for database management.

### 1. Start MySQL

Open XAMPP and start MySQL.

### 2. Create the Database

Open SQLyog and connect to the MySQL server.

Run:

```sql
CREATE DATABASE filipino_cookbook_api;
```

### 3. Import the Database

Select the `filipino_cookbook_api` database.

In SQLyog, select:

**Tools → Restore From SQL Dump**

Select:

```text
database/filipino_cookbook_api.sql
```

Then run the import.

### 4. Verify the Tables

The database should contain:

- `categories`
- `foods`
- `food_ingredients`
- `ingredients`
- `origins`


---

# PART 3 — Configuration

# Configuration

The API uses a local configuration file for database and authentication settings.

## Step 1: Create the Configuration File

Copy:

```text
config.example.php
```


and rename the copy to:
```text
config.php
```

## Step 2: Configure the Database

```php
    <?php

    return [
        'database' => [
            'host' => 'localhost',
            'dbname' => 'filipino_cookbook_api',
            'username' => 'YOUR_DATABASE_USERNAME',
            'password' => 'YOUR_DATABASE_PASSWORD'
        ],

        'api_token' => 'YOUR_API_TOKEN'
    ];
```


---

# PART 4 — Authentication

# Authentication

The API endpoints are protected using Bearer Token Authentication.

A valid Authorization header must be included when accessing protected API endpoints.

Use:

```text
Authorization: Bearer YOUR_API_TOKEN
```
---


---

# PART 5 — API Base URL

# API Base URL

When running the API through XAMPP, the base URL is:

```text
http://localhost/filipino-cookbook-api/public
```

---


---

# PART 6 — Existing API Endpoints

# API Endpoints

All `/api` endpoints require a valid Bearer token.

## 1. Get All Foods

**Method:**

```text
GET /api/foods
```

## 2. Get Food by ID
**Method:**

```text
GET /api/foods/{id}
```

## 3. Search Food by Name
**Method:**

```text
GET /api/foods/search/{name}
```

## 4. Get All Categories
**Method:**

```text
GET /api/categories
```

## 5. Get All Ingredients
**Method:**

```text
GET /api/ingredients
```
---

# PART 7 — Optional API Enhancements

# Optional API Enhancements

## Description of the Enhancement

Three additional GET API endpoints were added to the Filipino Cookbook API.

The enhancements allow users to:

1. Get foods based on their category.
2. Get foods based on their origin.
3. Get foods that contain a specific ingredient.

These endpoints extend the existing API and make it easier to search and filter Filipino food information.

---

## Purpose of the Enhancement

The purpose of these enhancements is to provide more flexible ways of retrieving food information from the Filipino Cookbook API.

Instead of retrieving all foods, users can now filter the available foods based on:

- Category
- Origin
- Ingredient

This makes the API more useful and allows clients to retrieve only the food information they need.

---

## Files Modified

The following files were modified:

### `public/index.php`

The main API file was modified to add the three new GET endpoints.

The file also contains:

- Database connection
- Authentication middleware
- JSON response handling
- Existing food endpoints
- Category and ingredient endpoints
- POST endpoint for adding foods

### `public/.htaccess`

The `.htaccess` file is used to allow Apache to properly route API requests through the Slim application.

---

## Endpoints Added

### 1. Get Foods by Category

**Method:**

`GET`

**Endpoint:**
    /api/foods/category/{category}

### 2. Get Foods by Origin

**Method:**

`GET`

**Endpoint:**
    /api/foods/origin/{origin}

### 3. Get Foods by Ingredient

**Method:**

`GET`

**Endpoint:**
    /api/foods/ingredient/{ingredient}

---

## Security Features Implemented

### 1. Bearer Token Authentication

All /api endpoints require a valid Bearer token.

**Example:**
    Authorization: Bearer [YOUR_API_TOKEN]

*Requests without a valid token return:*
    401 Unauthorized

### 2. Prepared SQL Statements

The new endpoints use PDO prepared statements when processing user-provided search values.

This helps prevent SQL injection attacks.

**Example:**
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["%" . $category . "%"]);

### 3. Input Validation

The endpoints check whether the required parameter is provided.

**For example, an empty category returns:**
    {
        "status": "error",
        "message": "Category is required."
    }

with HTTP status:
    400 Bad Request

### 4. Error Handling

If no matching food is found, the API returns an understandable error message with:
    404 Not Found

**Example:**
    {
        "status": "error",
        "message": "No foods found for category: Unknown"
    }

### 5. Sensitive Information Protection

Database and server error details are not returned to the API user.

Instead of exposing database or server information, the API returns a general error message.


---

# PART 8 — HTTP Status Codes

# HTTP Status Codes

The API uses appropriate HTTP status codes.

| Status Code | Meaning |
|---|---|
| `200` | Request successful |
| `201` | Food successfully created |
| `400` | Invalid or missing required data |
| `401` | Unauthorized access |
| `404` | Requested food or resource was not found |
| `500` | Internal server error |

---

# PART 9 - Testing the Enhancement

## Instructions for Testing the Enhancement

**Requirements**

    Before testing, make sure:

    1. XAMPP is installed.
    2. Apache is running.
    3. MySQL is running.
    4. The filipino_cookbook_api database exists.
    5. The Filipino Cookbook API project is inside the XAMPP htdocs folder.
    6. Composer dependencies are installed.
    7. Thunder Client is installed in Visual Studio Code.


### Step 1: Start XAMPP

Open XAMPP Control Panel.

**Start:**
    Apache
    MySQL

### Step 2: Open Thunder Client

Create a new request.

**Set the method to:**
    GET

### Step 3: Add the Authorization Header

**Add the following header:**
    Authorization: Bearer [YOUR_API_TOKEN]

### Step 4: Test Get Foods by Category

**Use:**
    GET http://localhost/filipino-cookbook-api/public/api/foods/category/Main%20Dish

The API should return a JSON response containing foods under the selected category.

**Expected status:**
    200 OK

![Get Foods by Category](screenshots/get-foods-by-category.png)

### Step 5: Test Get Foods by Origin

**Use:**
   GET http://localhost/filipino-cookbook-api/public/api/foods/origin/Philippines

The API should return foods matching the selected origin.

**Expected status:**
    200 OK

![Get Foods by Origin](screenshots/get-foods-by-origin.png)

### Step 6: Test Get Foods by Ingredient

**Use:**
   GET http://localhost/filipino-cookbook-api/public/api/foods/ingredient/Garlic

The API should return foods containing the selected ingredient.

**Expected status:**
    200 OK

![Get Foods by Ingredient](screenshots/get-foods-by-ingredient.png)


---

# PART 10 — Screenshots

# Screenshots

Successful endpoint testing screenshots are stored in the `screenshots` folder.

Current screenshots include:

- Get Foods by Category
- Get Foods by Origin
- Get Foods by Ingredient

The screenshot files are:

```text
screenshots/
├── get-foods-by-category.png
├── get-foods-by-origin.png
└── get-foods-by-ingredient.png
```


---

# PART 11 — Security and GitHub Protection

# Security and GitHub Protection

The project contains configuration files that may contain database credentials and authentication information.

The following file is intentionally excluded from GitHub:

```text
config.php
```


# Optional API Enhancement Summary

The three additional endpoints improve the Filipino Cookbook API by allowing users to filter food records according to:

- Category
- Origin
- Ingredient

These enhancements make the API more flexible and easier to use for applications that need specific Filipino food information rather than the complete list of foods.

---

# Ikolaii

Filipino Cookbook API

Developed as part of the API Development Activity.