            <section class="contact-info container">
                <div class="contact-summary">
                    <h2>Email us on:</h2>
                    <a class="contact-highlight" href="mailto:sales@netmatters.com">sales@netmatters.com</a>
                    <h2>Speak to Sales on:</h2>
                    <a class="contact-highlight" href="tel:01603515007">01603 515007</a>
                    <h2>Business hours:</h2>
                    <p>Monday - Friday 07:00 - 18:00</p>
                    <details class="contact-hours">
                        <summary>Out of Hours IT Support</summary>
                        <p>Netmatters IT are offering an Out of Hours service for Emergency and Critical tasks.</p>
                        <p class="contact-hours-times">Monday - Friday 18:00 - 22:00<br>Saturday 08:00 - 16:00<br>Sunday 10:00 - 18:00</p>
                        <p>To log a critical task, you will need to call our main line number and select Option 2 to leave an Out of Hours voicemail. A technician will contact you on the number provided within 45 minutes of your call.</p>
                    </details>
                </div>
                <form class="contact-form" action="contact.php" method="post">
                    <div class="contact-fields">
                        <div class="contact-field">
                            <label for="contact-name">Your Name <span class="required-star">*</span></label>
                            <input id="contact-name" name="name" type="text" required>
                        </div>
                        <div class="contact-field">
                            <label for="contact-company">Company Name</label>
                            <input id="contact-company" name="company" type="text">
                        </div>
                        <div class="contact-field">
                            <label for="contact-email">Your Email <span class="required-star">*</span></label>
                            <input id="contact-email" name="email" type="email" required>
                        </div>
                        <div class="contact-field">
                            <label for="contact-phone">Your Telephone Number <span class="required-star">*</span></label>
                            <input id="contact-phone" name="phone" type="tel" required>
                        </div>
                        <div class="contact-field contact-message-field">
                            <label for="contact-message">Message <span class="required-star">*</span></label>
                            <textarea id="contact-message" name="message" rows="5" required></textarea>
                        </div>
                    </div>

                    <div class="contact-consent">
                        <input id="contact-consent" name="consent" type="checkbox">
                        <label for="contact-consent">Please tick this box if you wish to receive marketing information from us. Please see our <a href="#">Privacy Policy</a> for more information on how we keep your data safe.</label>
                    </div>
                    <div class="contact-submit">
                        <button type="submit">Send Enquiry</button>
                        <span class="required-message" hidden><span class="required-star">*</span> Fields Required</span>
                    </div>
                </form>
            </section>
        </main>