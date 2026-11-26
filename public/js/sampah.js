let trashItems = [
    {
        id: 1,
        initials: 'RF',
        name: 'Reza Fahlevi',
        nim: '21030122200012',
        prodi: 'Teknik Mesin',
        category: 'Alumni',
        deletedBy: 'Dr. Ratna Puspita',
        reason: 'salah input',
        deletedAt: '22 Nov 2026 · 19:10',
        checked: false
    },
    {
        id: 2,
        initials: 'NA',
        name: 'Nadia Aulia Putri',
        nim: '21060121130045',
        prodi: 'Teknik Elektro',
        category: 'Alumni',
        deletedBy: 'Dr. Ratna Puspita',
        reason: 'data ganda saat impor CSV',
        deletedAt: '23 Nov 2026 · 10:25',
        checked: false
    },
    {
        id: 3,
        initials: 'BS',
        name: 'Bagas Saputra',
        nim: '21010120140089',
        prodi: 'Teknik Sipil',
        category: 'Alumni',
        deletedBy: 'Admin Akademik FT',
        reason: 'NIM tidak terdaftar pada yudisium',
        deletedAt: '24 Nov 2026 · 14:42',
        checked: false
    },
    {
        id: 4,
        initials: 'TI',
        name: 'Teknik Industri (Kurikulum Lama 2018)',
        nim: 'PRODI-TI-2018',
        prodi: 'Departemen Teknik Industri',
        category: 'Program Studi',
        deletedBy: 'Dr. Ratna Puspita',
        reason: 'duplikat kode program studi lama',
        deletedAt: '25 Nov 2026 · 08:15',
        checked: false
    },
    {
        id: 5,
        initials: 'CK',
        name: 'Clarissa Kusumawardhani',
        nim: '21050122120031',
        prodi: 'Teknik Kimia',
        category: 'Alumni',
        deletedBy: 'Admin Akademik FT',
        reason: 'salah input tahun kelulusan',
        deletedAt: '25 Nov 2026 · 16:04',
        checked: false
    },
    {
        id: 6,
        initials: 'TK',
        name: 'Teknik Komputer (Kelas Internasional)',
        nim: 'PRODI-TKE-IUP',
        prodi: 'Departemen Teknik Komputer',
        category: 'Program Studi',
        deletedBy: 'Dr. Ratna Puspita',
        reason: 'penggabungan data master prodi',
        deletedAt: '26 Nov 2026 · 09:50',
        checked: false
    }
];

let selectedType = 'Semua';

const trashListContainer = document.getElementById('trashListContainer');
const emptyTrashState = document.getElementById('emptyTrashState');
const searchTrashInput = document.getElementById('searchTrashInput');
const restoreAllBtn = document.getElementById('restoreAllBtn');
const emptyTrashBtn = document.getElementById('emptyTrashBtn');

// Floating Action Bar Elements
const selectionActionBar = document.getElementById('selectionActionBar');
const selectedCountText = document.getElementById('selectedCountText');
const clearSelectionBtn = document.getElementById('clearSelectionBtn');
const bulkRestoreBtn = document.getElementById('bulkRestoreBtn');
const bulkPermanentDeleteBtn = document.getElementById('bulkPermanentDeleteBtn');

// Modal Elements
const confirmDeleteModal = document.getElementById('confirmDeleteModal');
const confirmDeleteMessage = document.getElementById('confirmDeleteMessage');
const cancelModalBtn = document.getElementById('cancelModalBtn');
const confirmModalDeleteBtn = document.getElementById('confirmModalDeleteBtn');

// Custom Dropdown Elements
const customTypeDropdown = document.getElementById('customTypeDropdown');
const dropdownTriggerBtn = document.getElementById('dropdownTriggerBtn');
const dropdownSelectedLabel = document.getElementById('dropdownSelectedLabel');
const dropdownChevron = document.getElementById('dropdownChevron');
const dropdownMenuList = document.getElementById('dropdownMenuList');
const dropdownOptions = document.querySelectorAll('.dropdown-option');

function toggleDropdown(forceState) {
    const isOpen = forceState !== undefined ? forceState : dropdownMenuList.classList.contains('hidden');
    if (isOpen) {
        dropdownMenuList.classList.remove('hidden');
        dropdownChevron.classList.add('rotate-180');
        dropdownTriggerBtn.setAttribute('aria-expanded', 'true');
    } else {
        dropdownMenuList.classList.add('hidden');
        dropdownChevron.classList.remove('rotate-180');
        dropdownTriggerBtn.setAttribute('aria-expanded', 'false');
    }
}

dropdownTriggerBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    toggleDropdown();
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
                opt.classList.remove('text-[#0F172A]', 'font-medium', 'hover:bg-slate-100');
                checkIcon.classList.remove('hidden');
            } else {
                opt.classList.remove('bg-[#EDF4FC]', 'text-[#0B2852]', 'font-semibold');
                opt.classList.add('text-[#0F172A]', 'font-medium', 'hover:bg-slate-100');
                checkIcon.classList.add('hidden');
            }
        });

        toggleDropdown(false);
        renderTrashList();
    });
});

document.addEventListener('click', (e) => {
    if (!customTypeDropdown.contains(e.target)) {
        toggleDropdown(false);
    }
});

function getFilteredItems() {
    const keyword = searchTrashInput.value.trim().toLowerCase();
    return trashItems.filter(item => {
        const matchKeyword =
            item.name.toLowerCase().includes(keyword) ||
            item.nim.toLowerCase().includes(keyword) ||
            item.prodi.toLowerCase().includes(keyword) ||
            item.reason.toLowerCase().includes(keyword) ||
            item.deletedBy.toLowerCase().includes(keyword);
        const matchType = selectedType === 'Semua' || item.category === selectedType;
        return matchKeyword && matchType;
    });
}

function updateSelectionBar(filtered) {
    const selectedItems = trashItems.filter(i => i.checked);
    if (selectedItems.length > 0 && filtered.length > 0) {
        selectionActionBar.classList.remove('hidden');
        selectedCountText.textContent = selectedItems.length;
    } else {
        selectionActionBar.classList.add('hidden');
    }
}

function renderTrashList() {
    const filtered = getFilteredItems();

    if (filtered.length === 0) {
        trashListContainer.innerHTML = '';
        trashListContainer.classList.add('hidden');
        selectionActionBar.classList.add('hidden');
        emptyTrashState.classList.remove('hidden');
        return;
    }

    emptyTrashState.classList.add('hidden');
    trashListContainer.classList.remove('hidden');

    trashListContainer.innerHTML = filtered.map(item => `
        <div onclick="toggleRowSelection(${item.id})" class="trash-row ${item.checked ? 'row-selected' : 'hover:bg-[#F8FBFF]/80'} px-5 py-4 flex items-center justify-between gap-4 select-none">
            <!-- Kiri: Checkbox + Avatar + Info -->
            <div class="flex items-start gap-3.5">
                <div class="pt-2.5" onclick="event.stopPropagation()">
                    <input type="checkbox" ${item.checked ? 'checked' : ''} onchange="toggleRowSelection(${item.id})" class="custom-checkbox" aria-label="Pilih ${item.name}">
                </div>

                <!-- Avatar Lingkaran Abu-abu Kebiruan -->
                <div class="w-9 h-9 rounded-full bg-[#EDF1F7] text-[#0B2852] font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">
                    ${item.initials}
                </div>

                <!-- Detail Data -->
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[12px] font-bold text-[#0B2852]">
                            ${item.name} (${item.nim}) - ${item.prodi}
                        </span>
                        <span class="bg-[#F1F5F9] text-[#64748B] text-[9px] font-semibold px-2 py-0.5 rounded-md">
                            ${item.category}
                        </span>
                    </div>
                    <div class="text-[10px] text-[#989898] mt-1 leading-snug">
                        dihapus oleh ${item.deletedBy}
                    </div>
                    <div class="text-[10px] italic text-[#989898] leading-snug">
                        Alasan: ${item.reason}
                    </div>
                    <div class="text-[9.5px] text-[#989898] mt-1.5">
                        ${item.deletedAt}
                    </div>
                </div>
            </div>
        </div>
    `).join('');

    updateSelectionBar(filtered);
}

function toggleRowSelection(id) {
    const target = trashItems.find(i => i.id === id);
    if (target) {
        target.checked = !target.checked;
        renderTrashList();
    }
}

clearSelectionBtn.addEventListener('click', () => {
    trashItems.forEach(item => item.checked = false);
    renderTrashList();
});

// Aksi Pulihkan dari Pop-up Bar di atas tabel
bulkRestoreBtn.addEventListener('click', () => {
    trashItems = trashItems.filter(item => !item.checked);
    renderTrashList();
});

// Buka Modal Konfirmasi Hapus Permanen saat tombol di Pop-up Bar diklik
bulkPermanentDeleteBtn.addEventListener('click', () => {
    const count = trashItems.filter(item => item.checked).length;
    if (count === 0) return;
    confirmDeleteMessage.textContent = `Anda akan menghapus permanen ${count} data yang dipilih. Tindakan ini tidak dapat dibatalkan.`;
    confirmDeleteModal.classList.remove('hidden');
});

cancelModalBtn.addEventListener('click', () => {
    confirmDeleteModal.classList.add('hidden');
});

confirmDeleteModal.addEventListener('click', (e) => {
    if (e.target === confirmDeleteModal) {
        confirmDeleteModal.classList.add('hidden');
    }
});

confirmModalDeleteBtn.addEventListener('click', () => {
    trashItems = trashItems.filter(item => !item.checked);
    confirmDeleteModal.classList.add('hidden');
    renderTrashList();
});

restoreAllBtn.addEventListener('click', () => {
    trashItems = [];
    renderTrashList();
});

emptyTrashBtn.addEventListener('click', () => {
    trashItems = [];
    renderTrashList();
});

searchTrashInput.addEventListener('input', renderTrashList);

renderTrashList();