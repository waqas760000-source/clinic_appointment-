<?php
$host = '127.0.0.1';
$port = '3307';
$db   = 'clinic_db';
$user = 'root';
$pass = 'rH36@u2t'; // IF YOU SET A PASSWORD IN XAMPP, ENTER IT HERE!
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     die('
     <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; background: #fee2e2; border-left: 5px solid #ef4444; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
         <h2 style="color: #b91c1c; margin-top: 0;">Database Connection Error</h2>
         <p style="color: #7f1d1d; font-size: 16px;">We could not connect to the database. This usually means your MySQL password is incorrect or the database does not exist.</p>
         <div style="background: #fff; padding: 15px; border-radius: 5px; margin-top: 15px;">
            <strong>To fix this:</strong>
            <ol style="margin-bottom: 0;">
                <li>Open <code>db_connect.php</code></li>
                <li>Check the <code>$pass</code> variable on line 5. If your XAMPP MySQL has a password, put it there!</li>
                <li>Make sure you have imported the <code>database.sql</code> file into phpMyAdmin to create the <code>clinic_db</code> database.</li>
            </ol>
         </div>
         <p style="color: #991b1b; font-size: 14px; margin-top: 15px; font-family: monospace;">Technical Details: ' . htmlspecialchars($e->getMessage()) . '</p>
     </div>
     ');
}
?>