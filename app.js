document.addEventListener('DOMContentLoaded', function () {
    function dongTatCaMenu() {
        document.querySelectorAll('.menu-cha').forEach(function (mucMenu) {
            mucMenu.classList.remove('dang-mo');
        });
    }

    document.querySelectorAll('.menu-cha > button').forEach(function (nutBam) {
        nutBam.addEventListener('click', function (suKien) {
            suKien.preventDefault();
            suKien.stopPropagation();
            const menuCha = suKien.currentTarget.parentElement;
            const dangMo = menuCha.classList.contains('dang-mo');
            dongTatCaMenu();
            if (!dangMo) {
                menuCha.classList.add('dang-mo');
            }
        });
    });

    document.querySelectorAll('.menu-con a').forEach(function (lienKet) {
        lienKet.addEventListener('click', function () {
            dongTatCaMenu();
        });
    });

    document.addEventListener('click', function (suKien) {
        if (!suKien.target.closest('.menu-cha')) {
            dongTatCaMenu();
        }
    });
});
