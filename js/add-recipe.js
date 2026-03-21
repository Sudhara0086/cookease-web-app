/*
   CookEase — add-recipe.js
   JS Features:
   - Full custom Form Validation
   - Real-time character counter
   - Email regex validation
   - Success message on submit
   - Event Handling on all form fields
 */

document.addEventListener('DOMContentLoaded', () => {

  const form = document.getElementById('addRecipeForm');
  if (!form) return;

  /* Field references */
  const fields = {
    recipeName:  document.getElementById('recipeName'),
    category:    document.getElementById('category'),
    cookTime:    document.getElementById('cookTime'),
    servings:    document.getElementById('servings'),
    description: document.getElementById('description'),
    ingredients: document.getElementById('ingredients'),
    steps:       document.getElementById('steps'),
    authorName:  document.getElementById('authorName'),
    authorEmail: document.getElementById('authorEmail'),
  };

  const termsCheck    = document.getElementById('termsCheck');
  const submitBtn     = document.getElementById('submitBtn');
  const resetBtn      = document.getElementById('resetBtn');
  const successBanner = document.getElementById('successBanner');
  const descCounter   = document.getElementById('descCounter');

  /* Validation rules */
  const rules = {
    recipeName:  { required: true, minLength: 3,  label: 'Recipe name must be at least 3 characters.' },
    category:    { required: true,                 label: 'Please select a category.' },
    cookTime:    { required: true,                 label: 'Please enter cooking time.' },
    servings:    { required: true,                 label: 'Please enter number of servings.' },
    description: { required: true, minLength: 20, maxLength: 250, label: 'Description must be 20–250 characters.' },
    ingredients: { required: true, minLength: 10, label: 'Please list at least a few ingredients.' },
    steps:       { required: true, minLength: 20, label: 'Steps must be at least 20 characters.' },
    authorName:  { required: true, minLength: 2,  label: 'Please enter your name.' },
    authorEmail: { required: true, email: true,   label: 'Please enter a valid email address.' },
  };

  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  /* Validate a single field */
  function validateField(name) {
    const el   = fields[name];
    const rule = rules[name];
    if (!el || !rule) return true;

    const value = el.value.trim();
    const errEl = document.getElementById(name + 'Error');
    let   valid = true;
    let   msg   = rule.label;

    if (rule.required && value === '') {
      valid = false;
    } else if (rule.minLength && value.length < rule.minLength) {
      valid = false;
    } else if (rule.maxLength && value.length > rule.maxLength) {
      valid = false;
      msg = `Too long — maximum ${rule.maxLength} characters.`;
    } else if (rule.email && !emailRegex.test(value)) {
      valid = false;
    }

    if (valid) {
      el.classList.remove('is-invalid');
      el.classList.add('is-valid');
      if (errEl) errEl.style.display = 'none';
    } else {
      el.classList.add('is-invalid');
      el.classList.remove('is-valid');
      if (errEl) { errEl.style.display = 'block'; errEl.textContent = msg; }
    }
    return valid;
  }

  /* Real-time validation on blur + input */
  Object.keys(fields).forEach(name => {
    const el = fields[name];
    if (!el) return;
    el.addEventListener('blur',  () => validateField(name));
    el.addEventListener('input', () => {
      // Only re-validate if already marked invalid (to avoid premature errors)
      if (el.classList.contains('is-invalid')) validateField(name);
    });
  });

  /* Character counter for description */
  if (fields.description && descCounter) {
    fields.description.addEventListener('input', function () {
      const len = this.value.length;
      const max = 250;
      descCounter.textContent = `${len} / ${max}`;
      descCounter.className   = 'char-counter';
      if (len > max - 30)  descCounter.classList.add('warn');
      if (len > max)       descCounter.classList.add('over');
    });
  }

  /* Full form validation on submit */
  form.addEventListener('submit', function (e) {
    e.preventDefault();

    let allValid = true;

    // Validate all fields
    Object.keys(rules).forEach(name => {
      if (!validateField(name)) allValid = false;
    });

    // Check terms checkbox
    const termsErr = document.getElementById('termsError');
    if (!termsCheck.checked) {
      allValid = false;
      if (termsErr) { termsErr.style.display = 'block'; }
    } else {
      if (termsErr) { termsErr.style.display = 'none'; }
    }

    if (!allValid) {
      // Scroll to first error
      const firstError = form.querySelector('.is-invalid');
      if (firstError) {
        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        firstError.focus();
      }
      return;
    }

    // All valid: show success 
    submitBtn.disabled    = true;
    submitBtn.innerHTML   = '<i class="bi bi-hourglass-split"></i> Submitting...';

    setTimeout(() => {
      successBanner.classList.add('show');
      successBanner.scrollIntoView({ behavior: 'smooth', block: 'center' });
      form.reset();

      // Reset all validation classes
      Object.values(fields).forEach(el => {
        if (el) { el.classList.remove('is-valid', 'is-invalid'); }
      });

      if (descCounter) { descCounter.textContent = '0 / 250'; descCounter.className = 'char-counter'; }

      submitBtn.disabled  = false;
      submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Submit Recipe';
    }, 1200);
  });

  /* Reset button */
  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      form.reset();
      Object.values(fields).forEach(el => {
        if (el) el.classList.remove('is-valid', 'is-invalid');
      });
      document.querySelectorAll('.invalid-feedback-ce').forEach(e => e.style.display = 'none');
      if (descCounter) { descCounter.textContent = '0 / 250'; descCounter.className = 'char-counter'; }
      successBanner.classList.remove('show');
    });
  }

  /* Terms checkbox: clear error on check */
  if (termsCheck) {
    termsCheck.addEventListener('change', function () {
      const termsErr = document.getElementById('termsError');
      if (this.checked && termsErr) termsErr.style.display = 'none';
    });
  }

});
