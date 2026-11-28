(() => {
  // Mobile Sidebar Drawer
  const burger = document.querySelector('#adm-burger');
  const sidebar = document.querySelector('#adm-sidebar');
  const backdrop = document.querySelector('#adm-backdrop');

  if (burger && sidebar && backdrop) {
    const toggleSidebar = (open) => {
      sidebar.classList.toggle('open', open);
      backdrop.classList.toggle('show', open);
      burger.setAttribute('aria-expanded', String(open));
    };
    burger.addEventListener('click', () => toggleSidebar(!sidebar.classList.contains('open')));
    backdrop.addEventListener('click', () => toggleSidebar(false));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') toggleSidebar(false);
    });
  }

  // Delete Confirmations
  document.querySelectorAll('[data-confirm]').forEach((el) => {
    el.addEventListener('submit', (e) => {
      if (!confirm(el.getAttribute('data-confirm') || 'Are you sure?')) {
        e.preventDefault();
      }
    });
  });

  // Auto-slugify title -> slug input
  const titleInput = document.querySelector('[data-slug-source]');
  const slugInput = document.querySelector('[data-slug-target]');
  if (titleInput && slugInput) {
    let manual = slugInput.value.trim() !== '';
    slugInput.addEventListener('input', () => { manual = slugInput.value.trim() !== ''; });
    titleInput.addEventListener('input', () => {
      if (manual) return;
      slugInput.value = titleInput.value
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
    });
  }

  // Live Table Search & Category Filter
  const searchInput = document.querySelector('[data-table-search]');
  const filterSelect = document.querySelector('[data-table-filter]');
  const filterRows = () => {
    const q = (searchInput?.value || '').trim().toLowerCase();
    const cat = (filterSelect?.value || 'all').toLowerCase();
    document.querySelectorAll('[data-filter-row]').forEach((row) => {
      const text = (row.textContent || '').toLowerCase();
      const rowCat = (row.getAttribute('data-category') || 'all').toLowerCase();
      const matchText = !q || text.includes(q);
      const matchCat = cat === 'all' || rowCat === cat;
      row.style.display = (matchText && matchCat) ? '' : 'none';
    });
  };
  if (searchInput) searchInput.addEventListener('input', filterRows);
  if (filterSelect) filterSelect.addEventListener('change', filterRows);

  // Instant Active/Inactive Toggle Switches
  document.querySelectorAll('[data-toggle-url]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const url = btn.getAttribute('data-toggle-url');
      const csrf = btn.getAttribute('data-csrf');
      if (!url || !csrf) return;
      btn.disabled = true;
      try {
        const body = new URLSearchParams({ _csrf_token: csrf });
        const res = await fetch(url, { method: 'POST', body, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const data = await res.json();
        if (data.ok) {
          btn.classList.toggle('on', Boolean(data.is_active));
          const pill = btn.closest('tr')?.querySelector('[data-status-pill]');
          if (pill) {
            pill.className = 'pill ' + (data.is_active ? 'pill-on' : 'pill-off');
            pill.textContent = data.is_active ? 'Active' : 'Hidden';
          }
        }
      } catch (err) {
        console.error(err);
      } finally {
        btn.disabled = false;
      }
    });
  });

  // Media Library 1-Click Copy Path
  document.querySelectorAll('[data-copy-path]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const val = btn.getAttribute('data-copy-path') || '';
      try {
        await navigator.clipboard.writeText(val);
        const orig = btn.textContent;
        btn.textContent = 'Copied!';
        setTimeout(() => { btn.textContent = orig; }, 1400);
      } catch (_) {}
    });
  });

  // Color Picker <-> Hex Sync + Live Preview
  const colorPickers = document.querySelectorAll('[data-color-picker]');
  const previewBox = document.querySelector('#theme-preview');
  const updatePreview = () => {
    if (!previewBox) return;
    colorPickers.forEach((picker) => {
      const varName = picker.getAttribute('data-css-var');
      if (varName) previewBox.style.setProperty(varName, picker.value);
    });
  };
  colorPickers.forEach((picker) => {
    const hexInput = document.querySelector(`[data-color-hex="${picker.name}"]`);
    picker.addEventListener('input', () => {
      if (hexInput) hexInput.value = picker.value;
      updatePreview();
    });
    if (hexInput) {
      hexInput.addEventListener('input', () => {
        if (/^#[0-9a-fA-F]{6}$/.test(hexInput.value.trim())) {
          picker.value = hexInput.value.trim();
          updatePreview();
        }
      });
    }
  });
  updatePreview();

  // Reusable SEO & Social Tags Interactive Widget
  document.querySelectorAll('[data-seo-box]').forEach((box) => {
    const titleInput = box.querySelector('[data-seo-title-input]');
    const descInput = box.querySelector('[data-seo-desc-input]');
    const titleCount = box.querySelector('[data-seo-title-count]');
    const descCount = box.querySelector('[data-seo-desc-count]');
    const previewTitle = box.querySelector('[data-seo-preview-title]');
    const previewDesc = box.querySelector('[data-seo-preview-desc]');
    const fallbackTitle = box.getAttribute('data-fallback-title') || '';
    const fallbackDesc = box.getAttribute('data-fallback-desc') || '';

    const updateCounters = () => {
      if (titleInput && titleCount) {
        const len = titleInput.value.trim().length;
        titleCount.textContent = `${len} / 60`;
        titleCount.className = 'seo-counter-pill' + (len > 60 ? ' over' : (len > 52 ? ' warn' : ''));
        if (previewTitle) previewTitle.textContent = titleInput.value.trim() || fallbackTitle;
      }
      if (descInput && descCount) {
        const len = descInput.value.trim().length;
        descCount.textContent = `${len} / 160`;
        descCount.className = 'seo-counter-pill' + (len > 160 ? ' over' : (len > 145 ? ' warn' : ''));
        if (previewDesc) previewDesc.textContent = descInput.value.trim() || fallbackDesc;
      }
    };

    if (titleInput) titleInput.addEventListener('input', updateCounters);
    if (descInput) descInput.addEventListener('input', updateCounters);
    updateCounters();

    // Keyword Tags / Chips
    const hiddenInput = box.querySelector('[data-seo-keywords-hidden]');
    const tagsList = box.querySelector('[data-seo-tags-list]');
    const tagInput = box.querySelector('[data-seo-tag-input]');
    const addBtn = box.querySelector('[data-seo-tag-add]');

    const syncTags = () => {
      if (!hiddenInput || !tagsList) return;
      const tags = Array.from(tagsList.querySelectorAll('.seo-tag-chip')).map((c) => c.getAttribute('data-tag') || '');
      hiddenInput.value = tags.filter(Boolean).join(', ');
    };

    const addTag = (raw) => {
      if (!tagsList || !raw) return;
      String(raw).split(',').forEach((part) => {
        const clean = part.trim();
        if (!clean) return;
        const exists = Array.from(tagsList.querySelectorAll('.seo-tag-chip')).some(
          (c) => (c.getAttribute('data-tag') || '').toLowerCase() === clean.toLowerCase()
        );
        if (exists) return;
        const chip = document.createElement('span');
        chip.className = 'seo-tag-chip';
        chip.setAttribute('data-tag', clean);
        chip.innerHTML = '<span></span><button type="button" class="seo-tag-remove" aria-label="Remove keyword">&times;</button>';
        chip.querySelector('span').textContent = clean;
        tagsList.appendChild(chip);
      });
      syncTags();
    };

    const commitPendingTag = () => {
      if (!tagInput || !tagInput.value.trim()) return;
      addTag(tagInput.value);
      tagInput.value = '';
    };

    if (tagsList) {
      tagsList.addEventListener('click', (e) => {
        const rm = e.target.closest('.seo-tag-remove');
        if (rm) {
          rm.closest('.seo-tag-chip')?.remove();
          syncTags();
        }
      });
    }
    if (tagInput) {
      tagInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ',') {
          e.preventDefault();
          commitPendingTag();
        }
      });
      tagInput.addEventListener('blur', commitPendingTag);
    }
    if (addBtn && tagInput) {
      addBtn.addEventListener('click', (e) => {
        e.preventDefault();
        commitPendingTag();
        tagInput.focus();
      });
    }
    const parentForm = box.closest('form');
    if (parentForm) {
      parentForm.addEventListener('submit', commitPendingTag);
    }

    // OG Image local preview
    const ogFile = box.querySelector('[data-seo-og-file]');
    const ogThumb = box.querySelector('[data-seo-og-thumb]');
    if (ogFile && ogThumb) {
      ogFile.addEventListener('change', () => {
        const file = ogFile.files && ogFile.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
          ogThumb.innerHTML = `<img src="${ev.target.result}" alt="OG Preview">`;
        };
        reader.readAsDataURL(file);
      });
    }
  });
})();
