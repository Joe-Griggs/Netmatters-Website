            <section class="contact-info container">
                <div class="contact-summary">
                    <h2>Email us on:</h2>
                    <a class="contact-highlight" href="mailto:sales@netmatters.com">sales@netmatters.com</a>
                    <h2>Speak to Sales on:</h2>
                    <a class="contact-highlight" href="tel:01603515007">01603 515007</a>
                    <h2>Business hours:</h2>
                    <p>Monday - Friday 07:00 - 18:00</p>
                    <div class="contact-hours">
                        <button class="contact-hours-toggle" type="button" aria-expanded="false" aria-controls="contact-hours-content">
                            Out of Hours IT Support
                        </button>
                        <div class="contact-hours-content" id="contact-hours-content" hidden>
                            <p>Netmatters IT are offering an Out of Hours service for Emergency and Critical tasks.</p>
                            <p class="contact-hours-times">Monday - Friday 18:00 - 22:00<br>Saturday 08:00 - 16:00<br>Sunday 10:00 - 18:00</p>
                            <p>To log a critical task, you will need to call our main line number and select Option 2 to leave an Out of Hours voicemail. A technician will contact you on the number provided within 45 minutes of your call.</p>
                        </div>
                    </div>
                </div>
                <form class="contact-form" action="contact-us.php" method="post">
                    <?php if ($successMessage !== ''): ?>
                        <p role="status"><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                    <?php if ($formError !== ''): ?>
                        <p role="alert"><?= htmlspecialchars($formError, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                    <div class="contact-fields">
                        <div class="contact-field">
                            <label for="contact-name">Your Name <span class="required-star">*</span></label>
                            <input id="contact-name" name="name" type="text" maxlength="100" value="<?= htmlspecialchars($formValues['name'], ENT_QUOTES, 'UTF-8') ?>" required aria-invalid="<?= isset($errors['name']) ? 'true' : 'false' ?>" <?php if (isset($errors['name'])): ?>aria-describedby="contact-name-error"<?php endif; ?>>
                            <?php if (isset($errors['name'])): ?>
                                <span class="field-error" id="contact-name-error"><?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="contact-field">
                            <label for="contact-company">Company Name</label>
                            <input id="contact-company" name="company" type="text" maxlength="150" value="<?= htmlspecialchars($formValues['company'], ENT_QUOTES, 'UTF-8') ?>" aria-invalid="<?= isset($errors['company']) ? 'true' : 'false' ?>" <?php if (isset($errors['company'])): ?>aria-describedby="contact-company-error"<?php endif; ?>>
                            <?php if (isset($errors['company'])): ?>
                                <span class="field-error" id="contact-company-error"><?= htmlspecialchars($errors['company'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="contact-field">
                            <label for="contact-email">Your Email <span class="required-star">*</span></label>
                            <input id="contact-email" name="email" type="email" maxlength="254" value="<?= htmlspecialchars($formValues['email'], ENT_QUOTES, 'UTF-8') ?>" required aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>" <?php if (isset($errors['email'])): ?>aria-describedby="contact-email-error"<?php endif; ?>>
                            <?php if (isset($errors['email'])): ?>
                                <span class="field-error" id="contact-email-error"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="contact-field">
                            <label for="contact-phone">Your Telephone Number <span class="required-star">*</span></label>
                            <input id="contact-phone" name="phone" type="tel" maxlength="32" value="<?= htmlspecialchars($formValues['phone'], ENT_QUOTES, 'UTF-8') ?>" required aria-invalid="<?= isset($errors['phone']) ? 'true' : 'false' ?>" <?php if (isset($errors['phone'])): ?>aria-describedby="contact-phone-error"<?php endif; ?>>
                            <?php if (isset($errors['phone'])): ?>
                                <span class="field-error" id="contact-phone-error"><?= htmlspecialchars($errors['phone'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="contact-field contact-message-field">
                            <label for="contact-message">Message <span class="required-star">*</span></label>
                            <textarea id="contact-message" name="message" rows="5" maxlength="5000" required aria-invalid="<?= isset($errors['message']) ? 'true' : 'false' ?>" <?php if (isset($errors['message'])): ?>aria-describedby="contact-message-error"<?php endif; ?>><?= htmlspecialchars($formValues['message'], ENT_QUOTES, 'UTF-8') ?></textarea>
                            <?php if (isset($errors['message'])): ?>
                                <span class="field-error" id="contact-message-error"><?= htmlspecialchars($errors['message'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="contact-consent">
                        <input id="contact-consent" name="consent" type="checkbox" <?= $formValues['consent'] ? 'checked' : '' ?>>
                        <label for="contact-consent">Please tick this box if you wish to receive marketing information from us. Please see our <a href="#">Privacy Policy</a> for more information on how we keep your data safe.</label>
                    </div>
                    <div class="contact-submit">
                        <button type="submit">Send Enquiry</button>
                        <span class="required-message" hidden><span class="required-star">*</span> Fields Required</span>
                    </div>
                </form>
            </section>
        </main>