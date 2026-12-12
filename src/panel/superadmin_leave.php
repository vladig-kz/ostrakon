<?php
// SPDX-License-Identifier: AGPL-3.0-or-later
// Copyright (C) 2026 Vladimir Ignatov
/**
 * Superadmin (operator): confirmation page for making the bot leave a group. The operator has to
 * type (or paste) the group's name — a bare "ok" is not accepted. Reached via ?view=leave&g=<chat_id>
 * on the secret SUPERADMIN_PATH (Panel::superadminLeave); the form POSTs back to the same URL.
 * @var array{chat_id:int, title:?string, is_active:int, last_activity:string} $group
 * @var string $expected what must be typed (the title, or the id for an untitled group)
 * @var string $csrf     CSRF token of this form
 * @var string $error    validation / Telegram error message ('' = none)
 */
$lng  = Panel::lang();
$base = Panel::baseUrl();

$superUrl = $base . '/' . rawurlencode(trim((string) Config::value('bot', 'SUPERADMIN_PATH', ''), '/'));
$backUrl  = $superUrl . '?g=' . $group['chat_id'];
$name     = ($group['title'] !== null && $group['title'] !== '') ? $group['title'] : Lang::get('panel_group_untitled', $lng);
?>
<div class="box">
    <h1 class="title is-4"><?= htmlspecialchars(Lang::get('panel_leave_title', $lng)) ?></h1>
    <p class="subtitle is-5"><?= htmlspecialchars($name) ?> <span class="has-text-grey is-size-6">#<?= (int) $group['chat_id'] ?></span></p>

    <div class="notification is-warning is-light"><?= htmlspecialchars(Lang::get('panel_leave_warn', $lng)) ?></div>

    <?php if ($error !== ''): ?>
        <div class="notification is-danger is-light"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($superUrl . '?view=leave&g=' . $group['chat_id']) ?>" autocomplete="off">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
        <div class="field">
            <label class="label" for="leave-confirm"><?= htmlspecialchars(Lang::get('panel_leave_prompt', $lng)) ?></label>
            <p class="mb-2"><code><?= htmlspecialchars($expected) ?></code></p>
            <div class="control">
                <input class="input" type="text" id="leave-confirm" name="confirm" autocomplete="off" required>
            </div>
        </div>
        <div class="buttons">
            <button class="button is-danger" type="submit"><?= htmlspecialchars(Lang::get('panel_leave_btn', $lng)) ?></button>
            <a class="button is-light" href="<?= htmlspecialchars($backUrl) ?>"><?= htmlspecialchars(Lang::get('panel_leave_cancel', $lng)) ?></a>
        </div>
    </form>
</div>
