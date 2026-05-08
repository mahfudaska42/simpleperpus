<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar-wrapper">
        <div class="sidebar-heading d-flex align-items-center justify-content-between py-4 px-3 border-bottom">
            <div class="primary-text fs-4 fw-bold text-uppercase">
                <i class="fas fa-book-reader me-2"></i> <span class="sidebar-text">Perpus</span>
            </div>
            <button class="btn btn-sm text-muted" id="sidebar-close-btn">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        <div class="list-group list-group-flush my-3">
            <?php if (session()->get('level') == 'admin'): ?>
                <!-- Admin Sidebar -->
                <a href="<?= base_url('dashboard/admin') ?>"
                    class="list-group-item list-group-item-action bg-transparent second-text">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
                <a href="<?= base_url('members') ?>"
                    class="list-group-item list-group-item-action bg-transparent second-text">
                    <i class="fas fa-users me-2"></i> Data Anggota
                </a>
                <a href="<?= base_url('books') ?>"
                    class="list-group-item list-group-item-action bg-transparent second-text">
                    <i class="fas fa-book me-2"></i> Data Buku
                </a>
                <a href="<?= base_url('borrowings') ?>"
                    class="list-group-item list-group-item-action bg-transparent second-text">
                    <i class="fas fa-clipboard-list me-2"></i> Peminjaman
                </a>
                <a href="<?= base_url('borrowings/returns') ?>"
                    class="list-group-item list-group-item-action bg-transparent second-text">
                    <i class="fas fa-undo me-2"></i> Pengembalian
                </a>
                <a href="<?= base_url('borrowings/bookings') ?>"
                    class="list-group-item list-group-item-action bg-transparent second-text">
                    <i class="fas fa-bookmark me-2"></i> Daftar Booking
                </a>
                <a href="<?= base_url('settings') ?>"
                    class="list-group-item list-group-item-action bg-transparent second-text">
                    <i class="fas fa-cog me-2"></i> Pengaturan
                </a>
            <?php else: ?>
                <!-- Siswa Sidebar -->
                <a href="<?= base_url('dashboard/siswa') ?>"
                    class="list-group-item list-group-item-action bg-transparent second-text">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
                <a href="<?= base_url('findbook') ?>"
                    class="list-group-item list-group-item-action bg-transparent second-text">
                    <i class="fas fa-search me-2"></i> Cari Buku
                </a>
                <a href="<?= base_url('siswa/loans') ?>"
                    class="list-group-item list-group-item-action bg-transparent second-text">
                    <i class="fas fa-book-reader me-2"></i> Peminjaman Saya
                </a>
                <a href="<?= base_url('siswa/history') ?>"
                    class="list-group-item list-group-item-action bg-transparent second-text">
                    <i class="fas fa-history me-2"></i> Riwayat
                </a>
                <a href="<?= base_url('siswa/profile') ?>"
                    class="list-group-item list-group-item-action bg-transparent second-text">
                    <i class="fas fa-user-cog me-2"></i> Profil
                </a>
            <?php endif; ?>

            <a href="<?= base_url('logout') ?>"
                class="list-group-item list-group-item-action bg-transparent text-danger fw-bold mt-3">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </div>
    </div>
    <!-- /#sidebar-wrapper -->

    <!-- Page Content -->
    <div id="page-content-wrapper" class="w-100">
        <nav class="navbar navbar-expand-lg navbar-light bg-transparent py-4 px-4 border-bottom">
            <div class="d-flex align-items-center">
                <h2 class="fs-2 m-0">
                    <?= $this->renderSection('page_title') ?>
                </h2>
            </div>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <span class="nav-link second-text fw-bold">
                            <i class="fas fa-user me-2"></i> <?= session()->get('username') ?>
                        </span>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="container-fluid px-4">
            <?= $this->renderSection('dashboard_content') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    var el = document.getElementById("wrapper");
    var toggleButton = document.getElementById("menu-toggle");
    var closeButton = document.getElementById("sidebar-close-btn");

    function toggleMenu() {
        el.classList.toggle("toggled");
    }

    if (toggleButton) {
        toggleButton.onclick = toggleMenu;
    }
    if (closeButton) {
        closeButton.onclick = toggleMenu;
    }

    // Add active class to current sidebar item
    $(document).ready(function () {
        var current = window.location.href.split('?')[0];
        if (current.endsWith('/')) current = current.slice(0, -1);

        var bestMatch = null;
        var maxLen = -1;

        $('#sidebar-wrapper a').each(function () {
            var $this = $(this);
            var href = $this.attr('href');
            if (href.endsWith('/')) href = href.slice(0, -1);

            if (current === href || current.startsWith(href + '/')) {
                if (href.length > maxLen) {
                    maxLen = href.length;
                    bestMatch = $this;
                }
            }
        });

        if (bestMatch) {
            bestMatch.addClass('active');
        }
    });
</script>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    /* Reset & Base */
    #wrapper {
        overflow-x: hidden;
        background-color: var(--bg-color);
        display: flex;
        width: 100%;
        align-items: stretch;
    }

    /* Sidebar Styling */
    #sidebar-wrapper {
        min-width: 250px;
        max-width: 250px;
        min-height: 100vh;
        background-color: white;
        box-shadow: var(--shadow-md);
        transition: all 0.3s ease;
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        z-index: 1000;
        overflow-y: auto;
        overflow-x: hidden;
        /* Prevent horizontal scroll when shrinking */
    }

    /* Sidebar Content */
    .sidebar-heading {
        padding: 1.5rem 1rem;
        font-size: 1.25rem;
        height: 80px;
        /* Fixed height for header */
        white-space: nowrap;
        /* Prevent text wrap */
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .sidebar-heading .primary-text {
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Page Content Wrapper */
    #page-content-wrapper {
        width: 100%;
        margin-left: 250px;
        transition: all 0.3s ease;
        min-height: 100vh;
        padding-top: 0;
        /* Align top with sidebar */
    }

    /* Toggle Button Visibility */
    #menu-toggle {
        cursor: pointer;
    }

    /* 
       DESKTOP LOGIC (> 768px)
       Default: Sidebar Expanded (250px)
       Toggled: Sidebar Minimized (80px - Icon Only)
    */
    @media (min-width: 768px) {

        /* Minimized State */
        #wrapper.toggled #sidebar-wrapper {
            margin-left: 0;
            /* Keep it visible */
            min-width: 80px;
            max-width: 80px;
        }

        #wrapper.toggled #page-content-wrapper {
            margin-left: 80px;
            /* Adjust content margin */
        }

        /* Hide text in Minimized State */
        #wrapper.toggled .sidebar-heading .sidebar-text,
        #wrapper.toggled .sidebar-heading #sidebar-close-btn {
            display: none !important;
        }

        /* Ensure logo icon is visible and centered */
        #wrapper.toggled .sidebar-heading .primary-text {
            display: block !important;
            margin: 0 auto;
        }

        #wrapper.toggled .sidebar-heading .primary-text i {
            margin-right: 0 !important;
            font-size: 2rem;
            /* Make header icon slightly larger */
        }

        /* Center and style icons in Minimized State */
        #wrapper.toggled .sidebar-heading {
            justify-content: center;
            padding: 1.5rem 0;
        }

        /* Re-purpose sidebar heading as a mini-logo or just empty space? 
           Let's show a mini icon if possible, or just keep it clean.
           For now, let's inject a mini-logo via CSS content or just leave it. 
           Actually, let's make the wrapper toggled show the close button as an icon?
           No, the user requested "menghilangkan teks dan hanya menampilkan icon". 
           The links have icons. The header has "Perpus" text.
        */

        #wrapper.toggled .list-group-item {
            font-size: 0;
            /* Hide text */
            text-align: center;
            padding: 1rem 0;
        }

        #wrapper.toggled .list-group-item i {
            font-size: 1.5rem;
            margin-right: 0 !important;
            /* Remove margin */
            display: block;
            margin: 0 auto;
        }
    }

    /* 
       MOBILE LOGIC (< 768px)
       Default: Sidebar Hidden (-250px)
       Toggled: Sidebar Fully Visible (250px)
       (Mobile doesn't have a "minimized" state, it's either ON or OFF)
    */
    @media (max-width: 767.98px) {
        #sidebar-wrapper {
            margin-left: -250px;
        }

        #page-content-wrapper {
            margin-left: 0;
        }

        #wrapper.toggled #sidebar-wrapper {
            margin-left: 0;
            min-width: 250px;
            /* Ensure full width on mobile */
            max-width: 250px;
        }

        /* Overlay effect for content on mobile when toggled? */
        #wrapper.toggled #page-content-wrapper {
            margin-left: 0;
        }

        /* Ensure text is visible on mobile when toggled */
        #wrapper.toggled .list-group-item {
            font-size: 1rem;
            text-align: left;
            padding: 1rem 1.5rem;
        }

        #wrapper.toggled .list-group-item i {
            font-size: inherit;
            margin-right: 0.5rem !important;
            display: inline-block;
        }

        #wrapper.toggled .sidebar-heading .primary-text,
        #wrapper.toggled .sidebar-heading #sidebar-close-btn {
            display: block !important;
        }

        #wrapper.toggled .sidebar-heading {
            justify-content: space-between;
        }
    }

    /* Sidebar Items Common */
    .list-group-item {
        border: none;
        padding: 1rem 1.5rem;
        font-weight: 500;
        color: var(--text-muted);
        white-space: nowrap;
        /* Prevent text wrapping */
        overflow: hidden;
    }

    .list-group-item:hover {
        background-color: #f3f4f6;
        color: var(--primary-color);
    }

    .list-group-item.active {
        background-color: #eef2ff;
        color: var(--primary-color);
        border-color: transparent;
    }

    .primary-text {
        color: var(--primary-color);
    }
</style>
<?= $this->endSection() ?>