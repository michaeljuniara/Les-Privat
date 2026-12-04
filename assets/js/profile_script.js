// Fungsi mengubah opsi kelas khusus untuk role murid
function showKelasOptions(jenjang) {
    const kelasContainer = document.getElementById('kelasContainer');
    const kelasSelect = document.getElementById('kelasSelect');
    
    // Tampilkan container kelas
    kelasContainer.style.display = 'block';
    kelasSelect.required = true;
    
    // Reset isi dropdown kelas sebelumnya
    kelasSelect.innerHTML = '<option value="" selected disabled>-- Pilih Kelas --</option>';
    
    let options = [];
    if (jenjang === 'SD') {
        options = ['1', '2', '3', '4', '5', '6'];
    } else if (jenjang === 'SMP') {
        options = ['7', '8', '9'];
    } else if (jenjang === 'SMA') {
        options = ['10', '11', '12'];
    }
    
    // Generate elemen option baru
    options.forEach(function(kelas) {
        const opt = document.createElement('option');
        opt.value = kelas;
        opt.innerHTML = 'Kelas ' + kelas;
        kelasSelect.appendChild(opt);
    });
}