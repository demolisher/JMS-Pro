# Job Mediation System - API & Function Reference

## Core Functions

### Authentication Functions (includes/auth.php)

#### login($username, $password)
Authenticates user and creates session.

```php
if (login('admin', 'admin123')) {
    // User logged in successfully
}
```

Returns: `true` on success, `false` on failure

---

#### register($username, $email, $password, $phone, $user_type)
Creates new user account.

```php
register('john', 'john@example.com', 'pass123', '555-1234', 'job_seeker');
```

Returns: `true` on success, `false` if user exists

---

#### is_logged_in()
Checks if user has active session.

```php
if (!is_logged_in()) {
    header("Location: login.php");
}
```

Returns: `true/false`

---

#### is_admin()
Checks if logged-in user is admin.

```php
if (is_admin()) {
    // Show admin features
}
```

Returns: `true/false`

---

#### is_employer()
Checks if logged-in user is employer.

```php
if (is_employer()) {
    // Show employer features
}
```

Returns: `true/false`

---

#### is_job_seeker()
Checks if logged-in user is job seeker.

```php
if (is_job_seeker()) {
    // Show job seeker features
}
```

Returns: `true/false`

---

#### logout()
Destroys session and redirects to home.

```php
logout();
```

Returns: None (redirects)

---

#### get_user_data($user_id)
Fetches complete user record.

```php
$user = get_user_data(1);
echo $user['email']; // user@example.com
```

Returns: Array with user data or null

---

#### generate_csrf_token()
Creates CSRF protection token.

```php
<input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
```

Returns: Token string

---

#### verify_csrf_token($token)
Validates CSRF token.

```php
if (!verify_csrf_token($_POST['csrf_token'])) {
    die('CSRF token invalid');
}
```

Returns: `true/false`

---

## Job Seeker Functions (includes/functions.php)

#### upload_cv($file)
Processes CV file upload.

```php
$result = upload_cv($_FILES['cv']);
if ($result['success']) {
    echo $result['filename'];
}
```

Returns: Array with `success` (bool) and `filename` or `message`

---

#### get_job_seeker_profile($user_id)
Retrieves job seeker profile.

```php
$profile = get_job_seeker_profile(5);
echo $profile['specialization']; // Software Engineer
```

Returns: Array with profile data

---

#### search_job_seekers($filters)
Searches candidates with filters.

```php
$seekers = search_job_seekers([
    'specialization' => 'Engineer',
    'country' => 'USA',
    'gender' => 'male'
]);
```

Parameters:
- `specialization`: String (partial match)
- `country`: String (exact match)
- `gender`: String ('male' or 'female')

Returns: Array of job seeker records

---

## Interview Request Functions

#### create_interview_request($employer_id, $job_seeker_id, $message)
Sends new interview request.

```php
create_interview_request(2, 5, 'We are interested in you');
```

Returns: `true/false`

---

#### get_interview_requests($filter_by, $user_id)
Retrieves interview requests.

```php
// All requests (admin only)
$all = get_interview_requests('all');

// Requests sent by employer
$sent = get_interview_requests('sent', 2);

// Requests received by job seeker
$received = get_interview_requests('received', 5);
```

Parameters:
- `filter_by`: 'all', 'sent', or 'received'
- `user_id`: User ID (required for 'sent'/'received')

Returns: Array of request records

---

#### update_request_status($request_id, $status, $admin_notes)
Updates request status.

```php
update_request_status(1, 'contacted', 'Employer contacted candidate');
```

Parameters:
- `status`: 'pending', 'under_review', 'contacted', 'rejected'
- `admin_notes`: Optional notes

Returns: `true/false`

---

## Utility Functions

#### mask_contact_info($email)
Hides email from non-admins.

```php
echo mask_contact_info('user@example.com');
// Non-admin sees: us***@example.com
// Admin sees: user@example.com
```

Returns: Masked or full email string

---

#### get_status_badge($status)
Formats status as HTML badge.

```php
echo get_status_badge('contacted');
// Output: <span class="badge bg-success">Contacted</span>
```

Returns: HTML string

---

#### format_date($date)
Formats database date.

```php
echo format_date('2024-01-28 14:30:00');
// Output: 2024-01-28 14:30
```

Returns: Formatted date string

---

## Database Tables

### users
```
id              INT PRIMARY KEY
username        VARCHAR(50) UNIQUE
password        VARCHAR(255) - bcrypt hashed
email           VARCHAR(100) UNIQUE
phone           VARCHAR(20)
user_type       ENUM('admin','employer','job_seeker')
created_at      TIMESTAMP
updated_at      TIMESTAMP
```

### job_seeker_profiles
```
id              INT PRIMARY KEY
user_id         INT FK → users.id
full_name       VARCHAR(100)
specialization  VARCHAR(100)
country         VARCHAR(50)
gender          ENUM('male','female')
birth_date      DATE
qualifications  LONGTEXT
cv_file_path    VARCHAR(255)
created_at      TIMESTAMP
updated_at      TIMESTAMP
```

### interview_requests
```
id              INT PRIMARY KEY
employer_id     INT FK → users.id
job_seeker_id   INT FK → users.id
status          ENUM('pending','under_review','contacted','rejected')
employer_message LONGTEXT
admin_notes     LONGTEXT
created_at      TIMESTAMP
updated_at      TIMESTAMP
```

---

## Session Variables

After login, these are available:

```php
$_SESSION['user_id']      // User ID
$_SESSION['username']     // Username
$_SESSION['user_type']    // 'admin', 'employer', or 'job_seeker'
$_SESSION['login_time']   // Login timestamp
$_SESSION['csrf_token']   // CSRF protection token
```

---

## Configuration Constants (config.php)

```php
DB_HOST         // Database server
DB_USER         // Database username
DB_PASS         // Database password
DB_NAME         // Database name
BASE_URL        // Application base URL
SESSION_TIMEOUT // Session timeout in seconds (1800 = 30 min)
UPLOAD_DIR      // CV upload directory
MAX_FILE_SIZE   // Max upload size (5MB default)
ALLOWED_EXTENSIONS // Allowed file types
```

---

## Usage Examples

### Login & Check Role

```php
require_once 'includes/auth.php';

if (is_logged_in()) {
    if (is_admin()) {
        echo "Welcome Admin: " . $_SESSION['username'];
    } elseif (is_employer()) {
        echo "Welcome Employer";
    } elseif (is_job_seeker()) {
        echo "Welcome Job Seeker";
    }
}
```

### Search & Send Request

```php
require_once 'includes/functions.php';

// Search engineers from USA
$engineers = search_job_seekers([
    'specialization' => 'Engineer',
    'country' => 'USA'
]);

// Send request to first result
if (!empty($engineers)) {
    create_interview_request(
        $_SESSION['user_id'],
        $engineers[0]['id'],
        'We have a great opportunity for you'
    );
}
```

### View Requests

```php
// Admin: View all requests
$all_requests = get_interview_requests('all');

foreach ($all_requests as $req) {
    echo get_status_badge($req['status']);
    echo $req['employer_name'] . ' → ' . $req['job_seeker_name'];
}

// Update request
update_request_status($req['id'], 'contacted', 'Ready to contact');
```

### Handle Profile

```php
// Get profile
$profile = get_job_seeker_profile($_SESSION['user_id']);

// Upload CV
if ($_FILES['cv']['size'] > 0) {
    $result = upload_cv($_FILES['cv']);
    if ($result['success']) {
        // Save filename to database
    }
}
```

---

## Error Handling

All functions return:
- **Boolean functions**: `true`/`false`
- **Array functions**: Array or empty array
- **Database errors**: Logged via database error handling

Check results before using:

```php
if (login($user, $pass)) {
    // Logged in
} else {
    // Show login error
}

$result = upload_cv($_FILES['cv']);
if ($result['success']) {
    echo "CV uploaded: " . $result['filename'];
} else {
    echo "Error: " . $result['message'];
}
```

---

## Security Notes

1. **Always use prepared statements** - All queries use parameterized statements
2. **Hash passwords** - Use `password_hash()` and `password_verify()`
3. **Sanitize output** - Use `htmlspecialchars()` for display
4. **Validate input** - Check file types, sizes, and formats
5. **Check permissions** - Use `is_admin()` etc. before showing data

---

## Common Patterns

### Protected Page

```php
<?php
require_once 'config.php';
require_once 'includes/auth.php';

if (!is_logged_in()) {
    header("Location: login.php");
    exit();
}

// Page content
?>
```

### Admin-Only Page

```php
<?php
if (!is_admin()) {
    header("Location: ../login.php");
    exit();
}
// Admin content
?>
```

### Form with CSRF

```php
<form method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
    <!-- form fields -->
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        die('Invalid request');
    }
    // Process form
}
?>
```

---

For more information, see README.md
