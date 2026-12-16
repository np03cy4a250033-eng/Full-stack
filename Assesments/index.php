<?php
try {
    require __DIR__ . '/connect.php';
} catch (Throwable $e) {
    error_log($e->getMessage());
    $dbError = 'Database connection failed. Please try again.';
}

function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function formatDate($dateString) {
    return date('j M Y', strtotime($dateString));
}

$search      = trim($_GET['search'] ?? '');
$selectedCategory = $_GET['category'] ?? 'all';
$currentStatus    = $_GET['status'] ?? 'all';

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

$formMessage = '';
$formErrors = [];
$old = [
    'title'       => '',
    'type'        => 'lost',
    'location'    => '',
    'date'        => '',
    'description' => '',
    'contact'     => '',
    'phone'       => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($dbError)) {
    foreach ($old as $key => $value) {
        $old[$key] = trim($_POST[$key] ?? $value);
    }

    if ($old['title'] === '' || mb_strlen($old['title']) > 150) {
        $formErrors[] = 'Name is required and must be 150 characters or fewer.';
    }
    if (!in_array($old['type'], ['lost', 'found'], true)) {
        $formErrors[] = 'Type must be Lost or Found.';
    }
    if ($old['location'] === '' || mb_strlen($old['location']) > 150) {
        $formErrors[] = 'Location is required and must be 150 characters or fewer.';
    }
    $dateCheck = DateTime::createFromFormat('Y-m-d', $old['date']);
    if (!$dateCheck || $dateCheck->format('Y-m-d') !== $old['date']) {
        $formErrors[] = 'Please enter a valid date.';
    }
    if ($old['description'] === '') {
        $formErrors[] = 'Description is required.';
    }
    if ($old['contact'] === '' || mb_strlen($old['contact']) > 150) {
        $formErrors[] = 'Email is required and must be 150 characters or fewer.';
    }
    if ($old['phone'] === '' || mb_strlen($old['phone']) > 40) {
        $formErrors[] = 'Phone number is required and must be 40 characters or fewer.';
    }

    if (!$formErrors) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO Assessment
                    (title, type, category, location, date, description, contact, phone)
                 VALUES
                    (:title, :type, :category, :location, :date, :description, :contact, :phone)"
            );
            $stmt->execute([
                'title'       => $old['title'],
                'type'        => $old['type'],
                'category'    => 'Other',
                'location'    => $old['location'],
                'date'        => $old['date'],
                'description' => $old['description'],
                'contact'     => $old['contact'],
                'phone'       => $old['phone'],
            ]);
            $formMessage = 'Item added successfully!';
            foreach ($old as $key => $value) {
                $old[$key] = '';
            }
            $old['type'] = 'lost';
            $search = '';
            $selectedCategory = 'all';
            $currentStatus = 'all';
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $formErrors[] = 'Could not save item. Please try again.';
        }
    }
}

$items = [];
$loadError = '';
if (empty($dbError)) {
    try {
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
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $loadError = 'Could not load items.';
    }
}

$totalCount = 0;
if (empty($dbError) && empty($loadError)) {
    try {
        $totalCount = (int) $pdo->query('SELECT COUNT(*) FROM Assessment')->fetchColumn();
    } catch (Throwable $e) {
        error_log($e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#070709">
  <title>Lost &amp; Found Box</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <div class="container header-inner">
      <h1 class="logo">Lost <span>&amp;</span> Found Box</h1>
      <nav class="nav">
        <a href="#items">Items</a>
        <a href="#report">Report</a>
      </nav>
    </div>
  </header>

  <main class="container">

    <section class="intro">
      <h2>Lost or found something?</h2>
      <p>Search the list or report an item.</p>
    </section>

    <form method="get" action="index.php#items">
      <section id="items" class="controls">
        <input
          type="text"
          id="searchInput"
          name="search"
          class="search-input"
          placeholder="Search items..."
          value="<?= e($search) ?>"
        >

        <select id="categoryFilter" name="category" class="category-select">
          <option value="all" <?= $selectedCategory === 'all' ? 'selected' : '' ?>>All Categories</option>
          <?php foreach ($categories as $category): ?>
            <option value="<?= e($category) ?>" <?= $selectedCategory === $category ? 'selected' : '' ?>>
              <?= e($category) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <input type="hidden" name="status" value="<?= e($currentStatus) ?>">

        <div class="status-buttons">
          <button type="submit" name="status" value="all" class="filter-btn <?= $currentStatus === 'all' ? 'active' : '' ?>">All</button>
          <button type="submit" name="status" value="lost" class="filter-btn <?= $currentStatus === 'lost' ? 'active' : '' ?>">Lost</button>
          <button type="submit" name="status" value="found" class="filter-btn <?= $currentStatus === 'found' ? 'active' : '' ?>">Found</button>
          <button type="submit" class="filter-btn">Filter</button>
        </div>
      </section>
    </form>

    <p id="itemCount" class="item-count">
      <?php if (empty($dbError) && empty($loadError)): ?>
        <?= count($items) ?> / <?= $totalCount ?> items
      <?php endif; ?>
    </p>

    <div id="itemList" class="item-grid">
      <?php foreach ($items as $item): ?>
        <article class="item-card">
          <div class="card-top">
            <span class="badge <?= $item['type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
              <?= $item['type'] === 'lost' ? 'Lost' : 'Found' ?>
            </span>
            <span class="card-category"><?= e($item['category']) ?></span>
          </div>
          <h3><?= e($item['title']) ?></h3>
          <p class="card-description"><?= e($item['description']) ?></p>
          <p class="card-info"><strong>Location:</strong> <?= e($item['location']) ?></p>
          <p class="card-info"><strong>Date:</strong> <?= formatDate($item['date']) ?></p>
          <p class="card-info"><strong>Contact:</strong> <?= e($item['contact']) ?></p>
          <?php if (!empty($item['phone'])): ?>
            <p class="card-info"><strong>Phone:</strong> <?= e($item['phone']) ?></p>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if (!empty($dbError) || !empty($loadError)): ?>
      <p id="noResults" class="no-results"><?= e($dbError ?: $loadError) ?></p>
    <?php elseif (count($items) === 0): ?>
      <p id="noResults" class="no-results">No matches.</p>
    <?php endif; ?>

    <section id="report" class="report-section">
      <h2>Report Item</h2>
      <p class="section-note">Saved to the database.</p>

      <form id="reportForm" class="report-form" method="post" action="index.php#report">
        <div class="form-row">
          <div class="form-group">
            <label for="titleInput">Name *</label>
            <input type="text" id="titleInput" name="title" placeholder="e.g. Black Umbrella" value="<?= e($old['title']) ?>" required>
          </div>

          <div class="form-group">
            <label for="typeInput">Type *</label>
            <select id="typeInput" name="type" required>
              <option value="lost" <?= $old['type'] === 'lost' ? 'selected' : '' ?>>Lost</option>
              <option value="found" <?= $old['type'] === 'found' ? 'selected' : '' ?>>Found</option>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="locationInput">Location *</label>
            <input type="text" id="locationInput" name="location" placeholder="e.g. Library" value="<?= e($old['location']) ?>" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="dateInput">Date *</label>
            <input type="date" id="dateInput" name="date" value="<?= e($old['date']) ?>" required>
          </div>

          <div class="form-group">
            <label for="contactInput">Email *</label>
            <input type="email" id="contactInput" name="contact" placeholder="you@example.com" value="<?= e($old['contact']) ?>" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="phoneInput">Phone Number *</label>
            <input type="tel" id="phoneInput" name="phone" placeholder="e.g. 07123 456789" value="<?= e($old['phone']) ?>" required>
          </div>
        </div>

        <div class="form-group">
          <label for="descriptionInput">Description *</label>
          <textarea id="descriptionInput" name="description" rows="3" placeholder="Colour, size, marks..." required><?= e($old['description']) ?></textarea>
        </div>

        <button type="submit" class="submit-btn">Add Item</button>

        <?php if ($formMessage !== ''): ?>
          <p id="formMessage" class="form-message"><?= e($formMessage) ?></p>
        <?php elseif ($formErrors): ?>
          <p id="formMessage" class="form-message"><?= e(implode(' ', $formErrors)) ?></p>
        <?php endif; ?>
      </form>
    </section>

  </main>

  <footer class="site-footer">
    <div class="container">
      <p>Lost &amp; Found Box</p>
    </div>
  </footer>

</body>
</html>
