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
    Authorization: Bearer dmmmsu-cookbook-token-2026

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
    Authorization: Bearer dmmmsu-cookbook-token-2026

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

## 5. One thing we should do before GitHub

Since you're using SQLyog, your current PHP connection is probably:

```php
$host = "localhost";
$dbname = "filipino_cookbook_api";
$username = "root";
$password = "";