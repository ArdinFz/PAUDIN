// Toggle Password Visibility
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        if (icon) icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        if (icon) icon.className = 'bi bi-eye';
    }
}

// Calculate child age live in forms
function updateChildAge() {
    const birthDateInput = document.getElementById('birthDateInput');
    const ageResultDiv = document.getElementById('ageResultDiv');
    const groupSelect = document.getElementById('groupSelect');
    if (!birthDateInput || !birthDateInput.value) return;

    const birthDate = new Date(birthDateInput.value);
    const currentYear = new Date().getFullYear();
    const refDate = new Date(currentYear, 6, 1); // 1 Juli

    let years = refDate.getFullYear() - birthDate.getFullYear();
    let months = refDate.getMonth() - birthDate.getMonth();

    if (months < 0) {
        years--;
        months += 12;
    }

    let recommended = 'TK_A';
    if (years < 4) recommended = 'KB';
    else if (years === 4 || (years === 5 && months === 0)) recommended = 'TK_A';
    else recommended = 'TK_B';

    if (ageResultDiv) {
        ageResultDiv.innerHTML = `<div class="alert alert-info py-2 px-3 small mb-0 rounded-3">
            <strong>Kalkulasi Usia per 1 Juli ${currentYear}:</strong> ${years} Tahun ${months} Bulan.<br>
            Rekomendasi Kelas: <strong>${recommended === 'KB' ? 'Kelompok Bermain (KB)' : (recommended === 'TK_A' ? 'TK A' : 'TK B')}</strong>
        </div>`;
    }

    if (groupSelect && !groupSelect.value) {
        groupSelect.value = recommended;
    }
}
