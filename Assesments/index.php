<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$search = trim($_GET['search'] ?? '');
$selectedCategory = $_GET['category'] ?? 'all';
$currentStatus = $_GET['status'] ?? 'all';

if (!in_array($currentStatus, ['all', 'lost', 'found'], true)) {
    $currentStatus = 'all';
}

$categories = [
    'Accessories',
    'Electronics',
    'Books & Stationery',
    'Clothing',
    'ID Cards & Keys',
    'Other',
];

if (!in_array($selectedCategory, array_merge(['all'], $categories), true)) {
    $selectedCategory = 'all';
}

$errors = [];
$title = '';
$type = 'lost';
$location = '';
$date = '';
$description = '';
$contact = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $type = $_POST['type'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $date = $_POST['date'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Name is required and must be 150 characters or fewer.';
    }
    if (!in_array($type, ['lost', 'found'], true)) {
        $errors[] = 'Type must be Lost or Found.';
    }
    if ($location === '' || mb_strlen($location) > 150) {
        $errors[] = 'Location is required and must be 150 characters or fewer.';
    }
    $dateCheck = DateTime::createFromFormat('Y-m-d', $date);
    if (!$dateCheck || $dateCheck->format('Y-m-d') !== $date) {
        $errors[] = 'Please enter a valid date.';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if ($contact === '' || mb_strlen($contact) > 150) {
        $errors[] = 'Email is required and must be 150 characters or fewer.';
    }
    if ($phone === '' || mb_strlen($phone) > 40) {
        $errors[] = 'Phone number is required and must be 40 characters or fewer.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Assessment
                    (title, type, category, location, date, description, contact, phone)
                 VALUES
                    (:title, :type, :category, :location, :date, :description, :contact, :phone)'
            );
            $stmt->execute([
                'title'       => $title,
                'type'        => $type,
                'category'    => 'Other',
                'location'    => $location,
                'date'        => $date,
                'description' => $description,
                'contact'     => $contact,
                'phone'       => $phone,
            ]);

            header('Location: index.php?added=1#report');
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Could not save item. Please try again.';
        }
    }
}

// Build the search and filter query
$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(title LIKE :search OR description LIKE :search OR location LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
if ($selectedCategory !== 'all') {
    $where[] = 'category = :category';
    $params['category'] = $selectedCategory;
}
if ($currentStatus !== 'all') {
    $where[] = 'type = :type';
    $params['type'] = $currentStatus;
}

$sql = "SELECT id, title, type, category, location,
               DATE_FORMAT(date, '%Y-%m-%d') AS date,
               description, contact, phone
        FROM Assessment";
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY date DESC, id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

$totalCount = (int) $pdo->query('SELECT COUNT(*) FROM Assessment')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#000000">
  <title>Lost &amp; Found Box | Herald College Kathmandu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php">
        <img src="images/logo.png" alt="Herald College Kathmandu" class="logo-img">
      </a>
      <nav class="nav">
        <a href="#items">Items</a>
        <a href="#report">Report</a>
      </nav>
    </div>
  </header>

  <main class="container">

    <section class="intro">
      <h2>Lost &amp; Found Box</h2>
      <p>Lost or found something at Herald College? Search the list or report an item.</p>
    </section>

    <form method="get" action="index.php#items">
      <section id="items" class="controls">
        <input
          type="text"
          id="search"
          name="search"
          class="search-input"
          placeholder="Search items..."
          value="<?= htmlspecialchars($search) ?>"
        >

        <select id="category" name="category" class="category-select">
          <option value="all" <?= $selectedCategory === 'all' ? 'selected' : '' ?>>All Categories</option>
          <?php foreach ($categories as $category): ?>
            <option value="<?= htmlspecialchars($category) ?>" <?= $selectedCategory === $category ? 'selected' : '' ?>>
              <?= htmlspecialchars($category) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <input type="hidden" name="status" value="<?= htmlspecialchars($currentStatus) ?>">

        <div class="status-buttons">
          <button type="submit" name="status" value="all" class="filter-btn <?= $currentStatus === 'all' ? 'active' : '' ?>">All</button>
          <button type="submit" name="status" value="lost" class="filter-btn <?= $currentStatus === 'lost' ? 'active' : '' ?>">Lost</button>
          <button type="submit" name="status" value="found" class="filter-btn <?= $currentStatus === 'found' ? 'active' : '' ?>">Found</button>
        </div>

        <a href="index.php#items" class="reset-link">Reset</a>
      </section>
    </form>

    <p id="itemCount" class="item-count">
      <?= count($items) ?> / <?= $totalCount ?> items
    </p>

    <div id="itemList" class="item-grid">
      <?php foreach ($items as $item): ?>
        <article class="item-card">
          <div class="card-top">
            <span class="badge <?= $item['type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
              <?= $item['type'] === 'lost' ? 'Lost' : 'Found' ?>
            </span>
            <span class="card-category"><?= htmlspecialchars($item['category']) ?></span>
          </div>
          <h3><?= htmlspecialchars($item['title']) ?></h3>
          <p class="card-description"><?= htmlspecialchars($item['description']) ?></p>
          <p class="card-info"><strong>Location:</strong> <?= htmlspecialchars($item['location']) ?></p>
          <p class="card-info"><strong>Date:</strong> <?= formatDate($item['date']) ?></p>
          <p class="card-info"><strong>Contact:</strong> <?= htmlspecialchars($item['contact']) ?></p>
          <?php if (!empty($item['phone'])): ?>
            <p class="card-info"><strong>Phone:</strong> <?= htmlspecialchars($item['phone']) ?></p>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if (count($items) === 0): ?>
      <p id="noResults" class="no-results">No records found.</p>
    <?php endif; ?>

    <section id="report" class="report-section">
      <h2>Report Item</h2>
      <p class="section-note">Lost or found something? Fill in the form and add it to the list.</p>

      <?php if (isset($_GET['added'])): ?>
        <p class="success">Item added successfully!</p>
      <?php endif; ?>

      <form id="reportForm" class="report-form" method="post" action="index.php#report">
        <div class="form-row">
          <div class="form-group">
            <label for="title">Name *</label>
            <input type="text" id="title" name="title" placeholder="e.g. Black Umbrella" value="<?= htmlspecialchars($title) ?>" required>
          </div>

          <div class="form-group">
            <label for="type">Type *</label>
            <select id="type" name="type" required>
              <option value="lost" <?= $type === 'lost' ? 'selected' : '' ?>>Lost</option>
              <option value="found" <?= $type === 'found' ? 'selected' : '' ?>>Found</option>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="location">Location *</label>
            <input type="text" id="location" name="location" placeholder="e.g. Library" value="<?= htmlspecialchars($location) ?>" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="date">Date *</label>
            <input type="date" id="date" name="date" value="<?= htmlspecialchars($date) ?>" required>
          </div>

          <div class="form-group">
            <label for="contact">Email *</label>
            <input type="email" id="contact" name="contact" placeholder="you@example.com" value="<?= htmlspecialchars($contact) ?>" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="phone">Phone Number *</label>
            <input type="tel" id="phone" name="phone" placeholder="e.g. 07123 456789" value="<?= htmlspecialchars($phone) ?>" required>
          </div>
        </div>

        <div class="form-group">
          <label for="description">Description *</label>
          <textarea id="description" name="description" rows="3" placeholder="Colour, size, marks..." required><?= htmlspecialchars($description) ?></textarea>
        </div>

        <button type="submit" class="submit-btn">Add Item</button>

        <?php if ($errors): ?>
          <ul class="errors">
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </form>
    </section>

  </main>

  <footer class="site-footer">
    <div class="container">
      <p>Lost &amp; Found Box &middot; Herald College Kathmandu</p>
    </div>
  </footer>

</body>
</html>
