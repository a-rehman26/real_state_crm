<?php
session_start();
include('../../config/db.php');
include('./includes/header.php');
include('./includes/sidebar.php'); // ✅ for user sidebar

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ✅ 1. Fetch IDs of wishlisted properties by this user */
$userWishlist = [];
$w = $conn->query("SELECT property_id FROM wishlists WHERE user_id=$user_id");
if ($w && $w->num_rows > 0) {
    while ($row = $w->fetch_assoc()) {
        $userWishlist[] = $row['property_id'];
    }
}

/* ✅ 2. Fetch all properties with owner, category & purpose */
$res = $conn->query("SELECT p.*, c.name AS category, c.purpose, u.name AS owner, u.email AS owner_email 
                     FROM properties p
                     JOIN property_categories c ON p.category_id = c.id
                     JOIN users u ON p.user_id = u.id
                     ORDER BY p.id DESC");
?>

<main class="main-content glass">
    <h2 class="page-title"><i class="fa-solid fa-globe"></i> Show All Properties</h2>

    <div class="property-grid">
        <?php if ($res && $res->num_rows > 0): ?>
            <?php while ($r = $res->fetch_assoc()): ?>
                <?php $isWishlisted = in_array($r['id'], $userWishlist); ?>
                <div class="property-card glass">
                    <div class="property-image">
                        <?php if (!empty($r['image'])): ?>
                            <img src="./uploads/<?= htmlspecialchars($r['image']) ?>" alt="Property">
                        <?php else: ?>
                            <img src="../../assets/no-image.jpg" alt="No Image">
                        <?php endif; ?>

                        <button class="wishlist-btn <?= $isWishlisted ? 'active' : '' ?>"
                            data-id="<?= $r['id'] ?>"
                            title="<?= $isWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist' ?>">
                            <i class="<?= $isWishlisted ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                        </button>
                    </div>

                    <div class="property-info">
                        <h3><?= htmlspecialchars($r['name']) ?></h3>
                        <p><i class="fa-solid fa-tags"></i> <?= htmlspecialchars($r['category']) ?> (<?= ucfirst($r['purpose']) ?>)</p>
                        <p><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($r['address']) ?></p>
                        <p><i class="fa-solid fa-user"></i> Owner: <?= htmlspecialchars($r['owner']) ?></p>
                        <p><strong>Rs <?= number_format($r['price']) ?></strong></p>
                        <button class="contact-btn"
                            data-owner="<?= $r['user_id'] ?>"
                            data-property="<?= $r['id'] ?>">
                            <i class="fa-solid fa-envelope"></i> Contact Owner
                        </button>

                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center;">No Properties Found</p>
        <?php endif; ?>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // ✅ Wishlist toggle with SweetAlert feedback
    document.querySelectorAll('.wishlist-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const propertyId = btn.dataset.id;
            const isActive = btn.classList.contains('active');
            const action = isActive ? 'remove' : 'add';

            try {
                const response = await fetch('wishlist_action.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `property_id=${encodeURIComponent(propertyId)}&action=${encodeURIComponent(action)}`
                });

                const result = await response.json();

                if (result.status === 'added') {
                    btn.classList.add('active');
                    btn.querySelector('i').classList.replace('fa-regular', 'fa-solid');
                    Swal.fire({
                        icon: 'success',
                        title: 'Added to Wishlist',
                        text: 'Property added successfully!',
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else if (result.status === 'removed') {
                    btn.classList.remove('active');
                    btn.querySelector('i').classList.replace('fa-solid', 'fa-regular');
                    Swal.fire({
                        icon: 'info',
                        title: 'Removed from Wishlist',
                        text: 'Property removed successfully!',
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire('Error', result.msg || 'Something went wrong!', 'error');
                }
            } catch (err) {
                console.error(err);
                Swal.fire('Server Error', 'Failed to process request!', 'error');
            }
        });
    });

    $(document).on('click', '.contact-btn', function() {
        let ownerId = $(this).data('owner');
        let propertyId = $(this).data('property');

        Swal.fire({
            title: 'Contact Owner',
            input: 'textarea',
            inputLabel: 'Write your message',
            inputPlaceholder: 'Type your message here...',
            showCancelButton: true,
            confirmButtonText: 'Send Message',
            background: '#0b0f1a',
            color: '#fff',
            preConfirm: (message) => {
                if (!message || message.trim() === '') {
                    Swal.showValidationMessage('Message cannot be empty');
                    return false;
                }

                return $.ajax({
                    url: 'send_message.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        owner_id: ownerId,
                        property_id: propertyId,
                        message: message
                    }
                }).then(response => {
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: '✅ Sent!',
                            text: 'Your message has been sent to the owner.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire('❌ Error', response.msg || 'Failed to send message.', 'error');
                    }
                }).catch(() => {
                    Swal.fire('⚠️ Server Error', 'Could not send message.', 'error');
                });
            }
        });
    });
</script>

<style>
    .property-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
        padding: 20px;
    }

    .property-card {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 0 12px rgba(0, 255, 255, 0.1);
        transition: all 0.3s;
    }

    .property-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 0 20px rgba(0, 255, 255, 0.3);
    }

    .property-image {
        position: relative;
        height: 200px;
    }

    .property-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .wishlist-btn {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(0, 0, 0, 0.6);
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        color: white;
        cursor: pointer;
        transition: background 0.3s;
    }

    .wishlist-btn.active {
        background: var(--neon-pink);
        color: #fff;
        box-shadow: 0 0 10px var(--neon-pink);
    }

    .wishlist-btn i {
        font-size: 18px;
    }

    .property-info {
        padding: 15px;
        color: #eee;
        font-family: 'Poppins', sans-serif;
    }

    .property-info h3 {
        color: var(--neon-blue);
        font-size: 1.2rem;
        margin-bottom: 6px;
    }

    .property-info p {
        margin: 4px 0;
        font-size: 0.9rem;
        color: #ccc;
    }

    .property-info strong {
        color: var(--neon-pink);
    }

    .contact-btn {
        background: var(--neon-blue);
        color: #000;
        border: none;
        padding: 8px 12px;
        border-radius: 8px;
        cursor: pointer;
        margin-top: 8px;
        transition: 0.3s;
        width: 100%;
        font-weight: 600;
    }

    .contact-btn:hover {
        background: var(--neon-pink);
        color: #fff;
    }
</style>