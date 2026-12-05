let currentRole = 'superadmin';
let itemsPerPage = 10; // Default: 10 data per halaman
let currentPage = 1;

// DATA CONTOH (sementara). Nanti diganti data dari backend (window.SAMPAH_ITEMS).
let trashItems = [
    { id: 1, initials: 'RF', name: 'Arif Budiman', nim: '21050122200005', prodi: 'Teknik Kimia', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'dddddddddddd', deletedAt: '4 Des 2026 · 19.41', dateISO: '2026-12-04', timestamp: 1796413260000, checked: false, armedAction: null },
    { id: 2, initials: 'RF', name: 'Reza Fahlevi', nim: '21030122200012', prodi: 'Teknik Mesin', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'salah input data wisuda', deletedAt: '4 Des 2026 · 18.25', dateISO: '2026-12-04', timestamp: 1796408700000, checked: false, armedAction: null },
    { id: 3, initials: 'NA', name: 'Nadia Aulia Putri', nim: '21060121130045', prodi: 'Teknik Elektro', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'data ganda saat impor CSV', deletedAt: '4 Des 2026 · 15.10', dateISO: '2026-12-04', timestamp: 1796397000000, checked: false, armedAction: null },
    { id: 4, initials: 'TI', name: 'Teknik Industri (Kurikulum 2018)', nim: 'PRODI-TI-2018', prodi: 'Departemen Teknik Industri', category: 'Program Studi', deletedBy: 'Dr. Ratna Puspita', reason: 'duplikat kode program studi lama', deletedAt: '4 Des 2026 · 10.41', dateISO: '2026-12-04', timestamp: 1796380860000, checked: false, armedAction: null },
    { id: 5, initials: 'AN', name: 'Andi Saputra', nim: '21020122120011', prodi: 'Teknik Arsitektur', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'duplikat NIM pendaftaran yudisium', deletedAt: '3 Des 2026 · 15.20', dateISO: '2026-12-03', timestamp: 1796311200000, checked: false, armedAction: null },
    { id: 6, initials: 'MI', name: 'Miftahul Jannah', nim: '21050122120018', prodi: 'Teknik Kimia', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'perubahan periode wisuda', deletedAt: '3 Des 2026 · 14.55', dateISO: '2026-12-03', timestamp: 1796309700000, checked: false, armedAction: null },
    { id: 7, initials: 'SU', name: 'Siti Nurhaliza', nim: '21060121130022', prodi: 'Teknik Elektro', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'kesalahan unggah berkas ijazah', deletedAt: '3 Des 2026 · 14.30', dateISO: '2026-12-03', timestamp: 1796308200000, checked: false, armedAction: null },
    { id: 8, initials: 'BA', name: 'Bintang Aulia', nim: '21030122120020', prodi: 'Teknik Mesin', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'data uji coba migrasi sistem', deletedAt: '2 Des 2026 · 16.10', dateISO: '2026-12-02', timestamp: 1796227800000, checked: false, armedAction: null },
    { id: 9, initials: 'DI', name: 'Dimas Pratama', nim: '21050122200027', prodi: 'Teknik Sipil', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'salah klasifikasi program studi', deletedAt: '2 Des 2026 · 13.45', dateISO: '2026-12-02', timestamp: 1796219100000, checked: false, armedAction: null },
    { id: 10, initials: 'KA', name: 'Karina Putri', nim: '21060121130031', prodi: 'Teknik Komputer', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'entri ganda dari admin departemen', deletedAt: '2 Des 2026 · 09.20', dateISO: '2026-12-02', timestamp: 1796203200000, checked: false, armedAction: null },
    // Halaman 2
    { id: 11, initials: 'FA', name: 'Fajar Ramadhan', nim: '21010121120014', prodi: 'Teknik Sipil', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'koreksi nomor seri ijazah', deletedAt: '1 Des 2026 · 16.05', dateISO: '2026-12-01', timestamp: 1796141100000, checked: false, armedAction: null },
    { id: 12, initials: 'TS', name: 'Teknik Sipil (Kurikulum 2016)', nim: 'PRODI-TS-2016', prodi: 'Departemen Teknik Sipil', category: 'Program Studi', deletedBy: 'Dr. Ratna Puspita', reason: 'arsip kurikulum lama tidak aktif', deletedAt: '1 Des 2026 · 14.12', dateISO: '2026-12-01', timestamp: 1796134320000, checked: false, armedAction: null },
    { id: 13, initials: 'RA', name: 'Raka Aditya Pratama', nim: '21070121140088', prodi: 'Teknik Industri', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'kesalahan tahun lulus pada spreadsheet', deletedAt: '30 Nov 2026 · 17.30', dateISO: '2026-11-30', timestamp: 1796059800000, checked: false, armedAction: null },
    { id: 14, initials: 'DE', name: 'Dewi Kartika Sari', nim: '21080121130019', prodi: 'Teknik Lingkungan', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'duplikasi akun alumni', deletedAt: '30 Nov 2026 · 11.15', dateISO: '2026-11-30', timestamp: 1796037300000, checked: false, armedAction: null },
    { id: 15, initials: 'IL', name: 'Ilham Maulana', nim: '21090121120004', prodi: 'Teknik Perkapalan', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'salah input IPK kumulatif', deletedAt: '29 Nov 2026 · 15.40', dateISO: '2026-11-29', timestamp: 1795966800000, checked: false, armedAction: null },
    { id: 16, initials: 'SY', name: 'Syahla Khairunnisa', nim: '21100121130052', prodi: 'Teknik Geologi', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'data belum terverifikasi fakultas', deletedAt: '29 Nov 2026 · 09.50', dateISO: '2026-11-29', timestamp: 1795945800000, checked: false, armedAction: null },
    { id: 17, initials: 'BI', name: 'Bima Sakti Nugroho', nim: '21110121140061', prodi: 'Teknik Geodesi', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'kesalahan impor batch Oktober', deletedAt: '28 Nov 2026 · 14.00', dateISO: '2026-11-28', timestamp: 1795874400000, checked: false, armedAction: null },
    { id: 18, initials: 'TK', name: 'Teknik Komputer (Kurikulum 2017)', nim: 'PRODI-TK-2017', prodi: 'Departemen Teknik Komputer', category: 'Program Studi', deletedBy: 'Dr. Ratna Puspita', reason: 'kode prodi tergantikan kode baru', deletedAt: '28 Nov 2026 · 10.22', dateISO: '2026-11-28', timestamp: 1795861320000, checked: false, armedAction: null },
    { id: 19, initials: 'AL', name: 'Alvin Wijaya', nim: '21120121130077', prodi: 'Teknik Komputer', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'perbaikan penulisan nama gelar', deletedAt: '27 Nov 2026 · 16.45', dateISO: '2026-11-27', timestamp: 1795797900000, checked: false, armedAction: null },
    { id: 20, initials: 'PU', name: 'Putri Ayu Lestari', nim: '21040121120033', prodi: 'Perencanaan Wilayah dan Kota', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'duplikat entri manual', deletedAt: '27 Nov 2026 · 08.30', dateISO: '2026-11-27', timestamp: 1795768200000, checked: false, armedAction: null },
    // Halaman 3
    { id: 21, initials: 'HE', name: 'Hendra Gunawan', nim: '21030120120091', prodi: 'Teknik Mesin', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'penyesuaian data tracer study', deletedAt: '26 Nov 2026 · 13.15', dateISO: '2026-11-26', timestamp: 1795698900000, checked: false, armedAction: null },
    { id: 22, initials: 'ME', name: 'Melati Kusumawardhani', nim: '21020120130040', prodi: 'Teknik Arsitektur', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'salah unggah foto profil alumni', deletedAt: '25 Nov 2026 · 11.10', dateISO: '2026-11-25', timestamp: 1795605000000, checked: false, armedAction: null },
    { id: 23, initials: 'TE', name: 'Teknik Elektro (Konsentrasi Lama)', nim: 'PRODI-TE-OLD', prodi: 'Departemen Teknik Elektro', category: 'Program Studi', deletedBy: 'Dr. Ratna Puspita', reason: 'pembersihan data master program studi', deletedAt: '24 Nov 2026 · 15.00', dateISO: '2026-11-24', timestamp: 1795532400000, checked: false, armedAction: null },
    { id: 24, initials: 'YI', name: 'Yusuf Ibrahim', nim: '21050120140015', prodi: 'Teknik Kimia', category: 'Alumni', deletedBy: 'Dr. Ratna Puspita', reason: 'data percobaan pelatihan admin', deletedAt: '23 Nov 2026 · 09.05', dateISO: '2026-11-23', timestamp: 1795424700000, checked: false, armedAction: null }
];

let selectedType = 'Semua';
let dateSortMode = 'newest'; // 'newest' | 'oldest' | 'specific'
let specificDateFilter = '';

const trashListContainer = document.getElementById('trashListContainer');
const paginationBar = document.getElementById('paginationBar');
const paginationInfoText = document.getElementById('paginationInfoText');
const paginationControls = document.getElementById('paginationControls');
const emptyTrashState = document.getElementById('emptyTrashState');
const searchTrashInput = document.getElementById('searchTrashInput');
const restoreAllBtn = document.getElementById('restoreAllBtn');
const emptyTrashBtn = document.getElementById('emptyTrashBtn');
const emptyTrashIcon = document.getElementById('emptyTrashIcon');
const adminUnivNoticeBanner = document.getElementById('adminUnivNoticeBanner');

// Role Switcher Elements
const switchRoleCardBtn = document.getElementById('switchRoleCardBtn');
const roleTogglePill = document.getElementById('roleTogglePill');
const roleToggleLabel = document.getElementById('roleToggleLabel');
const roleDot = document.getElementById('roleDot');
const sidebarAvatar = document.getElementById('sidebarAvatar');
const sidebarAdminName = document.getElementById('sidebarAdminName');
const sidebarAdminRole = document.getElementById('sidebarAdminRole');
const topHeaderAvatar = document.getElementById('topHeaderAvatar');

// Date Dropdown Elements
const customDateDropdown = document.getElementById('customDateDropdown');
const dateDropdownTriggerBtn = document.getElementById('dateDropdownTriggerBtn');
const dateDropdownSelectedLabel = document.getElementById('dateDropdownSelectedLabel');
const dateDropdownChevron = document.getElementById('dateDropdownChevron');
const dateDropdownMenuList = document.getElementById('dateDropdownMenuList');
const dateDropdownOptions = document.querySelectorAll('.date-dropdown-option');
const openCustomDatePickerBtn = document.getElementById('openCustomDatePickerBtn');
const customDateCheckIcon = document.getElementById('customDateCheckIcon');
const customDateInputPanel = document.getElementById('customDateInputPanel');
const specificDateInput = document.getElementById('specificDateInput');
const applySpecificDateBtn = document.getElementById('applySpecificDateBtn');
const resetSpecificDateBtn = document.getElementById('resetSpecificDateBtn');

// Type Dropdown Elements
const customTypeDropdown = document.getElementById('customTypeDropdown');
const dropdownTriggerBtn = document.getElementById('dropdownTriggerBtn');
const dropdownSelectedLabel = document.getElementById('dropdownSelectedLabel');
const dropdownChevron = document.getElementById('dropdownChevron');
const dropdownMenuList = document.getElementById('dropdownMenuList');
const dropdownOptions = document.querySelectorAll('.dropdown-option');

// Per-Page Dropdown Elements (Kanan Paling Bawah)
const perPageDropdownWrapper = document.getElementById('perPageDropdownWrapper');
const perPageTriggerBtn = document.getElementById('perPageTriggerBtn');
const perPageSelectedLabel = document.getElementById('perPageSelectedLabel');
const perPageChevron = document.getElementById('perPageChevron');
const perPageMenuList = document.getElementById('perPageMenuList');
const perPageOptions = document.querySelectorAll('.per-page-option');

// SVG Reusable: Ikon Tong Sampah Solid Custom
function getCustomTrashSvg(className) {
    return `<svg class="${className}" viewBox="0 0 24 24" fill="currentColor">
        <path d="M9.2 3.5H14.8L16.3 5.5H20.5V8H3.5V5.5H7.7L9.2 3.5ZM5.5 9.5H18.5V19C18.5 20.38 17.38 21.5 16 21.5H8C6.62 21.5 5.5 20.38 5.5 19V9.5ZM8.8 12.2V18.5H10.7V12.2H8.8ZM13.3 12.2V18.5H15.2V12.2H13.3Z"/>
    </svg>`;
}

function toggleTypeDropdown(forceState) {
    const isOpen = forceState !== undefined ? forceState : dropdownMenuList.classList.contains('hidden');
    if (isOpen) {
        toggleDateDropdown(false);
        togglePerPageDropdown(false);
        dropdownMenuList.classList.remove('hidden');
        dropdownChevron.classList.add('rotate-180');
        dropdownTriggerBtn.classList.add('is-open');
        dropdownTriggerBtn.setAttribute('aria-expanded', 'true');
    } else {
        dropdownMenuList.classList.add('hidden');
        dropdownChevron.classList.remove('rotate-180');
        dropdownTriggerBtn.classList.remove('is-open');
        dropdownTriggerBtn.setAttribute('aria-expanded', 'false');
    }
}

function toggleDateDropdown(forceState) {
    const isOpen = forceState !== undefined ? forceState : dateDropdownMenuList.classList.contains('hidden');
    if (isOpen) {
        toggleTypeDropdown(false);
        togglePerPageDropdown(false);
        dateDropdownMenuList.classList.remove('hidden');
        dateDropdownChevron.classList.add('rotate-180');
        dateDropdownTriggerBtn.classList.add('is-open');
        dateDropdownTriggerBtn.setAttribute('aria-expanded', 'true');
    } else {
        dateDropdownMenuList.classList.add('hidden');
        dateDropdownChevron.classList.remove('rotate-180');
        dateDropdownTriggerBtn.classList.remove('is-open');
        dateDropdownTriggerBtn.setAttribute('aria-expanded', 'false');
    }
}

function togglePerPageDropdown(forceState) {
    const isOpen = forceState !== undefined ? forceState : perPageMenuList.classList.contains('hidden');
    if (isOpen) {
        toggleTypeDropdown(false);
        toggleDateDropdown(false);
        perPageMenuList.classList.remove('hidden');
        perPageChevron.classList.add('rotate-180');
        perPageTriggerBtn.classList.add('border-[#0B2852]');
        perPageTriggerBtn.setAttribute('aria-expanded', 'true');
    } else {
        perPageMenuList.classList.add('hidden');
        perPageChevron.classList.remove('rotate-180');
        perPageTriggerBtn.classList.remove('border-[#0B2852]');
        perPageTriggerBtn.setAttribute('aria-expanded', 'false');
    }
}

dropdownTriggerBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    toggleTypeDropdown();
});

dateDropdownTriggerBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    toggleDateDropdown();
});

perPageTriggerBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    togglePerPageDropdown();
});

// Pilihan Jumlah Data per Halaman (Kanan Paling Bawah)
perPageOptions.forEach(option => {
    option.addEventListener('click', () => {
        itemsPerPage = parseInt(option.getAttribute('data-per-page'), 10);
        perPageSelectedLabel.textContent = option.querySelector('span').textContent;

        perPageOptions.forEach(opt => {
            const isSelected = opt === option;
            const checkIcon = opt.querySelector('.per-page-check');
            if (isSelected) {
                opt.classList.add('bg-[#EDF4FC]', 'text-[#0B2852]', 'font-semibold');
                opt.classList.remove('font-medium', 'hover:bg-slate-100');
                checkIcon.classList.remove('hidden');
            } else {
                opt.classList.remove('bg-[#EDF4FC]', 'text-[#0B2852]', 'font-semibold');
                opt.classList.add('font-medium', 'hover:bg-slate-100');
                checkIcon.classList.add('hidden');
            }
        });

        currentPage = 1;
        togglePerPageDropdown(false);
        renderTrashList();
    });
});

// Opsi Tanggal Terbaru / Terlama
dateDropdownOptions.forEach(option => {
    option.addEventListener('click', () => {
        dateSortMode = option.getAttribute('data-date-mode');
        specificDateFilter = '';
        specificDateInput.value = '';
        dateDropdownSelectedLabel.textContent = option.querySelector('span').textContent;

        dateDropdownOptions.forEach(opt => {
            const isSelected = opt === option;
            const checkIcon = opt.querySelector('.date-check-icon');
            if (isSelected) {
                opt.classList.add('bg-[#EDF4FC]', 'text-[#0B2852]', 'font-semibold');
                opt.classList.remove('font-medium', 'hover:bg-slate-100');
                checkIcon.classList.remove('hidden');
            } else {
                opt.classList.remove('bg-[#EDF4FC]', 'text-[#0B2852]', 'font-semibold');
                opt.classList.add('font-medium', 'hover:bg-slate-100');
                checkIcon.classList.add('hidden');
            }
        });

        openCustomDatePickerBtn.classList.remove('bg-[#EDF4FC]', 'font-semibold');
        openCustomDatePickerBtn.classList.add('font-medium', 'hover:bg-slate-100');
        customDateCheckIcon.classList.add('hidden');
        customDateInputPanel.classList.add('hidden');

        currentPage = 1;
        toggleDateDropdown(false);
        renderTrashList();
    });
});

// Toggle Panel Filter Tanggal Spesifik
openCustomDatePickerBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    customDateInputPanel.classList.toggle('hidden');
});

function formatIndoDateShort(isoStr) {
    if (!isoStr) return 'Filter Tanggal';
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const parts = isoStr.split('-');
    if (parts.length !== 3) return isoStr;
    const day = parseInt(parts[2], 10);
    const month = months[parseInt(parts[1], 10) - 1] || '';
    const year = parts[0];
    return `${day} ${month} ${year}`;
}

applySpecificDateBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    if (!specificDateInput.value) return;
    dateSortMode = 'specific';
    specificDateFilter = specificDateInput.value;
    dateDropdownSelectedLabel.textContent = formatIndoDateShort(specificDateFilter);

    dateDropdownOptions.forEach(opt => {
        opt.classList.remove('bg-[#EDF4FC]', 'font-semibold');
        opt.classList.add('font-medium', 'hover:bg-slate-100');
        opt.querySelector('.date-check-icon').classList.add('hidden');
    });

    openCustomDatePickerBtn.classList.add('bg-[#EDF4FC]', 'font-semibold');
    openCustomDatePickerBtn.classList.remove('font-medium', 'hover:bg-slate-100');
    customDateCheckIcon.classList.remove('hidden');

    currentPage = 1;
    toggleDateDropdown(false);
    renderTrashList();
});

resetSpecificDateBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    specificDateInput.value = '';
    specificDateFilter = '';
    dateSortMode = 'newest';
    dateDropdownSelectedLabel.textContent = 'Tanggal Terbaru';

    dateDropdownOptions.forEach(opt => {
        const isNewest = opt.getAttribute('data-date-mode') === 'newest';
        opt.classList.toggle('bg-[#EDF4FC]', isNewest);
        opt.classList.toggle('font-semibold', isNewest);
        opt.classList.toggle('font-medium', !isNewest);
        opt.querySelector('.date-check-icon').classList.toggle('hidden', !isNewest);
    });

    openCustomDatePickerBtn.classList.remove('bg-[#EDF4FC]', 'font-semibold');
    openCustomDatePickerBtn.classList.add('font-medium', 'hover:bg-slate-100');
    customDateCheckIcon.classList.add('hidden');
    customDateInputPanel.classList.add('hidden');

    currentPage = 1;
    toggleDateDropdown(false);
    renderTrashList();
});

dropdownOptions.forEach(option => {
    option.addEventListener('click', () => {
        selectedType = option.getAttribute('data-value');
        dropdownSelectedLabel.textContent = option.querySelector('span').textContent;

        dropdownOptions.forEach(opt => {
            const isSelected = opt === option;
            const checkIcon = opt.querySelector('.check-icon');
            if (isSelected) {
                opt.classList.add('bg-[#EDF4FC]', 'text-[#0B2852]', 'font-semibold');
                opt.classList.remove('font-medium', 'hover:bg-slate-100');
                checkIcon.classList.remove('hidden');
            } else {
                opt.classList.remove('bg-[#EDF4FC]', 'text-[#0B2852]', 'font-semibold');
                opt.classList.add('font-medium', 'hover:bg-slate-100');
                checkIcon.classList.add('hidden');
            }
        });

        currentPage = 1;
        toggleTypeDropdown(false);
        renderTrashList();
    });
});

document.addEventListener('click', (e) => {
    if (!customTypeDropdown.contains(e.target)) {
        toggleTypeDropdown(false);
    }
    if (!customDateDropdown.contains(e.target)) {
        toggleDateDropdown(false);
    }
    if (!perPageDropdownWrapper.contains(e.target)) {
        togglePerPageDropdown(false);
    }
    if (!e.target.closest('.action-two-step-btn')) {
        let hasArmed = false;
        trashItems.forEach(item => {
            if (item.armedAction !== null) {
                item.armedAction = null;
                hasArmed = true;
            }
        });
        if (hasArmed) renderTrashList();
    }
});

function applyRoleUI() {
    const isSuperAdmin = currentRole === 'superadmin';

    if (isSuperAdmin) {
        if (sidebarAvatar) sidebarAvatar.textContent = 'DP';
        if (topHeaderAvatar) topHeaderAvatar.textContent = 'Dp';
        if (sidebarAdminName) sidebarAdminName.textContent = 'Dr. Ratna Puspita';
        if (sidebarAdminRole) sidebarAdminRole.textContent = 'Super Admin';
        roleToggleLabel.textContent = 'Mode: Super Admin';
        roleDot.className = 'w-2 h-2 rounded-full bg-[#0B2852]';

        adminUnivNoticeBanner.classList.add('hidden');

        emptyTrashBtn.disabled = false;
        emptyTrashBtn.className = 'btn-kosongkan-sampah px-5 py-2.5 text-[12px] font-semibold flex items-center gap-2.5 cursor-pointer';
        emptyTrashIcon.setAttribute('class', 'w-4 h-4 text-[#E6BE4F] shrink-0');
    } else {
        if (sidebarAvatar) sidebarAvatar.textContent = 'RK';
        if (topHeaderAvatar) topHeaderAvatar.textContent = 'RK';
        if (sidebarAdminName) sidebarAdminName.textContent = 'Rina Kusuma';
        if (sidebarAdminRole) sidebarAdminRole.textContent = 'Admin Universitas';
        roleToggleLabel.textContent = 'Mode: Admin Universitas';
        roleDot.className = 'w-2 h-2 rounded-full bg-[#E6BE4F]';

        adminUnivNoticeBanner.classList.remove('hidden');

        emptyTrashBtn.disabled = true;
        emptyTrashBtn.className = 'btn-kosongkan-disabled px-5 py-2.5 text-[12px] font-semibold flex items-center gap-2.5';
        emptyTrashIcon.setAttribute('class', 'w-4 h-4 text-[#E6BE4F]/75 shrink-0');
    }

    trashItems.forEach(item => item.armedAction = null);
    renderTrashList();
}

function toggleRole() {
    currentRole = currentRole === 'superadmin' ? 'admin_universitas' : 'superadmin';
    applyRoleUI();
}

if (switchRoleCardBtn) switchRoleCardBtn.addEventListener('click', toggleRole);
roleTogglePill.addEventListener('click', toggleRole);

function getFilteredAndSortedItems() {
    const keyword = searchTrashInput.value.trim().toLowerCase();
    let result = trashItems.filter(item => {
        const matchKeyword =
            item.name.toLowerCase().includes(keyword) ||
            item.nim.toLowerCase().includes(keyword) ||
            item.prodi.toLowerCase().includes(keyword) ||
            item.reason.toLowerCase().includes(keyword) ||
            item.deletedBy.toLowerCase().includes(keyword);
        const matchType = selectedType === 'Semua' || item.category === selectedType;
        const matchDate = dateSortMode !== 'specific' || !specificDateFilter || item.dateISO === specificDateFilter;
        return matchKeyword && matchType && matchDate;
    });

    result.sort((a, b) => {
        if (dateSortMode === 'oldest') {
            return a.timestamp - b.timestamp;
        }
        return b.timestamp - a.timestamp;
    });

    return result;
}

function goToPage(page) {
    currentPage = page;
    trashItems.forEach(item => item.armedAction = null);
    renderTrashList();
}

function renderPagination(totalItems, totalPages, startIndex, endIndex) {
    if (totalItems === 0) {
        paginationBar.classList.add('hidden');
        return;
    }

    paginationBar.classList.remove('hidden');
    paginationInfoText.textContent = `Menampilkan ${startIndex + 1}–${endIndex} dari ${totalItems} data`;

    let buttonsHtml = `
        <button type="button" ${currentPage === 1 ? 'disabled' : `onclick="goToPage(${currentPage - 1})"`} class="w-8 h-8 rounded-full border border-[#E8EDF3] bg-white text-[#0B2852] flex items-center justify-center text-xs transition ${currentPage === 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-50 cursor-pointer'}" aria-label="Halaman sebelumnya">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>
    `;

    for (let p = 1; p <= totalPages; p++) {
        if (p === currentPage) {
            buttonsHtml += `
                <button type="button" onclick="goToPage(${p})" class="w-8 h-8 rounded-full bg-[#0B2852] text-white text-[11.5px] font-bold shadow-xs flex items-center justify-center cursor-pointer">
                    ${p}
                </button>
            `;
        } else {
            buttonsHtml += `
                <button type="button" onclick="goToPage(${p})" class="w-8 h-8 rounded-full text-[#0B2852] hover:bg-[#F1F5F9] text-[11.5px] font-medium flex items-center justify-center transition cursor-pointer">
                    ${p}
                </button>
            `;
        }
    }

    buttonsHtml += `
        <button type="button" ${currentPage === totalPages ? 'disabled' : `onclick="goToPage(${currentPage + 1})"`} class="w-8 h-8 rounded-full border border-[#E8EDF3] bg-white text-[#0B2852] flex items-center justify-center text-xs transition ${currentPage === totalPages ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-50 cursor-pointer'}" aria-label="Halaman berikutnya">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>
    `;

    paginationControls.innerHTML = buttonsHtml;
}

function renderTrashList() {
    const filtered = getFilteredAndSortedItems();
    const isSuperAdmin = currentRole === 'superadmin';
    const anyChecked = trashItems.some(item => item.checked);

    if (filtered.length === 0) {
        trashListContainer.innerHTML = '';
        trashListContainer.classList.add('hidden');
        paginationBar.classList.add('hidden');
        emptyTrashState.classList.remove('hidden');
        return;
    }

    const totalItems = filtered.length;
    const totalPages = Math.max(1, Math.ceil(totalItems / itemsPerPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
    const paginatedItems = filtered.slice(startIndex, endIndex);

    emptyTrashState.classList.add('hidden');
    trashListContainer.classList.remove('hidden');

    const rowsHtml = paginatedItems.map(item => {
        const isRestoreArmed = !anyChecked && item.armedAction === 'restore';
        const isPermanentArmed = !anyChecked && item.armedAction === 'permanent';
        const disabledAttr = anyChecked ? 'disabled' : '';

        const trashIconColor = anyChecked ? 'text-[#B8B8B8]' : (isPermanentArmed ? 'text-[#E6BE4F]' : 'text-[#7E0000]');
        const permanentBtnHtml = isSuperAdmin ? `
            <button type="button" ${disabledAttr} onclick="handleTwoStepAction(event, ${item.id}, 'permanent')" class="action-two-step-btn btn-row-permanent ${isPermanentArmed ? 'is-armed' : ''} px-3.5 py-1.5 text-[10.5px] font-semibold flex items-center gap-1.5 ${anyChecked ? '' : 'cursor-pointer'}">
                ${getCustomTrashSvg(`w-3.5 h-3.5 ${trashIconColor} shrink-0`)}
                <span>${isPermanentArmed ? 'Konfirmasi Permanen' : 'Permanen'}</span>
            </button>
        ` : '';

        return `
        <div class="trash-row ${item.checked ? 'bg-[#F8FBFF]' : 'hover:bg-[#FAFCFF]'} px-6 py-4 flex flex-wrap items-center justify-between gap-4">
            <!-- Kiri: Checkbox + Avatar + Info -->
            <div class="flex items-start gap-4">
                <div class="pt-2.5">
                    <input type="checkbox" ${item.checked ? 'checked' : ''} onchange="toggleCheck(${item.id})" class="custom-checkbox" aria-label="Pilih ${item.name}">
                </div>

                <!-- Avatar Lingkaran -->
                <div class="w-10 h-10 rounded-full bg-[#EEF2F7] text-[#0B2852] font-bold text-[11.5px] flex items-center justify-center shrink-0 mt-0.5">
                    ${item.initials}
                </div>

                <!-- Detail Data -->
                <div class="space-y-0.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[12.5px] font-bold text-[#0B2852]">
                            ${item.name} (${item.nim})
                        </span>
                        <span class="bg-[#F1F5F9] text-[#64748B] text-[9.5px] font-semibold px-2.5 py-0.5 rounded-md">
                            ${item.category}
                        </span>
                    </div>
                    <div class="text-[10.5px] text-[#989898] leading-snug">
                        dihapus oleh ${item.deletedBy}
                    </div>
                    <div class="text-[10.5px] italic text-[#989898] leading-snug">
                        Alasan: ${item.reason}
                    </div>
                    <div class="text-[10px] text-[#989898] pt-1">
                        ${item.deletedAt}
                    </div>
                </div>
            </div>

            <!-- Kanan: Tombol Aksi -->
            <div class="flex items-center gap-2.5 ml-auto">
                <button type="button" ${disabledAttr} onclick="handleTwoStepAction(event, ${item.id}, 'restore')" class="action-two-step-btn btn-row-restore ${isRestoreArmed ? 'is-armed' : ''} px-3.5 py-1.5 text-[10.5px] font-semibold flex items-center gap-1.5 ${anyChecked ? '' : 'cursor-pointer'}">
                    <svg class="w-3.5 h-3.5 ${anyChecked ? 'text-[#989898]' : 'text-[#0B2852]'} shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 14L4 9l5-5"/>
                        <path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11"/>
                    </svg>
                    <span>${isRestoreArmed ? 'Konfirmasi Pulihkan' : 'Pulihkan'}</span>
                </button>
                ${permanentBtnHtml}
            </div>
        </div>
        `;
    }).join('');

    const selectedCount = trashItems.filter(i => i.checked).length;
    let footerHtml = '';
    if (selectedCount > 0) {
        const bulkPermanentHtml = isSuperAdmin ? `
            <button type="button" onclick="executeBulkDelete()" class="btn-bulk-permanent px-3.5 py-1.5 text-[11px] font-semibold flex items-center gap-1.5 cursor-pointer">
                ${getCustomTrashSvg('w-3.5 h-3.5 text-[#E6BE4F] shrink-0')}
                <span>Hapus permanen terpilih</span>
            </button>
        ` : '';

        footerHtml = `
        <div class="box-selection-footer px-6 py-3 flex flex-wrap items-center justify-between gap-4">
            <span class="text-[11px] font-medium text-[#64748B]">
                ${selectedCount} data dipilih
            </span>
            <div class="flex items-center gap-3">
                <button type="button" onclick="clearSelection()" class="text-[11px] font-semibold text-[#0B2852] hover:underline px-2 py-1 cursor-pointer">
                    Batal
                </button>
                <button type="button" onclick="executeBulkRestore()" class="px-3.5 py-1.5 rounded-lg bg-[#0B2852] text-white text-[11px] font-semibold flex items-center gap-1.5 hover:bg-[#16477F] transition cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-[#E6BE4F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 14L4 9l5-5"/>
                        <path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11"/>
                    </svg>
                    <span>Pulihkan terpilih</span>
                </button>
                ${bulkPermanentHtml}
            </div>
        </div>
        `;
    }

    trashListContainer.innerHTML = rowsHtml + footerHtml;
    renderPagination(totalItems, totalPages, startIndex, endIndex);
}

function handleTwoStepAction(event, id, actionType) {
    event.stopPropagation();
    if (trashItems.some(item => item.checked)) return;
    if (actionType === 'permanent' && currentRole !== 'superadmin') return;

    const target = trashItems.find(i => i.id === id);
    if (!target) return;

    if (target.armedAction === actionType) {
        trashItems = trashItems.filter(i => i.id !== id);
    } else {
        trashItems.forEach(i => i.armedAction = null);
        target.armedAction = actionType;
    }
    renderTrashList();
}

function toggleCheck(id) {
    const target = trashItems.find(i => i.id === id);
    if (target) {
        target.checked = !target.checked;
        trashItems.forEach(i => i.armedAction = null);
        renderTrashList();
    }
}

function clearSelection() {
    trashItems.forEach(item => {
        item.checked = false;
        item.armedAction = null;
    });
    renderTrashList();
}

function executeBulkRestore() {
    trashItems = trashItems.filter(item => !item.checked);
    renderTrashList();
}

function executeBulkDelete() {
    if (currentRole !== 'superadmin') return;
    trashItems = trashItems.filter(item => !item.checked);
    renderTrashList();
}

restoreAllBtn.addEventListener('click', () => {
    trashItems = [];
    currentPage = 1;
    renderTrashList();
});

emptyTrashBtn.addEventListener('click', () => {
    if (currentRole !== 'superadmin') return;
    trashItems = [];
    currentPage = 1;
    renderTrashList();
});

searchTrashInput.addEventListener('input', () => {
    currentPage = 1;
    renderTrashList();
});

applyRoleUI();