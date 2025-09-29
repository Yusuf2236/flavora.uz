<?php
echo "PHP ishlayapti!<br>";
echo "PHP versiya: " . phpversion() . "<br>";
echo "Sana: " . date('Y-m-d H:i:s') . "<br>";

// Test config
echo "<br>Config test:<br>";
try {
    require_once __DIR__ . '/../config.php';
    echo "✅ Config yuklandi<br>";
    echo "DB_HOST: " . DB_HOST . "<br>";
    echo "DB_NAME: " . DB_NAME . "<br>";
} catch (Exception $e) {
    echo "❌ Config xatoligi: " . $e->getMessage() . "<br>";
}

// Test database
echo "<br>Database test:<br>";
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME,
        DB_USER,
        DB_PASS
    );
    echo "✅ Database ulandi<br>";
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
    $result = $stmt->fetch();
    echo "✅ Mahsulotlar: " . $result['count'] . " ta<br>";
    
} catch (Exception $e) {
    echo "❌ Database xatoligi: " . $e->getMessage() . "<br>";
}

// Test autoloader
echo "<br>Autoloader test:<br>";
try {
    spl_autoload_register(function ($class) {
        $baseDir = __DIR__ . '/../src/';
        $class = ltrim($class, '\\');
        $relative = str_replace('\\', '/', $class) . '.php';
        $file = $baseDir . $relative;
        if (is_file($file)) {
            require_once $file;
        }
    });
    echo "✅ Autoloader ishlayapti<br>";
} catch (Exception $e) {
    echo "❌ Autoloader xatoligi: " . $e->getMessage() . "<br>";
}

// Test Core classes
echo "<br>Core classes test:<br>";
try {
    use Core\Router;
    echo "✅ Router class mavjud<br>";
} catch (Exception $e) {
    echo "❌ Router xatoligi: " . $e->getMessage() . "<br>";
}

echo "<br><a href='/flavor.uz/'>Asosiy sahifaga</a>";
?>
