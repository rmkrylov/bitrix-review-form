<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$success = $arResult['SUCCESS'] ?? false;
$error = $arResult['ERROR'] ?? '';
$message = $arResult['MESSAGE'] ?? '';
?>

<div class="review-form" id="review-form-component">
  <h2>Добавить отзыв</h2>

  <?php if ($success): ?>
    <div class="review-form__message review-form__message_success">
      <?= htmlspecialchars($message) ?>
    </div>
  <?php elseif ($error): ?>
    <div class="review-form__message review-form__message_error">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <?php if (!$success): ?>
    <form class="review-form__form" method="POST" id="review-form">
      <input type="hidden" name="review_form_submit" value="1">

      <div class="review-form__field">
        <label class="review-form__label" for="review_name">
          Имя <span class="review-form__required">*</span>
        </label>
        <input
          type="text"
          id="review_name"
          name="review_name"
          class="review-form__input"
          required
          value="<?= htmlspecialchars($_POST['review_name'] ?? '') ?>">
      </div>

      <div class="review-form__field">
        <label class="review-form__label" for="review_pluses">
          Плюсы
        </label>
        <textarea
          id="review_pluses"
          name="review_pluses"
          class="review-form__textarea"
          rows="4"><?= htmlspecialchars($_POST['review_pluses'] ?? '') ?></textarea>
      </div>

      <div class="review-form__field">
        <label class="review-form__label" for="review_minuses">
          Минусы
        </label>
        <textarea
          id="review_minuses"
          name="review_minuses"
          class="review-form__textarea"
          rows="4"><?= htmlspecialchars($_POST['review_minuses'] ?? '') ?></textarea>
      </div>

      <div class="review-form__field">
        <label class="review-form__label" for="review_text">
          Отзыв <span class="review-form__required">*</span>
        </label>
        <textarea
          id="review_text"
          name="review_text"
          class="review-form__textarea"
          required
          rows="6"><?= htmlspecialchars($_POST['review_text'] ?? '') ?></textarea>
      </div>

      <div class="review-form__field">
        <button type="submit" class="review-form__submit">
          Отправить отзыв
        </button>
      </div>
    </form>
  <?php endif; ?>
</div>