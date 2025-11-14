<?php
/**
 * @var \App\View\AppView $this
 * @var array $params
 * @var string $message
 */
if (!isset($params['escape']) || $params['escape'] !== false) {
    $message = h($message);
}
?>
<div class="flash-message flash-default" onclick="this.classList.add('fade-out')">
    <div class="flash-content">
        <span class="flash-icon">💡</span>
        <span><?= $message ?></span>
    </div>
    <button class="flash-close" aria-label="Close" onclick="this.parentElement.classList.add('fade-out')">&times;</button>
</div>

<style>
.flash-message {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 18px;
    margin: 15px auto;
    max-width: 600px;
    border-radius: 10px;
    font-weight: 500;
    color: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    animation: slideIn 0.3s ease-out;
    transition: opacity 0.4s ease, transform 0.4s ease;
}

.flash-default {
    background: linear-gradient(135deg, #3b82f6, #2563eb); /* blue gradient */
}

.flash-message.fade-out {
    opacity: 0;
    transform: translateY(-10px);
    pointer-events: none;
}

.flash-content {
    display: flex;
    align-items: center;
    gap: 10px;
}

.flash-icon {
    font-size: 1.2rem;
}

.flash-close {
    background: transparent;
    border: none;
    color: #fff;
    font-size: 20px;
    cursor: pointer;
    line-height: 1;
    transition: opacity 0.2s ease;
}

.flash-close:hover {
    opacity: 0.8;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
