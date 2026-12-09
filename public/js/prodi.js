// Data Program Studi Awal
let prodiList = Array.from({ length: 8 }, () => ({
    code: 'PWS',
    name: 'Perencanaan Wilayah dan Kota',
    jenjang: 'S1',
    subCode: 'SIP',
    totalAlumni: 4,
    lulusanTahunIni: 1,
    kelengkapan: '100%',
    kaprodi: 'Dr. Ir. Yulianto, M.T'
}));

const gridContainer = document.getElementById('prodiGrid');

function renderProdiGrid() {
    gridContainer.innerHTML = prodiList.map((item, idx) => `
        <article class="prodi-card p-5 flex flex-col justify-between">
            <!-- Header Card: Badge PWS, Nama Prodi, Action Icons -->
            <div class="flex items-start justify-between gap-2.5">
                <div class="flex items-start gap-3">
                    <div class="pws-badge w-10 h-10 flex items-center justify-center font-bold text-[11px] shrink-0">
                        ${item.code}
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-[12.5px] font-bold text-[#0B2852] leading-snug">
                            ${item.name}
                        </h3>
                        <div class="text-[10px] text-[#989898] font-medium mt-0.5">
                            ${item.jenjang} · ${item.subCode || item.code}
                        </div>
                    </div>
                </div>

                <!-- Edit & Delete Icons -->
                <div class="flex items-center gap-1.5 text-[#989898] shrink-0 pt-0.5">
                    <button type="button" onclick="openEditModal(${idx})" class="p-1 hover:text-[#0B2852] transition cursor-pointer" title="Ubah Program Studi">
                        <svg class="w-3.5 h-3.5 stroke-current" fill="none" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                        </svg>
                    </button>
                    <button type="button" onclick="openDeleteModal(${idx})" class="p-1 hover:text-red-500 transition cursor-pointer" title="Hapus Program Studi">
                        <svg class="w-3.5 h-3.5 stroke-current" fill="none" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Middle Stat Boxes -->
            <div class="grid grid-cols-2 gap-2.5 my-3.5">
                <div class="prodi-stat-box px-3.5 py-2.5">
                    <div class="text-[9px] text-white/85 font-normal">Total alumni</div>
                    <div class="stat-number-grad mt-1">${item.totalAlumni}</div>
                </div>
                <div class="prodi-stat-box px-3.5 py-2.5">
                    <div class="text-[9px] text-white/85 font-normal">Lulusan tahun ini</div>
                    <div class="stat-number-grad mt-1">${item.lulusanTahunIni}</div>
                </div>
            </div>

            <!-- Progress Kelengkapan -->
            <div>
                <div class="flex items-center justify-between text-[9.5px] mb-1.5">
                    <span class="text-[#989898]">Rata-rata kelengkapan</span>
                    <span class="font-bold text-[#0B2852]">${item.kelengkapan}</span>
                </div>
                <div class="w-full h-1.5 bg-[#EDF2F7] rounded-full overflow-hidden">
                    <div class="progress-gold-bar h-full rounded-full" style="width: ${item.kelengkapan};"></div>
                </div>
            </div>

            <!-- Footer Card -->
            <div class="flex items-center justify-between pt-3 mt-3 border-t border-[#F1F5F9] text-[9.5px]">
                <span class="text-[#989898] truncate pr-2">Kaprodi: ${item.kaprodi || '-'}</span>
                <a href="${window.PRODI_URL && window.PRODI_URL.alumni ? window.PRODI_URL.alumni : '#'}" class="font-bold text-[#0B2852] hover:underline shrink-0">Lihat alumni</a>
            </div>
        </article>
    `).join('');
}

renderProdiGrid();

// =========================================================================
// HELPER MODAL
// =========================================================================
function showModal(backdropEl) {
    backdropEl.classList.remove('hidden');
    backdropEl.classList.add('flex');
}

function hideModal(backdropEl) {
    backdropEl.classList.add('hidden');
    backdropEl.classList.remove('flex');
}

// =========================================================================
// POP-UP 1: TAMBAH PROGRAM STUDI
// =========================================================================
const addProdiBackdrop = document.getElementById('addProdiBackdrop');
const openAddModalBtn = document.getElementById('openAddModalBtn');
const closeAddXBtn = document.getElementById('closeAddXBtn');
const cancelAddModalBtn = document.getElementById('cancelAddModalBtn');
const addProdiForm = document.getElementById('addProdiForm');

openAddModalBtn.addEventListener('click', () => {
    addProdiForm.reset();
    showModal(addProdiBackdrop);
});

[closeAddXBtn, cancelAddModalBtn].forEach(btn => {
    btn.addEventListener('click', () => hideModal(addProdiBackdrop));
});

addProdiBackdrop.addEventListener('click', (e) => {
    if (e.target === addProdiBackdrop) hideModal(addProdiBackdrop);
});

addProdiForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const kode = document.getElementById('addKodeProdi').value.trim().toUpperCase();
    const jenjang = document.getElementById('addJenjangProdi').value;
    const nama = document.getElementById('addNamaProdi').value.trim();
    const kaprodi = document.getElementById('addKaprodi').value.trim();

    if (!kode || !nama) return;

    prodiList.unshift({
        code: kode,
        name: nama,
        jenjang: jenjang,
        subCode: kode,
        totalAlumni: 0,
        lulusanTahunIni: 0,
        kelengkapan: '100%',
        kaprodi: kaprodi || 'Dr. Ir. Nama, M.T.'
    });

    renderProdiGrid();
    hideModal(addProdiBackdrop);
});

// =========================================================================
// POP-UP 2: UBAH PROGRAM STUDI
// =========================================================================
const editProdiBackdrop = document.getElementById('editProdiBackdrop');
const closeEditXBtn = document.getElementById('closeEditXBtn');
const cancelEditModalBtn = document.getElementById('cancelEditModalBtn');
const editProdiForm = document.getElementById('editProdiForm');

window.openEditModal = function(index) {
    const item = prodiList[index];
    if (!item) return;

    document.getElementById('editProdiIndex').value = index;
    document.getElementById('editKodeProdi').value = item.code;
    document.getElementById('editJenjangProdi').value = item.jenjang;
    document.getElementById('editNamaProdi').value = item.name;
    document.getElementById('editKaprodi').value = item.kaprodi;

    showModal(editProdiBackdrop);
};

[closeEditXBtn, cancelEditModalBtn].forEach(btn => {
    btn.addEventListener('click', () => hideModal(editProdiBackdrop));
});

editProdiBackdrop.addEventListener('click', (e) => {
    if (e.target === editProdiBackdrop) hideModal(editProdiBackdrop);
});

editProdiForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const idx = parseInt(document.getElementById('editProdiIndex').value, 10);
    const kode = document.getElementById('editKodeProdi').value.trim().toUpperCase();
    const jenjang = document.getElementById('editJenjangProdi').value;
    const nama = document.getElementById('editNamaProdi').value.trim();
    const kaprodi = document.getElementById('editKaprodi').value.trim();

    if (isNaN(idx) || !prodiList[idx]) return;

    prodiList[idx] = {
        ...prodiList[idx],
        code: kode,
        jenjang: jenjang,
        subCode: kode,
        name: nama,
        kaprodi: kaprodi
    };

    renderProdiGrid();
    hideModal(editProdiBackdrop);
});

// =========================================================================
// POP-UP 3: HAPUS PROGRAM STUDI
// =========================================================================
const deleteProdiBackdrop = document.getElementById('deleteProdiBackdrop');
const closeDeleteXBtn = document.getElementById('closeDeleteXBtn');
const cancelDeleteModalBtn = document.getElementById('cancelDeleteModalBtn');
const deleteProdiForm = document.getElementById('deleteProdiForm');

window.openDeleteModal = function(index) {
    const item = prodiList[index];
    if (!item) return;

    document.getElementById('deleteProdiIndex').value = index;
    document.getElementById('deleteProdiSubName').textContent = item.name;
    document.getElementById('deleteReasonInput').value = '';

    showModal(deleteProdiBackdrop);
};

[closeDeleteXBtn, cancelDeleteModalBtn].forEach(btn => {
    btn.addEventListener('click', () => hideModal(deleteProdiBackdrop));
});

deleteProdiBackdrop.addEventListener('click', (e) => {
    if (e.target === deleteProdiBackdrop) hideModal(deleteProdiBackdrop);
});

deleteProdiForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const idx = parseInt(document.getElementById('deleteProdiIndex').value, 10);
    const reason = document.getElementById('deleteReasonInput').value.trim();

    if (!reason) return;

    if (!isNaN(idx) && prodiList[idx]) {
        prodiList.splice(idx, 1);
        renderProdiGrid();
    }
    hideModal(deleteProdiBackdrop);
});