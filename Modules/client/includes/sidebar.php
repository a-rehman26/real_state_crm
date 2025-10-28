<aside class="sidebar glass">
    <ul class="nav-links">
        <li><a href="dashboard.php"><i class="fa-solid fa-gauge-high"></i> Dashboard</a></li>

        <!-- Dropdown for My Properties -->
        <li class="dropdown">
            <a href="#" class="drop-btn"><i class="fa-solid fa-building"></i> My Properties <i class="fa-solid fa-chevron-down"></i></a>
            <ul class="dropdown-content">
                <li><a href="my_properties.php"><i class="fa-solid fa-list"></i> View My Properties</a></li>
                <li><a href="add_property.php"><i class="fa-solid fa-plus"></i> Add New Property</a></li>
            </ul>
        </li>

        <li><a href="show_all_properties.php"><i class="fa-solid fa-globe"></i> Show All Properties</a></li>

        <li><a href="wishlist.php"><i class="fa-solid fa-heart"></i> My Wishlist</a></li>


        <!-- Bookings -->
        <li><a href="my_bookings.php"><i class="fa-solid fa-calendar-days"></i> My Bookings</a></li>

        <!-- Profile -->
        <li><a href="profile.php"><i class="fa-solid fa-user"></i> My Profile</a></li>

        <!-- Logout -->
        <!-- <li><a href="../../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li> -->
    </ul>
</aside>

<style>
    .sidebar {
        width: 250px;
        background: rgba(15, 15, 30, 0.7);
        padding: 20px;
        backdrop-filter: blur(15px);
        border-right: 2px solid var(--neon-blue);
        min-height: 100vh;
    }

    .sidebar .nav-links {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .sidebar .nav-links li {
        margin-bottom: 10px;
    }

    .sidebar .nav-links a {
        color: #ddd;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .sidebar .nav-links a:hover {
        background: rgba(0, 238, 255, 0.1);
        color: var(--neon-blue);
    }

    /* Dropdown styling */
    .sidebar ul li.dropdown {
        position: relative;
    }

    .dropdown-content {
        display: none;
        list-style: none;
        margin-left: 25px;
        padding-left: 10px;
    }

    .dropdown-content li a {
        font-size: 0.9rem;
        display: block;
        color: #ccc;
        padding: 5px 0;
    }

    .dropdown-content li a:hover {
        color: var(--neon-blue);
    }

    .drop-btn.active+.dropdown-content {
        display: block;
    }
</style>

<script>
    document.querySelectorAll('.drop-btn').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();
            btn.classList.toggle('active');
            const dropdown = btn.nextElementSibling;
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        });
    });
</script>