//index.php code here
//
//



function sortTable(n) {
    var table, rows, switching, i, x, y, shouldSwitch;
    table = document.getElementById("certificationsTable");
    switching = true;

    while (switching) {
        switching = false;
        rows = table.rows;

        for (i = 1; i < (rows.length - 1); i++) {
            shouldSwitch = false;
            x = rows[i].getElementsByTagName("TD")[n];
            y = rows[i + 1].getElementsByTagName("TD")[n];

            if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
                shouldSwitch = true;
                break;
            }
        }

        if (shouldSwitch) {
            rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
            switching = true;
        }
    }
}



// code of add employees 

$(document).ready(function() {
    $('.datepicker').datepicker({
        format: 'mm/dd/yyyy',
        autoclose: true
    });
    $('.chosen-select').chosen({
        width: '100%'
    });
});



//header code


// <!-- Hover submenu JS -->

    // Enable dropdowns to work for nested menus on hover
    document.querySelectorAll('.dropdown-submenu').forEach(function (element) {
        element.addEventListener('mouseenter', function () {
            const submenu = this.querySelector('.dropdown-menu');
            if (submenu) submenu.classList.add('show');
        });
        element.addEventListener('mouseleave', function () {
            const submenu = this.querySelector('.dropdown-menu');
            if (submenu) submenu.classList.remove('show');
        });
    });



//db.php dropdown code

$(document).ready(function () {
    // Check if the URL contains #errorDetails
    if(window.location.hash === "#errorDetails") {
        // Automatically open the collapse if the URL hash is #errorDetails
        $('#errorDetails').collapse('show');
    }
});


