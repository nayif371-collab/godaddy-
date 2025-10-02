<?php
session_start();
 
// Simulated user and domain data (replace with a database in production)
$user_domains = isset($_SESSION['user_domains']) ? $_SESSION['user_domains'] : [
    ['id' => 1, 'domain' => 'example.com', 'status' => 'Registered', 'expires' => strtotime('+1 year')],
    ['id' => 2, 'domain' => 'test.org', 'status' => 'Registered', 'expires' => strtotime('+6 months')]
];
$current_user = 'user1'; // Simulated logged-in user
 
// Mock domain availability check (replace with real WHOIS API in production)
function check_domain_availability($domain) {
    $domain = strtolower(trim($domain));
    $tlds = ['com', 'org', 'net'];
    $ext = pathinfo($domain, PATHINFO_EXTENSION);
    if (!in_array($ext, $tlds) || strlen($domain) < 3) {
        return ['available' => false, 'message' => 'Invalid domain format'];
    }
    // Simulate availability (random for demo)
    return ['available' => rand(0, 1) === 1, 'message' => 'Checked via mock API'];
}
 
// Handle domain search
$search_result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['domain_search'])) {
    $search_result = check_domain_availability($_POST['domain_search']);
}
 
// Handle domain registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_domain'])) {
    $domain = strtolower(trim($_POST['register_domain']));
    $user_domains[] = [
        'id' => count($user_domains) + 1,
        'domain' => htmlspecialchars($domain),
        'status' => 'Registered',
        'expires' => strtotime('+1 year')
    ];
    $_SESSION['user_domains'] = $user_domains;
    header('Location: index.php');
    exit;
}
 
// Handle domain deletion
if (isset($_GET['delete'])) {
    $domain_id = (int)$_GET['delete'];
    $user_domains = array_filter($user_domains, fn($domain) => $domain['id'] !== $domain_id);
    $_SESSION['user_domains'] = array_values($user_domains);
    header('Location: index.php');
    exit;
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Domain Manager</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            background: #f4f7fa;
            color: #333;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            padding: 20px;
            background: #007bff;
            color: white;
            border-radius: 8px 8px 0 0;
        }
        .search-form {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            gap: 10px;
        }
        .search-form input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        .search-form button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        .search-form button:hover {
            background: #0056b3;
        }
        .search-result {
            margin: 10px 0;
            padding: 15px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .dashboard {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .domain-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .domain-item:last-child {
            border-bottom: none;
        }
        .domain-actions a {
            color: #dc3545;
            text-decoration: none;
            margin-left: 10px;
        }
        .domain-actions a:hover {
            text-decoration: underline;
        }
        .register-form {
            margin-top: 10px;
        }
        .register-form button {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        .register-form button:hover {
            background: #218838;
        }
        @media (max-width: 600px) {
            .container {
                padding: 10px;
            }
            .search-form {
                flex-direction: column;
            }
            .search-form input, .search-form button {
                width: 100%;
            }
            .domain-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Domain Manager</h1>
            <p>Search and manage your domains</p>
        </div>
 
        <!-- Domain Search -->
        <div class="search-form">
            <form method="POST">
                <input type="text" name="domain_search" placeholder="Enter domain (e.g., example.com)" required>
                <button type="submit">Check Availability</button>
            </form>
        </div>
 
        <!-- Search Result -->
        <?php if ($search_result !== null): ?>
            <div class="search-result">
                <?php if ($search_result['available']): ?>
                    <p><strong><?php echo htmlspecialchars($_POST['domain_search']); ?></strong> is available!</p>
                    <form method="POST" class="register-form">
                        <input type="hidden" name="register_domain" value="<?php echo htmlspecialchars($_POST['domain_search']); ?>">
                        <button type="submit">Register Domain</button>
                    </form>
                <?php else: ?>
                    <p><strong><?php echo htmlspecialchars($_POST['domain_search']); ?></strong> is not available. <?php echo htmlspecialchars($search_result['message']); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
 
        <!-- Domain Dashboard -->
        <div class="dashboard">
            <h3>Your Domains</h3>
            <?php if (empty($user_domains)): ?>
                <p>No domains registered yet.</p>
            <?php else: ?>
                <?php foreach ($user_domains as $domain): ?>
                    <div class="domain-item">
                        <div>
                            <strong><?php echo htmlspecialchars($domain['domain']); ?></strong>
                            <p>Status: <?php echo $domain['status']; ?> | Expires: <?php echo date('M d, Y', $domain['expires']); ?></p>
                        </div>
                        <div class="domain-actions">
                            <a href="?delete=<?php echo $domain['id']; ?>">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
