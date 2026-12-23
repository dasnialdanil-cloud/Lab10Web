// Pagination + pencarian artikel berbasis Fetch API (Praktikum 13).
(function () {
  const keywordInput = document.getElementById('keyword');
  const perPageSelect = document.getElementById('per-page');
  const listContainer = document.getElementById('article-list');
  const paginationContainer = document.getElementById('pagination');
  const statusElement = document.getElementById('status');
  const canManage = listContainer.dataset.canManage === '1';
  const csrfToken = listContainer.dataset.csrfToken || '';
  let currentPage = 1;
  let debounceTimer = null;
  let activeRequest = null;

  async function loadArticles(page) {
    currentPage = page;
    const keyword = keywordInput.value.trim();
    const params = new URLSearchParams({
      q: keyword,
      page: String(currentPage),
      per_page: perPageSelect.value
    });
    statusElement.textContent = 'Memuat data...';
    if (activeRequest && activeRequest.abort) activeRequest.abort();
    activeRequest = window.AbortController ? new AbortController() : null;

    try {
      const url = '../../api/artikel-list.php?' + params;
      let result;
      if (window.fetch) {
        const options = { headers: { 'Accept': 'application/json' } };
        if (activeRequest) options.signal = activeRequest.signal;
        const response = await fetch(url, options);
        if (!response.ok) throw new Error('HTTP ' + response.status);
        result = await response.json();
      } else {
        // Fallback browser lama tanpa Fetch API.
        result = await new Promise(function (resolve, reject) {
          const xhr = new XMLHttpRequest();
          xhr.open('GET', url);
          xhr.setRequestHeader('Accept', 'application/json');
          xhr.onload = function () {
            if (xhr.status < 200 || xhr.status >= 300) reject(new Error('HTTP ' + xhr.status));
            else {
              try { resolve(JSON.parse(xhr.responseText)); }
              catch (e) { reject(e); }
            }
          };
          xhr.onerror = function () { reject(new Error('Network error')); };
          xhr.send();
        });
      }
      if (!result.success) throw new Error(result.message || 'Permintaan gagal');
      renderArticles(result.data);
      renderPagination(result.pagination);
      statusElement.textContent = result.pagination.total + ' data ditemukan.';
    } catch (error) {
      if (error.name === 'AbortError') return;
      listContainer.innerHTML = "";
      const message = document.createElement('p');
      message.className = 'error';
      message.textContent = 'Data gagal dimuat. Periksa koneksi lalu coba lagi.';
      listContainer.appendChild(message);
      paginationContainer.innerHTML = "";
      statusElement.textContent = 'Terjadi kesalahan saat mengambil data.';
      console.error(error);
    }
  }

  function renderArticles(items) {
    listContainer.innerHTML = "";
    if (items.length === 0) {
      const empty = document.createElement('p');
      empty.textContent = 'Data tidak ditemukan.';
      listContainer.appendChild(empty);
      return;
    }

    const table = document.createElement('table');
    table.className = 'artikel-table';
    const head = document.createElement('tr');
    ['ID', 'Judul', 'Isi', 'Dibuat', 'Aksi'].forEach(function (label) {
      const th = document.createElement('th');
      th.textContent = label;
      head.appendChild(th);
    });
    table.appendChild(head);

    items.forEach(function (item) {
      const row = document.createElement('tr');
      [item.id, item.judul, item.isi, item.created_at].forEach(function (value) {
        const td = document.createElement('td');
        td.textContent = String(value); // textContent: data tidak dieksekusi sebagai HTML
        row.appendChild(td);
      });

      const action = document.createElement('td');
      if (canManage) {
        const edit = document.createElement('a');
        edit.href = '/Lab10Web/artikel/ubah?id=' + encodeURIComponent(item.id);
        edit.textContent = 'Ubah';
        action.appendChild(edit); action.appendChild(document.createTextNode(' '));

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/Lab10Web/artikel/index';
        form.style.display = 'inline';
        form.addEventListener('submit', function (event) {
          if (!confirm('Hapus artikel ini?')) event.preventDefault();
        });
        const idInput = document.createElement('input');
        idInput.type = 'hidden'; idInput.name = 'hapus_id'; idInput.value = item.id;
        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden'; tokenInput.name = 'csrf_token'; tokenInput.value = csrfToken;
        const button = document.createElement('button');
        button.type = 'submit'; button.textContent = 'Hapus';
        form.appendChild(idInput); form.appendChild(tokenInput); form.appendChild(button);
        action.appendChild(form);
      } else {
        action.textContent = '-';
      }
      row.appendChild(action);
      table.appendChild(row);
    });
    listContainer.appendChild(table);
  }

  function pageButton(label, page, disabled, active) {
    const button = document.createElement('button');
    button.type = 'button';
    button.textContent = label;
    button.disabled = disabled;
    if (active) button.className = 'active-page';
    button.addEventListener('click', function () { loadArticles(page); });
    return button;
  }

  function renderPagination(info) {
    paginationContainer.innerHTML = "";
    if (info.total_pages <= 1) {
      const label = document.createElement('span');
      label.textContent = 'Halaman 1 dari ' + Math.max(info.total_pages, 1);
      paginationContainer.appendChild(label);
      return;
    }
    paginationContainer.appendChild(pageButton('Sebelumnya', info.current_page - 1, info.current_page <= 1, false));
    for (let page = 1; page <= info.total_pages; page++) {
      paginationContainer.appendChild(pageButton(String(page), page, page === info.current_page, page === info.current_page));
    }
    paginationContainer.appendChild(pageButton('Berikutnya', info.current_page + 1, info.current_page >= info.total_pages, false));
    const label = document.createElement('span');
    label.textContent = ' Halaman ' + info.current_page + ' dari ' + info.total_pages;
    paginationContainer.appendChild(label);
  }

  keywordInput.addEventListener('input', function () {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(function () { loadArticles(1); }, 350);
  });
  perPageSelect.addEventListener('change', function () { loadArticles(1); });

  const initial = new URLSearchParams(window.location.search);
  if (initial.get('q')) keywordInput.value = initial.get('q');
  loadArticles(Math.max(1, parseInt(initial.get('page') || '1', 10) || 1));
})();
