function togglePasswordVisibility(inputId, btn) {
      const input = document.getElementById(inputId);
      if (input.type === 'password') {
        input.type = 'text';
        btn.innerHTML = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>`;
      } else {
        input.type = 'password';
        btn.innerHTML = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>`;
      }
    }

    function checkPasswordStrength() {
      const p = document.getElementById('password').value;
      const reqLen = document.getElementById('req-len');
      const reqChar = document.getElementById('req-char');

      if (p.length >= 8) {
        reqLen.classList.add('valid');
      } else {
        reqLen.classList.remove('valid');
      }

      if (/[A-Za-z]/.test(p) && /[0-9!@#$%^&*]/.test(p)) {
        reqChar.classList.add('valid');
      } else {
        reqChar.classList.remove('valid');
      }

      checkPasswordMatch();
    }

    function checkPasswordMatch() {
      const p = document.getElementById('password').value;
      const c = document.getElementById('password_confirmation').value;
      const reqMatch = document.getElementById('req-match');

      if (p.length > 0 && p === c) {
        reqMatch.classList.add('valid');
      } else {
        reqMatch.classList.remove('valid');
      }
    }