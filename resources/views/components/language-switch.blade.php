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

