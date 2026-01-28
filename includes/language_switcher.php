<?php
// Language Switcher Component
// Include this file in your header to display language switcher

$current_lang = $_SESSION['language'] ?? 'en';
$supported_langs = [
    'en' => ['name' => 'English', 'flag' => '🇬🇧'],
    'ar' => ['name' => 'العربية', 'flag' => '🇸🇦'],
    'fr' => ['name' => 'Français', 'flag' => '🇫🇷']
];
?>

<!-- Language Switcher Dropdown -->
<div class="lang-switcher dropdown">
    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="langDropdown" data-bs-toggle="dropdown" aria-expanded="false" title="<?php echo t('header.language'); ?>">
        <span class="lang-flag"><?php echo $supported_langs[$current_lang]['flag']; ?></span>
        <span class="lang-name"><?php echo $supported_langs[$current_lang]['name']; ?></span>
    </button>
    <ul class="dropdown-menu dropdown-menu-end lang-dropdown" aria-labelledby="langDropdown">
        <?php foreach ($supported_langs as $code => $lang): ?>
            <li>
                <a class="dropdown-item <?php echo $code === $current_lang ? 'active' : ''; ?>" 
                   href="?lang=<?php echo $code; ?>">
                    <span class="lang-flag"><?php echo $lang['flag']; ?></span>
                    <span class="lang-name-item"><?php echo $lang['name']; ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<style>
.lang-switcher {
    display: inline-block;
    margin: 0;
}

.lang-switcher .btn {
    padding: 0.35rem 0.6rem;
    font-size: 0.85rem;
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 0.4rem;
    border-color: #ccc;
}

.lang-switcher .btn:hover {
    background-color: #e9ecef;
    border-color: #999;
}

.lang-switcher .lang-flag {
    font-size: 1rem;
    display: inline-block;
}

.lang-switcher .lang-name {
    display: inline-block;
    max-width: 80px;
    overflow: hidden;
    text-overflow: ellipsis;
}

.lang-switcher .dropdown-menu {
    min-width: auto;
    padding: 0.5rem 0;
    border: 1px solid #dee2e6;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.lang-switcher .dropdown-item {
    padding: 0.5rem 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #212529;
    text-decoration: none;
    transition: all 0.2s ease;
}

.lang-switcher .dropdown-item:hover {
    background-color: #f8f9fa;
    color: #0066cc;
}

.lang-switcher .dropdown-item.active {
    background-color: #0066cc;
    color: white;
    font-weight: 500;
}

.lang-switcher .lang-flag {
    font-size: 1.2rem;
    min-width: 20px;
    text-align: center;
}

.lang-switcher .lang-name-item {
    font-size: 0.9rem;
}

/* RTL Support */
html[dir="rtl"] .lang-switcher .dropdown-menu {
    text-align: right;
}

html[dir="rtl"] .lang-switcher .btn {
    flex-direction: row-reverse;
}

/* Mobile Responsive */
@media (max-width: 576px) {
    .lang-switcher .btn {
        padding: 0.25rem 0.4rem;
        font-size: 0.75rem;
    }
    
    .lang-switcher .lang-name {
        display: none;
    }
    
    .lang-switcher .lang-flag {
        font-size: 1.2rem;
    }
}
</style>
