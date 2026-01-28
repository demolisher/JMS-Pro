# Multilingual System - Quick Reference Guide

## 🚀 Quick Start (5 Minutes)

### Test the System Immediately

```
English:  http://localhost/JMSPro/?lang=en
عربي:     http://localhost/JMSPro/?lang=ar
Français: http://localhost/JMSPro/?lang=fr
```

### What You'll See

- **English**: Full English interface, LTR layout
- **Arabic**: Full Arabic interface, RTL layout (mirrored!)
- **French**: Full French interface, LTR layout

---

## 📂 Files Overview

| File | Purpose | Size |
|------|---------|------|
| `config.php` | Translation functions + language detection | Updated |
| `languages/en.json` | English translations (80+ strings) | 4.5 KB |
| `languages/ar.json` | Arabic translations (80+ strings) | 5.8 KB |
| `languages/fr.json` | French translations (80+ strings) | 4.9 KB |
| `assets/css/rtl.css` | RTL styling for Arabic | 6.8 KB |
| `includes/language_switcher.php` | Language dropdown menu | 1.8 KB |
| `index.php` | Updated with translations | Updated |
| `api/search_candidates.php` | Multilingual API | Updated |
| `api/send_request.php` | Multilingual API | Updated |

---

## 🔧 For Developers

### Add New Text

**Step 1: Add to all 3 language files**

In `languages/en.json`:
```json
{
  "new_section": {
    "new_key": "Hello World"
  }
}
```

In `languages/ar.json`:
```json
{
  "new_section": {
    "new_key": "مرحبا بالعالم"
  }
}
```

In `languages/fr.json`:
```json
{
  "new_section": {
    "new_key": "Bonjour le monde"
  }
}
```

**Step 2: Use in PHP**
```php
<?php echo t('new_section.new_key'); ?>
```

**Step 3: Done!** ✅

### Get Current Language
```php
<?php
$lang = $_SESSION['language']; // 'en', 'ar', or 'fr'
$info = get_language_info();   // ['code' => 'en', 'name' => 'English', 'dir' => 'ltr']
?>
```

### Handle Dynamic Content
```php
<?php
// With placeholder
echo t_replace('search.found_count', ['count' => 10]);

// Load specific language
$ar_text = t('hero.title', 'ar');  // Get Arabic version
$en_text = t('hero.title', 'en');  // Get English version
?>
```

---

## 🎨 For Designers

### RTL Layout Automatically Applied

**You don't need to do anything!** RTL CSS is applied automatically:

✅ Text direction flips to right-to-left
✅ Margins & padding reverse
✅ Navbar items rearrange
✅ Forms align right
✅ Buttons move to right side
✅ All responsive layouts adapt

### Test RTL Layout
1. Open `http://localhost/JMSPro/?lang=ar`
2. Page should be completely mirrored
3. Check mobile view - should still work perfectly

---

## 🌍 Language Support

| Language | Completeness | Status |
|----------|--------------|--------|
| English 🇬🇧 | 100% | ✅ Ready |
| العربية 🇸🇦 | 100% | ✅ Ready |
| Français 🇫🇷 | 100% | ✅ Ready |

### Adding More Languages

Just follow the pattern:
1. Create `languages/xx.json` (replace xx with language code)
2. Copy structure from `en.json`
3. Translate all strings
4. Add to `SUPPORTED_LANGUAGES` in config.php
5. Done! 🎉

---

## 🔑 Translation Key Cheat Sheet

### Common Keys
```
t('header.home')               // Navigation
t('search.search_button')      // Search form
t('hero.title')                // Page heading
t('messages.error')            // Error message
t('specializations.software')  // Job type
t('countries.usa')             // Country name
```

### With Placeholders
```
t_replace('search.found_count', ['count' => 5])
// → "Found 5 Candidate(s)" | "تم العثور على 5 مرشح(ين)"
```

---

## 🧪 Testing Checklist

- [ ] Open site in English - all text is English
- [ ] Open site in Arabic - all text is Arabic + RTL layout
- [ ] Open site in French - all text is French + LTR layout
- [ ] Click language switcher - page updates instantly
- [ ] Language persists after page reload
- [ ] Search form works in all languages
- [ ] API responses in correct language
- [ ] Mobile view works for all languages
- [ ] Arabic text displays correctly (no boxes)
- [ ] RTL layout looks professional

---

## ⚙️ How It Works (Behind the Scenes)

```
User clicks ?lang=ar
    ↓
config.php detects language
    ↓
Sets $_SESSION['language'] = 'ar'
    ↓
Loads languages/ar.json
    ↓
Sets <html dir="rtl">
    ↓
Loads rtl.css automatically
    ↓
Page renders in Arabic + RTL!
```

---

## 🆘 Troubleshooting

### Arabic Shows as Boxes □□□
**Fix**: Check UTF-8 is declared
```html
<meta charset="UTF-8">
```

### Layout Not Flipping to RTL
**Fix**: Verify `<link>` to rtl.css in `<head>`
```html
<link rel="stylesheet" href="assets/css/rtl.css">
```

### Getting Key Instead of Translation
**Fix**: Check JSON file is valid and key exists
```php
// Wrong
t('non.existent.key')  // Returns "non.existent.key"

// Right - key must exist in JSON
t('header.home')       // Returns "Home" or equivalent
```

### Language Not Persisting
**Fix**: Ensure sessions are enabled in PHP
```php
session_start();  // Called in config.php
```

---

## 📱 Mobile Experience

All multilingual pages are fully responsive:
- ✅ Works on phones
- ✅ Works on tablets
- ✅ RTL adjusts for mobile
- ✅ Search form mobile-friendly
- ✅ Language switcher works on mobile

---

## 🔒 Security

All translations are:
- ✅ UTF-8 encoded properly
- ✅ Protected from injection (JSON format)
- ✅ User input handled safely
- ✅ API responses secure (JSON_UNESCAPED_UNICODE)

---

## 💡 Pro Tips

1. **Use translations from day 1** - Don't hardcode text
2. **Keep JSON organized** - Logical section names
3. **Test all languages** - Content might be longer in some languages
4. **Use consistent keys** - Makes maintenance easier
5. **Add comments** - In JSON for clarity

---

## 📚 Learning More

- See `MULTILINGUAL_SETUP.md` for detailed documentation
- Check `languages/*.json` for all available translations
- Review `assets/css/rtl.css` for RTL implementation
- Read `config.php` for translation functions

---

## 🎯 Common Tasks

### Translate a New Page
```php
<?php
require_once 'config.php';
$lang_info = get_language_info();
?>
<html lang="<?php echo $lang_info['code']; ?>" dir="<?php echo $lang_info['dir']; ?>">
<head>
    <link rel="stylesheet" href="assets/css/rtl.css">
</head>
<body>
    <h1><?php echo t('header.home'); ?></h1>
</body>
</html>
```

### Add Language Switcher to Page
```php
<?php include 'includes/language_switcher.php'; ?>
```

### Display Current Language Name
```php
<?php
$info = get_language_info();
echo $info['name'];  // "English" or "العربية"
?>
```

---

## 📞 Support

- All functions in `config.php` are well-documented
- Translation files follow same JSON structure
- RTL CSS uses clear naming convention
- Comprehensive guides included

**Ready to go multilingual!** 🚀

---

**Last Updated**: January 28, 2026
**System Status**: ✅ Fully Functional
