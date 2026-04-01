/* ========== Custom Toast Functions ========== */
let toastTimer = null;

window.showCustomToast = function(title, message) {
  const toast = document.getElementById('successToast');
  if (!toast) return;

  if (title) toast.querySelector('.toast-title').textContent = title;
  if (message) toast.querySelector('.toast-msg').textContent = message;

  // Reset state
  toast.classList.remove('show', 'hide');

  // Re-trigger SVG checkmark animation
  const circle = toast.querySelector('.toast-checkmark-circle');
  const check = toast.querySelector('.toast-checkmark-check');
  if (circle) { circle.style.animation = 'none'; circle.offsetHeight; circle.style.animation = ''; }
  if (check) { check.style.animation = 'none'; check.offsetHeight; check.style.animation = ''; }

  // Start progress bar countdown
  const progressBar = toast.querySelector('.toast-progress-bar');
  if (progressBar) {
    progressBar.style.animation = 'none';
    progressBar.offsetHeight;
    progressBar.style.animation = 'toastCountdown 5s linear forwards';
  }

  // Show
  requestAnimationFrame(() => toast.classList.add('show'));

  // Auto-dismiss after 5s
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => hideCustomToast(), 5000);
}

window.hideCustomToast = function() {
  const toast = document.getElementById('successToast');
  if (!toast) return;
  clearTimeout(toastTimer);
  toast.classList.remove('show');
  toast.classList.add('hide');
  setTimeout(() => toast.classList.remove('hide'), 500);
}

document.addEventListener('DOMContentLoaded', () => {
  const CSRF_TOKEN = document
    .querySelector('meta[name="csrf-token"]')
    ?.getAttribute('content');

  const sidebar = document.querySelector('.itr-sidebar');
  if (!sidebar) return; // Sidebar toggle logic only if present

  const closeBtn = document.querySelector('.close-sidebar');
  const openBtn = document.createElement('div');
  const bookNowBtn = document.querySelector('.btn-book-now');
  const modalElement = document.getElementById('itrBookingModal');
  const bookDateInput = document.getElementById('book_date');

  // Initialize Flatpickr
  if (bookDateInput) {
    const preventScroll = function(e) {
      e.preventDefault();
    };

    flatpickr(bookDateInput, {
      dateFormat: "Y-m-d",
      minDate: "today",
      disableMobile: true,
      disableScroll: true, // Prevents calendar month scrolling to stop bubble chaining
      animate: true,
      theme: "material_blue",
      onOpen: function() {
        if (modalElement) modalElement.style.setProperty('overflow-y', 'hidden', 'important');
        document.body.style.setProperty('overflow', 'hidden', 'important');
        window.addEventListener('wheel', preventScroll, { passive: false });
        window.addEventListener('touchmove', preventScroll, { passive: false });
      },
      onClose: function() {
        if (modalElement) modalElement.style.removeProperty('overflow-y');
        document.body.style.removeProperty('overflow');
        window.removeEventListener('wheel', preventScroll);
        window.removeEventListener('touchmove', preventScroll);
      }
    });
  }

  openBtn.classList.add('open-sidebar');
  openBtn.innerHTML = '&#9654;';
  openBtn.style.display = 'none';
  document.body.appendChild(openBtn);

  // Sidebar toggle
  if (closeBtn) {
    closeBtn.addEventListener('click', () => {
      sidebar.classList.add('itr-sidebar-collapsed');
      openBtn.style.display = 'flex';
    });
  }

  openBtn.addEventListener('click', () => {
    sidebar.classList.remove('itr-sidebar-collapsed');
    openBtn.style.display = 'none';
  });

  // Show modal only if logged in, otherwise redirect to login
  if (bookNowBtn) {
    bookNowBtn.addEventListener('click', () => {
      if (typeof IS_LOGGED_IN !== 'undefined' && IS_LOGGED_IN) {
        if (modalElement) {
          const modal = new bootstrap.Modal(modalElement);
          modal.show();
          document.body.classList.add('blur-background');
        }
      } else {
        window.location.href = LOGIN_URL;
      }
    });
  }

  // Remove blur on modal close
  if (modalElement) {
    modalElement.addEventListener('hidden.bs.modal', () => {
      document.body.classList.remove('blur-background');
    });
  }

  // Form validation and toast
  const form = document.getElementById('itrBookingForm');
  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      if (!form.checkValidity()) {
        e.stopPropagation();
        form.classList.add('was-validated');
        return;
      }

      form.classList.remove('was-validated');

      // Prepare form data
      const formData = {
        type: document.getElementById('type').value,
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        mobile: document.getElementById('mobile').value,
        book_date: document.getElementById('book_date').value,
      };

      try {
        showPageLoader('Loading...');
        const res = await fetch(SLOT_BOOK_URL, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": CSRF_TOKEN
          },
          body: JSON.stringify(formData)
        });

        const result = await res.json();
        hidePageLoader();

        if (result.success) {
          // Hide modal
          bootstrap.Modal.getInstance(modalElement).hide();

          // Reset form
          form.reset();

          // Show custom toast notification
          showCustomToast();
        } else {
          alert("Something went wrong!");
        }

      } catch (error) {
        hidePageLoader();
        console.error(error);
        alert("Server error, please try again!");
      }
    });
  }
});
