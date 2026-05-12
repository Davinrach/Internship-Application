<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'MMO Internship Dashboard' ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.1.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.1.0/uicons-solid-rounded/css/uicons-solid-rounded.css'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.1.0/uicons-bold-rounded/css/uicons-bold-rounded.css'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.1.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.1.0/uicons-regular-straight/css/uicons-regular-straight.css'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.1.0/uicons-solid-straight/css/uicons-solid-straight.css'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.1.0/uicons-bold-straight/css/uicons-bold-straight.css'>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body data-theme="dark">

    <!-- Sidebar Dynamic -->
    <aside class="sidebar">
        <div class="sidebar-header" style="text-align: center; display: flex; justify-content: center; padding: 20px 0;">
            <img src="<?= base_url('mmo.png') ?>" alt="MMO Internship" style="max-width: 40%; height: auto;">
        </div>
        
        <div class="sidebar-menu">
            <div id="dynamic-sidebar-container">
                <div style="padding: 20px; text-align: center; color: var(--text-secondary);"><i class="fi fi-rr-spinner"></i> Memuat Menu...</div>
            </div>
        </div>

        <a href="<?= base_url('mmo-internship/profile') ?>" style="text-decoration: none; color: inherit; display: block;">
            <div class="user-profile" style="transition: background 0.3s; cursor: pointer;">
                <div class="avatar" style="overflow: hidden;">
                    <?php if (session()->get('avatar')): ?>
                        <img src="<?= base_url('uploads/avatars/' . session()->get('avatar')) ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <?= strtoupper(substr(session()->get('full_name') ?? 'U', 0, 2)) ?>
                    <?php endif; ?>
                </div>
                <div>
                    <div style="font-weight: 600; font-size: 0.95rem;"><?= esc(session()->get('full_name') ?? 'Administrator') ?></div>
                    <div style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 4px;">
                        <span style="color: var(--accent-color);">Lihat Profil</span> &bull; 
                        <span onclick="event.preventDefault(); window.location.href='<?= base_url('auth/logout') ?>'" style="color: var(--danger); text-decoration: none;"><i class="fi fi-rr-sign-out-alt"></i> Keluar</span>
                    </div>
                </div>
            </div>
        </a>
    </aside>

    <main class="main-content">
        <!-- Topbar -->
        <header class="topbar">
            <div>
                <div style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 5px;">
                    <i class="fi fi-rr-calendar"></i> <?= date('l, d F Y') ?>
                </div>
                <h2>Selamat datang, <?= esc(session()->get('full_name') ?? 'Admin') ?> 👋</h2>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <?php if (session()->get('role_id') == 3): ?>
                <!-- Notification Bell -->
                <div class="notif-wrapper" style="position: relative;">
                    <button class="btn" id="notif-btn" style="background: transparent; color: var(--text-primary); font-size: 1.2rem; padding: 5px;">
                        <i class="fi fi-rr-bell"></i>
                        <span id="notif-badge" style="position: absolute; top: -2px; right: -2px; background: var(--danger); color: white; font-size: 0.65rem; padding: 2px 5px; border-radius: 50%; display: none; border: 2px solid var(--bg-main);">0</span>
                    </button>
                    
                    <!-- Notification Dropdown -->
                    <div id="notif-dropdown" class="notif-dropdown" style="display: none; position: absolute; right: 0; top: 40px; width: 320px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); z-index: 1001; overflow: hidden;">
                        <div style="padding: 15px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                            <h4 style="margin: 0; font-size: 0.95rem;">Notifikasi</h4>
                            <button id="mark-all-read" style="background: none; border: none; color: var(--accent-color); font-size: 0.75rem; cursor: pointer; font-weight: 600;">Tandai semua dibaca</button>
                        </div>
                        <div id="notif-list" style="max-height: 350px; overflow-y: auto;">
                            <div style="padding: 30px; text-align: center; color: var(--text-secondary); font-size: 0.85rem;">
                                <i class="fi fi-rr-comment-dots" style="font-size: 1.5rem; display: block; margin-bottom: 10px; opacity: 0.5;"></i>
                                Tidak ada notifikasi baru
                            </div>
                        </div>
                        <div style="padding: 10px; text-align: center; border-top: 1px solid var(--border-color);">
                            <a href="<?= base_url('mmo-internship/pengumuman') ?>" style="font-size: 0.8rem; color: var(--text-secondary); text-decoration: none;">Lihat Semua &rarr;</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <button class="btn" id="theme-toggle" style="background: transparent; color: var(--text-primary);"><i class="fi fi-rr-sun"></i></button>
            </div>
        </header>

        <style>
            /* Notification Styles */
            .notif-item {
                padding: 15px;
                border-bottom: 1px solid var(--border-color);
                display: flex;
                gap: 12px;
                cursor: pointer;
                transition: background 0.2s;
                text-decoration: none;
                color: inherit;
            }
            .notif-item:hover { background: rgba(99,102,241,0.05); }
            .notif-item.unread { background: rgba(99,102,241,0.03); border-left: 3px solid var(--accent-color); }
            .bot-avatar {
                width: 35px;
                height: 35px;
                border-radius: 50%;
                background: var(--accent-color);
                color: white;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.1rem;
                flex-shrink: 0;
            }
            .notif-title { font-weight: 600; font-size: 0.85rem; margin-bottom: 3px; display: block; }
            .notif-msg { font-size: 0.8rem; color: var(--text-secondary); line-height: 1.4; display: block; }
            .notif-time { font-size: 0.7rem; color: var(--text-secondary); margin-top: 6px; display: block; opacity: 0.7; }
        </style>

        <!-- Content Area -->
        <div class="content">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <script>
        // Logika Theme Toggle (Dark/Light)
        const themeToggle = document.getElementById('theme-toggle');
        const body = document.body;
        const icon = themeToggle.querySelector('i');

        // Cek preferensi user sebelumnya
        const currentTheme = localStorage.getItem('theme') || 'dark';
        body.setAttribute('data-theme', currentTheme);
        updateIcon(currentTheme);

        themeToggle.addEventListener('click', () => {
            let theme = body.getAttribute('data-theme');
            let newTheme = theme === 'dark' ? 'light' : 'dark';
            
            body.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateIcon(newTheme);
        });

        function updateIcon(theme) {
            if (theme === 'light') {
                icon.className = 'fi fi-rr-moon';
            } else {
                icon.className = 'fi fi-rr-sun';
            }
        }

        // Fetch Sidebar dynamically via AJAX (Sesuai request CSR)
        async function loadSidebar() {
            try {
                const response = await fetch('<?= base_url('mmo-internship/menu/sidebar') ?>');
                const result = await response.json();
                
                if (result.status === 200) {
                    const sidebarContainer = document.getElementById('dynamic-sidebar-container');
                    sidebarContainer.innerHTML = ''; 

                    const currentUrl = window.location.href;

                    result.data.forEach(group => {
                        const groupDiv = document.createElement('div');
                        groupDiv.className = 'menu-group';
                        groupDiv.textContent = group.name;
                        sidebarContainer.appendChild(groupDiv);

                        group.menus.forEach(menu => {
                            const link = document.createElement('a');
                            const menuUrl = '<?= base_url() ?>' + menu.url.replace(/^\//, '');
                            link.href = menuUrl;
                            link.className = 'menu-item';
                            
                            if (currentUrl.includes(menu.url)) {
                                link.classList.add('active');
                            }

                            const icon = document.createElement('i');
                            icon.className = menu.icon || 'fi fi-rr-apps';
                            
                            link.appendChild(icon);
                            link.appendChild(document.createTextNode(' ' + menu.name));
                            
                            sidebarContainer.appendChild(link);
                        });
                        
                        sidebarContainer.appendChild(document.createElement('br'));
                    });
                }
            } catch (error) {
                console.error("Gagal memuat sidebar:", error);
            }
        }
        
        loadSidebar();
        <?php if (session()->get('role_id') == 3): ?>
        // Notification Logic
        const notifBtn = document.getElementById('notif-btn');
        if (notifBtn) {
            const notifDropdown = document.getElementById('notif-dropdown');
            const notifBadge = document.getElementById('notif-badge');
            const notifList = document.getElementById('notif-list');
            const markAllBtn = document.getElementById('mark-all-read');

            // Toggle Dropdown
            notifBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isVisible = notifDropdown.style.display === 'block';
                notifDropdown.style.display = isVisible ? 'none' : 'block';
                if (!isVisible) loadNotifications();
            });

            document.addEventListener('click', () => {
                notifDropdown.style.display = 'none';
            });

            notifDropdown.addEventListener('click', (e) => e.stopPropagation());

            async function updateNotifCount() {
                try {
                    const response = await fetch('<?= base_url('mmo-internship/notifications/unread-count') ?>');
                    const data = await response.json();
                    if (data.count > 0) {
                        notifBadge.textContent = data.count;
                        notifBadge.style.display = 'block';
                    } else {
                        notifBadge.style.display = 'none';
                    }
                } catch (err) { console.error(err); }
            }

            async function loadNotifications() {
                notifList.innerHTML = '<div style="padding: 20px; text-align: center;"><i class="fi fi-rr-spinner"></i></div>';
                try {
                    const response = await fetch('<?= base_url('mmo-internship/notifications/list') ?>');
                    const list = await response.json();
                    
                    if (!list || list.length === 0) {
                        notifList.innerHTML = '<div style="padding: 30px; text-align: center; color: var(--text-secondary); font-size: 0.85rem;"><i class="fi fi-rr-comment-dots" style="font-size: 1.5rem; display: block; margin-bottom: 10px; opacity: 0.5;"></i>Tidak ada notifikasi baru</div>';
                        return;
                    }

                    notifList.innerHTML = '';
                    list.forEach(item => {
                        const div = document.createElement('a');
                        let targetLink = '#';
                        if (item.link) {
                            targetLink = '<?= base_url() ?>' + item.link.replace(/^\//, '');
                        }
                        div.href = targetLink;
                        div.className = `notif-item ${item.is_read == 0 ? 'unread' : ''}`;
                        div.innerHTML = `
                            <div class="bot-avatar"><i class="fi fi-rr-robot"></i></div>
                            <div style="flex:1;">
                                <span class="notif-title">${item.title}</span>
                                <span class="notif-msg">${item.message}</span>
                                <span class="notif-time">${new Date(item.created_at).toLocaleString('id-ID')}</span>
                            </div>
                        `;
                        div.onclick = async (e) => {
                            if (item.is_read == 0) {
                                await fetch('<?= base_url('mmo-internship/notifications/mark-read/') ?>' + item.id, { method: 'POST' });
                            }
                        };
                        notifList.appendChild(div);
                    });
                } catch (err) { 
                    console.error("Load Notif Error:", err);
                    notifList.innerHTML = '<div style="padding: 20px; text-align: center; color: var(--danger); font-size: 0.8rem;">Gagal memuat notifikasi</div>';
                }
            }

            markAllBtn.addEventListener('click', async () => {
                await fetch('<?= base_url('mmo-internship/notifications/mark-all-read') ?>', { method: 'POST' });
                updateNotifCount();
                loadNotifications();
            });

            // Initial check and set interval
            updateNotifCount();
            setInterval(updateNotifCount, 30000); // Check every 30s
        }
        <?php endif; ?>
    </script>
</body>
</html>
