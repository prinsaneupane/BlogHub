<?php require_once __DIR__ . '/questions.php'; ?>
<div class="form-group">
    <label for="security-question">Security Question</label>
    <select name="question" id="security-question" required>
        <option value="">Choose a question</option>
        <?php foreach (SECURITY_QUESTIONS as $option): ?>
            <option <?= ($user['security_question'] ?? '') === $option ? 'selected' : '' ?>>
                <?= htmlspecialchars($option) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>
<div class="form-group">
    <label for="<?= $answerField ?>"><?= $answerField === 'profile_recovery_answer' ? 'New Security Answer' : 'Security Answer' ?></label>
    <input id="<?= $answerField ?>" name="<?= $answerField ?>" type="password"
        data-recovery-secret autocomplete="new-password" placeholder="Enter a new security answer"
        maxlength="72" aria-describedby="answer-help" required>
    <small id="answer-help">Choose a private answer others cannot guess. Use up to 72 bytes. Capitalisation and extra spaces don’t matter.</small>
</div>
