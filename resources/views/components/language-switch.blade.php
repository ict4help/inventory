<form action="{{ route('language.switch') }}" method="POST" class="inline">
    @csrf
    <button type="submit" name="language" value="en" class="btn" title="English">
        <span class="fi fi-us fis"></span>
    </button>
    <button type="submit" name="language" value="ro" class="btn" title="Romanian">
        <span class="fi fi-ro fis"></span>
    </button>
</form>

<!-- <form action="{{route('language.switch')}}" method="POST" class="inline">
    @csrf
    <select name="language" onchange="this.form.submit()" class="btn btn-sm bt-outline-secondary border bg-light text-dark">
        <option value="en" {{ app()->getlocale() === 'en' ? 'selected' : "" }}>English</option>
        <option value="ro" {{ app()->getlocale() === 'ro' ? 'selected' : "" }}>Romanian</option>
    </select>   
</form> -->