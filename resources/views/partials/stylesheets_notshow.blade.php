<style type="text/css">
	#sidebar-nav {
		width: 200px;
		transition: width 0.5s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.3s ease-in-out;
		opacity: 1;
		overflow: hidden;
	}

	/* Full width for larger screens */
	@media (min-width: 768px) {
			#sidebar-nav {
				width: 200px; /* Wide sidebar */
				/*display: block !important;*/ /* Always visible */
				opacity: 1;
		}

	 #sidebar-nav.collapse:not(.show) {
		width: 200px; /* Prevent hiding on large screens */
		overflow: visible;
		opacity: 1;
	 }
</style>