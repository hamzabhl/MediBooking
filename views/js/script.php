<?php
$projectFolder = 'medibooking_production';

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'];
$baseUrl = $protocol . $host . ($projectFolder ? '/' . trim($projectFolder, '/') : '');
?>
<script>
    const BASE_URL = "<?= $baseUrl ?>";
</script>

<!-- Vendor Dependencies (loaded once) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    const SECTION_STORAGE_KEY = 'medibooking_active_section';
    const ALLOWED_SECTIONS = ['accueil', 'rendezvous', 'editInfos', 'changePassword'];
    const PRIMARY_COLOR = '#0F62FE';

    function resolveSectionId(id) {
        if (id && ALLOWED_SECTIONS.includes(id) && document.getElementById(id)) {
            return id;
        }
        return 'accueil';
    }

    function persistSection(sectionId) {
        const valid = resolveSectionId(sectionId);
        try {
            sessionStorage.setItem(SECTION_STORAGE_KEY, valid);
            localStorage.setItem(SECTION_STORAGE_KEY, valid);
            localStorage.setItem('lastViewedSection', valid);
        } catch (e) {
            // Ignore storage errors
        }
        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, '', '#' + valid);
        }
        return valid;
    }

    function showSection(id, event = null) {
        if (event) event.preventDefault();

        const targetId = persistSection(id);

        document.querySelectorAll('.content-section').forEach((section) => {
            section.classList.remove('active');
        });

        document.querySelectorAll('.nav-link.sub[data-section]').forEach((link) => {
            link.classList.toggle('active', link.getAttribute('data-section') === targetId);
        });

        const targetSection = document.getElementById(targetId);
        if (targetSection) {
            targetSection.classList.add('active');
        }

        const mainEl = document.querySelector('main[data-section-ready]');
        if (mainEl) mainEl.setAttribute('data-section-ready', 'true');

        if (window.innerWidth < 768 && typeof window.closeMobileSidebar === 'function') {
            window.closeMobileSidebar();
        }
    }

    function getInitialSection() {
        const hashSection = window.location.hash ? window.location.hash.replace(/^#/, '') : '';
        if (hashSection && ALLOWED_SECTIONS.includes(hashSection)) {
            return hashSection;
        }

        let storedSection = null;
        try {
            storedSection =
                sessionStorage.getItem(SECTION_STORAGE_KEY) ||
                localStorage.getItem(SECTION_STORAGE_KEY) ||
                localStorage.getItem('lastViewedSection') ||
                localStorage.getItem('activeSection');
        } catch (e) {
            storedSection = null;
        }

        return resolveSectionId(storedSection);
    }

    function refreshPage(section) {
        const target = persistSection(section || getInitialSection());
        window.location.hash = target;
        window.location.reload();
    }

    function resetToAccueil() {
        try {
            localStorage.removeItem('activeSection');
        } catch (e) { }
        showSection('accueil');
    }

    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            if (icon) icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            if (icon) icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        showSection(getInitialSection());

        const sidebarWrapper = document.getElementById('sidebarWrapper');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const openBtn = document.getElementById('openSidebarBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');

        function openSidebar() {
            sidebarWrapper?.classList.add('active');
            sidebarOverlay?.classList.add('active');
            if (closeBtn) closeBtn.style.display = 'inline-block';
        }

        function closeSidebar() {
            sidebarWrapper?.classList.remove('active');
            sidebarOverlay?.classList.remove('active');
            if (closeBtn) closeBtn.style.display = 'none';
        }

        window.closeMobileSidebar = closeSidebar;

        openBtn?.addEventListener('click', openSidebar);
        closeBtn?.addEventListener('click', closeSidebar);
        sidebarOverlay?.addEventListener('click', closeSidebar);

        <?php if (isset($_SESSION['alert'])): ?>
            showAlert(
                <?= json_encode($_SESSION['alert']['type'], JSON_HEX_TAG | JSON_HEX_APOS) ?>,
                <?= json_encode($_SESSION['alert']['title'], JSON_HEX_TAG | JSON_HEX_APOS) ?>,
                <?= json_encode($_SESSION['alert']['message'], JSON_HEX_TAG | JSON_HEX_APOS) ?>
            );
            <?php unset($_SESSION['alert']); ?>
        <?php endif; ?>
    });

    window.addEventListener('hashchange', () => {
        const hashSection = window.location.hash.replace(/^#/, '');
        if (hashSection && ALLOWED_SECTIONS.includes(hashSection)) {
            showSection(hashSection);
        }
    });

    function showAlert(type, title, message) {
        return Swal.fire({
            icon: type,
            title,
            text: message,
            confirmButtonColor: PRIMARY_COLOR
        });
    }

    function showConfirmationDialog(title, text, onConfirm) {
        return Swal.fire({
            title,
            text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: PRIMARY_COLOR,
            cancelButtonColor: '#E11D48',
            confirmButtonText: 'Oui, confirmer',
            cancelButtonText: 'Annuler'
        }).then(result => result.isConfirmed && onConfirm());
    }

    function postForm(formId, url, successMessage = null, section = 'accueil') {
        const form = document.getElementById(formId);
        if (!form) return;
        const formData = new FormData(form);
        const targetSection = persistSection(section);

        fetch(url, {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                persistSection(targetSection);

                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès',
                        text: data.message || successMessage || 'Mise à jour réussie',
                        confirmButtonColor: PRIMARY_COLOR
                    }).then(() => {
                        refreshPage(targetSection);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: data.message || 'Une erreur est survenue',
                        confirmButtonColor: PRIMARY_COLOR
                    });
                }
            })
            .catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur réseau',
                    text: 'Impossible de contacter le serveur.',
                    confirmButtonColor: PRIMARY_COLOR
                });
            });
    }

    function confirmFormSubmit(formId, customOptions = {}) {
        const defaults = {
            title: "Confirmer l'action",
            text: 'Êtes-vous sûr de vouloir continuer ?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: PRIMARY_COLOR,
            cancelButtonColor: '#E11D48',
            confirmButtonText: 'Oui, confirmer',
            cancelButtonText: 'Annuler'
        };

        const options = { ...defaults, ...customOptions };

        Swal.fire(options).then((result) => {
            if (!result.isConfirmed) return;
            const form = document.getElementById(formId);
            if (!form) return;
            const url = form.getAttribute('action');
            const section = formId === 'passwordForm' ? 'changePassword' : 'editInfos';
            postForm(formId, url, null, section);
        });
    }

    function confirmRdvUpdate(button) {
        const form = button.closest('form');
        if (!form) return;

        const formData = new FormData(form);
        const rawAction = form.getAttribute('action') || 'update-rdv';
        const actionUrl = rawAction.startsWith('http')
            ? rawAction
            : `${BASE_URL}/${rawAction.replace(/^\/+/, '')}`;

        const actionType = formData.get('action');
        const currentSection = formData.get('current_section') || 'rendezvous';

        const actionText = {
            'annule': 'annuler',
            'valide': 'valider',
            'refuse': 'refuser'
        }[actionType] || 'traiter';

        showConfirmationDialog("Confirmer l'action ?", `Voulez-vous ${actionText} ce rendez-vous ?`, () => {
            fetch(actionUrl, {
                method: 'POST',
                body: formData,
                cache: 'no-store'
            })
                .then(async (res) => {
                    const raw = await res.text();
                    try {
                        return JSON.parse(raw);
                    } catch (e) {
                        throw new Error(`Réponse non-JSON (${res.status}): ${raw}`);
                    }
                })
                .then((response) => {
                    if (!response || !response.success) {
                        showAlert(
                            'error',
                            'Erreur',
                            (response && (response.error || response.message)) || 'La mise à jour a échoué.'
                        );
                        return;
                    }

                    persistSection(currentSection);

                    // Update row immediately so the badge reflects Annulé right away
                    const row = button.closest('tr');
                    if (row && actionType === 'annule') {
                        const statusCell = row.cells[3];
                        const actionCell = row.cells[4];
                        if (statusCell) {
                            statusCell.innerHTML = '<span class="status-pill status-cancelled">Annulé</span>';
                        }
                        if (actionCell) {
                            actionCell.innerHTML = '';
                        }
                    }

                    Swal.fire({
                        icon: 'success',
                        title: 'Succès',
                        text: response.message || 'Le rendez-vous a été mis à jour avec succès.',
                        confirmButtonColor: PRIMARY_COLOR
                    }).then(() => {
                        refreshPage(currentSection);
                    });
                })
                .catch((err) => {
                    console.error('confirmRdvUpdate error:', err);
                    showAlert('error', 'Erreur', 'Erreur lors de la communication avec le serveur.');
                });
        });
    }

    // -------------------- Search and Autocomplete --------------------
    function autocompleteDoctors() {
        const keyword = document.getElementById('searchInput').value.trim();
        const city = document.getElementById('cityInput').value.trim();
        const resultsBox = document.getElementById('autocompleteList');

        if (keyword.length < 2 && city.length < 2) {
            resultsBox.innerHTML = '';
            return;
        }

        fetch(`${BASE_URL}/search-suggestions`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ query: keyword, city: city })
        })
            .then(res => res.json())
            .then(data => {
                resultsBox.innerHTML = '';

                if (!Array.isArray(data) || data.length === 0) {
                    return;
                }

                data.forEach(item => {
                    const div = document.createElement('div');
                    div.className = 'list-group-item list-group-item-action d-flex align-items-center justify-content-between gap-2 py-2 px-3';
                    div.style.cursor = 'pointer';

                    const leftInfo = document.createElement('div');
                    const nameSpan = document.createElement('span');
                    nameSpan.className = 'fw-semibold';
                    nameSpan.textContent = `Dr. ${item.nom} ${item.prenom}`;

                    const specSpan = document.createElement('span');
                    specSpan.className = 'text-secondary ms-1';
                    specSpan.textContent = `(${item.specialite})`;

                    leftInfo.appendChild(nameSpan);
                    leftInfo.appendChild(specSpan);
                    div.appendChild(leftInfo);

                    if (item.ville) {
                        const cityBadge = document.createElement('span');
                        cityBadge.className = 'badge rounded-pill d-inline-flex align-items-center gap-1 px-2 py-1';
                        cityBadge.style.backgroundColor = 'var(--medical-blue-soft, #EDF5FF)';
                        cityBadge.style.color = 'var(--medical-blue, #0F62FE)';
                        cityBadge.style.fontWeight = '600';
                        cityBadge.style.fontSize = '0.78rem';

                        const pinIcon = document.createElement('i');
                        pinIcon.className = 'bi bi-geo-alt-fill';

                        cityBadge.appendChild(pinIcon);
                        cityBadge.appendChild(document.createTextNode(item.ville));
                        div.appendChild(cityBadge);
                    }

                    div.onclick = () => {
                        document.getElementById('searchInput').value = `${item.nom} ${item.prenom}`;
                        if (item.ville) {
                            document.getElementById('cityInput').value = item.ville;
                        }
                        resultsBox.innerHTML = '';
                        searchDoctors();
                    };

                    resultsBox.appendChild(div);
                });
            })
            .catch(err => console.error(err));
    }

    document.addEventListener('DOMContentLoaded', () => {
        const cityInput = document.getElementById('cityInput');
        if (cityInput) {
            cityInput.addEventListener('input', autocompleteDoctors);
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.floating-search-bar')) {
                const resultsBox = document.getElementById('autocompleteList');
                if (resultsBox) resultsBox.innerHTML = '';
            }
        });
    });

    function searchDoctors() {
        const nameSpec = document.getElementById('searchInput').value.trim();
        const city = document.getElementById('cityInput').value.trim();
        const resultsContainer = document.getElementById('searchResults');
        const resultsBox = document.getElementById('autocompleteList');

        if (resultsBox) resultsBox.innerHTML = '';
        if (!resultsContainer) return;

        resultsContainer.innerHTML = '';

        fetch(`${BASE_URL}/search-medecin`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ query: nameSpec, city: city })
        })
            .then(async (res) => {
                const text = await res.text();
                try {
                    return JSON.parse(text);
                } catch (e) {
                    throw new Error(`HTTP ${res.status}: ${text}`);
                }
            })
            .then(data => {
                const list = Array.isArray(data) ? data : (Array.isArray(data?.doctors) ? data.doctors : null);

                if (data?.message || !list || list.length === 0) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Information',
                        text: data?.message || 'Aucun médecin trouvé pour cette recherche.',
                        confirmButtonColor: PRIMARY_COLOR
                    });
                    return;
                }

                resultsContainer.innerHTML = '<div class="row g-3">' + list.map(med => `
                <div class="col-md-4">
                    <div class="surface-card h-100">
                        <div class="card-body text-center d-flex flex-column justify-content-between p-4">
                            <div>
                                <div class="mb-2" style="color: var(--medical-blue);">
                                    <i class="bi bi-person-circle" style="font-size: 2.4rem;"></i>
                                </div>
                                <h5 class="fw-bold mb-1">Dr. ${med.nom} ${med.prenom}</h5>
                                <span class="badge rounded-pill px-3 py-1 mb-3"
                                    style="background: var(--medical-blue-soft); color: var(--medical-blue); font-weight: 600;">
                                    ${med.specialite}
                                </span>
                                <p class="small text-secondary mb-1"><i class="bi bi-geo-alt me-1"></i>${med.ville}</p>
                                <p class="small text-secondary mb-2"><i class="bi bi-envelope me-1"></i>${med.email}</p>
                                <p class="fw-bold mb-3" style="color: var(--ink-primary);">${med.tarif} DHS</p>
                            </div>
                            <button class="btn btn-medical w-100" onclick="loadDisponibilites(${med.medecin_id})">
                                Prendre un Rendez-vous
                            </button>
                        </div>
                    </div>
                </div>
            `).join('') + '</div>';
            })
            .catch(err => {
                console.error('searchDoctors error:', err);
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Impossible de charger les résultats de recherche.',
                    confirmButtonColor: PRIMARY_COLOR
                });
            });
        scrollToSearchBar();
    }

    function scrollToSearchBar() {
        const searchBar = document.querySelector(".floating-search-bar");
        if (!searchBar) return;

        const navbar = document.querySelector(".navbar");
        const navbarHeight = navbar ? navbar.offsetHeight : 0;
        const gap = 16; // space between navbar and search bar

        const targetY = searchBar.getBoundingClientRect().top + window.scrollY - navbarHeight - gap;

        window.scrollTo({
            top: Math.max(0, targetY),
            behavior: "smooth"
        });
    }

    function filterByCity(cityName) {
        document.getElementById("cityInput").value = cityName;
        document.getElementById("searchInput").value = "";
        searchDoctors();
        scrollToSearchBar();
    }

    function filterBySpecialty(specialtyName) {
        document.getElementById("searchInput").value = specialtyName;
        document.getElementById("cityInput").value = "";
        searchDoctors();
        scrollToSearchBar();
    }

    function loadDisponibilites(medecinId) {
        Swal.fire({
            title: 'Chargement...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        fetch(`${BASE_URL}/check-disponibilities?medecin_id=` + medecinId)
            .then(response => response.json())
            .then(data => {
                window.disponibilitesData = data;
                Swal.close();

                if (!data || Object.keys(data).length === 0) {
                    return Swal.fire({
                        icon: 'info',
                        title: 'Aucun créneau',
                        text: "Ce médecin n'a actuellement aucun créneau disponible.",
                        confirmButtonColor: PRIMARY_COLOR
                    });
                }

                const days = Object.keys(data).sort();
                let dayList = '<ul class="list-group list-group-flush">';
                days.forEach((day, index) => {
                    const dateObj = new Date(day);
                    const dayName = dateObj.toLocaleDateString('fr-FR', { weekday: 'long' });
                    const label = `${dayName.charAt(0).toUpperCase() + dayName.slice(1)} <br><small>${day}</small>`;
                    const isSunday = dateObj.getDay() === 0;
                    dayList += `<li class="list-group-item ${isSunday ? 'text-danger bg-light' : ''} ${index === 0 ? 'active' : ''}"
                        role="button" onclick="selectDay('${day}', this, ${medecinId})">${label}</li>`;
                });
                dayList += '</ul>';

                const defaultDate = days[0];
                const timeSlots = generateTimeButtons(data[defaultDate], defaultDate, medecinId);

                Swal.fire({
                    title: 'Créneaux disponibles',
                    html: `
                        <div class="dispos-container">
                            <div class="days-list">${dayList}</div>
                            <div id="timeContainer" class="times-list">${timeSlots}</div>
                        </div>
                    `,
                    padding: 0,
                    width: 800,
                    showCloseButton: true,
                    showConfirmButton: false
                });
            })
            .catch(err => {
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Impossible de charger les créneaux.',
                    confirmButtonColor: PRIMARY_COLOR
                });
            });
    }

    function selectDay(day, element, medecinId) {
        const dayList = element.closest('ul');
        dayList.querySelectorAll('.list-group-item').forEach(el => el.classList.remove('active'));
        element.classList.add('active');

        const container = document.getElementById('timeContainer');
        container.innerHTML = generateTimeButtons(window.disponibilitesData[day], day, medecinId);
    }

    function generateTimeButtons(slots, date, medecinId) {
        const dateObj = new Date(date);
        const isSunday = dateObj.getDay() === 0;
        const dayName = dateObj.toLocaleDateString('fr-FR', { weekday: 'long' });

        let html = `<div class="w-100 text-start"><h6 class="mb-3 fw-bold">${dayName.charAt(0).toUpperCase() + dayName.slice(1)} - ${date}</h6>`;
        html += '<div class="d-flex flex-wrap gap-2">';

        slots.forEach(slot => {
            const baseClass = "btn btn-sm px-3 py-2 rounded-3 fw-medium";
            if (slot.status === 'occupied') {
                html += `<button class="${baseClass} btn-outline-danger unavailable-slot" disabled>${slot.heure}</button>`;
            } else if (isSunday) {
                html += `<button class="${baseClass} btn-outline-danger unavailable-slot" data-disabled title="Créneau indisponible">${slot.heure}</button>`;
            } else {
                html += `<button class="${baseClass} btn-outline-success" onclick="bookRdv(${medecinId}, '${date}', '${slot.heure}')">${slot.heure}</button>`;
            }
        });

        html += '</div></div>';
        return html;
    }

    function bookRdv(medecinId, date, heure) {
        Swal.fire({
            title: 'Confirmer le rendez-vous ?',
            text: `Souhaitez-vous réserver pour le ${date} à ${heure} ?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Oui, réserver',
            cancelButtonText: 'Annuler',
            confirmButtonColor: PRIMARY_COLOR,
            cancelButtonColor: '#E11D48'
        }).then(result => {
            if (!result.isConfirmed) return;

            const data = new FormData();
            data.append('medecin_id', medecinId);
            data.append('date', date);
            data.append('heure', heure);

            fetch(`${BASE_URL}/add-rdv`, {
                method: 'POST',
                body: data
            })
                .then(res => res.json())
                .then(response => {
                    if (response.success) {
                        persistSection('rendezvous');
                        Swal.fire({
                            icon: 'success',
                            title: 'Réservé',
                            text: response.message,
                            confirmButtonColor: PRIMARY_COLOR
                        }).then(() => refreshPage('rendezvous'));
                    } else if (response.error === 'Patient non authentifié') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Connexion requise',
                            text: 'Vous devez être connecté pour prendre un rendez-vous.',
                            confirmButtonText: 'Se connecter',
                            confirmButtonColor: PRIMARY_COLOR
                        }).then(() => {
                            window.location.href = `${BASE_URL}/login`;
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: response.error || 'Erreur inconnue.',
                            confirmButtonColor: PRIMARY_COLOR
                        });
                    }
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: 'Une erreur est survenue.',
                        confirmButtonColor: PRIMARY_COLOR
                    });
                });
        });
    }
</script>

<?php if (!empty($stats)): ?>
    <script>
        (function () {
            const rawStats = <?= json_encode($stats, JSON_HEX_TAG | JSON_HEX_APOS) ?> || [];
            let currentPeriod = 'day';

            const periodLabels = {
                day: 'Jour',
                week: '7 derniers jours',
                month: 'Mois en cours',
                year: 'Année en cours'
            };

            function parseLocalDate(dateStr) {
                if (!dateStr) return null;
                const parts = String(dateStr).slice(0, 10).split('-');
                if (parts.length !== 3) return null;
                return new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
            }

            function matchesPeriod(itemDate, period, anchorDate) {
                if (!itemDate || !anchorDate) return true;

                if (period === 'day') {
                    return (
                        itemDate.getFullYear() === anchorDate.getFullYear() &&
                        itemDate.getMonth() === anchorDate.getMonth() &&
                        itemDate.getDate() === anchorDate.getDate()
                    );
                }

                if (period === 'week') {
                    const startOfWeek = new Date(anchorDate);
                    startOfWeek.setDate(anchorDate.getDate() - 6);
                    return itemDate >= startOfWeek && itemDate <= anchorDate;
                }

                if (period === 'month') {
                    return (
                        itemDate.getFullYear() === anchorDate.getFullYear() &&
                        itemDate.getMonth() === anchorDate.getMonth()
                    );
                }

                if (period === 'year') {
                    return itemDate.getFullYear() === anchorDate.getFullYear();
                }

                return true;
            }

            function renderStats(period) {
                currentPeriod = period;

                const parsedItems = rawStats
                    .map(row => ({
                        date: parseLocalDate(row.jour),
                        total: Number(row.total) || 0,
                        confirmes: Number(row.confirmes) || 0,
                        annules: Number(row.annules) || 0
                    }))
                    .filter(row => row.date !== null);

                const anchorDate = parsedItems.length
                    ? new Date(Math.max(...parsedItems.map(r => r.date.getTime())))
                    : new Date();

                const filtered = parsedItems.filter(r => matchesPeriod(r.date, period, anchorDate));

                const totals = filtered.reduce(
                    (acc, r) => {
                        acc.total += r.total;
                        acc.confirmes += r.confirmes;
                        acc.annules += r.annules;
                        return acc;
                    },
                    { total: 0, confirmes: 0, annules: 0 }
                );

                const totalEl = document.getElementById('statTotal');
                const confirmesEl = document.getElementById('statConfirmes');
                const annulesEl = document.getElementById('statAnnules');
                const labelEl = document.getElementById('statPeriodLabel');

                if (totalEl) totalEl.textContent = totals.total;
                if (confirmesEl) confirmesEl.textContent = totals.confirmes;
                if (annulesEl) annulesEl.textContent = totals.annules;
                if (labelEl) labelEl.textContent = periodLabels[period] || period;
            }

            window.setStatsPeriod = function (period, btnEl) {
                document.querySelectorAll('.btn-period[data-period]').forEach(btn => {
                    btn.classList.toggle('active', btn.getAttribute('data-period') === period);
                });
                if (btnEl) btnEl.classList.add('active');
                renderStats(period);
            };

            document.addEventListener('DOMContentLoaded', () => {
                renderStats(currentPeriod);
            });
        })();
    </script>
<?php endif; ?>

<script>
    $(document).ready(function () {
        if ($('#rdvTable').length && !$.fn.DataTable.isDataTable('#rdvTable')) {
            $('#rdvTable').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json'
                },
                pageLength: 5,
                lengthMenu: [
                    [5, 10, 20, -1],
                    [5, 10, 20, "Tous"]
                ],
                ordering: true
            });
        }
    });
</script>

</body>

</html>