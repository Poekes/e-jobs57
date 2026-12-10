// ==========================================
// DATA: DARI SERVER (MySQL via Controller)
// ==========================================
let partnersData = [];
let jobsData = [];
let galleryData = [];

// ==========================================
// STATE MANAGEMENT
// ==========================================
const jobFilterState = {
    search: '',
    company: 'all',
    education: 'all',
    status: 'all',
    page: 1,
    perPage: 6,
};
let currentGalleryItems = [...galleryData];
let currentLightboxIndex = 0;
let toastTimeout;

function refreshIcons() {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
    }
}

function showToast(message) {
    const toast = document.getElementById('toast');
    const toastMsg = document.getElementById('toast-message');
    if (!toast || !toastMsg) return;

    toastMsg.textContent = message;
    toast.classList.remove('hidden');
    toast.classList.add('flex');
    clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => {
        toast.classList.add('hidden');
        toast.classList.remove('flex');
    }, 3500);
}

// ==========================================
// NAVIGATION & ACTIVE STATE
// ==========================================
function updateActiveNav(activeKey) {
    document.querySelectorAll('.nav-link').forEach((link) => {
        link.classList.remove('active');
        if (link.dataset.nav === activeKey) {
            link.classList.add('active');
        }
    });
    document.querySelectorAll('.mobile-nav-link').forEach((link) => {
        link.classList.remove('bg-slate-100', 'text-brand-blue');
        if (link.dataset.mobileNav === activeKey) {
            link.classList.add('bg-slate-100', 'text-brand-blue');
        }
    });
}

// ==========================================
// RENDER FUNCTIONS
// ==========================================
function renderCompanyBadge(logo, abbr, companyName, sizeClass = 'w-12 h-12') {
    if (logo) {
        return `
            <div class="${sizeClass} rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center p-1.5 shrink-0 overflow-hidden">
                <img src="${logo}" alt="Logo ${companyName}" class="max-h-full max-w-full w-auto object-contain" loading="lazy">
            </div>
        `;
    }
    return `
        <div class="${sizeClass} rounded-lg bg-brand-blueSoft border border-brand-blue/20 text-brand-blue font-heading font-extrabold text-xs flex items-center justify-center shrink-0">
            ${abbr || 'PT'}
        </div>
    `;
}

function renderHomeJobsPreview() {
    const container = document.getElementById('home-jobs-preview');
    if (!container) return;

    const openJobs = jobsData.filter((j) => j.status === 'Dibuka').slice(0, 3);
    container.innerHTML = openJobs
        .map(
            (job) => `
            <a href="/lowongan/${job.slug}" class="bg-white rounded-xl p-4 border border-slate-200 hover:border-brand-blue hover:shadow-sm transition-all flex flex-col justify-between gap-3 group">
                <div class="flex items-center gap-3 min-w-0">
                    ${renderCompanyBadge(job.companyLogo, job.companyAbbr, job.company, 'w-10 h-10')}
                    <div class="min-w-0">
                        <p class="text-brand-blue font-heading font-semibold text-xs truncate">${job.company}</p>
                        <h3 class="font-heading font-bold text-slate-900 group-hover:text-brand-blue transition-colors text-sm sm:text-base leading-snug truncate mt-0.5">
                            ${job.title}
                        </h3>
                    </div>
                </div>
                <div class="flex items-center justify-between gap-2 text-xs text-slate-500 pt-2 border-t border-slate-100">
                    <span class="truncate">${job.location} &bull; ${job.educationLevel}</span>
                    <span class="font-heading font-bold text-brand-red inline-flex items-center gap-1 shrink-0">
                        Detail <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </span>
                </div>
            </a>
        `
        )
        .join('');
    refreshIcons();
}

function renderPartners() {
    const container = document.getElementById('partners-grid');
    if (!container) return;

    container.innerHTML = partnersData
        .map((partner, idx) => {
            const isRedAccent = idx % 2 === 1;
            const boxStyle = isRedAccent
                ? 'bg-brand-redSoft text-brand-red border-brand-red/20'
                : 'bg-brand-blueSoft text-brand-blue border-brand-blue/20';

            const visualHtml = partner.logo
                ? `
                    <div class="w-full h-16 rounded-lg bg-slate-50/80 border border-slate-100 flex items-center justify-center p-2.5 mb-3.5 overflow-hidden">
                        <img src="${partner.logo}" alt="Logo ${partner.name}" class="max-h-11 max-w-full w-auto object-contain" loading="lazy">
                    </div>
                `
                : `
                    <div class="w-full h-16 rounded-lg bg-slate-50/80 border border-slate-100 flex items-center justify-center p-2.5 mb-3.5">
                        <div class="w-11 h-11 rounded-lg border ${boxStyle} font-heading font-extrabold text-sm flex items-center justify-center">
                            ${partner.abbr}
                        </div>
                    </div>
                `;

            return `
                <div class="bg-white rounded-lg p-5 border border-slate-200 hover:border-brand-blue transition-colors flex flex-col items-start">
                    ${visualHtml}
                    <h3 class="font-heading font-bold text-slate-900 text-sm leading-snug">
                        ${partner.name}
                    </h3>
                </div>
            `;
        })
        .join('');
}

function populateCompanyFilter() {
    const select = document.getElementById('job-company-filter');
    if (!select) return;

    partnersData.forEach((partner) => {
        const opt = document.createElement('option');
        opt.value = partner.name;
        opt.textContent = partner.name;
        select.appendChild(opt);
    });
}

function renderJobsPage() {
    const grid = document.getElementById('jobs-grid');
    const emptyState = document.getElementById('jobs-empty');
    const paginationContainer = document.getElementById('jobs-pagination');
    const jobCountEl = document.getElementById('job-count');
    if (!grid || !emptyState || !paginationContainer || !jobCountEl) return;

    const keyword = jobFilterState.search.toLowerCase().trim();
    const filtered = jobsData.filter((job) => {
        const matchSearch =
            job.title.toLowerCase().includes(keyword) ||
            job.company.toLowerCase().includes(keyword) ||
            job.location.toLowerCase().includes(keyword) ||
            job.shortQual.toLowerCase().includes(keyword);
        const matchCompany = jobFilterState.company === 'all' || job.company === jobFilterState.company;
        const matchEdu = jobFilterState.education === 'all' || job.educationLevel === jobFilterState.education;
        const matchStatus = jobFilterState.status === 'all' || job.status === jobFilterState.status;
        return matchSearch && matchCompany && matchEdu && matchStatus;
    });

    jobCountEl.textContent = filtered.length;

    if (filtered.length === 0) {
        grid.innerHTML = '';
        emptyState.classList.remove('hidden');
        paginationContainer.classList.add('hidden');
        return;
    }

    emptyState.classList.add('hidden');
    paginationContainer.classList.remove('hidden');

    const totalPages = Math.ceil(filtered.length / jobFilterState.perPage);
    if (jobFilterState.page > totalPages) jobFilterState.page = totalPages;
    const startIdx = (jobFilterState.page - 1) * jobFilterState.perPage;
    const paginatedJobs = filtered.slice(startIdx, startIdx + jobFilterState.perPage);

    grid.innerHTML = paginatedJobs
        .map((job) => {
            const isOpen = job.status === 'Dibuka';
            const topAccent = isOpen ? 'bg-brand-blue' : 'bg-slate-300';
            const statusPill = isOpen
                ? `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-heading text-xs font-bold shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        Dibuka
                   </span>`
                : `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 border border-slate-200 font-heading text-xs font-semibold shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                        Ditutup
                   </span>`;

            return `
                <article class="bg-white rounded-xl border border-slate-200 hover:border-brand-blue/60 hover:shadow-md transition-all duration-200 overflow-hidden flex flex-col justify-between group">
                    <div>
                        <div class="h-1 w-full ${topAccent}"></div>
                        <div class="p-6 pb-4">
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    ${renderCompanyBadge(job.companyLogo, job.companyAbbr, job.company, 'w-12 h-12')}
                                    <div class="min-w-0">
                                        <p class="font-heading text-brand-blue font-semibold text-sm truncate">
                                            ${job.company}
                                        </p>
                                        <p class="text-xs text-slate-500 mt-0.5">
                                            Batas: <span class="font-semibold ${isOpen ? 'text-brand-red' : 'text-slate-500'}">${job.deadline}</span>
                                        </p>
                                    </div>
                                </div>
                                ${statusPill}
                            </div>

                            <h3 class="font-heading font-bold text-slate-900 group-hover:text-brand-blue transition-colors text-lg leading-snug">
                                <a href="/lowongan/${job.slug}">${job.title}</a>
                            </h3>

                            <div class="mt-3.5 flex flex-wrap gap-2 text-xs font-medium">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-100 text-slate-700">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-brand-blue shrink-0"></i>
                                    ${job.location}
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-brand-blueSoft text-brand-blue font-semibold">
                                    <i data-lucide="graduation-cap" class="w-3.5 h-3.5 shrink-0"></i>
                                    Min. ${job.educationText}
                                </span>
                            </div>

                            <div class="mt-4 rounded-lg bg-slate-50 border border-slate-100 p-3.5">
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-2">
                                    <strong class="text-slate-800">Kualifikasi:</strong> ${job.shortQual}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-slate-50/70 border-t border-slate-100">
                        <a href="/lowongan/${job.slug}" class="w-full py-2.5 px-4 rounded-lg border border-brand-blue text-brand-blue hover:bg-brand-blue hover:text-white font-heading text-xs sm:text-sm font-semibold transition-colors inline-flex items-center justify-center gap-1.5">
                            <span>Lihat Detail Lowongan</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </article>
            `;
        })
        .join('');

    document.getElementById('pagination-info').textContent = `Halaman ${jobFilterState.page} dari ${totalPages} (Total ${filtered.length} lowongan)`;
    const btnContainer = document.getElementById('pagination-buttons');
    let pageBtnsHtml = `
        <button type="button" data-job-page="${jobFilterState.page - 1}" ${jobFilterState.page === 1 ? 'disabled' : ''} class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-heading font-semibold ${jobFilterState.page === 1 ? 'text-slate-300 cursor-not-allowed' : 'text-slate-700 hover:bg-slate-50 cursor-pointer'}">
            Sebelumnya
        </button>
    `;
    for (let i = 1; i <= totalPages; i++) {
        const isActive = i === jobFilterState.page;
        pageBtnsHtml += `
            <button type="button" data-job-page="${i}" class="w-9 h-9 rounded-lg font-heading text-sm font-bold cursor-pointer ${isActive ? 'bg-brand-blue text-white' : 'border border-slate-300 text-slate-700 hover:bg-slate-50'}">
                ${i}
            </button>
        `;
    }
    pageBtnsHtml += `
        <button type="button" data-job-page="${jobFilterState.page + 1}" ${jobFilterState.page === totalPages ? 'disabled' : ''} class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-heading font-semibold ${jobFilterState.page === totalPages ? 'text-slate-300 cursor-not-allowed' : 'text-slate-700 hover:bg-slate-50 cursor-pointer'}">
            Berikutnya
        </button>
    `;
    btnContainer.innerHTML = pageBtnsHtml;

    refreshIcons();
}

function changeJobPage(newPage) {
    jobFilterState.page = newPage;
    renderJobsPage();
    if (document.getElementById('page-lowongan')) {
        window.scrollTo({ top: 120, behavior: 'smooth' });
    }
}

function resetAllJobFilters() {
    jobFilterState.search = '';
    jobFilterState.company = 'all';
    jobFilterState.education = 'all';
    jobFilterState.status = 'all';
    jobFilterState.page = 1;

    const searchInput = document.getElementById('job-search');
    const companyFilter = document.getElementById('job-company-filter');
    const educationFilter = document.getElementById('job-education-filter');

    if (searchInput) searchInput.value = '';
    if (companyFilter) companyFilter.value = 'all';
    if (educationFilter) educationFilter.value = 'all';

    document.querySelectorAll('.job-status-tab').forEach((t) => {
        t.classList.remove('text-brand-blue', 'font-bold', 'border-brand-red');
        t.classList.add('text-slate-600', 'font-semibold', 'border-transparent');
        if (t.dataset.status === 'all') {
            t.classList.remove('text-slate-600', 'font-semibold', 'border-transparent');
            t.classList.add('text-brand-blue', 'font-bold', 'border-brand-red');
        }
    });

    renderJobsPage();
}

function renderGallery(category = 'Semua') {
    const grid = document.getElementById('gallery-grid');
    if (!grid) return;

    currentGalleryItems =
        category === 'Semua' ? [...galleryData] : galleryData.filter((item) => item.category === category);

    grid.innerHTML = currentGalleryItems
        .map(
            (item, index) => `
            <button type="button" data-open-lightbox="${index}" aria-label="${item.title}" class="group relative block w-full text-left aspect-[4/3] rounded-xl overflow-hidden border border-slate-200 hover:border-brand-blue bg-slate-100 cursor-pointer focus:outline-none focus:ring-2 focus:ring-brand-blue">
                <img src="${item.image}" alt="${item.title}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" loading="lazy">
                <div class="absolute inset-x-0 bottom-0 p-4 pt-12 bg-gradient-to-t from-slate-950/90 via-slate-900/65 to-transparent opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 group-focus-visible:opacity-100 group-focus-visible:translate-y-0 transition-all duration-200 pointer-events-none">
                    <p class="text-[11px] font-heading font-bold text-red-300 uppercase tracking-wider">${item.category}</p>
                    <h3 class="font-heading font-bold text-white text-sm leading-snug mt-0.5">${item.title}</h3>
                    <p class="text-xs text-slate-200 mt-1 leading-relaxed line-clamp-2">${item.desc}</p>
                </div>
            </button>
        `
        )
        .join('');

    refreshIcons();
}

// ==========================================
// MODAL & LIGHTBOX HANDLERS
// ==========================================
function updateLightboxContent() {
    const item = currentGalleryItems[currentLightboxIndex];
    if (!item) return;
    const imgEl = document.getElementById('lightbox-img');
    if (imgEl) {
        imgEl.src = item.image;
        imgEl.alt = item.title;
    }
    document.getElementById('lightbox-category').textContent = item.category;
    document.getElementById('lightbox-caption').textContent = item.title;
    document.getElementById('lightbox-desc').textContent = item.desc;
}

function openLightbox(index) {
    const modal = document.getElementById('lightbox-modal');
    if (!modal) return;
    currentLightboxIndex = Number(index);
    updateLightboxContent();
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const modal = document.getElementById('lightbox-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

// ==========================================
// DAILY VISITOR TRACKING (1x / DAY / PERSON)
// ==========================================
function getLocalDateKey() {
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

async function trackDailyVisit() {
    try {
        const today = getLocalDateKey();
        const globalKey = 'ejobs57_visit_global_date';
        const jobsKey = 'ejobs57_visit_jobs';

        const lastGlobalDate = window.localStorage.getItem(globalKey);
        const trackGlobal = lastGlobalDate !== today;

        const detailEl = document.getElementById('page-lowongan-detail');
        const rawJobId = detailEl?.dataset.jobId;
        const jobId = rawJobId ? Number(rawJobId) : null;

        let jobVisits = {};
        try {
            const parsed = JSON.parse(window.localStorage.getItem(jobsKey) || '{}');
            if (parsed && typeof parsed === 'object') {
                jobVisits = parsed;
            }
        } catch {
            jobVisits = {};
        }

        const trackJobId = jobId && jobVisits[String(jobId)] !== today ? jobId : null;

        if (!trackGlobal && !trackJobId) {
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const response = await fetch('/analytics/visit', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                track_global: trackGlobal,
                job_id: trackJobId,
            }),
        });

        if (response.ok) {
            if (trackGlobal) {
                window.localStorage.setItem(globalKey, today);
            }
            if (trackJobId) {
                jobVisits[String(trackJobId)] = today;
                window.localStorage.setItem(jobsKey, JSON.stringify(jobVisits));
            }
        }
    } catch {
        // Ignore storage/network tracking failures silently
    }
}

// ==========================================
// INITIALIZATION
// ==========================================
export function initPublicSite() {
    if (!document.body.classList.contains('public-site')) {
        return;
    }

    trackDailyVisit();

    const currentPage = document.body.dataset.page || 'beranda';
    const serverData = window.__EJOBS_DATA__ || {};
    partnersData = Array.isArray(serverData.partners) ? serverData.partners : [];
    jobsData = Array.isArray(serverData.jobs) ? serverData.jobs : [];
    galleryData = Array.isArray(serverData.galleries) ? serverData.galleries : [];

    const yearEl = document.getElementById('current-year');
    if (yearEl) {
        yearEl.textContent = new Date().getFullYear();
    }

    renderHomeJobsPreview();
    renderPartners();
    populateCompanyFilter();
    renderJobsPage();
    renderGallery('Semua');
    refreshIcons();

    // Mobile Drawer
    const drawer = document.getElementById('mobile-drawer');
    const overlay = document.getElementById('mobile-drawer-overlay');

    function openDrawer() {
        if (!drawer || !overlay) return;
        overlay.classList.remove('hidden');
        setTimeout(() => overlay.classList.remove('opacity-0'), 10);
        drawer.classList.remove('translate-x-full');
        document.body.style.overflow = 'hidden';
    }

    function closeDrawer() {
        if (!drawer || !overlay) return;
        overlay.classList.add('opacity-0');
        drawer.classList.add('translate-x-full');
        setTimeout(() => overlay.classList.add('hidden'), 300);
        document.body.style.overflow = '';
    }

    document.getElementById('mobile-menu-btn')?.addEventListener('click', openDrawer);
    document.getElementById('close-drawer-btn')?.addEventListener('click', closeDrawer);
    overlay?.addEventListener('click', closeDrawer);
    document.querySelectorAll('.mobile-nav-link').forEach((link) => {
        link.addEventListener('click', closeDrawer);
    });

    // Job Filters
    document.getElementById('job-search')?.addEventListener('input', (e) => {
        jobFilterState.search = e.target.value;
        jobFilterState.page = 1;
        renderJobsPage();
    });
    document.getElementById('job-company-filter')?.addEventListener('change', (e) => {
        jobFilterState.company = e.target.value;
        jobFilterState.page = 1;
        renderJobsPage();
    });
    document.getElementById('job-education-filter')?.addEventListener('change', (e) => {
        jobFilterState.education = e.target.value;
        jobFilterState.page = 1;
        renderJobsPage();
    });
    document.getElementById('reset-job-filter')?.addEventListener('click', resetAllJobFilters);
    document.getElementById('empty-reset-job-filter')?.addEventListener('click', resetAllJobFilters);

    document.querySelectorAll('.job-status-tab').forEach((tab) => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.job-status-tab').forEach((t) => {
                t.classList.remove('text-brand-blue', 'font-bold', 'border-brand-red');
                t.classList.add('text-slate-600', 'font-semibold', 'border-transparent');
            });
            tab.classList.remove('text-slate-600', 'font-semibold', 'border-transparent');
            tab.classList.add('text-brand-blue', 'font-bold', 'border-brand-red');

            jobFilterState.status = tab.dataset.status;
            jobFilterState.page = 1;
            renderJobsPage();
        });
    });

    // Event Delegation for dynamic Pagination & Gallery Lightbox
    document.addEventListener('click', (e) => {
        const pageBtn = e.target.closest('[data-job-page]');
        if (pageBtn && !pageBtn.disabled) {
            changeJobPage(Number(pageBtn.dataset.jobPage));
            return;
        }

        const lightboxBtn = e.target.closest('[data-open-lightbox]');
        if (lightboxBtn) {
            openLightbox(lightboxBtn.dataset.openLightbox);
            return;
        }

        const socialBtn = e.target.closest('[data-social-toast]');
        if (socialBtn) {
            e.preventDefault();
            showToast(socialBtn.dataset.socialToast);
        }
    });

    // Gallery Underline Tabs
    document.querySelectorAll('.gallery-tab').forEach((tab) => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.gallery-tab').forEach((t) => {
                t.classList.remove('text-brand-blue', 'font-bold', 'border-brand-red');
                t.classList.add('text-slate-600', 'font-semibold', 'border-transparent');
            });
            tab.classList.remove('text-slate-600', 'font-semibold', 'border-transparent');
            tab.classList.add('text-brand-blue', 'font-bold', 'border-brand-red');
            renderGallery(tab.dataset.category);
        });
    });

    // Lightbox Controls
    document.getElementById('close-lightbox')?.addEventListener('click', closeLightbox);
    document.getElementById('lightbox-modal')?.addEventListener('click', (e) => {
        if (e.target.id === 'lightbox-modal') closeLightbox();
    });
    document.getElementById('lightbox-prev')?.addEventListener('click', () => {
        if (currentGalleryItems.length === 0) return;
        currentLightboxIndex = (currentLightboxIndex - 1 + currentGalleryItems.length) % currentGalleryItems.length;
        updateLightboxContent();
    });
    document.getElementById('lightbox-next')?.addEventListener('click', () => {
        if (currentGalleryItems.length === 0) return;
        currentLightboxIndex = (currentLightboxIndex + 1) % currentGalleryItems.length;
        updateLightboxContent();
    });

    // Escape Key to Close Any Modal
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeLightbox();
            closeDrawer();
        }
    });

    // Scroll Spy when on Beranda Page
    if (currentPage === 'beranda') {
        const sections = document.querySelectorAll('#page-beranda section[id]');
        const updateSpy = () => {
            let activeSection = 'beranda';
            sections.forEach((section) => {
                const sectionTop = section.offsetTop - 130;
                if (window.scrollY >= sectionTop) {
                    const id = section.getAttribute('id');
                    if (id !== 'beranda-top') {
                        activeSection = id;
                    }
                }
            });
            updateActiveNav(activeSection);
        };

        window.addEventListener('scroll', updateSpy, { passive: true });
        if (window.location.hash) {
            const hashId = window.location.hash.replace('#', '');
            if (['tentang', 'mitra', 'kontak'].includes(hashId)) {
                updateActiveNav(hashId);
            }
        }
    }
}
