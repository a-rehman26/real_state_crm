<aside class="sidebar glass">
    <ul class="nav-links">
        <li><a href="dashboard.php"><i class="fa-solid fa-gauge-high"></i> Dashboard</a></li>
        <!-- <li><a href="staff.php"><i class="fa-solid fa-users-gear"></i> Manage Staff</a></li> -->
        <li><a href="users_client.php"><i class="fa-solid fa-user-tie"></i> Manage Clients</a></li>

        <!-- Dropdown for Properties -->
        <li class="dropdown">
            <a href="#" class="drop-btn"><i class="fa-solid fa-city"></i> Manage Properties <i class="fa-solid fa-chevron-down"></i></a>
            <ul class="dropdown-content">
                <li><a href="property_categories.php"><i class="fa-solid fa-tags"></i> Property Categories</a></li>
                <li><a href="properties_list.php"><i class="fa-solid fa-building"></i> Listed Properties</a></li>
            </ul>
        </li>
        <li class="<?= basename($_SERVER['PHP_SELF']) == 'chats.php' ? 'active' : '' ?>">
            <a href="chats.php">
                <i class="fa-solid fa-comments"></i> Chats
            </a>
        </li>


        <li><a href="bookings.php"><i class="fa-solid fa-calendar-days"></i> View Bookings</a></li>
        <li><a href="reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a></li>
    </ul>
</aside>

<style>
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