<?php
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$lang_info = get_language_info();
$lang_code = $lang_info['code'];
$lang_dir = $lang_info['dir'];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>" dir="<?php echo $lang_dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JMS Pro - <?php echo t('hero.title'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="assets/css/rtl.css">
    <style>
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 20px;
            text-align: center;
        }
        .hero h1 {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        .feature-section {
            padding: 80px 20px;
            background-color: #f8f9fa;
        }
        .feature-card {
            text-align: center;
            padding: 40px;
            border-radius: 10px;
            background: white;
            margin: 20px 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        .search-section {
            padding: 60px 20px;
            background-color: white;
        }
        .search-form-wrapper {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .search-form h2 {
            text-align: center;
            margin-bottom: 10px;
            color: #333;
        }
        .search-form-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        .search-result {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin: 15px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }
        .search-result:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .result-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .result-name {
            font-size: 1.3rem;
            font-weight: bold;
            color: #333;
        }
        .result-badge {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        .result-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 15px 0;
        }
        .detail-item {
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .detail-label {
            font-weight: bold;
            color: #666;
            font-size: 0.9rem;
        }
        .detail-value {
            color: #333;
            margin-top: 5px;
        }
        .request-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s ease;
        }
        .request-btn:hover {
            background: #764ba2;
            color: white;
            text-decoration: none;
        }
        .request-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .loading {
            text-align: center;
            padding: 20px;
            color: #667eea;
            display: none;
        }
        .loading.show {
            display: block;
        }
        .no-results {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        .search-filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        .form-control, .form-select {
            border-radius: 5px;
            border: 1px solid #ddd;
            padding: 10px;
        }
        .cv-indicator {
            font-size: 0.85rem;
            color: #28a745;
            font-weight: bold;
        }
        .search-results-container {
            max-width: 800px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container">
            <h1><?php echo t('hero.title'); ?></h1>
            <p><?php echo t('hero.subtitle'); ?></p>
            <div class="hero-buttons" style="margin-top: 30px;">
                <?php if(is_logged_in()): ?>
                    <a href="dashboard.php" class="btn btn-light" style="color: #667eea; margin: 10px;"><?php echo t('hero.dashboard'); ?></a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-light" style="color: #667eea; margin: 10px;"><?php echo t('hero.register'); ?></a>
                    <a href="login.php" class="btn btn-outline-light" style="margin: 10px;"><?php echo t('hero.login'); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="feature-section">
        <div class="container">
            <div class="section-header" style="margin-bottom: 50px;">
                <h2 style="text-align: center; margin-bottom: 10px;"><?php echo t('features.title'); ?></h2>
                <p style="text-align: center; color: #666;"><?php echo t('features.subtitle'); ?></p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">🔍</div>
                        <h3><?php echo t('features.feature1_title'); ?></h3>
                        <p><?php echo t('features.feature1_desc'); ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">🤝</div>
                        <h3><?php echo t('features.feature2_title'); ?></h3>
                        <p><?php echo t('features.feature2_desc'); ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">📋</div>
                        <h3><?php echo t('features.feature3_title'); ?></h3>
                        <p><?php echo t('features.feature3_desc'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SEARCH SECTION FOR EMPLOYERS -->
    <section class="search-section" id="search">
        <div class="container">
            <div class="search-form-wrapper">
                <h2 class="search-form-title"><?php echo t('search.title'); ?></h2>
                <p class="search-form-subtitle"><?php echo t('search.subtitle'); ?></p>

                <form id="searchForm" class="search-form">
                    <div class="search-filters">
                        <div class="form-group">
                            <label for="specialization"><?php echo t('search.specialization'); ?></label>
                            <select id="specialization" name="specialization" class="form-select">
                                <option value=""><?php echo t('search.all_specializations'); ?></option>
                                <option value="Software Development"><?php echo t('specializations.software'); ?></option>
                                <option value="Web Design"><?php echo t('specializations.web'); ?></option>
                                <option value="Data Analysis"><?php echo t('specializations.data'); ?></option>
                                <option value="Project Management"><?php echo t('specializations.project'); ?></option>
                                <option value="Marketing"><?php echo t('specializations.marketing'); ?></option>
                                <option value="Sales"><?php echo t('specializations.sales'); ?></option>
                                <option value="Finance"><?php echo t('specializations.finance'); ?></option>
                                <option value="Human Resources"><?php echo t('specializations.hr'); ?></option>
                                <option value="Customer Service"><?php echo t('specializations.customer'); ?></option>
                                <option value="Engineering"><?php echo t('specializations.engineering'); ?></option>
                                <option value="Healthcare"><?php echo t('specializations.healthcare'); ?></option>
                                <option value="Education"><?php echo t('specializations.education'); ?></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="country"><?php echo t('search.country'); ?></label>
                            <select id="country" name="country" class="form-select">
                                <option value=""><?php echo t('search.all_countries'); ?></option>
                                <option value="United States"><?php echo t('countries.usa'); ?></option>
                                <option value="Canada"><?php echo t('countries.canada'); ?></option>
                                <option value="United Kingdom"><?php echo t('countries.uk'); ?></option>
                                <option value="Australia"><?php echo t('countries.australia'); ?></option>
                                <option value="Germany"><?php echo t('countries.germany'); ?></option>
                                <option value="France"><?php echo t('countries.france'); ?></option>
                                <option value="India"><?php echo t('countries.india'); ?></option>
                                <option value="Pakistan"><?php echo t('countries.pakistan'); ?></option>
                                <option value="United Arab Emirates"><?php echo t('countries.uae'); ?></option>
                                <option value="Saudi Arabia"><?php echo t('countries.saudi'); ?></option>
                                <option value="Egypt"><?php echo t('countries.egypt'); ?></option>
                                <option value="Nigeria"><?php echo t('countries.nigeria'); ?></option>
                                <option value="Philippines"><?php echo t('countries.philippines'); ?></option>
                                <option value="Brazil"><?php echo t('countries.brazil'); ?></option>
                                <option value="Mexico"><?php echo t('countries.mexico'); ?></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="gender"><?php echo t('search.gender'); ?></label>
                            <select id="gender" name="gender" class="form-select">
                                <option value=""><?php echo t('search.all_genders'); ?></option>
                                <option value="male"><?php echo t('search.male'); ?></option>
                                <option value="female"><?php echo t('search.female'); ?></option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;"><?php echo t('search.search_button'); ?></button>
                </form>

                <!-- Loading Indicator -->
                <div class="loading" id="loadingIndicator">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden"><?php echo t('search.searching'); ?></span>
                    </div>
                    <p><?php echo t('search.searching'); ?></p>
                </div>

                <!-- Search Results Container -->
                <div id="searchResults" class="search-results-container" style="margin-top: 30px;"></div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS SECTION -->
    <section class="feature-section" style="padding: 60px 20px; background-color: #f8f9fa;">
        <div class="container">
            <div class="section-header" style="margin-bottom: 50px;">
                <h2 style="text-align: center; margin-bottom: 10px;"><?php echo t('how_it_works.title'); ?></h2>
                <p style="text-align: center; color: #666;"><?php echo t('how_it_works.subtitle'); ?></p>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div style="text-align: center; padding: 30px;">
                        <div style="font-size: 2.5rem; margin-bottom: 15px;">1️⃣</div>
                        <h4><?php echo t('how_it_works.step1'); ?></h4>
                        <p style="color: #666;"><?php echo t('how_it_works.step1_desc'); ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="text-align: center; padding: 30px;">
                        <div style="font-size: 2.5rem; margin-bottom: 15px;">2️⃣</div>
                        <h4><?php echo t('how_it_works.step2'); ?></h4>
                        <p style="color: #666;"><?php echo t('how_it_works.step2_desc'); ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="text-align: center; padding: 30px;">
                        <div style="font-size: 2.5rem; margin-bottom: 15px;">3️⃣</div>
                        <h4><?php echo t('how_it_works.step3'); ?></h4>
                        <p style="color: #666;"><?php echo t('how_it_works.step3_desc'); ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="text-align: center; padding: 30px;">
                        <div style="font-size: 2.5rem; margin-bottom: 15px;">4️⃣</div>
                        <h4><?php echo t('how_it_works.step4'); ?></h4>
                        <p style="color: #666;"><?php echo t('how_it_works.step4_desc'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 60px 20px; text-align: center;">
        <div class="container">
            <h2 style="margin-bottom: 20px;"><?php echo t('cta.ready'); ?></h2>
            <p style="font-size: 1.1rem; margin-bottom: 30px;"><?php echo t('cta.join'); ?></p>
            <div>
                <?php if(!is_logged_in()): ?>
                    <a href="register.php" class="btn btn-light" style="color: #667eea; margin: 10px; font-weight: bold;"><?php echo t('cta.create_account'); ?></a>
                    <a href="login.php" class="btn btn-outline-light" style="margin: 10px;"><?php echo t('cta.login_account'); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap & Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Translation strings passed from PHP to JavaScript
        const translations = {
            found_count: '<?php echo t("search.found_count"); ?>',
            cv_uploaded: '<?php echo t("search.cv_uploaded"); ?>',
            no_cv: '<?php echo t("search.no_cv"); ?>',
            send_request: '<?php echo t("search.send_request"); ?>',
            login_to_send: '<?php echo t("search.login_to_send"); ?>',
            no_results: '<?php echo t("search.no_results"); ?>',
            try_adjusting: '<?php echo t("search.try_adjusting"); ?>',
            request_sent: '<?php echo t("messages.request_sent"); ?>',
            error: '<?php echo t("messages.error"); ?>',
            country: '<?php echo t("search_results.country"); ?>',
            qualifications: '<?php echo t("search_results.qualifications"); ?>',
            resume: '<?php echo t("search_results.resume"); ?>'
        };

        // AJAX Search Form Handler
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Get form values
            const specialization = document.getElementById('specialization').value;
            const country = document.getElementById('country').value;
            const gender = document.getElementById('gender').value;

            // Show loading indicator
            document.getElementById('loadingIndicator').classList.add('show');
            document.getElementById('searchResults').innerHTML = '';

            // Send AJAX request
            fetch('api/search_candidates.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    specialization: specialization,
                    country: country,
                    gender: gender
                })
            })
            .then(response => response.json())
            .then(data => {
                // Hide loading indicator
                document.getElementById('loadingIndicator').classList.remove('show');

                // Display results
                displayResults(data);
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('loadingIndicator').classList.remove('show');
                document.getElementById('searchResults').innerHTML = '<div class="alert alert-danger">' + translations.error + ' loading results. Please try again.</div>';
            });
        });

        function displayResults(data) {
            const resultsContainer = document.getElementById('searchResults');

            if (!data.success) {
                resultsContainer.innerHTML = '<div class="alert alert-warning">' + translations.error + ': ' + data.message + '</div>';
                return;
            }

            if (data.candidates.length === 0) {
                resultsContainer.innerHTML = '<div class="no-results"><h4>' + translations.no_results + '</h4><p>' + translations.try_adjusting + '</p></div>';
                return;
            }

            const countText = translations.found_count.replace('{count}', data.candidates.length);
            let html = '<div style="margin-top: 20px;"><h4 style="margin-bottom: 20px;">' + countText + '</h4>';

            data.candidates.forEach(candidate => {
                const cvIndicator = candidate.cv_file_path ? '<span class="cv-indicator">✓ ' + translations.cv_uploaded + '</span>' : '<span style="color: #ccc; font-size: 0.85rem;">' + translations.no_cv + '</span>';
                const loginHint = <?php echo is_logged_in() ? 'false' : 'true'; ?>;
                const sendButtonTitle = loginHint ? translations.login_to_send : translations.send_request;

                html += `
                    <div class="search-result">
                        <div class="result-header">
                            <div class="result-name">${candidate.full_name}</div>
                            <div>
                                <span class="result-badge">${candidate.specialization}</span>
                            </div>
                        </div>
                        <div class="result-details">
                            <div class="detail-item">
                                <div class="detail-label">📍 ${translations.country}</div>
                                <div class="detail-value">${candidate.country}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">👤 Gender</div>
                                <div class="detail-value">${candidate.gender.charAt(0).toUpperCase() + candidate.gender.slice(1)}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">📅 ${translations.qualifications}</div>
                                <div class="detail-value">${candidate.qualifications ? candidate.qualifications.substring(0, 50) + '...' : 'Not provided'}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">📄 ${translations.resume}</div>
                                <div class="detail-value">${cvIndicator}</div>
                            </div>
                        </div>
                        <div style="text-align: right; margin-top: 15px;">
                            ${loginHint ? 
                                `<a href="login.php" class="request-btn">${translations.login_to_send}</a>` :
                                `<button type="button" class="request-btn" onclick="sendRequest(${candidate.user_id}, '${candidate.full_name}')" title="${sendButtonTitle}">${translations.send_request}</button>`
                            }
                        </div>
                    </div>
                `;
            });

            html += '</div>';
            resultsContainer.innerHTML = html;
        }

        function sendRequest(jobSeekerId, candidateName) {
            // Open modal or redirect to request page with candidate info
            const message = prompt('Enter your interview request message for ' + candidateName + ':', 'Hello, I am interested in discussing a job opportunity with you.');
            
            if (message !== null && message.trim() !== '') {
                // Send the request via AJAX
                fetch('api/send_request.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        job_seeker_id: jobSeekerId,
                        message: message
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(translations.request_sent);
                    } else {
                        alert(translations.error + ': ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert(translations.error + ' sending request. Please try again.');
                });
            }
        }
    </script>
</body>
</html>
