<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">

<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"> -->

<!-- Use version 5.2 because with v5.3 the table header row doesn't get (text-bg-secondary) -->
<link rel="stylesheet" href="{{ url('quickadmin/bootstrap-5.3.3-dist/css') }}/bootstrap.min.css"/>
<!-- https://icons.getbootstrap.com/ -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"/>
<!-- https://github.com/lipis/flag-icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css">


<link rel="stylesheet" href="{{ url('quickadmin/css') }}/bootstrap-datepicker-1.8.0.css"/>
<link rel="stylesheet" href="{{ url('quickadmin/fullcalendar') }}/fullcalendar.css"/>

<link rel="stylesheet" href="{{ url('quickadmin/css/reports') }}/2.9.2-semantic.min.css"/>
<link rel="stylesheet" href="{{ url('quickadmin/css/reports') }}/2.0.8-css-dataTables.semanticui.css"/>
<link rel="stylesheet" href="{{ url('quickadmin/css/reports') }}/3.0.2-css-buttons.semanticui.css"/>

<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.bootstrap5.css"/>

<!-- <style type="text/css">

		/* Collapsed sidebar */
	/* Default sidebar styling */
	#sidebar-nav {
			height: 100vh;
	    width: 200px;
	    transition: width 0.5s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.3s ease-in-out;
	    opacity: 1;
	    overflow: hidden;
	}

	/* Full width for larger screens */
	@media (min-width: 768px) {
	    #sidebar-nav {
	        width: 200px; /* Wide sidebar */
	        display: block !important; /* Always visible */
	        opacity: 1;
	    }

	    #sidebar-nav.collapse:not(.show) {
	        width: 200px; /* Prevent hiding on large screens */
	        overflow: visible;
	        opacity: 1;
	    }
	}

	#content {
	    width: 100vh;
	    /*height: 100vh;*/
	    position: relative;
	    /*overflow-x: hidden;*/
	}
</style> -->

<style type="text/css">
	a, u {
		  /*Remove the underline for anchors-links*/
      text-decoration: none;
      color: #a8a7a7;
   }

  a:hover {
	    color: black;
	    /*font-size: 18px;*/
  }

  ul {
	    list-style: none; /*Remove the dot (bullet point) from <li> elements*/
	    padding: 0;
	    margin: 0;
   }
</style>