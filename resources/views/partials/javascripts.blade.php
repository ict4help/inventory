<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script> -->

<script src="{{ url('public/quickadmin/bootstrap-5.3.3-dist/js') }}/bootstrap.bundle.min.js"></script> <!-- For tooltip and popover -->
<script type="text/javascript">
const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
</script>
<!-- Bootstrap 5.3 JavaScript Bundle for Popover-->
<!-- <script src="{{ url('public/quickadmin/js') }}/popper.min.js"></script> -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
        var popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));
    });
</script>

<!-- <script src="{{ url('public/quickadmin/bootstrap-5.2.3-dist/js') }}/bootstrap.js"></script> -->
<script src="{{ url('public/quickadmin/js') }}/jquery-3.7.1.js"></script>
<script src="{{ url('public/quickadmin/js') }}/dataTables-2.0.2.js"></script> <!-- show the search in table and iDisplayLength (100/page)-->
<script src="{{ url('public/quickadmin/js') }}/dataTables-2.0.2.bootstrap5.js"></script> <!-- arrange the search in table -->

<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/2.9.2-semantic.min.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/2.0.8-js-dataTables.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/2.0.8-js-dataTables.semanticui.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/3.0.2-js-dataTables.buttons.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/3.0.2-js-buttons.semanticui.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/3.10.1-jszip.min.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/0.2.7-vfs_fonts.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/3.0.2-js-buttons.html5.min.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/3.0.2-js-buttons.print.min.js"></script>

<script type="text/javascript" src="{{ url('public/quickadmin/js/responsive') }}/3.0.2-dataTables.responsive.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/responsive') }}/3.0.2-responsive.bootstrap5.js"></script>

<!-- <script type="text/javascript" src="{{ url('public/quickadmin/js') }}/timepicker.js"></script> -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script> <!-- Print as PDF with jsPDF -->

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        const menuItems = document.querySelectorAll('.menu-item');
        const sidebar = document.getElementById('sidebar-nav');
        
        menuItems.forEach(item => {
            item.addEventListener('click', function () {
                if (window.innerWidth < 768) { // Adjust breakpoint as needed
                    bootstrap.Collapse.getInstance(sidebar).hide();
                }
            });
        });
    });

</script>

<script>
    const timezone = @json($timezone);
    const lang = @json($locale);

    function capitalize(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }

    function updateClock() {
        const now = new Date();

        // ───────────────────────────────
        //  WEEKDAY (with RO capitalization)
        // ───────────────────────────────
        let weekday = now.toLocaleDateString(lang === "ro" ? "ro-RO" : "en-GB", {
            timeZone: timezone,
            weekday: "long",
        });

        if (lang === "ro") {
            weekday = capitalize(weekday);
        }

        // ───────────────────────────────
        //  DATE + TIME
        // ───────────────────────────────
        let dateTime;

        const date = new Date(
            now.toLocaleString("en-US", { timeZone: timezone })
        );

        if (lang === "en") {
            // CUSTOM EN FORMAT: yyyy/mm/dd HH:MM:SS
            const y = date.getFullYear();
            const m = String(date.getMonth() + 1).padStart(2, "0");
            const d = String(date.getDate()).padStart(2, "0");

            const hh = String(date.getHours()).padStart(2, "0");
            const mm = String(date.getMinutes()).padStart(2, "0");
            const ss = String(date.getSeconds()).padStart(2, "0");

            dateTime = `${y}-${m}-${d} ${hh}:${mm}:${ss}`;
        } else {
            // RO — LOCAL FORMAT
            dateTime = date.toLocaleString("ro-RO", {
                year: "numeric",
                month: "2-digit",
                day: "2-digit",
                hour: "2-digit",
                minute: "2-digit",
                second: "2-digit",
            });
        }

        document.getElementById("weekday").innerHTML = weekday;
        document.getElementById("live-clock").innerHTML = dateTime;
    }

    updateClock();
    setInterval(updateClock, 1000);
</script>

<script type="text/javascript" >

    $('#example').DataTable({
    layout: {
        topStart: {
            buttons: ['copy', 'csv', 'excel', 'print', 'pageLength']
        }
    },
    pageLength: 20, // Set default number of records per page
    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]], // Dropdown options
    scrollX: true,
    responsive: true,
    order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '20%', targets: 0 }] //the width of an column (e.g. 0 is first one)

});
</script>

@yield('javascript')
@yield('javascripts')
@yield('js')
@yield('scripts')