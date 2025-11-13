(function () {
  const reviewForm = document.getElementById('review-form');

  if (!reviewForm) {
    return;
  }

  reviewForm.addEventListener('submit', function (e) {
    const submitButton = reviewForm.querySelector('.review-form__submit');
    const requiredFields = reviewForm.querySelectorAll('[required]');
    let isValid = true;

    requiredFields.forEach(function (field) {
      if (!field.value.trim()) {
        isValid = false;
        field.style.borderColor = '#dc3545';
      } else {
        field.style.borderColor = '';
      }
    });

    if (!isValid) {
      e.preventDefault();
      return false;
    }

    if (submitButton) {
      submitButton.disabled = true;
      submitButton.textContent = 'Отправка...';
    }
  });

  const inputs = reviewForm.querySelectorAll('.review-form__input, .review-form__textarea');
  inputs.forEach(function (input) {
    input.addEventListener('input', function () {
      if (this.style.borderColor === 'rgb(220, 53, 69)') {
        this.style.borderColor = '';
      }
    });
  });
})();
