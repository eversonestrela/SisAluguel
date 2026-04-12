/* ─── SisAluguel App JS ─── */

// ================================
//  Modal Helpers
// ================================
function openModal(id) {
  const el = document.getElementById(id);
  if (el) { el.classList.add('open'); document.body.style.overflow = 'hidden'; }
}
function closeModal(id) {
  const el = document.getElementById(id);
  if (el) { el.classList.remove('open'); document.body.style.overflow = ''; }
}
// Close modal when clicking the backdrop
document.addEventListener('click', function(e) {
  if (e.target.classList.contains('modal-overlay')) {
    e.target.classList.remove('open');
    document.body.style.overflow = '';
  }
});
// Close modal on Escape key
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    document.querySelectorAll('.modal-overlay.open').forEach(function(m) {
      m.classList.remove('open');
      document.body.style.overflow = '';
    });
  }
});

// ================================
//  Notification Dropdown
// ================================
(function() {
  var btn   = document.getElementById('notifBtn');
  var panel = document.getElementById('notifPanel');
  if (!btn || !panel) return;
  btn.addEventListener('click', function(e) {
    e.stopPropagation();
    panel.classList.toggle('open');
  });
  document.addEventListener('click', function() {
    panel.classList.remove('open');
  });
})();

// ================================
//  Notification Badge Polling
// ================================
(function() {
  var badge = document.getElementById('notifBadge');
  if (!badge) return;

  function fetchCount() {
    fetch('/api/unread-count', { credentials: 'same-origin' })
      .then(function(r) { return r.ok ? r.json() : null; })
      .then(function(d) {
        if (!d) return;
        badge.style.display = (d.count > 0) ? '' : 'none';
      })
      .catch(function() {});
  }

  fetchCount();
  setInterval(fetchCount, 60000);
})();

// ================================
//  Mark Notification Read
// ================================
function markNotifRead(id, link) {
  fetch('/api/notifications/' + id + '/read', {
    method: 'POST',
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json' }
  }).finally(function() {
    if (link) window.location.href = link;
  });
}

// ================================
//  Sidebar Toggle (mobile)
// ================================
(function() {
  var sidebar = document.getElementById('sidebar');
  var overlay = document.getElementById('sidebar-overlay');

  function openSidebar() {
    if (sidebar) sidebar.classList.add('open');
    if (overlay) overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function closeSidebar() {
    if (sidebar) sidebar.classList.remove('open');
    if (overlay) overlay.classList.remove('open');
    document.body.style.overflow = '';
  }

  // Both topbar hamburger and the × inside the sidebar share the same ID
  // We listen on all elements with that ID (there can be only one anyway)
  document.querySelectorAll('#sidebar-toggle').forEach(function(btn) {
    btn.addEventListener('click', function() {
      if (sidebar && sidebar.classList.contains('open')) {
        closeSidebar();
      } else {
        openSidebar();
      }
    });
  });

  if (overlay) {
    overlay.addEventListener('click', closeSidebar);
  }

  // Close sidebar when a nav link is clicked on mobile
  if (sidebar) {
    sidebar.querySelectorAll('.nav-item').forEach(function(link) {
      link.addEventListener('click', function() {
        if (window.innerWidth <= 768) closeSidebar();
      });
    });
  }
})();

// ================================
//  Password Toggle
// ================================
document.querySelectorAll('.password-toggle').forEach(function(btn) {
  btn.addEventListener('click', function() {
    var input = btn.previousElementSibling;
    if (!input) input = btn.parentElement.querySelector('input');
    if (!input) return;
    if (input.type === 'password') {
      input.type = 'text';
      btn.textContent = '🙈';
    } else {
      input.type = 'password';
      btn.textContent = '👁';
    }
  });
});

// ================================
//  Money Mask (R$ inputs)
// ================================
document.querySelectorAll('input[data-mask="money"]').forEach(function(input) {
  function format(val) {
    val = val.replace(/\D/g, '');
    if (!val) return '';
    val = (parseInt(val, 10) / 100).toFixed(2);
    return val.replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }
  input.addEventListener('input', function() {
    var pos = input.selectionStart;
    var old = input.value;
    input.value = format(input.value);
    var diff = input.value.length - old.length;
    input.setSelectionRange(pos + diff, pos + diff);
  });
});

// ================================
//  CPF / Phone Masks
// ================================
document.querySelectorAll('input[name="cpf"]').forEach(function(el) {
  el.addEventListener('input', function() {
    var v = el.value.replace(/\D/g, '').substring(0, 11);
    v = v.replace(/(\d{3})(\d)/, '$1.$2')
         .replace(/(\d{3})(\d)/, '$1.$2')
         .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    el.value = v;
  });
});
document.querySelectorAll('input[name="phone"]').forEach(function(el) {
  el.addEventListener('input', function() {
    var v = el.value.replace(/\D/g, '').substring(0, 11);
    if (v.length > 10)
      v = v.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
    else
      v = v.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
    el.value = v;
  });
});

// ================================
//  Flash Auto-Dismiss
// ================================
document.querySelectorAll('.flash').forEach(function(el) {
  setTimeout(function() {
    el.style.transition = 'opacity .5s';
    el.style.opacity = '0';
    setTimeout(function() { el.remove(); }, 500);
  }, 4500);
});

// ================================
//  Dashboard Chart
// ================================
(function() {
  var canvas = document.getElementById('dashboardChart');
  if (!canvas || !window.Chart) return;

  var labels  = JSON.parse(canvas.dataset.labels  || '[]');
  var values  = JSON.parse(canvas.dataset.values  || '[]');

  new Chart(canvas, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{
        label: 'Receita (R$)',
        data: values,
        backgroundColor: 'rgba(37,99,235,0.75)',
        borderRadius: 6,
        borderSkipped: false
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function(v) {
              return 'R$ ' + v.toLocaleString('pt-BR');
            }
          },
          grid: { color: 'rgba(0,0,0,.05)' }
        },
        x: { grid: { display: false } }
      }
    }
  });
})();

// ================================
//  Pay Modal – Boleto
// ================================
function openPayModal(boletoId) {
  var form = document.getElementById('payForm');
  if (form) form.action = '/boletos/' + boletoId + '/pay';
  openModal('payModal');
}

// ================================
//  Boleto Batch Toggle
// ================================
(function() {
  var radioSingle = document.getElementById('mode_single');
  var radioBatch  = document.getElementById('mode_batch');
  var panelSingle = document.getElementById('panel_single');
  var panelBatch  = document.getElementById('panel_batch');
  if (!radioSingle || !radioBatch) return;

  function toggle() {
    if (radioSingle.checked) {
      if (panelSingle) panelSingle.style.display = '';
      if (panelBatch)  panelBatch.style.display  = 'none';
    } else {
      if (panelSingle) panelSingle.style.display = 'none';
      if (panelBatch)  panelBatch.style.display  = '';
    }
  }
  radioSingle.addEventListener('change', toggle);
  radioBatch.addEventListener('change',  toggle);
  toggle();
})();
