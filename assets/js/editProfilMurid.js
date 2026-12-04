function showKelasOptions(jenjang, kelasSaatIni = '') {

    const kelasSelect =
        document.getElementById('kelasSelect');

    kelasSelect.innerHTML = '';

    let kelas = [];

    if (jenjang == 1) {

        kelas = ['1','2','3','4','5','6'];

    } else if (jenjang == 2) {

        kelas = ['7','8','9'];

    } else {

        kelas = ['10','11','12'];

    }

    kelas.forEach(function(item){

        let option =
            document.createElement('option');

        option.value = item;
        option.text = item;

        kelasSelect.appendChild(option);

    });

    if(kelasSaatIni !== ''){

        kelasSelect.value =
            kelasSaatIni;

    }
}

document.addEventListener(
    'DOMContentLoaded',
    function(){

        const jenjang =
            document.getElementById('jenjang');

        const kelasSaatIni =
            document
            .getElementById('kelasSelect')
            .dataset.kelas;

        showKelasOptions(
            jenjang.value,
            kelasSaatIni
        );

        jenjang.addEventListener(
            'change',
            function(){

                showKelasOptions(
                    this.value
                );

            }
        );

    }
);