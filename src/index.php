<?php
require_once __DIR__ . '/db.php';

// Get current user
$selected_user_id = filter_input(INPUT_GET, 'user_id', FILTER_VALIDATE_INT) ?: 1;
$stmt = $pdo->prepare('SELECT id, name, role FROM users WHERE id = ? LIMIT 1');
$stmt->execute([$selected_user_id]);
$currentUser = $stmt->fetch();
if (!$currentUser) {
    $currentUser = ['id' => 1, 'name' => 'Demo', 'role' => 'user'];
}

// Get catalog with borrowed count
$catalogStmt = $pdo->query(
    "SELECT b.*,
           (SELECT COUNT(*) FROM borrows br WHERE br.book_id = b.id AND br.returned_at IS NULL) AS borrowed_count
     FROM books b
     ORDER BY b.id DESC"
);
$catalogRows = $catalogStmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Library Catalog</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background:#f6f8fa; }
    .card { border-radius: 12px; }
    .toast-container { position: fixed; top: 1rem; right: 1rem; z-index: 1080; }
    .user-switcher { min-width: 220px; }
  </style>
</head>
<body>
<div class="container py-4">
  <header class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="m-0"><i class="bi bi-book-half text-primary"></i> Library Catalog</h2>
    <div class="d-flex align-items-center gap-3">
      <div class="user-switcher">
        <label class="visually-hidden" for="userSwitcher">Switch user</label>
        <select id="userSwitcher" class="form-select form-select-sm">
          <?php
          $users = $pdo->query('SELECT id, name, role FROM users ORDER BY id')->fetchAll();
          foreach ($users as $u) {
              $sel = $u['id'] == $currentUser['id'] ? 'selected' : '';
              echo '<option value="' . (int)$u['id'] . "\" $sel>" . htmlspecialchars($u['name']) . " (" . htmlspecialchars($u['role']) . ")</option>";
          }
          ?>
        </select>
      </div>
      <div class="text-end">
        <div class="fw-semibold"><?= htmlspecialchars($currentUser['name']) ?></div>
        <small class="text-muted">Role: <?= htmlspecialchars($currentUser['role']) ?></small>
      </div>
    </div>
  </header>

  <?php if ($currentUser['role'] === 'librarian'): ?>
  <div class="mb-3">
    <button id="openAddModal" class="btn btn-success"><i class="bi bi-plus-lg"></i> Add Book</button>
  </div>
  <?php endif; ?>

  <section class="card mb-4">
    <div class="card-body">
      <form id="searchForm" class="d-flex mb-3" onsubmit="return false;">
        <input id="searchInput" class="form-control me-2" placeholder="Search title, author or ISBN" aria-label="Search">
        <button id="searchBtn" class="btn btn-outline-primary" type="button"><i class="bi bi-search"></i></button>
        <button id="clearBtn" class="btn btn-outline-secondary ms-2" type="button">Clear</button>
      </form>

      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th>Title</th><th>Author</th><th>Year</th><th>ISBN</th><th>Copies</th><th class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody id="catalogBody">
            <?php foreach ($catalogRows as $r):
              $available = max(0, ((int)$r['copies']) - ((int)$r['borrowed_count']));
            ?>
            <tr data-id="<?= (int)$r['id'] ?>">
              <td><?= htmlspecialchars($r['title']) ?></td>
              <td><?= htmlspecialchars($r['author']) ?></td>
              <td><?= htmlspecialchars($r['year']) ?></td>
              <td><?= htmlspecialchars($r['isbn']) ?></td>
              <td><?= $available ?> / <?= (int)$r['copies'] ?></td>
              <td class="text-center">
                <?php if ($currentUser['role'] === 'librarian'): ?>
                  <button class="btn btn-sm btn-outline-primary btn-edit" data-id="<?= (int)$r['id'] ?>"><i class="bi bi-pencil"></i></button>
                  <button class="btn btn-sm btn-outline-danger btn-delete" data-id="<?= (int)$r['id'] ?>"><i class="bi bi-trash"></i></button>
                  <button class="btn btn-sm btn-outline-info btn-history" data-id="<?= (int)$r['id'] ?>"><i class="bi bi-list-ul"></i> Borrow History</button>
                <?php elseif ($available > 0): ?>
                  <button class="btn btn-sm btn-success btn-borrow" data-id="<?= (int)$r['id'] ?>"><i class="bi bi-arrow-right-circle"></i></button>
                <?php else: ?>
                  <button class="btn btn-sm btn-secondary" disabled><i class="bi bi-lock"></i></button>
                <?php endif; ?>

                <?php
                  $check = $pdo->prepare("SELECT id FROM borrows WHERE book_id=? AND user_id=? AND returned_at IS NULL LIMIT 1");
                  $check->execute([(int)$r['id'], (int)$currentUser['id']]);
                  if ($check->fetch()): ?>
                  <button class="btn btn-sm btn-warning btn-return" data-id="<?= (int)$r['id'] ?>"><i class="bi bi-arrow-left-circle"></i></button>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

<!-- Add / Edit Modal -->
<div class="modal fade" id="bookModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="bookForm" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Add Book</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="bookId">
        <div class="mb-2"><label class="form-label">Title</label><input name="title" id="title" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Author</label><input name="author" id="author" class="form-control" required></div>
        <div class="row">
          <div class="col mb-2"><label class="form-label">Year</label><input name="year" id="year" type="number" min="0" class="form-control" required></div>
          <div class="col mb-2"><label class="form-label">ISBN</label><input name="isbn" id="isbn" class="form-control" required></div>
        </div>
        <div class="mb-2"><label class="form-label">Copies</label><input name="copies" id="copies" type="number" min="1" value="1" class="form-control" required></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button id="saveBtn" type="submit" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Borrow History Modal -->
<div class="modal fade" id="historyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Borrow History</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0" id="historyTable">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>User</th>
                <th>Borrowed At</th>
                <th>Returned At</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="toast-container" id="toastContainer" aria-live="polite" aria-atomic="true"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const currentUser = <?= json_encode($currentUser, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT) ?>;
const catalogBody = document.getElementById('catalogBody');
const toastContainer = document.getElementById('toastContainer');
const bookModal = new bootstrap.Modal(document.getElementById('bookModal'));
const historyModal = new bootstrap.Modal(document.getElementById('historyModal'));
const historyTableBody = document.querySelector('#historyTable tbody');

function showToast(message, variant = 'primary', timeout = 4000) {
  const id = 't' + Date.now();
  const wrapper = document.createElement('div');
  wrapper.innerHTML = `<div id="${id}" class="toast align-items-center text-bg-${variant} border-0 mb-2" role="status"><div class="d-flex"><div class="toast-body">${message}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>`;
  toastContainer.appendChild(wrapper.firstElementChild);
  const toastEl = document.getElementById(id);
  const bsToast = new bootstrap.Toast(toastEl, { delay: timeout });
  bsToast.show();
  toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}

async function postForm(url, formData) {
  const res = await fetch(url, { method: 'POST', body: formData });
  if (!res.ok) throw new Error('Network response was not ok');
  return res.text();
}

async function reloadCatalog(query = '') {
  try {
    const res = await fetch('catalog_ajax.php?q=' + encodeURIComponent(query) + '&user_id=' + encodeURIComponent(currentUser.id));
    if (!res.ok) throw new Error('Failed to load catalog');
    const html = await res.text();
    catalogBody.innerHTML = html;
    attachHandlers();
    attachHistoryHandlers();
  } catch (err) {
    console.error(err);
    showToast('Failed to reload catalog', 'danger');
  }
}

function attachHandlers() {
  document.querySelectorAll('.btn-borrow').forEach(btn => {
    btn.onclick = async () => {
      const id = btn.dataset.id;
      try {
        const res = await fetch('borrow.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({ book_id: id, user_id: currentUser.id })
        });
        const text = await res.text();
        showToast(text, text.includes('✅') ? 'success' : 'warning');
        await reloadCatalog(document.getElementById('searchInput').value || '');
      } catch (err) {
        console.error(err);
        showToast('Borrow failed', 'danger');
      }
    };
  });

  document.querySelectorAll('.btn-return').forEach(btn => {
    btn.onclick = async () => {
      const id = btn.dataset.id;
      try {
        const res = await fetch('return.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({ book_id: id, user_id: currentUser.id })
        });
        const text = await res.text();
        showToast(text, text.includes('✅') ? 'success' : 'warning');
        await reloadCatalog(document.getElementById('searchInput').value || '');
      } catch (err) {
        console.error(err);
        showToast('Return failed', 'danger');
      }
    };
  });

  document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.onclick = async () => {
      if (!confirm('Delete this book?')) return;
      const id = btn.dataset.id;
      try {
        await fetch('delete_book.php?id=' + encodeURIComponent(id));
        showToast('✅ Book deleted', 'success');
        setTimeout(() => window.location.reload(), 500);
      } catch (err) {
        console.error(err);
        showToast('Delete failed', 'danger');
      }
    };
  });

  document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.onclick = async () => {
      const id = btn.dataset.id;
      try {
        const res = await fetch('edit_book.php?id=' + encodeURIComponent(id));
        const json = await res.json();
        if (json.error) { showToast(json.error, 'warning'); return; }

        document.getElementById('modalTitle').textContent = 'Edit Book';
        document.getElementById('bookId').value = json.id;
        document.getElementById('title').value = json.title;
        document.getElementById('author').value = json.author;
        document.getElementById('year').value = json.year;
        document.getElementById('isbn').value = json.isbn;
        document.getElementById('copies').value = json.copies ?? 1;
        bookModal.show();
      } catch (err) {
        console.error(err);
        showToast('Failed to load book', 'danger');
      }
    };
  });
}

function attachHistoryHandlers() {
  document.querySelectorAll('.btn-history').forEach(btn => {
    btn.onclick = async () => {
      const bookId = btn.dataset.id;
      try {
        const res = await fetch('borrow_history.php?book_id=' + encodeURIComponent(bookId));
        const data = await res.json();
        if (data.error) {
          showToast(data.error, 'warning');
          return;
        }
        historyTableBody.innerHTML = '';
        data.forEach(b => {
          const tr = document.createElement('tr');
          tr.innerHTML = `
            <td>${b.id}</td>
            <td>${b.user_name}</td>
            <td>${b.borrowed_at}</td>
            <td>${b.returned_at ?? '-'}</td>
          `;
          historyTableBody.appendChild(tr);
        });
        historyModal.show();
      } catch (err) {
        console.error(err);
        showToast('Failed to load borrow history', 'danger');
      }
    };
  });
}

document.getElementById('userSwitcher').addEventListener('change', function() {
  const userId = this.value;
  const url = new URL(window.location.href);
  url.searchParams.set('user_id', userId);
  window.location.href = url.toString();
});

document.getElementById('openAddModal')?.addEventListener('click', () => {
  document.getElementById('modalTitle').textContent = 'Add Book';
  document.getElementById('bookForm').reset();
  document.getElementById('bookId').value = '';
  bookModal.show();
});

document.getElementById('searchBtn').addEventListener('click', () => reloadCatalog(document.getElementById('searchInput').value || ''));
document.getElementById('clearBtn').addEventListener('click', () => { document.getElementById('searchInput').value = ''; reloadCatalog(); });

document.getElementById('bookForm').addEventListener('submit', async e => {
  e.preventDefault();
  const fd = new FormData(e.currentTarget);
  try {
    const text = await postForm('edit_book.php', fd);
    showToast(text, text.includes('✅') ? 'success' : 'warning');
    if (text.includes('✅')) {
      bookModal.hide();
      setTimeout(() => window.location.reload(), 500);
    }
  } catch (err) {
    console.error(err);
    showToast('Network error', 'danger');
  }
});

attachHandlers();
attachHistoryHandlers();
</script>
</body>
</html>
