<!-- resources\views\components -->
<!-- <form action="{{route('language.switch')}}" method="POST" class="inline">
	@csrf
	<select name="language" onchange="this.form.submit()" class="rounded bg-light text-dark" style="height: 2rem;" style="width: 7rem;">
		<option value="en" {{ app()->getlocale() === 'en' ? 'selected' : "" }}>English</option>
		<option value="ro" {{ app()->getlocale() === 'ro' ? 'selected' : "" }}>Romanian</option>
	</select>	
</form> -->

<!-- <form action="{{ route('language.switch') }}" method="POST" class="inline">
    @csrf
    <select name="language" onchange="this.form.submit()">
        <option value="en" {{ session('language', 'en') == 'en' ? 'selected' : '' }}>English</option>
        <option value="fr" {{ session('language') == 'fr' ? 'selected' : '' }}>Français</option>
        <option value="es" {{ session('language') == 'es' ? 'selected' : '' }}>Español</option>
    </select>
</form> -->

<!-- https://www.luckymedia.dev/blog/laravel-for-beginners-localization-and-languages -->
<!-- <form action="{{ route('language.switch') }}" method="POST" class="inline">
    @csrf
    <select name="locale" onchange="this.form.submit()">
        <option value="en"{{ app()->getLocale() == 'en' ? ' selected' : '' }}>English</option>
        <option value="ro"{{ app()->getLocale() == 'ro' ? ' selected' : '' }}>Romanian</option>
    </select>
</form> -->

-------------------------------------------------

<!-- resources\views\partials -->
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

-------------------------------------------------

