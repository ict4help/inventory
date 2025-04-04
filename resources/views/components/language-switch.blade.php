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
<form action="{{ route('language.switch') }}" method="POST" class="inline">
    @csrf
    <button type="submit" name="locale" value="en" class="btn">
        <span class="fi fi-us fis" title="English"></span> <!-- US flag -->
    </button>
    <button type="submit" name="locale" value="ro" class="btn">
        <span class="fi fi-ro fis" title="Romanian"></span> <!-- Romania flag -->
    </button>
    <!-- Add more flags as needed -->
</form>

