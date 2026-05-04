<?php
require_once 'includes/config.php';
require_once 'php/db_connection.php';
require_once 'php/auth.php';
require_once 'php/validator.php';

$auth = new Auth($pdo);
$auth->requireLogin();
$validator = new Validator();

$user = $auth->getCurrentUser();

// If user data is not found, redirect to login
if (!$user) {
    session_destroy();
    header('Location: login.php?error=session_expired');
    exit();
}

// Get user's adoption requests
$stmt = $pdo->prepare("
    SELECT 
        aa.*,
        p.name as pet_name,
        p.type as pet_type,
        p.status as pet_status,
        pi.image_url as pet_image
    FROM adoption_applications aa
    JOIN pets p ON aa.pet_id = p.id
    LEFT JOIN pet_images pi ON p.id = pi.pet_id AND pi.is_primary = 1
    WHERE aa.user_id = ?
    ORDER BY aa.application_date DESC
");
$stmt->execute([$user['id']]);
$adoption_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $data = [
        'first_name' => $_POST['first_name'] ?? '',
        'last_name' => $_POST['last_name'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'current_password' => $_POST['current_password'] ?? '',
        'new_password' => $_POST['new_password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? '',
        'address' => $_POST['address'] ?? ''
    ];

    if ($validator->validate($data, Validator::getProfileUpdateRules())) {
        try {
            $pdo->beginTransaction();

            // Update basic info
            $stmt = $pdo->prepare("
                UPDATE users 
                SET first_name = ?, last_name = ?, phone = ?, address = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $data['first_name'],
                $data['last_name'],
                $data['phone'],
                $data['address'],
                $user['id']
            ]);

            // Update password if provided
            if (!empty($data['new_password'])) {
                if ($auth->verifyPassword($data['current_password'], $user['password'])) {
                    $hashed_password = password_hash($data['new_password'], PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$hashed_password, $user['id']]);
                } else {
                    throw new Exception('Current password is incorrect');
                }
            }

            $pdo->commit();
            
            // Refresh user data
            $user = $auth->getCurrentUser();
            
            header('Location: profile.php?success=profile_updated');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = $e->getMessage();
        }
    } else {
        $errors = $validator->getErrors();
    }
}

$page_title = "My Profile - " . SITE_NAME;
include 'includes/header.php';
?>

<div class="profile-page py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <!-- Profile Header -->
                <div class="profile-header mb-4">
                    <div class="d-flex align-items-center">
                        <div class="profile-avatar">
                            <img src="assets/images/user.png" alt="User Profile">
                            <div class="avatar-overlay">
                                <i class="fas fa-camera"></i>
                            </div>
                        </div>
                        <div class="ms-4">
                            <h1 class="profile-title mb-1">
                                <?php echo htmlspecialchars($user['first_name'] ?? '') . ' ' . htmlspecialchars($user['last_name'] ?? ''); ?>
                            </h1>
                            <p class="text-muted mb-0 email-display">
                                <i class="fas fa-envelope me-2"></i><?php echo htmlspecialchars($user['email'] ?? ''); ?>
                            </p>
                        </div>
                    </div>
                </div>

                <?php if ($success === 'profile_updated'): ?>
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                        <div class="alert-icon me-3">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                        <div>
                            <h6 class="alert-heading mb-1">Profile Updated!</h6>
                            <p class="mb-0">Your profile information has been successfully updated.</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                        <div class="alert-icon me-3">
                            <i class="fas fa-exclamation-circle fa-2x"></i>
                        </div>
                        <div>
                            <h6 class="alert-heading mb-1">Error</h6>
                            <p class="mb-0"><?php echo htmlspecialchars($error); ?></p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Adoption Requests Section -->
                <?php if (!empty($adoption_requests)): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h5 class="profile-section-title">
                                <i class="fas fa-paw me-2"></i>
                                My Adoption Requests
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Pet</th>
                                            <th>Application Date</th>
                                            <th>Meeting Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($adoption_requests as $request): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <?php if ($request['pet_image']): ?>
                                                                <img src="<?php echo htmlspecialchars('uploads/' . $request['pet_image']); ?>" 
                                                                     alt="<?php echo htmlspecialchars($request['pet_name']); ?>"
                                                                     class="rounded-circle"
                                                                     style="width: 48px; height: 48px; object-fit: cover;">
                                                            <?php else: ?>
                                                                <div class="rounded-circle bg-secondary"
                                                                     style="width: 48px; height: 48px;"></div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="ms-3">
                                                            <h6 class="mb-1"><?php echo htmlspecialchars($request['pet_name']); ?></h6>
                                                            <div class="text-muted small">
                                                                <?php echo ucfirst($request['pet_type']); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="text-muted small">
                                                        <?php echo date('M d, Y', strtotime($request['application_date'])); ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="text-muted small">
                                                        <?php echo date('M d, Y', strtotime($request['preferred_date'])); ?>
                                                        <br>
                                                        <?php echo date('h:i A', strtotime($request['preferred_time'])); ?>
                                                    </div>
                                                    <span class="badge bg-<?php 
                                                        echo match($request['meeting_status']) {
                                                            'scheduled' => 'info',
                                                            'completed' => 'success',
                                                            'cancelled' => 'danger',
                                                            default => 'secondary'
                                                        };
                                                    ?> bg-opacity-10 text-<?php 
                                                        echo match($request['meeting_status']) {
                                                            'scheduled' => 'info',
                                                            'completed' => 'success',
                                                            'cancelled' => 'danger',
                                                            default => 'secondary'
                                                        };
                                                    ?> mt-1">
                                                        <?php echo ucfirst($request['meeting_status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo match($request['status']) {
                                                            'pending' => 'warning',
                                                            'approved' => 'success',
                                                            'rejected' => 'danger',
                                                            default => 'secondary'
                                                        };
                                                    ?> bg-opacity-10 text-<?php 
                                                        echo match($request['status']) {
                                                            'pending' => 'warning',
                                                            'approved' => 'success',
                                                            'rejected' => 'danger',
                                                            default => 'secondary'
                                                        };
                                                    ?> px-3">
                                                        <?php echo ucfirst($request['status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Profile Form -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-lg-5">
                        <form method="POST" action="profile.php" novalidate>
                            <input type="hidden" name="update_profile" value="1">
                            
                            <!-- Personal Information Section -->
                            <div class="profile-section mb-5">
                                <h5 class="profile-section-title">
                                    <i class="fas fa-user-circle me-2"></i>
                                    Personal Information
                                </h5>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" 
                                                   class="form-control form-control-lg <?php echo isset($errors['first_name']) ? 'is-invalid' : ''; ?>"
                                                   id="first_name" 
                                                   name="first_name" 
                                                   placeholder="First Name"
                                                   value="<?php echo htmlspecialchars($user['first_name']); ?>" 
                                                   required>
                                            <label for="first_name">First Name</label>
                                            <?php if (isset($errors['first_name'])): ?>
                                                <div class="invalid-feedback"><?php echo $errors['first_name'][0]; ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" 
                                                   class="form-control form-control-lg <?php echo isset($errors['last_name']) ? 'is-invalid' : ''; ?>"
                                                   id="last_name" 
                                                   name="last_name" 
                                                   placeholder="Last Name"
                                                   value="<?php echo htmlspecialchars($user['last_name']); ?>" 
                                                   required>
                                            <label for="last_name">Last Name</label>
                                            <?php if (isset($errors['last_name'])): ?>
                                                <div class="invalid-feedback"><?php echo $errors['last_name'][0]; ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Information Section -->
                            <div class="profile-section mb-5">
                                <h5 class="profile-section-title">
                                    <i class="fas fa-address-card me-2"></i>
                                    Contact Information
                                </h5>
                                <div class="form-floating mb-4">
                                    <input type="email" 
                                           class="form-control form-control-lg bg-light" 
                                           id="email" 
                                           placeholder="Email Address"
                                           value="<?php echo htmlspecialchars($user['email']); ?>" 
                                           disabled>
                                    <label for="email">Email Address</label>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Email address cannot be changed
                                    </div>
                                </div>

                                <div class="form-floating mb-4">
                                    <input type="tel" 
                                           class="form-control form-control-lg <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>"
                                           id="phone" 
                                           name="phone" 
                                           placeholder="Phone Number"
                                           value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                                    <label for="phone">Phone Number</label>
                                    <?php if (isset($errors['phone'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['phone'][0]; ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-floating">
                                    <textarea class="form-control form-control-lg <?php echo isset($errors['address']) ? 'is-invalid' : ''; ?>"
                                           id="address" 
                                           name="address" 
                                           placeholder="Address"
                                           style="height: 120px"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                                    <label for="address">Address</label>
                                    <?php if (isset($errors['address'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['address'][0]; ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Security Section -->
                            <div class="profile-section mb-5">
                                <h5 class="profile-section-title">
                                    <i class="fas fa-shield-alt me-2"></i>
                                    Security
                                </h5>
                                <div class="card bg-light border-0">
                                    <div class="card-body p-4">
                                        <p class="text-muted mb-4">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Leave these fields blank if you don't want to change your password
                                        </p>

                                        <div class="form-floating mb-4">
                                            <input type="password" 
                                                   class="form-control form-control-lg <?php echo isset($errors['current_password']) ? 'is-invalid' : ''; ?>"
                                                   id="current_password" 
                                                   name="current_password"
                                                   placeholder="Current Password">
                                            <label for="current_password">Current Password</label>
                                            <?php if (isset($errors['current_password'])): ?>
                                                <div class="invalid-feedback"><?php echo $errors['current_password'][0]; ?></div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="row g-4">
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="password" 
                                                           class="form-control form-control-lg <?php echo isset($errors['new_password']) ? 'is-invalid' : ''; ?>"
                                                           id="new_password" 
                                                           name="new_password"
                                                           placeholder="New Password">
                                                    <label for="new_password">New Password</label>
                                                    <?php if (isset($errors['new_password'])): ?>
                                                        <div class="invalid-feedback"><?php echo $errors['new_password'][0]; ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="password" 
                                                           class="form-control form-control-lg <?php echo isset($errors['confirm_password']) ? 'is-invalid' : ''; ?>"
                                                           id="confirm_password" 
                                                           name="confirm_password"
                                                           placeholder="Confirm New Password">
                                                    <label for="confirm_password">Confirm New Password</label>
                                                    <?php if (isset($errors['confirm_password'])): ?>
                                                        <div class="invalid-feedback"><?php echo $errors['confirm_password'][0]; ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex gap-3">
                                <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                                    <i class="fas fa-save me-2"></i>
                                    Save Changes
                                </button>
                                <a href="index.php" class="btn btn-light btn-lg">
                                    <i class="fas fa-times me-2"></i>
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Profile Page Styles */
.profile-page {
    background-color: #f8f9fa;
    min-height: 100vh;
}

/* Profile Header */
.profile-header {
    padding: 1.5rem;
    background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    border-radius: 1rem;
    color: white;
    margin-bottom: 2rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.profile-avatar {
    position: relative;
    width: 100px;
    height: 100px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
}

.profile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(0, 0, 0, 0.5);
    padding: 0.5rem;
    text-align: center;
    color: white;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    opacity: 0;
}

.profile-avatar:hover .avatar-overlay {
    opacity: 1;
}

.profile-title {
    font-size: 1.75rem;
    font-weight: 600;
}

/* Section Styles */
.profile-section {
    position: relative;
    padding-top: 1rem;
}

.profile-section-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #e9ecef;
}

/* Form Controls */
.form-control-lg {
    padding: 1rem 1.25rem;
    font-size: 1rem;
    border-radius: 0.5rem;
}

.form-control:focus {
    box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.15);
    border-color: #4e73df;
}

.form-floating > label {
    padding: 1rem 1.25rem;
}

.form-floating > .form-control-lg:focus ~ label,
.form-floating > .form-control-lg:not(:placeholder-shown) ~ label {
    transform: scale(0.85) translateY(-0.75rem) translateX(0.15rem);
}

/* Alert Styles */
.alert {
    border: none;
    border-radius: 1rem;
    padding: 1.25rem;
    margin-bottom: 2rem;
}

.alert-success {
    background-color: #d1e7dd;
    color: #0f5132;
}

.alert-danger {
    background-color: #f8d7da;
    color: #842029;
}

.alert-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
}

/* Button Styles */
.btn-lg {
    padding: 1rem 2rem;
    font-size: 1rem;
    border-radius: 0.5rem;
    font-weight: 500;
}

.btn-primary {
    background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    border: none;
    box-shadow: 0 4px 15px rgba(78, 115, 223, 0.2);
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(78, 115, 223, 0.3);
}

.btn-light {
    background: white;
    border: 1px solid #e9ecef;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
}

.btn-light:hover {
    background: #f8f9fa;
}

/* Card Styles */
.card {
    border-radius: 1rem;
    overflow: hidden;
}

.card-body {
    position: relative;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .profile-header {
        padding: 1rem;
        margin-bottom: 1.5rem;
    }

    .profile-avatar {
        width: 80px;
        height: 80px;
    }

    .profile-title {
        font-size: 1.5rem;
    }

    .card-body {
        padding: 1.5rem !important;
    }

    .btn-lg {
        padding: 0.75rem 1.5rem;
    }
}

/* Profile Header Styles */
.profile-header {
    padding: 1.5rem;
    background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    border-radius: 1rem;
    color: white;
    margin-bottom: 2rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.profile-header .email-display {
    color: rgba(255, 255, 255, 0.95) !important;
    font-size: 1.1rem;
    background: rgba(255, 255, 255, 0.1);
    padding: 0.5rem 1rem;
    border-radius: 0.5rem;
    display: inline-flex;
    align-items: center;
    margin-top: 0.5rem;
    backdrop-filter: blur(5px);
}

.profile-header .email-display i {
    color: rgba(255, 255, 255, 0.9);
}
</style>

<?php include 'includes/footer.php'; ?> 