// assets/js/dashboard.js
document.addEventListener('DOMContentLoaded', function () {

    // --- Sidebar Logic ---
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.querySelector('.main-content');
    const header = document.querySelector('.main-header');
    const toggleBtn = document.getElementById('toggleSidebarBtn');

    if (sidebar && mainContent && header && toggleBtn) {
        // Restore sidebar state from localStorage
        const sidebarState = localStorage.getItem('sidebarState');
        if (sidebarState === 'open') {
            sidebar.classList.add('sidebar-visible');
            mainContent.classList.add('content-shifted');
            header.classList.add('header-shifted');
        }

        // Toggle sidebar
        toggleBtn.addEventListener('click', function (event) {
            event.preventDefault();
            sidebar.classList.toggle('sidebar-visible');
            mainContent.classList.toggle('content-shifted');
            header.classList.toggle('header-shifted');

            localStorage.setItem(
                'sidebarState',
                sidebar.classList.contains('sidebar-visible') ? 'open' : 'closed'
            );
        });
    }

    // Highlight active link
    const sidebarLinks = document.querySelectorAll('.sidebar-menu li a');
    const currentPage = window.location.pathname.split("/").pop();
    sidebarLinks.forEach(link => {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });

    // --- Chart.js Logic ---
    if (typeof Chart !== 'undefined') {
        const chartCanvas = document.getElementById('pegawaiChart');
        if (chartCanvas) {
            const data = {
                labels: [
                    'Total Data Pegawai',
                    'Total Data Pegawai Cuti',
                    'Total Data Pegawai Pensiun',
                    'Total Data Jabatan'
                ],
                datasets: [{
                    label: 'Jumlah Pegawai',
                    data: [1000, 30, 40, 50], // Ganti dengan data dari API
                    backgroundColor: ['#6ea8fe', '#66d4e6', '#ffd966', '#57cc99'],
                    borderColor: 'white',
                    borderWidth: 1
                }]
            };

            const config = {
                type: 'bar',
                data: data,
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            };

            new Chart(chartCanvas, config);
        }
    } else {
        console.warn("Chart.js belum dimuat!");
    }

});
