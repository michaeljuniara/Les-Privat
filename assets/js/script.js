// Fungsi untuk memunculkan atau menyembunyikan Box Murid
function toggleStudentFields() {
    const roleSelect = document.getElementById('roleSelect');
    const studentFields = document.getElementById('studentFields');
    const jenjangSelect = document.getElementById('jenjangSelect');
    const kelasSelect = document.getElementById('kelasSelect');

    if (roleSelect.value === 'murid') {
        studentFields.style.display = 'block';
        jenjangSelect.required = true;
        kelasSelect.required = true;
    } else {
        studentFields.style.display = 'none';
        jenjangSelect.required = false;
        kelasSelect.required = false;
        
        // Reset pilihan jika user membatalkan pilihan role murid
        jenjangSelect.value = "";
        kelasSelect.value = "";
    }
}

// Fungsi otomatisasi opsi kelas berdasarkan jenjang yang dipilih
function updateKelasOptions() {
    const jenjang = document.getElementById('jenjangSelect').value;
    const kelasSelect = document.getElementById('kelasSelect');
    
    // Reset dropdown kelas terlebih dahulu
    kelasSelect.innerHTML = '<option value="" selected disabled>Pilih Kelas</option>';
    
    let options = [];
    
    if (jenjang === 'SD') {
        options = ['1', '2', '3', '4', '5', '6'];
    } else if (jenjang === 'SMP') {
        options = ['7', '8', '9'];
    } else if (jenjang === 'SMA') {
        options = ['10', '11', '12'];
    }
    
    // Inject elemen <option> baru secara dinamis
    options.forEach(function(kelas) {
        const opt = document.createElement('option');
        opt.value = kelas;
        opt.innerHTML = 'Kelas ' + kelas;
        kelasSelect.appendChild(opt);
    });
}