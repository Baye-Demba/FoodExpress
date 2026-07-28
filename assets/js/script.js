/* ============================================================
   FoodExpress - script.js
   Animations legeres, panier interactif, validation de formulaire
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

  /* ---------- Menu mobile ---------- */
  const toggle = document.getElementById('navbarToggle');
  const links = document.getElementById('navbarLinks');
  if (toggle && links) {
    toggle.addEventListener('click', function () {
      links.classList.toggle('open');
      links.style.display = links.classList.contains('open') ? 'flex' : '';
    });
  }

  /* ---------- Toast (affiche un message toastData s'il existe) ---------- */
  const toastEl = document.getElementById('toast');
  const toastMsg = document.getElementById('toastMsg');
  window.showToast = function (message) {
    if (!toastEl || !toastMsg) return;
    toastMsg.textContent = message;
    toastEl.classList.add('show');
    setTimeout(() => toastEl.classList.remove('show'), 2800);
  };

  const flash = document.body.getAttribute('data-flash');
  if (flash) {
    showToast(flash);
  }

  /* ---------- Quantite du panier : soumission auto au changement ---------- */
  document.querySelectorAll('.qty-control').forEach(function (control) {
    const input = control.querySelector('input[type="number"]');
    const minus = control.querySelector('.qty-minus');
    const plus = control.querySelector('.qty-plus');
    const form = control.closest('form');

    if (minus) {
      minus.addEventListener('click', function () {
        const val = Math.max(1, parseInt(input.value || '1', 10) - 1);
        input.value = val;
        form.submit();
      });
    }
    if (plus) {
      plus.addEventListener('click', function () {
        const val = parseInt(input.value || '1', 10) + 1;
        input.value = val;
        form.submit();
      });
    }
  });

  /* ---------- Confirmation avant suppression d'un article ---------- */
  document.querySelectorAll('.js-confirm-remove').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      if (!confirm('Retirer cet article du panier ?')) {
        e.preventDefault();
      }
    });
  });

  document.querySelectorAll('.js-confirm-clear').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      if (!confirm('Vider tout le panier ?')) {
        e.preventDefault();
      }
    });
  });

  /* ---------- Validation du formulaire de commande ---------- */
  const orderForm = document.getElementById('orderForm');
  if (orderForm) {
    orderForm.addEventListener('submit', function (e) {
      let valid = true;

      const fields = [
        { id: 'client', test: v => v.trim().length >= 3, msg: 'Le nom doit contenir au moins 3 caracteres.' },
        { id: 'telephone', test: v => /^[0-9+ ]{8,15}$/.test(v.trim()), msg: 'Numero de telephone invalide.' },
        { id: 'adresse', test: v => v.trim().length >= 5, msg: 'Merci de preciser une adresse de livraison.' },
        { id: 'email', test: v => v.trim() === '' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()), msg: 'Adresse email invalide.' }
      ];

      fields.forEach(function (f) {
        const input = document.getElementById(f.id);
        const errorEl = document.getElementById('err-' + f.id);
        if (!input) return;
        const ok = f.test(input.value);
        if (!ok) valid = false;
        if (errorEl) {
          errorEl.style.display = ok ? 'none' : 'block';
          errorEl.textContent = f.msg;
        }
        input.style.borderColor = ok ? '' : '#C0392B';
      });

      if (!valid) {
        e.preventDefault();
      }
    });
  }

  /* ---------- Animation d'apparition au scroll ---------- */
  const revealEls = document.querySelectorAll('.feature-card, .restaurant-card, .menu-item');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });

    revealEls.forEach(function (el) {
      el.style.opacity = '0';
      el.style.transform = 'translateY(16px)';
      el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
      observer.observe(el);
    });
  }
});
