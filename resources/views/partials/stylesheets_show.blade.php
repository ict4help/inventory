<style>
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
	@media (min-width: 1024px) {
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
</style>