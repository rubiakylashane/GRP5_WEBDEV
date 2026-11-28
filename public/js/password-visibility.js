(() => {
  const eye = '<svg class="uk-eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg><svg class="uk-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 3l18 18M10 5c7-1 12 7 12 7a18 18 0 0 1-4 4M6 6a18 18 0 0 0-4 6s4 7 10 7c2 0 4-.7 5-1.5"/></svg>';
  function setup(input) {
    if (input.closest('.uk-password-wrap')) return;
    const wrap = document.createElement('span'); wrap.className = 'uk-password-wrap';
    input.before(wrap); wrap.append(input); input.classList.add('uk-password-input');
    const button = document.createElement('button'); button.type = 'button'; button.className = 'uk-password-eye'; button.innerHTML = eye;
    button.setAttribute('aria-label', 'Show password'); button.setAttribute('aria-pressed', 'false');
    if(input.id) button.setAttribute('aria-controls', input.id);
    wrap.append(button);
    button.addEventListener('click', e => { e.stopPropagation(); const show = input.type === 'password'; input.type = show ? 'text' : 'password'; button.setAttribute('aria-pressed', String(show)); button.setAttribute('aria-label', show ? 'Hide password' : 'Show password'); });
  }
  document.querySelectorAll('input[type="password"]').forEach(setup);
})();
