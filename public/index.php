```php
<?php

require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../config.php';

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

$app = AppFactory::create();

$app->setBasePath('/filipino-cookbook-api/public');

$app->addBodyParsingMiddleware();

// -------------------------
// DATABASE CONNECTION
// -------------------------

$host = $config['database']['host'];
$dbname = $config['database']['dbname'];
$username = $config['database']['username'];
$password = $config['database']['password'];

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die(json_encode([
        "status" => "error",
        "message" => "Database connection failed."
    ]));
}

// -------------------------
// JSON RESPONSE FUNCTION
// -------------------------
function jsonResponse(Response $response, $data, int $status = 200): Response
{
    $response->getBody()->write(
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );

    return $response
        ->withHeader('Content-Type', 'application/json')
        ->withStatus($status);
}
// -------------------------
// TOKEN
// -------------------------
define('API_TOKEN', $config['api_token']);

// -------------------------
// AUTH MIDDLEWARE
// -------------------------
$authMiddleware = function (Request $request, $handler) {

    $header = $request->getHeaderLine('Authorization');

    if ($header !== "Bearer " . API_TOKEN) {

        $response = new Slim\Psr7\Response();

        return jsonResponse($response, [
            "status" => "error",
            "message" => "Unauthorized access. Valid API token is required."
        ], 401);
    }

    return $handler->handle($request);
};

// -------------------------
// PUBLIC ROUTE
// -------------------------
$app->get('/', function (Request $request, Response $response) {

    return jsonResponse($response, [
        "message" => "Welcome to the Secured Filipino Cookbook API",
        "note" => "Use a valid Bearer token to access /api endpoints."
    ]);

});

// =====================================================
// GET ALL FOODS
// =====================================================

$app->get('/api/foods', function (Request $request, Response $response) use ($pdo) {

    $sql = "
        SELECT
            f.food_id,
            f.food_name,
            c.category_name,
            o.origin_name,
            f.instructions
        FROM foods f
        INNER JOIN categories c
            ON f.category_id = c.category_id
        INNER JOIN origins o
            ON f.origin_id = o.origin_id
        ORDER BY f.food_id
    ";

    $stmt = $pdo->query($sql);

    $foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($foods as &$food) {

        $ingredientSQL = "
            SELECT i.ingredient_name
            FROM food_ingredients fi
            INNER JOIN ingredients i
                ON fi.ingredient_id = i.ingredient_id
            WHERE fi.food_id = ?
        ";

        $ingredientStmt = $pdo->prepare($ingredientSQL);

        $ingredientStmt->execute([
            $food['food_id']
        ]);

        $food['ingredients'] = array_column(
            $ingredientStmt->fetchAll(PDO::FETCH_ASSOC),
            'ingredient_name'
        );
    }

    return jsonResponse($response, $foods);

})->add($authMiddleware);


// -------------------------
// GET FOODS BY CATEGORY
// -------------------------

$app->get('/api/foods/category/{category}', function (
    Request $request,
    Response $response,
    array $args
) use ($pdo) {

    $category = trim($args['category']);

    // Validate parameter
    if ($category === '') {
        return jsonResponse($response, [
            "status" => "error",
            "message" => "Category is required."
        ], 400);
    }

    $sql = "
        SELECT
            f.food_id,
            f.food_name,
            c.category_name,
            o.origin_name,
            f.instructions
        FROM foods f
        INNER JOIN categories c
            ON f.category_id = c.category_id
        INNER JOIN origins o
            ON f.origin_id = o.origin_id
        WHERE c.category_name LIKE ?
        ORDER BY f.food_name
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(["%" . $category . "%"]);

    $foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // No matching foods
    if (empty($foods)) {
        return jsonResponse($response, [
            "status" => "error",
            "message" => "No foods found for category: " . $category
        ], 404);
    }

    foreach ($foods as &$food) {

        $ingredientStmt = $pdo->prepare("
            SELECT i.ingredient_name
            FROM food_ingredients fi
            INNER JOIN ingredients i
                ON fi.ingredient_id = i.ingredient_id
            WHERE fi.food_id = ?
        ");

        $ingredientStmt->execute([
            $food['food_id']
        ]);

        $food['ingredients'] = array_column(
            $ingredientStmt->fetchAll(PDO::FETCH_ASSOC),
            'ingredient_name'
        );
    }

    return jsonResponse($response, $foods, 200);

})->add($authMiddleware);


// -------------------------
// GET FOODS BY ORIGIN
// -------------------------

$app->get('/api/foods/origin/{origin}', function (
    Request $request,
    Response $response,
    array $args
) use ($pdo) {

    $origin = trim($args['origin']);

    // Validate parameter
    if ($origin === '') {
        return jsonResponse($response, [
            "status" => "error",
            "message" => "Origin is required."
        ], 400);
    }

    $sql = "
        SELECT
            f.food_id,
            f.food_name,
            c.category_name,
            o.origin_name,
            f.instructions
        FROM foods f
        INNER JOIN categories c
            ON f.category_id = c.category_id
        INNER JOIN origins o
            ON f.origin_id = o.origin_id
        WHERE o.origin_name LIKE ?
        ORDER BY f.food_name
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(["%" . $origin . "%"]);

    $foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // No matching foods
    if (empty($foods)) {
        return jsonResponse($response, [
            "status" => "error",
            "message" => "No foods found for origin: " . $origin
        ], 404);
    }

    foreach ($foods as &$food) {

        $ingredientStmt = $pdo->prepare("
            SELECT i.ingredient_name
            FROM food_ingredients fi
            INNER JOIN ingredients i
                ON fi.ingredient_id = i.ingredient_id
            WHERE fi.food_id = ?
        ");

        $ingredientStmt->execute([
            $food['food_id']
        ]);

        $food['ingredients'] = array_column(
            $ingredientStmt->fetchAll(PDO::FETCH_ASSOC),
            'ingredient_name'
        );
    }

    return jsonResponse($response, $foods, 200);

})->add($authMiddleware);


// -------------------------
// GET FOODS BY INGREDIENT
// -------------------------

$app->get('/api/foods/ingredient/{ingredient}', function (
    Request $request,
    Response $response,
    array $args
) use ($pdo) {

    $ingredient = trim($args['ingredient']);

    // Validate parameter
    if ($ingredient === '') {
        return jsonResponse($response, [
            "status" => "error",
            "message" => "Ingredient is required."
        ], 400);
    }

    $sql = "
        SELECT DISTINCT
            f.food_id,
            f.food_name,
            c.category_name,
            o.origin_name,
            f.instructions
        FROM foods f
        INNER JOIN categories c
            ON f.category_id = c.category_id
        INNER JOIN origins o
            ON f.origin_id = o.origin_id
        INNER JOIN food_ingredients fi
            ON f.food_id = fi.food_id
        INNER JOIN ingredients i
            ON fi.ingredient_id = i.ingredient_id
        WHERE i.ingredient_name LIKE ?
        ORDER BY f.food_name
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(["%" . $ingredient . "%"]);

    $foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // No matching foods
    if (empty($foods)) {
        return jsonResponse($response, [
            "status" => "error",
            "message" => "No foods found containing ingredient: " . $ingredient
        ], 404);
    }

    foreach ($foods as &$food) {

        $ingredientStmt = $pdo->prepare("
            SELECT i.ingredient_name
            FROM food_ingredients fi
            INNER JOIN ingredients i
                ON fi.ingredient_id = i.ingredient_id
            WHERE fi.food_id = ?
        ");

        $ingredientStmt->execute([
            $food['food_id']
        ]);

        $food['ingredients'] = array_column(
            $ingredientStmt->fetchAll(PDO::FETCH_ASSOC),
            'ingredient_name'
        );
    }

    return jsonResponse($response, $foods, 200);

})->add($authMiddleware);

// =====================================================
// GET FOOD BY ID
// =====================================================

$app->get('/api/foods/{id}', function (
    Request $request,
    Response $response,
    array $args
) use ($pdo) {

    $sql = "
        SELECT
            f.food_id,
            f.food_name,
            c.category_name,
            o.origin_name,
            f.instructions
        FROM foods f
        INNER JOIN categories c
            ON f.category_id = c.category_id
        INNER JOIN origins o
            ON f.origin_id = o.origin_id
        WHERE f.food_id = ?
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $args['id']
    ]);

    $food = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$food) {

        return jsonResponse($response, [
            "status" => "error",
            "message" => "Food not found"
        ], 404);
    }

    $ingredientStmt = $pdo->prepare("
        SELECT i.ingredient_name
        FROM food_ingredients fi
        INNER JOIN ingredients i
            ON fi.ingredient_id = i.ingredient_id
        WHERE fi.food_id = ?
    ");

    $ingredientStmt->execute([
        $food['food_id']
    ]);

    $food['ingredients'] = array_column(
        $ingredientStmt->fetchAll(PDO::FETCH_ASSOC),
        'ingredient_name'
    );

    return jsonResponse($response, $food);

})->add($authMiddleware);


// =====================================================
// SEARCH FOOD BY NAME
// =====================================================

$app->get('/api/foods/search/{name}', function (
    Request $request,
    Response $response,
    array $args
) use ($pdo) {

    $name = "%" . $args['name'] . "%";

    $sql = "
        SELECT
            f.food_id,
            f.food_name,
            c.category_name,
            o.origin_name,
            f.instructions
        FROM foods f
        INNER JOIN categories c
            ON f.category_id = c.category_id
        INNER JOIN origins o
            ON f.origin_id = o.origin_id
        WHERE f.food_name LIKE ?
        ORDER BY f.food_name
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $name
    ]);

    $foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($foods as &$food) {

        $ingredientStmt = $pdo->prepare("
            SELECT i.ingredient_name
            FROM food_ingredients fi
            INNER JOIN ingredients i
                ON fi.ingredient_id = i.ingredient_id
            WHERE fi.food_id = ?
        ");

        $ingredientStmt->execute([
            $food['food_id']
        ]);

        $food['ingredients'] = array_column(
            $ingredientStmt->fetchAll(PDO::FETCH_ASSOC),
            'ingredient_name'
        );
    }

    return jsonResponse($response, $foods);

})->add($authMiddleware);


// =====================================================
// GET ALL CATEGORIES
// =====================================================

$app->get('/api/categories', function (
    Request $request,
    Response $response
) use ($pdo) {

    $stmt = $pdo->query("
        SELECT
            category_id,
            category_name
        FROM categories
        ORDER BY category_name
    ");

    return jsonResponse(
        $response,
        $stmt->fetchAll(PDO::FETCH_ASSOC)
    );

})->add($authMiddleware);


// =====================================================
// GET ALL INGREDIENTS
// =====================================================

$app->get('/api/ingredients', function (
    Request $request,
    Response $response
) use ($pdo) {

    $stmt = $pdo->query("
        SELECT
            ingredient_id,
            ingredient_name
        FROM ingredients
        ORDER BY ingredient_name
    ");

    return jsonResponse(
        $response,
        $stmt->fetchAll(PDO::FETCH_ASSOC)
    );

})->add($authMiddleware);


// =====================================================
// ADD FOOD
// =====================================================

$app->post('/api/foods', function (
    Request $request,
    Response $response
) use ($pdo) {

    $data = $request->getParsedBody();

    if (
        empty($data['food_name']) ||
        empty($data['category_id']) ||
        empty($data['origin_id']) ||
        empty($data['instructions']) ||
        empty($data['ingredient_ids'])
    ) {

        return jsonResponse($response, [
            "status" => "error",
            "message" => "Missing required fields."
        ], 400);
    }

    try {

        $pdo->beginTransaction();

        // -------------------------
        // INSERT FOOD
        // -------------------------

        $stmt = $pdo->prepare("
            INSERT INTO foods
            (
                food_name,
                category_id,
                origin_id,
                instructions
            )
            VALUES
            (
                ?, ?, ?, ?
            )
        ");

        $stmt->execute([
            $data['food_name'],
            $data['category_id'],
            $data['origin_id'],
            $data['instructions']
        ]);

        $foodId = $pdo->lastInsertId();

        // -------------------------
        // INSERT INGREDIENTS
        // -------------------------

        $ingredientStmt = $pdo->prepare("
            INSERT INTO food_ingredients
            (
                food_id,
                ingredient_id
            )
            VALUES
            (
                ?, ?
            )
        ");

        foreach ($data['ingredient_ids'] as $ingredientId) {

            $ingredientStmt->execute([
                $foodId,
                $ingredientId
            ]);
        }

        $pdo->commit();

        return jsonResponse($response, [
            "status" => "success",
            "message" => "Food added successfully.",
            "food_id" => $foodId
        ], 201);

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        return jsonResponse($response, [
            "status" => "error",
            "message" => "Unable to add food due to a server error."
        ], 500);
    }

})->add($authMiddleware);


// =====================================================
// RUN APPLICATION
// =====================================================

$app->run();