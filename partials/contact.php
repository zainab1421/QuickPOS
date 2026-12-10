<?php
/** @var array<string, string> $formErrors */
/** @var array<string, string> $formOld */
$hasErrors = $formErrors !== [];
?>
<section class="section contact" id="contact" aria-labelledby="contact-title">
    <div class="container contact-grid">
        <div class="contact-copy">
            <span class="eyebrow">Contact</span>
            <h2 id="contact-title">Let's get your store set up</h2>
            <p>Questions about plans, hardware or switching from another system? Send us a message and our team will reply within one business day.</p>
            <ul class="contact-points">
                <li>Free onboarding and data import</li>
                <li>Works with your existing hardware</li>
                <li>14-day free trial on every plan</li>
            </ul>
        </div>

        <form class="contact-form" action="contact.php" method="post" novalidate>
            <?php if ($hasErrors): ?>
                <div class="form-alert" role="alert">
                    Please fix the highlighted fields and try again.
                </div>
            <?php endif; ?>

            <div class="field<?= isset($formErrors['name']) ? ' has-error' : '' ?>">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" autocomplete="name"
                       value="<?= e($formOld['name'] ?? '') ?>"
                       <?= isset($formErrors['name']) ? 'aria-invalid="true" aria-describedby="name-error"' : '' ?>>
                <?php if (isset($formErrors['name'])): ?>
                    <p class="field-error" id="name-error"><?= e($formErrors['name']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($formErrors['email']) ? ' has-error' : '' ?>">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" autocomplete="email"
                       value="<?= e($formOld['email'] ?? '') ?>"
                       <?= isset($formErrors['email']) ? 'aria-invalid="true" aria-describedby="email-error"' : '' ?>>
                <?php if (isset($formErrors['email'])): ?>
                    <p class="field-error" id="email-error"><?= e($formErrors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($formErrors['message']) ? ' has-error' : '' ?>">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5"
                          <?= isset($formErrors['message']) ? 'aria-invalid="true" aria-describedby="message-error"' : '' ?>><?= e($formOld['message'] ?? '') ?></textarea>
                <?php if (isset($formErrors['message'])): ?>
                    <p class="field-error" id="message-error"><?= e($formErrors['message']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg">Send Message</button>
        </form>
    </div>
</section>
