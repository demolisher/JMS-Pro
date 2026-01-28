<?php
/**
 * Breadcrumb Navigation Component
 * Displays multilingual breadcrumb navigation with RTL support
 * 
 * Usage: 
 * - Pass $breadcrumb_items as array: [['url' => 'page.php', 'label' => 'trans_key'], ...]
 * - Can be included in any page
 */

if (!isset($breadcrumb_items)) {
    $breadcrumb_items = [];
}

// Always start with Home
$breadcrumb_items = array_merge([
    ['url' => 'index.php', 'label' => 'breadcrumb.home']
], $breadcrumb_items);

$lang_info = get_language_info();
$lang_dir = $lang_info['dir'];
?>

<!-- Breadcrumb Navigation -->
<nav aria-label="breadcrumb" class="breadcrumb-nav" dir="<?php echo $lang_dir; ?>">
    <div class="container-fluid">
        <div class="breadcrumb-wrapper">
            <ol class="breadcrumb">
                <?php foreach ($breadcrumb_items as $index => $item): ?>
                    <li class="breadcrumb-item <?php echo ($index === count($breadcrumb_items) - 1) ? 'active' : ''; ?>">
                        <?php if ($index < count($breadcrumb_items) - 1): ?>
                            <a href="<?php echo htmlspecialchars($item['url']); ?>">
                                <?php echo t($item['label']); ?>
                            </a>
                        <?php else: ?>
                            <span><?php echo t($item['label']); ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
            <div class="lang-switcher-container">
                <?php include dirname(__DIR__) . '/includes/language_switcher.php'; ?>
            </div>
        </div>
    </div>
</nav>

<style>
.breadcrumb-nav {
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    padding: 12px 15px;
    margin-bottom: 20px;
    font-size: 14px;
}

.breadcrumb-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

.breadcrumb-nav .breadcrumb {
    margin-bottom: 0;
    background-color: transparent;
    padding: 0;
    flex-wrap: wrap;
    flex: 1;
}

.breadcrumb-nav .breadcrumb-item {
    display: inline-flex;
    align-items: center;
    color: #6c757d;
}

.breadcrumb-nav .breadcrumb-item a {
    color: #0066cc;
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb-nav .breadcrumb-item a:hover {
    color: #003d7a;
    text-decoration: underline;
}

.breadcrumb-nav .breadcrumb-item.active {
    color: #495057;
    font-weight: 500;
}

.breadcrumb-nav .breadcrumb-item + .breadcrumb-item::before {
    content: "/ ";
    display: inline-block;
    padding: 0 8px;
    color: #dee2e6;
}

.lang-switcher-container {
    white-space: nowrap;
    flex-shrink: 0;
}

/* RTL Support */
html[dir="rtl"] .breadcrumb-wrapper {
    flex-direction: row-reverse;
}

html[dir="rtl"] .breadcrumb-nav .breadcrumb-item + .breadcrumb-item::before {
    content: " \\";
    padding: 0 8px;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .breadcrumb-nav {
        padding: 10px 10px;
        font-size: 12px;
    }
    
    .breadcrumb-wrapper {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    html[dir="rtl"] .breadcrumb-wrapper {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .breadcrumb-nav .breadcrumb-item + .breadcrumb-item::before {
        padding: 0 4px;
    }
    
    .lang-switcher-container {
        width: 100%;
    }
}
</style>
