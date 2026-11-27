<?php
/**
 * Enquiry form processing with validation, CSRF, honeypot spam protection
 */
declare(strict_types=1);

function process_enquiry(): array
{
    $result = ['success' => false, 'message' => '', 'errors' => []];

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['enquiry_submit'])) {
        return $result;
    }

    // Honeypot
    if (!empty($_POST['website_url'])) {
        $result['message'] = 'Unable to process request.';
        return $result;
    }

    // Timing check (min 3 seconds)
    $formTime = (int) ($_POST['form_time'] ?? 0);
    if ($formTime > 0 && (time() - $formTime) < 3) {
        $result['message'] = 'Please take a moment and try again.';
        return $result;
    }

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $result['message'] = 'Security check failed. Please refresh the page and try again.';
        return $result;
    }

    $name = trim((string) ($_POST['name'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $service = trim((string) ($_POST['service'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    if ($name === '' || mb_strlen($name) < 2) {
        $result['errors']['name'] = 'Please enter your full name.';
    }
    if ($phone === '' || !preg_match('/^[0-9+\-\s()]{8,20}$/', $phone)) {
        $result['errors']['phone'] = 'Please enter a valid phone number.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $result['errors']['email'] = 'Please enter a valid email address.';
    }
    if ($message === '' || mb_strlen($message) < 10) {
        $result['errors']['message'] = 'Please enter a message (at least 10 characters).';
    }

    if (!empty($result['errors'])) {
        $result['message'] = 'Please correct the highlighted fields.';
        return $result;
    }

    // Sanitize for email
    $nameSafe = strip_tags($name);
    $phoneSafe = strip_tags($phone);
    $emailSafe = filter_var($email, FILTER_SANITIZE_EMAIL) ?: 'Not provided';
    $serviceSafe = strip_tags($service) ?: 'General Enquiry';
    $messageSafe = strip_tags($message);

    $subject = 'New Enquiry from ' . $nameSafe . ' – ' . SITE_NAME;
    $body = "New website enquiry\n\n"
        . "Name: {$nameSafe}\n"
        . "Phone: {$phoneSafe}\n"
        . "Email: {$emailSafe}\n"
        . "Service: {$serviceSafe}\n\n"
        . "Message:\n{$messageSafe}\n\n"
        . "Submitted: " . date('d M Y, h:i A') . "\n"
        . "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n";

    $headers = [
        'From: ' . SITE_NAME . ' Website <noreply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '>',
        'Reply-To: ' . ($email !== '' ? $emailSafe : SITE_EMAIL),
        'X-Mailer: PHP/' . PHP_VERSION,
        'Content-Type: text/plain; charset=UTF-8',
    ];

    $mailed = @mail(SITE_EMAIL, $subject, $body, implode("\r\n", $headers));

    // Always offer WhatsApp fallback data
    $waMsg = "Hello Mokshitha Associates,\n\n"
        . "Name: {$nameSafe}\n"
        . "Phone: {$phoneSafe}\n"
        . "Email: {$emailSafe}\n"
        . "Service: {$serviceSafe}\n\n"
        . "Enquiry:\n{$messageSafe}";

    $_SESSION['enquiry_wa'] = $waMsg;

    if ($mailed) {
        $result['success'] = true;
        $result['message'] = 'Thank you. Your enquiry has been sent successfully. We will contact you shortly.';
        $result['whatsapp_url'] = whatsapp_link($waMsg);
        // Rotate CSRF after success
        unset($_SESSION['csrf_token']);
    } else {
        // Mail may fail on local XAMPP – still give WhatsApp path
        $result['success'] = true;
        $result['message'] = 'Your enquiry details are ready. Please continue on WhatsApp so our team receives your message immediately.';
        $result['whatsapp_url'] = whatsapp_link($waMsg);
        $result['mail_fallback'] = true;
        unset($_SESSION['csrf_token']);
    }

    return $result;
}

function render_enquiry_form(array $options = []): void
{
    $enquiry = $options['enquiry'] ?? ['success' => false, 'message' => '', 'errors' => []];
    $services = get_services();
    $selected = $options['selected_service'] ?? ($_POST['service'] ?? '');
    $formId = $options['id'] ?? 'enquiry-form';
    $compact = !empty($options['compact']);
    ?>
    <div class="enquiry-form-wrap<?= $compact ? ' enquiry-form-wrap--compact' : '' ?>">
        <?php if (!empty($enquiry['message'])): ?>
        <div class="form-alert <?= !empty($enquiry['success']) ? 'form-alert--success' : 'form-alert--error' ?>" role="alert">
            <p><?= e($enquiry['message']) ?></p>
            <?php if (!empty($enquiry['whatsapp_url'])): ?>
            <a href="<?= e($enquiry['whatsapp_url']) ?>" class="btn btn--wa btn--sm" target="_blank" rel="noopener noreferrer">Send via WhatsApp</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (empty($enquiry['success'])): ?>
        <form id="<?= e($formId) ?>" class="enquiry-form" method="post" action="<?= e($options['action'] ?? '') ?>#<?= e($formId) ?>" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="form_time" value="<?= time() ?>">
            <input type="hidden" name="enquiry_submit" value="1">
            <div class="hp-field" aria-hidden="true">
                <label for="<?= e($formId) ?>_website">Website</label>
                <input type="text" name="website_url" id="<?= e($formId) ?>_website" tabindex="-1" autocomplete="off">
            </div>

            <div class="form-grid">
                <div class="form-group<?= isset($enquiry['errors']['name']) ? ' has-error' : '' ?>">
                    <label for="<?= e($formId) ?>_name">Full Name <span aria-hidden="true">*</span></label>
                    <input type="text" id="<?= e($formId) ?>_name" name="name" required maxlength="100"
                           value="<?= e($_POST['name'] ?? '') ?>" autocomplete="name" placeholder="Your name">
                    <?php if (isset($enquiry['errors']['name'])): ?><span class="field-error"><?= e($enquiry['errors']['name']) ?></span><?php endif; ?>
                </div>
                <div class="form-group<?= isset($enquiry['errors']['phone']) ? ' has-error' : '' ?>">
                    <label for="<?= e($formId) ?>_phone">Phone / WhatsApp <span aria-hidden="true">*</span></label>
                    <input type="tel" id="<?= e($formId) ?>_phone" name="phone" required maxlength="20"
                           value="<?= e($_POST['phone'] ?? '') ?>" autocomplete="tel" placeholder="+91 XXXXX XXXXX">
                    <?php if (isset($enquiry['errors']['phone'])): ?><span class="field-error"><?= e($enquiry['errors']['phone']) ?></span><?php endif; ?>
                </div>
                <div class="form-group<?= isset($enquiry['errors']['email']) ? ' has-error' : '' ?>">
                    <label for="<?= e($formId) ?>_email">Email</label>
                    <input type="email" id="<?= e($formId) ?>_email" name="email" maxlength="120"
                           value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email" placeholder="you@example.com">
                    <?php if (isset($enquiry['errors']['email'])): ?><span class="field-error"><?= e($enquiry['errors']['email']) ?></span><?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="<?= e($formId) ?>_service">Service Interested In</label>
                    <select id="<?= e($formId) ?>_service" name="service">
                        <option value="">Select a service</option>
                        <?php foreach ($services as $svc): ?>
                        <option value="<?= e($svc['title']) ?>" <?= $selected === $svc['title'] || $selected === $svc['slug'] ? 'selected' : '' ?>><?= e($svc['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group form-group--full<?= isset($enquiry['errors']['message']) ? ' has-error' : '' ?>">
                    <label for="<?= e($formId) ?>_message">Your Message <span aria-hidden="true">*</span></label>
                    <textarea id="<?= e($formId) ?>_message" name="message" rows="4" required maxlength="2000" placeholder="Tell us about your project requirements..."><?= e($_POST['message'] ?? '') ?></textarea>
                    <?php if (isset($enquiry['errors']['message'])): ?><span class="field-error"><?= e($enquiry['errors']['message']) ?></span><?php endif; ?>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn--primary btn--lg">Submit Enquiry</button>
                <a class="btn btn--outline" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Us</a>
            </div>
        </form>
        <?php endif; ?>
    </div>
    <?php
}
