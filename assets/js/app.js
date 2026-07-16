document.addEventListener('DOMContentLoaded', () => {
  const root = document.documentElement;
  const savedTheme = localStorage.getItem('rental-theme');

  if (savedTheme === 'dark') {
    root.classList.add('dark');
  }

  const refreshIcons = () => {
    if (window.lucide) {
      window.lucide.createIcons();
    }
  };

  document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
      root.classList.toggle('dark');
      localStorage.setItem('rental-theme', root.classList.contains('dark') ? 'dark' : 'light');
      refreshIcons();
    });
  });

  const nav = document.querySelector('[data-nav]');
  document.querySelectorAll('[data-nav-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
      nav?.classList.toggle('open');
    });
  });

  document.querySelectorAll('[data-demo-login]').forEach((button) => {
    button.addEventListener('click', () => {
      const [email, password] = button.dataset.demoLogin.split('|');
      const form = button.closest('form');
      form.querySelector('input[name="email"]').value = email;
      form.querySelector('input[name="password"]').value = password;
    });
  });

  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (!window.confirm(form.dataset.confirm)) {
        event.preventDefault();
      }
    });
  });

  const tourSteps = Array.from(document.querySelectorAll('[data-tour-step]'));
  const tourStart = document.querySelector('[data-tour-start]');

  if (tourStart && tourSteps.length) {
    let index = 0;
    const overlay = document.createElement('div');
    overlay.className = 'tour-overlay';
    overlay.hidden = true;
    overlay.innerHTML = `
      <div class="tour-modal" role="dialog" aria-modal="true" aria-live="polite">
        <button class="icon-button tour-close" type="button" aria-label="Close tour"><i data-lucide="x"></i></button>
        <span class="eyebrow tour-count"></span>
        <h2></h2>
        <p></p>
        <div class="tour-modal-actions">
          <button class="button ghost small" type="button" data-tour-prev><i data-lucide="arrow-left"></i>Back</button>
          <a class="button ghost small" href="#" data-tour-open><i data-lucide="external-link"></i>Open Page</a>
          <button class="button small" type="button" data-tour-next>Next<i data-lucide="arrow-right"></i></button>
        </div>
      </div>
    `;
    document.body.appendChild(overlay);

    const renderStep = () => {
      const step = tourSteps[index];
      overlay.querySelector('.tour-count').textContent = `Step ${index + 1} of ${tourSteps.length}`;
      overlay.querySelector('h2').textContent = step.querySelector('h2')?.textContent || 'Demo step';
      overlay.querySelector('p').textContent = step.dataset.tourStep;
      overlay.querySelector('[data-tour-open]').href = step.dataset.tourLink || '#';
      overlay.querySelector('[data-tour-prev]').disabled = index === 0;
      overlay.querySelector('[data-tour-next]').innerHTML = index === tourSteps.length - 1 ? 'Finish<i data-lucide="check"></i>' : 'Next<i data-lucide="arrow-right"></i>';
      refreshIcons();
    };

    const openTour = () => {
      index = 0;
      overlay.hidden = false;
      renderStep();
    };

    const closeTour = () => {
      overlay.hidden = true;
    };

    tourStart.addEventListener('click', openTour);
    overlay.querySelector('.tour-close').addEventListener('click', closeTour);
    overlay.querySelector('[data-tour-prev]').addEventListener('click', () => {
      index = Math.max(0, index - 1);
      renderStep();
    });
    overlay.querySelector('[data-tour-next]').addEventListener('click', () => {
      if (index === tourSteps.length - 1) {
        closeTour();
        return;
      }

      index += 1;
      renderStep();
    });
  }

  refreshIcons();
});